<?php

namespace App\Actions\Movies;

use App\Http\Integrations\Tmdb\Requests\Movies\GetPopularMoviesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchPopularMovies
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetPopularMoviesRequest)->json();
    }
}
