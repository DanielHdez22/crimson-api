<?php

namespace App\Http\Controllers\Api\CustomList;

use App\Actions\CustomList\RemoveItemFromCustomList;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomList\RemoveItemFromCustomListRequest;
use App\Models\CustomList;
use App\Models\LibraryItem;

class ItemRemoveController extends Controller
{
    public function __invoke(RemoveItemFromCustomListRequest $request, CustomList $customList, RemoveItemFromCustomList $removeItem)
    {
        $this->authorize('update', $customList);

        $libraryItem = LibraryItem::where('tmdb_id', $request->input('tmdb_id'))
            ->where('media_type', $request->input('media_type'))
            ->firstOrFail();

        $removeItem->execute($customList, $libraryItem);

        return response()->json(['status' => 'success', 'message' => 'Item removed from list']);
    }
}
