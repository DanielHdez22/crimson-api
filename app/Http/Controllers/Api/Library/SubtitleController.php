<?php

namespace App\Http\Controllers\Api\Library;

use App\Actions\Library\StreamSubtitleTrack;
use App\Http\Controllers\Controller;
use App\Models\LibraryItem;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubtitleController extends Controller
{
    public function __construct(private readonly StreamSubtitleTrack $streamSubtitleTrack) {}

    public function __invoke(LibraryItem $libraryItem, int $track, string $path): StreamedResponse|Response
    {
        return $this->streamSubtitleTrack->execute($libraryItem, $path, $track);
    }
}
