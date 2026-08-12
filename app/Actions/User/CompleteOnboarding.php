<?php

namespace App\Actions\User;

use App\Models\User;

class CompleteOnboarding
{
    public function execute(User $user): User
    {
        $user->onboarded_at = now();
        $user->save();

        return $user;
    }
}
