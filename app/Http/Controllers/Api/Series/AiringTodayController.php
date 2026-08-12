<?php

namespace App\Http\Controllers\Api\Series;

use App\Actions\Series\FetchAiringTodaySeries;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\SeriesCollection;

class AiringTodayController extends Controller
{
    public function __construct(private readonly FetchAiringTodaySeries $fetchAiringTodaySeries) {}

    public function __invoke(): SeriesCollection
    {
        $series = $this->fetchAiringTodaySeries->execute();

        return SeriesCollection::fromTmdb($series)->additional(['status' => 'success']);
    }
}
