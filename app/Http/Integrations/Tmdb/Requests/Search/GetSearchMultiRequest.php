<?php

namespace App\Http\Integrations\Tmdb\Requests\Search;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetSearchMultiRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $searchQuery,
        private readonly int $page = 1,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/search/multi';
    }

    protected function defaultQuery(): array
    {
        return [
            'query' => $this->searchQuery,
            'page'  => $this->page,
        ];
    }
}
