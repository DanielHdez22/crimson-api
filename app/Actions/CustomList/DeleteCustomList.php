<?php

namespace App\Actions\CustomList;

use App\Models\CustomList;

class DeleteCustomList
{
    public function execute(CustomList $list): bool
    {
        return $list->delete();
    }
}
