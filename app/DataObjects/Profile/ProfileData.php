<?php

namespace App\DataObjects\Profile;

use Spatie\LaravelData\Data;

/**
 * ProfileData — DTO for profile creation and updates.
 *
 * Transfers profile attributes including name, kids mode flag, avatar, and user preferences.
 */
class ProfileData extends Data
{
    public function __construct(
        public readonly string $name,
        public readonly bool $is_kids,
        public readonly ?string $avatar_path,
        public readonly ?array $settings,
    ) {}
}
