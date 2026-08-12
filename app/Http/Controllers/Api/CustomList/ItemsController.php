<?php

namespace App\Http\Controllers\Api\CustomList;

use App\Actions\CustomList\GetCustomListItems;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomList\IndexCustomListItemsRequest;
use App\Http\Resources\CustomList\CustomListItemCollection;
use App\Models\CustomList;

class ItemsController extends Controller
{
    public function __invoke(
        IndexCustomListItemsRequest $request,
        CustomList $customList,
        GetCustomListItems $getCustomListItems,
    ): CustomListItemCollection {
        $this->authorize('view', $customList);

        $items = $getCustomListItems
            ->setCustomList($customList)
            ->execute($request->string('search')->trim()->value());

        return CustomListItemCollection::make($items)
            ->additional(['status' => 'success']);
    }
}
