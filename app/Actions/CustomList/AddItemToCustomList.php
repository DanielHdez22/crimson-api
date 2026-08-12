<?php

namespace App\Actions\CustomList;

use App\Models\CustomList;
use App\Models\LibraryItem;
use Illuminate\Database\Eloquent\Relations\Relation;

class AddItemToCustomList
{
    public function execute(CustomList $customList, LibraryItem $libraryItem): void
    {
        if ($customList->items()->where('library_items_id', $libraryItem->id)->exists()) {
            throw new \Exception('Item already exists in this list');
        }

        $customList->items()->attach($libraryItem->id);
    }
}
