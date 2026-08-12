<?php

namespace App\Actions\Movies;

use App\Http\Integrations\Tmdb\Requests\Movies\GetTrendingMoviesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchTrendingMovies
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetTrendingMoviesRequest)->json();
    }
}
