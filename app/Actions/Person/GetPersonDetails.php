<?php

namespace App\Actions\Person;

use App\DataObjects\Tmdb\PersonData;
use App\Exceptions\Tmdb\TmdbResourceNotFoundException;
use App\Http\Integrations\Tmdb\Requests\Person\GetPersonRequest;
use App\Http\Integrations\Tmdb\TmdbConnector;

class GetPersonDetails
{
    public function __construct(private readonly TmdbConnector $tmdb) {}

    /**
     * @throws TmdbResourceNotFoundException when TMDB has no matching person.
     */
    public function execute(int $id): PersonData
    {
        $response = $this->tmdb->send(new GetPersonRequest($id));

        if (! $response->successful()) {
            throw new TmdbResourceNotFoundException($response->status());
        }

        return PersonData::from($response->json());
    }
}
