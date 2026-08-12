<?php

use App\Http\Controllers\Api\Library\AudioController;
use App\Http\Controllers\Api\Library\AvailabilityController;
use App\Http\Controllers\Api\Library\EpisodeController;
use App\Http\Controllers\Api\Library\LibraryController;
use App\Http\Controllers\Api\Library\ScanController;
use App\Http\Controllers\Api\Library\StreamController;
use App\Http\Controllers\Api\Library\SubtitleController;
use App\Http\Controllers\Api\Library\TracksController;
use Illuminate\Support\Facades\Route;

Route::get('items', LibraryController::class)->name('items.index');
Route::post('scan', ScanController::class)->name('scan');
Route::get('available/{tmdbId}', AvailabilityController::class)->name('available');
Route::get('items/{libraryItem}/episodes', EpisodeController::class)->name('items.episodes');

// {track} before {path} so the int param is parsed before the greedy path wildcard
Route::get('items/{libraryItem}/subtitle/{track}/{path}', SubtitleController::class)
    ->where(['track' => '\d+', 'path' => '.*'])
    ->name('items.subtitle');

Route::get('items/{libraryItem}/audio/{track}/{path}', AudioController::class)
    ->where(['track' => '\d+', 'path' => '.*'])
    ->name('items.audio');

// {path} allows slashes so it must be last and use a where constraint
Route::get('items/{libraryItem}/tracks/{path}', TracksController::class)
    ->where('path', '.*')
    ->name('items.tracks');

Route::get('items/{libraryItem}/stream/{path}', StreamController::class)
    ->where('path', '.*')
    ->name('items.stream');
