<?php

namespace App\DataObjects\User;

use Spatie\LaravelData\Data;

class ExperienceSettings extends Data
{
    public function __construct(
        public bool $autoplay_trailers = true,
    ) {}
}
