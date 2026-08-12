<?php

namespace App\Actions\Series;

use App\DataObjects\Tmdb\SeriesData;
use App\Exceptions\Tmdb\TmdbResourceNotFoundException;
use App\Http\Integrations\Tmdb\Requests\Series\GetSeriesDetailsRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class GetSeriesDetails
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    /**
     * @throws TmdbResourceNotFoundException when TMDB has no matching series.
     */
    public function execute(int $id): SeriesData
    {
        $response = $this->tmdb->send(new GetSeriesDetailsRequest($id));

        if (! $response->successful()) {
            throw new TmdbResourceNotFoundException($response->status());
        }

        return SeriesData::from($response->json());
    }
}
