<?php

namespace App\Actions\Series;

use App\Http\Integrations\Tmdb\Requests\Series\GetAiringTodaySeriesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchAiringTodaySeries
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetAiringTodaySeriesRequest)->json();
    }
}
