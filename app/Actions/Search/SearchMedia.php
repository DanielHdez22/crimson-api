<?php

namespace App\Actions\Search;

use App\Http\Integrations\Tmdb\Requests\Search\GetSearchMultiRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class SearchMedia
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    public function execute(string $query, int $page): array
    {
        return $this->tmdb->send(new GetSearchMultiRequest(
            searchQuery: $query,
            page: $page,
        ))->json();
    }
}
