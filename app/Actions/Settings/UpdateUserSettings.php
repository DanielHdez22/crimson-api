<?php

namespace App\Actions\Settings;

use App\Models\User;

class UpdateUserSettings
{
    public function execute(User $user, array $settings): User
    {
        $existing = $user->settings ?? [];

        if (isset($settings['appearance'])) {
            $existing['appearance'] = array_replace($existing['appearance'] ?? [], $settings['appearance']);
        }

        if (array_key_exists('include_adult', $settings['content'] ?? [])) {
            $existing['content']['include_adult'] = $settings['content']['include_adult'];
        }

        if (array_key_exists('autoplay_trailers', $settings['experience'] ?? [])) {
            $existing['experience']['autoplay_trailers'] = $settings['experience']['autoplay_trailers'];
        }

        $user->update(['settings' => $existing]);

        return $user->fresh();
    }
}
