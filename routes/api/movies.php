<?php

use App\Http\Controllers\Api\Movies\DiscoverController;
use App\Http\Controllers\Api\Movies\GenreController;
use App\Http\Controllers\Api\Movies\MovieController;
use App\Http\Controllers\Api\Movies\NowPlayingController;
use App\Http\Controllers\Api\Movies\TopRatedController;
use App\Http\Controllers\Api\Movies\TrendingController;
use App\Http\Controllers\Api\Movies\UpcomingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MovieController::class, 'index'])->name('index');
Route::get('/trending', TrendingController::class)->name('trending');
Route::get('/now-playing', NowPlayingController::class)->name('now-playing');
Route::get('/top-rated', TopRatedController::class)->name('top-rated');
Route::get('/upcoming', UpcomingController::class)->name('upcoming');
Route::get('/genres', GenreController::class)->name('genres');
Route::get('/discover', DiscoverController::class)->name('discover');
Route::get('/{id}', [MovieController::class, 'show'])->whereNumber('id')->name('show');
