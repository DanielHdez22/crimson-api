<?php

namespace App\Actions\Series;

use App\Http\Integrations\Tmdb\Requests\Series\GetSeriesGenresRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class GetSeriesGenres
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetSeriesGenresRequest)->json();
    }
}
