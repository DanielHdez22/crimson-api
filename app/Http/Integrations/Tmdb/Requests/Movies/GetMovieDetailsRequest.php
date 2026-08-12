<?php

namespace App\Http\Integrations\Tmdb\Requests\Movies;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetMovieDetailsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(private readonly int $id) {}

    public function resolveEndpoint(): string
    {
        return "/movie/{$this->id}";
    }

    protected function defaultQuery(): array
    {
        return [
            'append_to_response' => 'credits,videos,similar,watch/providers,images',
        ];
    }
}
