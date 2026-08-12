<?php

namespace App\Http\Controllers\Api\Library;

use App\Actions\Library\ListLibraryItems;
use App\Http\Controllers\Controller;
use App\Http\Requests\Library\IndexLibraryItemsRequest;
use App\Http\Resources\Library\LibraryItemCollection;

class LibraryController extends Controller
{
    public function __construct(private readonly ListLibraryItems $listLibraryItems) {}

    public function __invoke(IndexLibraryItemsRequest $request): LibraryItemCollection
    {
        $items = $this->listLibraryItems->execute(
            $request->string('search')->trim()->value() ?: null,
        );

        return LibraryItemCollection::make($items)
            ->additional(['status' => 'success']);
    }
}
