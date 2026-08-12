<?php

namespace App\Enums\User;

use ArchTech\Enums\Values;

enum UiScale: string
{
    use Values;

    case SMALL = 'sm';
    case MEDIUM = 'md';
    case LARGE = 'lg';
}
