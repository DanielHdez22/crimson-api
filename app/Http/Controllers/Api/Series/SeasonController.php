<?php

namespace App\Http\Controllers\Api\Series;

use App\Actions\Series\GetSeasonDetails;
use App\Exceptions\Tmdb\TmdbResourceNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tmdb\SeasonResource;
use Illuminate\Http\JsonResponse;

class SeasonController extends Controller
{
    public function __construct(private readonly GetSeasonDetails $getSeasonDetails) {}

    public function __invoke(int $id, int $season): SeasonResource|JsonResponse
    {
        try {
            $seasonDetails = $this->getSeasonDetails->execute($id, $season);
        } catch (TmdbResourceNotFoundException $exception) {
            return response()->json(['status' => 'error', 'message' => 'Not found.'], $exception->status);
        }

        return SeasonResource::make($seasonDetails)->additional(['status' => 'success']);
    }
}
