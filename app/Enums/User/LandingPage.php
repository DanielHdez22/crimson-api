<?php

namespace App\Enums\User;

use ArchTech\Enums\Values;

enum LandingPage: string
{
    use Values;

    case HOME = 'home';
    case TRENDING = 'trending';
    case LIBRARY = 'library';
    case WATCHLIST = 'watchlist';
}
