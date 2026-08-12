<?php

namespace App\Enums;

use ArchTech\Enums\Values;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TokenStatus: string implements HasColor, HasLabel
{
    use Values;

    case PENDING = 'pending';
    case USED = 'used';
    case REVOKED = 'revoked';

    public function getLabel(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::USED    => 'Used',
            self::REVOKED => 'Revoked',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::USED    => 'success',
            self::REVOKED => 'gray',
        };
    }
}
