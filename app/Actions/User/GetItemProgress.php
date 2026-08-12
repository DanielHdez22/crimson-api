<?php

namespace App\Actions\User;

use App\Models\LibraryItem;
use App\Models\Profile;
use App\Models\UserProgress;
use Illuminate\Database\Eloquent\Collection;

class GetItemProgress
{
    public function execute(Profile $profile, LibraryItem $libraryItem): Collection
    {
        return UserProgress::where('profile_id', $profile->id)
            ->where('library_item_uuid', $libraryItem->uuid)
            ->orderByDesc('updated_at')
            ->get();
    }
}
