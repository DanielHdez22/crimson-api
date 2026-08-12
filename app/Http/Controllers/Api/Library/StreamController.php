<?php

namespace App\Http\Controllers\Api\Library;

use App\Actions\Library\StreamEpisodeFile;
use App\Http\Controllers\Controller;
use App\Models\LibraryItem;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StreamController extends Controller
{
    public function __construct(private readonly StreamEpisodeFile $streamEpisodeFile) {}

    public function __invoke(LibraryItem $libraryItem, string $path): StreamedResponse
    {
        return $this->streamEpisodeFile->execute(
            $libraryItem,
            $path,
            request()->header('Range')
        );
    }
}
