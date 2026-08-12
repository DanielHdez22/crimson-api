<?php

namespace App\Actions\Movies;

use App\Http\Integrations\Tmdb\Requests\Movies\GetTopRatedMoviesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchTopRatedMovies
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetTopRatedMoviesRequest)->json();
    }
}
