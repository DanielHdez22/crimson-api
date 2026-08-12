<?php

namespace App\Actions\Profile;

use App\DataObjects\Profile\ProfileData;
use App\Models\Profile;
use App\Models\SystemSetting;
use App\Models\User;

class CreateProfile
{
    public function execute(User $user, ProfileData $data): Profile
    {
        $settings = SystemSetting::current();

        abort_if($user->profiles()->count() >= $settings->max_profiles_per_account, 422, 'Maximum number of profiles reached.');
        abort_if(
            $data->is_kids && $user->profiles()->where('is_kids', true)->count() >= $settings->max_kids_profiles_per_account,
            422,
            "Only {$settings->max_kids_profiles_per_account} kids profile(s) allowed."
        );

        return $user->profiles()->create([
            'name'        => $data->name,
            'is_kids'     => $data->is_kids,
            'avatar_path' => $data->avatar_path,
            'settings'    => $data->settings,
        ]);
    }
}
