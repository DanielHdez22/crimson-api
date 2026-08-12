<?php

namespace App\Http\Integrations\Tmdb\Requests\Series;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetSeriesDetailsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(private readonly int $id) {}

    public function resolveEndpoint(): string
    {
        return "/tv/{$this->id}";
    }

    protected function defaultQuery(): array
    {
        return [
            'append_to_response' => 'credits,videos,similar,watch/providers,images',
        ];
    }
}
