<?php

namespace App\Actions\Trending;

use App\Http\Integrations\Tmdb\Requests\Trending\GetTrendingRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchTrending
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(string $timeWindow): array
    {
        return $this->tmdb->send(new GetTrendingRequest($timeWindow))->json();
    }
}
