<?php

namespace App\Enums\User;

use ArchTech\Enums\Values;

enum UiFont: string
{
    use Values;

    case QUICKSAND = 'quicksand';
    case NUNITO = 'nunito';
    case COMFORTAA = 'comfortaa';
    case FREDOKA = 'fredoka';
}
