<?php

namespace App\Http\Controllers\Api\Series;

use App\Actions\Series\FetchOnTheAirSeries;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\SeriesCollection;

class OnTheAirController extends Controller
{
    public function __construct(private readonly FetchOnTheAirSeries $fetchOnTheAirSeries) {}

    public function __invoke(): SeriesCollection
    {
        $series = $this->fetchOnTheAirSeries->execute();

        return SeriesCollection::fromTmdb($series)->additional(['status' => 'success']);
    }
}
