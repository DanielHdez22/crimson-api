<?php

namespace App\Http\Controllers\Api\Series;

use App\Actions\Series\FetchTrendingSeries;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\SeriesCollection;

class TrendingController extends Controller
{
    public function __construct(private readonly FetchTrendingSeries $fetchTrendingSeries) {}

    public function __invoke(): SeriesCollection
    {
        $series = $this->fetchTrendingSeries->execute();

        return SeriesCollection::fromTmdb($series)->additional(['status' => 'success']);
    }
}
