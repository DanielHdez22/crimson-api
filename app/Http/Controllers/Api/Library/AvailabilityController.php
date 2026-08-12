<?php

namespace App\Http\Controllers\Api\Library;

use App\Actions\Library\CheckLibraryItemAvailability;
use App\Http\Controllers\Controller;
use App\Http\Resources\Library\LibraryAvailabilityResource;

class AvailabilityController extends Controller
{
    public function __construct(private readonly CheckLibraryItemAvailability $checkAvailability) {}

    public function __invoke(int $tmdbId): LibraryAvailabilityResource
    {
        $result = $this->checkAvailability->execute($tmdbId);

        return LibraryAvailabilityResource::make($result);
    }
}
