<?php

namespace App\Actions\Library;

use App\Models\LibraryItem;
use Illuminate\Support\Facades\Storage;

class CheckLibraryItemAvailability
{
    public function execute(int $tmdbId): array
    {
        $item = LibraryItem::where('tmdb_id', $tmdbId)->first();

        if (! $item) {
            return ['available' => false, 'connected' => false, 'item' => null];
        }

        return [
            'available' => true,
            'connected' => Storage::disk($item->disk_id)->directoryExists($item->folder_path),
            'item'      => $item,
        ];
    }
}
