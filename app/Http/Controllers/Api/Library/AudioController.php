<?php

namespace App\Http\Controllers\Api\Library;

use App\Actions\Library\StreamAudioTrack;
use App\Http\Controllers\Controller;
use App\Http\Requests\Library\AudioStreamRequest;
use App\Models\LibraryItem;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AudioController extends Controller
{
    public function __construct(private readonly StreamAudioTrack $streamAudioTrack) {}

    public function __invoke(AudioStreamRequest $request, LibraryItem $libraryItem, int $track, string $path): StreamedResponse|Response
    {
        $startSeconds = (float) $request->validated('start_time', 0);

        return $this->streamAudioTrack->execute($libraryItem, $path, $track, $startSeconds);
    }
}
