<?php

namespace App\Enums\User;

use ArchTech\Enums\Values;

enum SkipInterval: int
{
    use Values;

    case SMALL = 5;
    case MEDIUM = 10;
    case LARGE = 20;
    case EXTRA_LARGE = 30;
}
