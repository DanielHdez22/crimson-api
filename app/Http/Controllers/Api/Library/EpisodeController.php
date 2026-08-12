<?php

namespace App\Http\Controllers\Api\Library;

use App\Actions\Library\ListEpisodeFiles;
use App\Http\Controllers\Controller;
use App\Http\Resources\Library\EpisodeFileCollection;
use App\Models\LibraryItem;

class EpisodeController extends Controller
{
    public function __construct(private readonly ListEpisodeFiles $listEpisodeFiles) {}

    public function __invoke(LibraryItem $libraryItem): EpisodeFileCollection
    {
        $files = $this->listEpisodeFiles->execute($libraryItem);

        return EpisodeFileCollection::make(collect($files))
            ->additional(['status' => 'success']);
    }
}
