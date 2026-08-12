<?php

namespace App\Actions\Watchlist;

use App\Models\Profile;
use App\Models\Watchlist;

class RemoveFromWatchlist
{
    public function execute(Profile $profile, Watchlist $watchlist): void
    {
        abort_unless($watchlist->profile_id === $profile->id, 403);

        $watchlist->delete();
    }
}
