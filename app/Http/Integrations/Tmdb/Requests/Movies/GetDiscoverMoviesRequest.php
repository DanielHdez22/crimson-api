<?php

namespace App\Http\Integrations\Tmdb\Requests\Movies;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetDiscoverMoviesRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?string $withGenres = null,
        private readonly string $sortBy = 'popularity.desc',
        private readonly int $page = 1,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/discover/movie';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'with_genres' => $this->withGenres,
            'sort_by'     => $this->sortBy,
            'page'        => $this->page,
        ]);
    }
}
