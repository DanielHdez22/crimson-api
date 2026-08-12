<?php

namespace App\Enums;

use ArchTech\Enums\Values;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum RoleName: string implements HasColor, HasLabel
{
    use Values;

    case ADMINISTRATOR = 'administrator';
    case SUBSCRIBER = 'subscriber';

    public function getLabel(): string
    {
        return match ($this) {
            self::ADMINISTRATOR => 'Administrator',
            self::SUBSCRIBER    => 'Subscriber',
        };
    }

    public function getColor(): array
    {
        return match ($this) {
            self::ADMINISTRATOR => self::monochrome('#FFD700'), // gold — elevated access
            self::SUBSCRIBER    => self::monochrome('#6366F1'), // vivid indigo — regular role
        };
    }

    /** @return array<int, string> */
    private static function monochrome(string $hex): array
    {
        return array_fill_keys([50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950], $hex);
    }
}
