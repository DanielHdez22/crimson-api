<?php

namespace App\Actions\Profile;

use App\Models\Profile;
use App\Models\User;

class SetDefaultProfile
{
    public function execute(User $user, Profile $profile): Profile
    {
        abort_unless($profile->user_id === $user->id, 403);

        $user->update(['default_profile_id' => $profile->id]);

        return $profile;
    }
}
