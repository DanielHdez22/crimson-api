<?php

namespace App\Http\Controllers\Api\Series;

use App\Actions\Series\DiscoverSeries;
use App\Http\Controllers\Controller;
use App\Http\Requests\Series\DiscoverSeriesRequest;
use App\Http\Resources\Tmdb\SeriesCollection;

class DiscoverController extends Controller
{
    public function __construct(private readonly DiscoverSeries $discoverSeries) {}

    public function __invoke(DiscoverSeriesRequest $request): SeriesCollection
    {
        $series = $this->discoverSeries->execute(
            withGenres: $request->input('with_genres'),
            sortBy: $request->input('sort_by', 'popularity.desc'),
            page: (int) $request->input('page', 1),
        );

        return SeriesCollection::fromTmdb($series)->additional(['status' => 'success']);
    }
}
