<?php

namespace App\Http\Integrations\Tmdb\Requests\Series;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetSeasonDetailsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly int $seriesId,
        private readonly int $seasonNumber,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/tv/{$this->seriesId}/season/{$this->seasonNumber}";
    }
}
