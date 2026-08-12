<?php

namespace App\Enums\User;

use ArchTech\Enums\Values;

enum NavLayout: string
{
    use Values;

    case NAVBAR = 'navbar';
    case SIDEBAR = 'sidebar';
}
