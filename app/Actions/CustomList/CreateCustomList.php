<?php

namespace App\Actions\CustomList;

use App\Models\CustomList;
use App\Models\Profile;

class CreateCustomList
{
    public function execute(Profile $profile, array $data): CustomList
    {
        return $profile->customLists()->create([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'color'       => $data['color'] ?? '#ff0000',
            'tags'        => $data['tags'] ?? [],
        ]);
    }
}
