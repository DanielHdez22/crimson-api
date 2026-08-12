<?php

namespace App\Actions\Movies;

use App\Http\Integrations\Tmdb\Requests\Movies\GetMovieGenresRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class GetMovieGenres
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetMovieGenresRequest)->json();
    }
}
