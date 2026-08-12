<?php

namespace App\Http\Controllers\Api\Person;

use App\Actions\Person\GetPersonDetails;
use App\Exceptions\Tmdb\TmdbResourceNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\PersonResource;
use Illuminate\Http\JsonResponse;

class PersonController extends Controller
{
    public function __construct(private readonly GetPersonDetails $getPersonDetails) {}

    public function __invoke(int $id): PersonResource|JsonResponse
    {
        try {
            $person = $this->getPersonDetails->execute($id);
        } catch (TmdbResourceNotFoundException $exception) {
            return response()->json(['status' => 'error', 'message' => 'Not found.'], $exception->status);
        }

        return PersonResource::make($person)->additional(['status' => 'success']);
    }
}
