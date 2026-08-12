<?php

namespace App\Actions\Movies;

use App\Http\Integrations\Tmdb\Requests\Movies\GetNowPlayingMoviesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchNowPlayingMovies
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetNowPlayingMoviesRequest)->json();
    }
}
