<?php

use App\Http\Controllers\Api\Watchlist\WatchlistController;
use Illuminate\Support\Facades\Route;

Route::apiResource('watchlist', WatchlistController::class)->except('show');
