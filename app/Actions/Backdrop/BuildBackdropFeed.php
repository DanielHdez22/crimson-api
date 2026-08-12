<?php

namespace App\Actions\Backdrop;

use App\Http\Integrations\Tmdb\Requests\Movies\GetMovieGenresRequest;
use App\Http\Integrations\Tmdb\Requests\Series\GetSeriesGenresRequest;
use App\Http\Integrations\Tmdb\Requests\Trending\GetTrendingRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;
use App\Models\LibraryItem;
use Illuminate\Support\Collection;

class BuildBackdropFeed
{
    private const FEED_SIZE = 8;

    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): Collection
    {
        $libraryBackdrops = $this->buildLibraryBackdrops();

        if ($libraryBackdrops->count() >= self::FEED_SIZE) {
            return $libraryBackdrops->take(self::FEED_SIZE)->values();
        }

        $tmdbBackdrops = $this->buildTmdbBackdrops();
        $libraryTmdbIds = $libraryBackdrops->pluck('id')->all();

        $filler = $tmdbBackdrops
            ->reject(fn (array $item) => in_array($item['id'], $libraryTmdbIds))
            ->take(self::FEED_SIZE - $libraryBackdrops->count());

        return $libraryBackdrops->merge($filler)->values();
    }

    private function buildLibraryBackdrops(): Collection
    {
        return LibraryItem::whereNotNull('backdrop_path')
            ->where('tmdb_id', '>', 0)
            ->get()
            ->shuffle()
            ->map(fn (LibraryItem $item) => [
                'id'            => $item->tmdb_id,
                'title'         => $item->title ?? '',
                'media_type'    => $item->media_type,
                'backdrop_path' => $item->backdrop_path,
                'release_date'  => null,
                'vote_average'  => $item->vote_average,
                'overview'      => $item->overview,
                'genre_names'   => $item->genre_names ?? [],
            ]);
    }

    private function buildTmdbBackdrops(): Collection
    {
        [$trendingData, $movieGenresData, $seriesGenresData] = [
            $this->tmdb->send(new GetTrendingRequest('week'))->json(),
            $this->tmdb->send(new GetMovieGenresRequest)->json(),
            $this->tmdb->send(new GetSeriesGenresRequest)->json(),
        ];

        $genreMap = collect($movieGenresData['genres'])
            ->merge($seriesGenresData['genres'])
            ->keyBy('id');

        return collect($trendingData['results'])
            ->filter(fn (array $item) => $item['media_type'] !== 'person' && ! empty($item['backdrop_path']) && ($item['vote_average'] ?? 0) >= 6.5)
            ->take(self::FEED_SIZE)
            ->map(fn (array $item) => [
                'id'            => $item['id'],
                'title'         => $item['title'] ?? $item['name'],
                'media_type'    => $item['media_type'] ?? null,
                'backdrop_path' => $item['backdrop_path'],
                'release_date'  => $item['release_date'] ?? $item['first_air_date'] ?? null,
                'vote_average'  => $item['vote_average'] ?? 0.0,
                'overview'      => $item['overview'] ?? null,
                'genre_names'   => collect($item['genre_ids'] ?? [])
                    ->take(3)
                    ->map(fn (int $id) => $genreMap->get($id)['name'] ?? null)
                    ->filter()
                    ->values()
                    ->toArray(),
            ])
            ->values();
    }
}
