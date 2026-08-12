<?php

namespace App\Actions\Profile;

use App\Models\Profile;
use App\Models\User;

class DeleteProfile
{
    public function execute(User $user, Profile $profile): void
    {
        abort_unless($profile->user_id === $user->id, 403);
        abort_if($user->profiles()->count() === 1, 422, 'Cannot delete the only profile.');

        if ($user->default_profile_id === $profile->id) {
            $newDefault = $user->profiles()->where('id', '!=', $profile->id)->first();
            $user->update(['default_profile_id' => $newDefault->id]);
        }

        $profile->delete();
    }
}
