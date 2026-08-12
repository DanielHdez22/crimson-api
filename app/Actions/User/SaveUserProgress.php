<?php

namespace App\Actions\User;

use App\Models\LibraryItem;
use App\Models\Profile;
use App\Models\UserProgress;

class SaveUserProgress
{
    public function execute(Profile $profile, LibraryItem $item, array $data): UserProgress
    {
        return UserProgress::updateOrCreate(
            [
                'profile_id'        => $profile->id,
                'library_item_uuid' => $item->uuid,
                'file_path'         => $data['file_path'],
            ],
            [
                'season'       => $data['season'] ?? null,
                'episode'      => $data['episode'] ?? null,
                'current_time' => $data['current_time'],
                'duration'     => $data['duration'],
            ],
        );
    }
}
