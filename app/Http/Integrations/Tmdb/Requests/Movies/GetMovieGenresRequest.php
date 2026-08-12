<?php

namespace App\Http\Integrations\Tmdb\Requests\Movies;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetMovieGenresRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/genre/movie/list';
    }
}
