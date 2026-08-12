<?php

namespace App\DataObjects\User;

use Spatie\LaravelData\Data;

class ContentSettings extends Data
{
    public function __construct(
        public bool $include_adult = false,
    ) {}
}
