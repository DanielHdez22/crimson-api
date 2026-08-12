<?php

namespace App\Actions\CustomList;

use App\Models\CustomList;

class UpdateCustomList
{
    public function execute(CustomList $list, array $data): CustomList
    {
        $list->update($data);

        return $list->fresh();
    }
}
