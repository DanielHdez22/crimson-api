<?php

namespace App\Http\Controllers\Api\CustomList;

use App\Actions\CustomList\AddItemToCustomList;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomList\AddItemToCustomListRequest;
use App\Models\CustomList;
use App\Models\LibraryItem;

class ItemAddController extends Controller
{
    public function __invoke(AddItemToCustomListRequest $request, CustomList $customList, AddItemToCustomList $addItem)
    {
        $this->authorize('update', $customList);

        $libraryItem = LibraryItem::where('tmdb_id', $request->input('tmdb_id'))
            ->where('media_type', $request->input('media_type'))
            ->firstOrFail();

        try {
            $addItem->execute($customList, $libraryItem);
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'already exists')) {
                return response()->json(
                    ['status' => 'error', 'message' => $e->getMessage()],
                    409
                );
            }
            throw $e;
        }

        return response()->json(['status' => 'success', 'message' => 'Item added to list'], 201);
    }
}
