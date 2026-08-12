<?php

namespace App\Http\Controllers\Api\Series;

use App\Actions\Series\FetchTopRatedSeries;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\SeriesCollection;

class TopRatedController extends Controller
{
    public function __construct(private readonly FetchTopRatedSeries $fetchTopRatedSeries) {}

    public function __invoke(): SeriesCollection
    {
        $series = $this->fetchTopRatedSeries->execute();

        return SeriesCollection::fromTmdb($series)->additional(['status' => 'success']);
    }
}
