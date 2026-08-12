<?php

namespace App\Actions\Series;

use App\DataObjects\Tmdb\SeasonData;
use App\Exceptions\Tmdb\TmdbResourceNotFoundException;
use App\Http\Integrations\Tmdb\Requests\Series\GetSeasonDetailsRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class GetSeasonDetails
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    /**
     * @throws TmdbResourceNotFoundException when TMDB has no matching season.
     */
    public function execute(int $seriesId, int $seasonNumber): SeasonData
    {
        $response = $this->tmdb->send(new GetSeasonDetailsRequest($seriesId, $seasonNumber));

        if (! $response->successful()) {
            throw new TmdbResourceNotFoundException($response->status());
        }

        return SeasonData::from($response->json());
    }
}
