<?php

namespace App\Http\Controllers\Api\Library;

use App\Actions\Library\ListMediaTracks;
use App\Http\Controllers\Controller;
use App\Models\LibraryItem;
use Illuminate\Http\JsonResponse;

class TracksController extends Controller
{
    public function __construct(private readonly ListMediaTracks $listMediaTracks) {}

    public function __invoke(LibraryItem $libraryItem, string $path): JsonResponse
    {
        $tracks = $this->listMediaTracks->execute($libraryItem, $path);

        return response()->json(['status' => 'success', 'data' => $tracks]);
    }
}
