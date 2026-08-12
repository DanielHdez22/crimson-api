<?php

namespace App\Http\Integrations\Tmdb\Requests\Series;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetTrendingSeriesRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/trending/tv/week';
    }
}
