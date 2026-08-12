<?php

namespace App\Http\Controllers\Api\CustomList;

use App\Actions\CustomList\CreateCustomList;
use App\Actions\CustomList\DeleteCustomList;
use App\Actions\CustomList\GetCustomLists;
use App\Actions\CustomList\UpdateCustomList;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomList\StoreCustomListRequest;
use App\Http\Requests\CustomList\UpdateCustomListRequest;
use App\Http\Resources\CustomList\CustomListCollection;
use App\Http\Resources\CustomList\CustomListResource;
use App\Models\CustomList;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomListController extends Controller
{
    public function __construct(
        private readonly GetCustomLists $getCustomLists,
        private readonly CreateCustomList $createCustomList,
        private readonly UpdateCustomList $updateCustomList,
        private readonly DeleteCustomList $deleteCustomList,
    ) {}

    public function index(Request $request): CustomListCollection
    {
        $profile = $request->attributes->get('active_profile');

        $lists = $this->getCustomLists->execute(
            $profile,
            $request->string('search')->trim()->value() ?: null,
            $request->string('sort')->value() ?: null,
        );

        return CustomListCollection::make($lists)->additional(['status' => 'success']);
    }

    public function store(StoreCustomListRequest $request): JsonResponse
    {
        $profile = $request->attributes->get('active_profile');

        Log::info('Creating custom list', [
            'profile_id' => $profile->id,
            'name'       => $request->input('name'),
        ]);

        $list = $this->createCustomList->execute($profile, $request->validated());

        return CustomListResource::make($list)
            ->additional(['status' => 'success'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, CustomList $customList): CustomListResource
    {
        $this->authorize('view', $customList);

        return CustomListResource::make($customList)
            ->additional(['status' => 'success']);
    }

    public function update(UpdateCustomListRequest $request, CustomList $customList): CustomListResource
    {
        $this->authorize('update', $customList);

        Log::info('Updating custom list', [
            'list_id'    => $customList->id,
            'profile_id' => $customList->profile_id,
        ]);

        $updated = $this->updateCustomList->execute($customList, $request->validated());

        return CustomListResource::make($updated)
            ->additional(['status' => 'success']);
    }

    public function destroy(Request $request, CustomList $customList): JsonResponse
    {
        $this->authorize('delete', $customList);

        Log::info('Deleting custom list', [
            'list_id'    => $customList->id,
            'profile_id' => $customList->profile_id,
        ]);

        $this->deleteCustomList->execute($customList);

        return response()->json(['status' => 'success', 'message' => 'List deleted']);
    }
}
