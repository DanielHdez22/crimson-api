<?php

namespace App\Http\Controllers\Api\User;

use App\Actions\User\GetItemProgress;
use App\Actions\User\SaveUserProgress;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpsertProgressRequest;
use App\Http\Resources\User\UserProgressCollection;
use App\Http\Resources\User\UserProgressResource;
use App\Models\LibraryItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function __construct(
        private readonly GetItemProgress $getItemProgress,
        private readonly SaveUserProgress $saveUserProgress,
    ) {}

    public function index(Request $request, LibraryItem $libraryItem): UserProgressCollection
    {
        $records = $this->getItemProgress->execute(
            $request->attributes->get('active_profile'),
            $libraryItem,
        );

        return UserProgressCollection::make($records)
            ->additional(['status' => 'success']);
    }

    public function update(UpsertProgressRequest $request, LibraryItem $libraryItem): JsonResponse
    {
        $record = $this->saveUserProgress->execute(
            $request->attributes->get('active_profile'),
            $libraryItem,
            $request->validated(),
        );

        $status = $record->wasRecentlyCreated ? 201 : 200;

        return UserProgressResource::make($record)
            ->additional(['status' => 'success'])
            ->response()
            ->setStatusCode($status);
    }
}
