<?php

namespace App\Http\Integrations\Tmdb\Requests\Series;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetTopRatedSeriesRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/tv/top_rated';
    }
}
