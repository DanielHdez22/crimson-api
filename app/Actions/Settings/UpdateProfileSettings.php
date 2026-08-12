<?php

namespace App\Actions\Settings;

use App\Models\Profile;

class UpdateProfileSettings
{
    public function execute(Profile $profile, array $settings): void
    {
        $existing = $profile->settings ?? [];

        if (isset($settings['content']['region'])) {
            $existing['content']['region'] = $settings['content']['region'];
        }

        if (isset($settings['content']['language'])) {
            $existing['content']['language'] = $settings['content']['language'];
        }

        if (isset($settings['experience']['default_landing'])) {
            $existing['experience']['default_landing'] = $settings['experience']['default_landing'];
        }

        if (isset($settings['player'])) {
            $existing['player'] = array_replace($existing['player'] ?? [], $settings['player']);
        }

        $profile->update(['settings' => $existing]);
    }
}
