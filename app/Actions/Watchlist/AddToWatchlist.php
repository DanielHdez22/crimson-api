<?php

namespace App\Actions\Watchlist;

use App\DataObjects\Watchlist\WatchlistData;
use App\Models\LibraryItem;
use App\Models\Profile;
use App\Models\Watchlist;

class AddToWatchlist
{
    public function execute(Profile $profile, WatchlistData $data): Watchlist
    {
        abort_if(
            $profile->watchlists()
                ->where('tmdb_id', $data->tmdb_id)
                ->where('media_type', $data->media_type)
                ->exists(),
            409,
            'Item already in watchlist.'
        );

        $libraryItem = LibraryItem::firstOrCreate(
            ['tmdb_id' => $data->tmdb_id, 'media_type' => $data->media_type],
            [
                'title'        => $data->title,
                'poster_path'  => $data->poster_path,
                'vote_average' => $data->vote_average,
            ]
        );

        return $profile->watchlists()->create([
            'tmdb_id'          => $data->tmdb_id,
            'media_type'       => $data->media_type,
            'library_items_id' => $libraryItem->id,
            'status'           => $data->status,
        ]);
    }
}
