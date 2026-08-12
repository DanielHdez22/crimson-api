<?php

namespace App\Http\Controllers\Api\Watchlist;

use App\Actions\Watchlist\AddToWatchlist;
use App\Actions\Watchlist\GetWatchlistItems;
use App\Actions\Watchlist\RemoveFromWatchlist;
use App\Actions\Watchlist\UpdateWatchlistStatus;
use App\DataObjects\Watchlist\WatchlistData;
use App\Enums\Watchlist\WatchlistStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Watchlist\IndexWatchlistRequest;
use App\Http\Requests\Watchlist\StoreWatchlistRequest;
use App\Http\Requests\Watchlist\UpdateWatchlistRequest;
use App\Http\Resources\Watchlist\WatchlistCollection;
use App\Http\Resources\Watchlist\WatchlistResource;
use App\Models\Watchlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WatchlistController extends Controller
{
    public function __construct(
        private readonly GetWatchlistItems $getWatchlistItems,
        private readonly AddToWatchlist $addToWatchlist,
        private readonly UpdateWatchlistStatus $updateWatchlistStatus,
        private readonly RemoveFromWatchlist $removeFromWatchlist,
    ) {}

    public function index(IndexWatchlistRequest $request): WatchlistCollection
    {
        $items = $this->getWatchlistItems
            ->setProfile($request->attributes->get('active_profile'))
            ->execute($request->string('search')->trim()->value());

        return WatchlistCollection::make($items)
            ->additional(['status' => 'success']);
    }

    public function store(StoreWatchlistRequest $request): WatchlistResource|JsonResponse
    {
        $profile = $request->attributes->get('active_profile');

        Log::info('Adding item to watchlist', [
            'profile_id' => $profile->id,
            'tmdb_id'    => $request->input('tmdb_id'),
            'media_type' => $request->input('media_type'),
        ]);

        $item = $this->addToWatchlist->execute(
            profile: $profile,
            data: WatchlistData::from($request->validated()),
        );

        return WatchlistResource::make($item)
            ->additional(['status' => 'success'])
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateWatchlistRequest $request, Watchlist $watchlist): WatchlistResource
    {
        $profile = $request->attributes->get('active_profile');

        Log::info('Updating watchlist item status', [
            'profile_id'   => $profile->id,
            'watchlist_id' => $watchlist->id,
            'status'       => $request->input('status'),
        ]);

        $item = $this->updateWatchlistStatus->execute(
            profile: $profile,
            watchlist: $watchlist,
            status: $request->enum('status', WatchlistStatus::class),
        );

        return WatchlistResource::make($item)
            ->additional(['status' => 'success']);
    }

    public function destroy(Request $request, Watchlist $watchlist): JsonResponse
    {
        $profile = $request->attributes->get('active_profile');

        Log::info('Removing item from watchlist', [
            'profile_id'   => $profile->id,
            'watchlist_id' => $watchlist->id,
        ]);

        $this->removeFromWatchlist->execute(
            profile: $profile,
            watchlist: $watchlist,
        );

        return response()->json(['status' => 'success']);
    }
}
