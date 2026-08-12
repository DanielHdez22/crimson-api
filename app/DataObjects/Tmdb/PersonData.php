<?php

namespace App\DataObjects\Tmdb;

use Spatie\LaravelData\Data;

class PersonData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $profile_path,
        public readonly ?string $biography,
        public readonly ?string $birthday,
        public readonly ?string $place_of_birth,
        public readonly ?string $known_for_department,
        public readonly ?array $combined_credits = null,
    ) {}
}
