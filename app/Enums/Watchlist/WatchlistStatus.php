<?php

namespace App\Enums\Watchlist;

use ArchTech\Enums\Values;

enum WatchlistStatus: string
{
    use Values;

    case WATCH_LATER = 'watch_later';
    case WATCHING = 'watching';
    case WATCHED = 'watched';
    case ON_HOLD = 'on_hold';
    case DROPPED = 'dropped';
}
