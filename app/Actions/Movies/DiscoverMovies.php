<?php

namespace App\Actions\Movies;

use App\Http\Integrations\Tmdb\Requests\Movies\GetDiscoverMoviesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class DiscoverMovies
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(?string $withGenres, string $sortBy, int $page): array
    {
        return $this->tmdb->send(new GetDiscoverMoviesRequest(
            withGenres: $withGenres,
            sortBy: $sortBy,
            page: $page,
        ))->json();
    }
}
