<?php

namespace App\Actions\Series;

use App\Http\Integrations\Tmdb\Requests\Series\GetDiscoverSeriesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class DiscoverSeries
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(?string $withGenres, string $sortBy, int $page): array
    {
        return $this->tmdb->send(new GetDiscoverSeriesRequest(
            withGenres: $withGenres,
            sortBy: $sortBy,
            page: $page,
        ))->json();
    }
}
