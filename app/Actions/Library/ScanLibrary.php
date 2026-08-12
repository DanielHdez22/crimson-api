<?php

namespace App\Actions\Library;

use App\Actions\Movies\GetMovieDetails;
use App\Actions\Series\GetSeriesDetails;
use App\DataObjects\Tmdb\MovieData;
use App\DataObjects\Tmdb\SeriesData;
use App\Exceptions\Tmdb\TmdbResourceNotFoundException;
use App\Models\LibraryItem;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ScanLibrary
{
    private const SYSTEM_FOLDERS = [
        '$RECYCLE.BIN',
        'System Volume Information',
        'found.000',
    ];

    private const DISK_IDS = ['ssd_f', 'ssd_g'];

    public function __construct(
        private readonly MatchFolderToRegistry $matcher,
        private readonly GetMovieDetails $getMovieDetails,
        private readonly GetSeriesDetails $getSeriesDetails,
    ) {}

    public function execute(): array
    {
        $matched = 0;
        $unmatched = 0;
        $results = [];
        $disks = [];

        foreach (self::DISK_IDS as $diskId) {
            $root = config("filesystems.disks.{$diskId}.root");
            $diskExists = $root !== null && is_dir($root);

            $disks[$diskId] = [
                'root'    => $root,
                'scanned' => $diskExists,
            ];

            if (! $diskExists) {
                continue;
            }

            foreach ($this->scanDisk($diskId) as $item) {
                $results[] = $item;

                if ($item['source'] === 'registry') {
                    $matched++;
                } else {
                    $unmatched++;
                }
            }
        }

        return [
            'matched'   => $matched,
            'unmatched' => $unmatched,
            'total'     => count($results),
            'items'     => $results,
            'disks'     => $disks,
        ];
    }

    private function scanDisk(string $diskId): array
    {
        $disk = Storage::disk($diskId);

        // If an "Anime" subfolder exists at the disk root, scan inside it; otherwise scan the root.
        $root = $disk->directoryExists('Anime') ? 'Anime' : '';

        $folders = $this->listDirectories($disk, $root);
        $results = [];

        foreach ($folders as $folder) {
            $folderName = basename($folder);
            $registryEntry = $this->matcher->execute($folderName);

            if ($registryEntry) {
                $source = 'registry';
                $tmdbId = $registryEntry['tmdb_id'];
                $title = $registryEntry['title'];
                $mediaType = $registryEntry['media_type'];
                $confidence = 100;
            } else {
                $source = 'unmatched';
                $tmdbId = 0;
                $title = $folderName;
                $mediaType = 'tv';
                $confidence = 0;
            }

            $metadata = $registryEntry ? $this->fetchTmdbMetadata($tmdbId, $mediaType) : [];

            $attributes = [
                'folder_path'      => $folder,
                'disk_id'          => $diskId,
                'tmdb_id'          => $tmdbId,
                'media_type'       => $mediaType,
                'match_confidence' => $confidence,
                'title'            => $title,
                'poster_path'      => $metadata['poster_path'] ?? null,
                'backdrop_path'    => $metadata['backdrop_path'] ?? null,
                'overview'         => $metadata['overview'] ?? null,
                'vote_average'     => $metadata['vote_average'] ?? null,
                'genre_names'      => $metadata['genre_names'] ?? null,
            ];

            // Keyed by disk_id + folder_path (stable filesystem path) rather than
            // tmdb_id, so correcting a registry match updates the existing row
            // instead of creating a duplicate and orphaning the watchlist link.
            LibraryItem::updateOrCreate(
                ['disk_id' => $diskId, 'folder_path' => $folder],
                $attributes,
            );

            $results[] = [
                'disk_id'    => $diskId,
                'folder'     => $folderName,
                'source'     => $source,
                'tmdb_id'    => $tmdbId,
                'title'      => $title,
                'confidence' => $confidence,
            ];
        }

        return $results;
    }

    /**
     * Fetch full TMDB metadata for a registry-matched item.
     *
     * @return array{poster_path: ?string, backdrop_path: ?string, overview: ?string, vote_average: ?float, genre_names: ?array}
     */
    private function fetchTmdbMetadata(int $tmdbId, string $mediaType): array
    {
        try {
            $details = $mediaType === 'movie'
                ? $this->getMovieDetails->execute($tmdbId)
                : $this->getSeriesDetails->execute($tmdbId);
        } catch (TmdbResourceNotFoundException $exception) {
            Log::warning('ScanLibrary: TMDB details not found for registry match.', [
                'tmdb_id'    => $tmdbId,
                'media_type' => $mediaType,
                'status'     => $exception->status,
            ]);

            return [];
        }

        return [
            'poster_path'   => $details->poster_path,
            'backdrop_path' => $details->backdrop_path,
            'overview'      => $details->overview,
            'vote_average'  => $details->vote_average,
            'genre_names'   => $this->extractGenreNames($details),
        ];
    }

    private function extractGenreNames(MovieData|SeriesData $details): ?array
    {
        if (empty($details->genres)) {
            return null;
        }

        return array_values(array_filter(array_column($details->genres, 'name')));
    }

    private function listDirectories($disk, string $root): array
    {
        try {
            $directories = $disk->directories($root);
        } catch (\Throwable) {
            return [];
        }

        return array_values(array_filter($directories, function (string $path) {
            $name = basename($path);

            if (in_array($name, self::SYSTEM_FOLDERS, true)) {
                return false;
            }

            if (str_starts_with($name, '.Trash-')) {
                return false;
            }

            return true;
        }));
    }
}
