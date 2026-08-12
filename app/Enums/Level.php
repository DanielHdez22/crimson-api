<?php

namespace App\Enums;

use App\Support\CrimsonPalette;
use ArchTech\Enums\Values;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum Level: string implements HasColor, HasIcon, HasLabel
{
    use Values;

    case SPINEL = 'spinel';
    case RUBY = 'ruby';
    case DIAMOND = 'diamond';

    public function rank(): int
    {
        return match ($this) {
            self::SPINEL  => 1,
            self::RUBY    => 2,
            self::DIAMOND => 3,
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::SPINEL  => 'Spinel',
            self::RUBY    => 'Ruby',
            self::DIAMOND => 'Diamond',
        };
    }

    public function getIcon(): Heroicon
    {
        // No dedicated "gem" icon exists in Heroicons — this faceted cube is the closest
        // visual match for a cut precious stone, reused across all three tiers on purpose:
        // it's the color, not the icon, that signals which tier this is.
        return Heroicon::CubeTransparent;
    }

    public function getColor(): array
    {
        // Same "crimson" brand scale used by the frontend (crimson-frontend/src/presets/crimson.ts),
        // pinned to one real shade per tier so each badge renders a single, brand-accurate color
        // instead of a synthetic ramp generated from an arbitrary hex.
        return match ($this) {
            self::SPINEL  => self::monochrome(CrimsonPalette::SHADES[200]),
            self::RUBY    => self::monochrome(CrimsonPalette::SHADES[300]),
            self::DIAMOND => self::monochrome(CrimsonPalette::SHADES[400]),
        };
    }

    /** @return array<int, string> */
    private static function monochrome(string $hex): array
    {
        return array_fill_keys([50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950], $hex);
    }
}
