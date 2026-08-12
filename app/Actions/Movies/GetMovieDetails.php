<?php

namespace App\Actions\Movies;

use App\DataObjects\Tmdb\MovieData;
use App\Exceptions\Tmdb\TmdbResourceNotFoundException;
use App\Http\Integrations\Tmdb\Requests\Movies\GetMovieDetailsRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class GetMovieDetails
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    /**
     * @throws TmdbResourceNotFoundException when TMDB has no matching movie.
     */
    public function execute(int $id): MovieData
    {
        $response = $this->tmdb->send(new GetMovieDetailsRequest($id));

        if (! $response->successful()) {
            throw new TmdbResourceNotFoundException($response->status());
        }

        return MovieData::from($response->json());
    }
}
