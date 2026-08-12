<?php

namespace App\Actions\Movies;

use App\Http\Integrations\Tmdb\Requests\Movies\GetUpcomingMoviesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchUpcomingMovies
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetUpcomingMoviesRequest)->json();
    }
}
