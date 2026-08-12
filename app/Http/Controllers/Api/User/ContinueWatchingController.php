<?php

namespace App\Http\Controllers\Api\User;

use App\Actions\User\GetContinueWatchingItems;
use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserProgressCollection;
use Illuminate\Http\Request;

class ContinueWatchingController extends Controller
{
    public function __construct(private readonly GetContinueWatchingItems $getContinueWatchingItems) {}

    public function __invoke(Request $request): UserProgressCollection
    {
        $items = $this->getContinueWatchingItems
            ->setProfile($request->attributes->get('active_profile'))
            ->execute($request->string('search')->trim()->value() ?: null);

        return UserProgressCollection::make($items)
            ->additional(['status' => 'success']);
    }
}
