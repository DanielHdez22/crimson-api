<?php

namespace App\Actions\CustomList;

use App\Models\CustomList;
use App\Models\LibraryItem;

class RemoveItemFromCustomList
{
    public function execute(CustomList $customList, LibraryItem $libraryItem): void
    {
        $customList->items()->detach($libraryItem->id);
    }
}
