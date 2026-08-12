<?php

namespace App\Policies;

use App\Models\CustomList;
use App\Models\User;

class CustomListPolicy
{
    public function view(User $user, CustomList $customList): bool
    {
        return $user->activeProfile()?->id === $customList->profile_id;
    }

    public function update(User $user, CustomList $customList): bool
    {
        return $user->activeProfile()?->id === $customList->profile_id;
    }

    public function delete(User $user, CustomList $customList): bool
    {
        return $user->activeProfile()?->id === $customList->profile_id;
    }
}
