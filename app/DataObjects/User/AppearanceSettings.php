<?php

namespace App\DataObjects\User;

use App\Enums\User\NavLayout;
use App\Enums\User\UiFont;
use App\Enums\User\UiScale;
use Spatie\LaravelData\Data;

class AppearanceSettings extends Data
{
    public function __construct(
        public UiFont $ui_font = UiFont::QUICKSAND,
        public UiScale $ui_scale = UiScale::MEDIUM,
        public bool $reduced_motion = false,
        public NavLayout $nav_layout = NavLayout::NAVBAR,
    ) {}
}
