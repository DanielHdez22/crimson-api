<?php

namespace App\Actions\Watchlist;

use App\Enums\Watchlist\WatchlistStatus;
use App\Models\Profile;
use App\Models\Watchlist;

class UpdateWatchlistStatus
{
    public function execute(Profile $profile, Watchlist $watchlist, WatchlistStatus $status): Watchlist
    {
        abort_unless($watchlist->profile_id === $profile->id, 403);

        $watchlist->update(['status' => $status]);

        return $watchlist;
    }
}
