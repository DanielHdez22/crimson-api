<?php

namespace App\Enums\User;

use ArchTech\Enums\Values;

enum SubtitleSize: string
{
    use Values;

    case SMALL = 'small';
    case MEDIUM = 'medium';
    case LARGE = 'large';
}
