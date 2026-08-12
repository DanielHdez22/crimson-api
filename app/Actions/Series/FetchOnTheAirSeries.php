<?php

namespace App\Actions\Series;

use App\Http\Integrations\Tmdb\Requests\Series\GetOnTheAirSeriesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchOnTheAirSeries
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetOnTheAirSeriesRequest)->json();
    }
}
