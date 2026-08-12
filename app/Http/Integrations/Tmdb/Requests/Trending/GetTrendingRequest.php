<?php

namespace App\Http\Integrations\Tmdb\Requests\Trending;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetTrendingRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(private readonly string $window = 'day') {}

    public function resolveEndpoint(): string
    {
        return "/trending/all/{$this->window}";
    }
}
