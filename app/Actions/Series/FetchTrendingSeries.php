<?php

namespace App\Actions\Series;

use App\Http\Integrations\Tmdb\Requests\Series\GetTrendingSeriesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchTrendingSeries
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetTrendingSeriesRequest)->json();
    }
}
