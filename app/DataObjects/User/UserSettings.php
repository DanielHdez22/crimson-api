<?php

namespace App\DataObjects\User;

use Spatie\LaravelData\Data;

class UserSettings extends Data
{
    public function __construct(
        public ContentSettings $content,
        public AppearanceSettings $appearance,
        public ExperienceSettings $experience,
    ) {}

    public static function fromArray(?array $settings): self
    {
        $settings ??= [];

        return new self(
            content: ContentSettings::from($settings['content'] ?? []),
            appearance: AppearanceSettings::from($settings['appearance'] ?? []),
            experience: ExperienceSettings::from($settings['experience'] ?? []),
        );
    }
}
