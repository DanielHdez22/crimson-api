<?php

namespace App\Http\Integrations\Tmdb\Requests\Person;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetPersonRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(private readonly int $id) {}

    public function resolveEndpoint(): string
    {
        return "/person/{$this->id}";
    }

    protected function defaultQuery(): array
    {
        return [
            'append_to_response' => 'combined_credits',
        ];
    }
}
