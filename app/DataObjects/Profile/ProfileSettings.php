<?php

namespace App\DataObjects\Profile;

use App\Enums\User\LandingPage;
use App\Enums\User\SkipInterval;
use App\Enums\User\SubtitleSize;
use Spatie\LaravelData\Data;

class ProfileSettings extends Data
{
    public function __construct(
        public array $content,
        public array $experience,
        public array $player,
    ) {}

    public static function fromArray(?array $settings): self
    {
        $settings ??= [];

        return new self(
            content: [
                'region'   => $settings['content']['region'] ?? 'US',
                'language' => $settings['content']['language'] ?? 'en-US',
            ],
            experience: [
                'default_landing' => $settings['experience']['default_landing'] ?? LandingPage::HOME->value,
            ],
            player: [
                'default_subtitle_language' => $settings['player']['default_subtitle_language'] ?? '',
                'default_audio_language'    => $settings['player']['default_audio_language'] ?? '',
                'autoplay_next_episode'     => $settings['player']['autoplay_next_episode'] ?? true,
                'subtitle_size'             => $settings['player']['subtitle_size'] ?? SubtitleSize::MEDIUM->value,
                'skip_interval_seconds'     => $settings['player']['skip_interval_seconds'] ?? SkipInterval::MEDIUM->value,
            ],
        );
    }
}
