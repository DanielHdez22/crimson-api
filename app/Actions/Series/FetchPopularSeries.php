<?php

namespace App\Actions\Series;

use App\Http\Integrations\Tmdb\Requests\Series\GetPopularSeriesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchPopularSeries
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetPopularSeriesRequest)->json();
    }
}
