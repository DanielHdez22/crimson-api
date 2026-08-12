<?php

namespace App\Actions\Series;

use App\Http\Integrations\Tmdb\Requests\Series\GetTopRatedSeriesRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class FetchTopRatedSeries
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(): array
    {
        return $this->tmdb->send(new GetTopRatedSeriesRequest)->json();
    }
}
