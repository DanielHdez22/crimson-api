<?php

namespace App\Actions\Profile;

use App\DataObjects\Profile\ProfileData;
use App\Models\Profile;
use App\Models\SystemSetting;
use App\Models\User;

class UpdateProfile
{
    public function execute(User $user, Profile $profile, ProfileData $data): Profile
    {
        abort_unless($profile->user_id === $user->id, 403);
        $maxKidsProfiles = SystemSetting::current()->max_kids_profiles_per_account;
        abort_if(
            $data->is_kids && $user->profiles()->where('is_kids', true)->where('id', '!=', $profile->id)->count() >= $maxKidsProfiles,
            422,
            "Only {$maxKidsProfiles} kids profile(s) allowed."
        );

        $profile->update(array_filter([
            'name'        => $data->name,
            'is_kids'     => $data->is_kids,
            'avatar_path' => $data->avatar_path,
            'settings'    => $data->settings,
        ], fn ($value) => $value !== null));

        return $profile->fresh();
    }
}
