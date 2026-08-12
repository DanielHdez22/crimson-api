<?php

use App\Http\Controllers\Api\Series\AiringTodayController;
use App\Http\Controllers\Api\Series\DiscoverController;
use App\Http\Controllers\Api\Series\GenreController;
use App\Http\Controllers\Api\Series\OnTheAirController;
use App\Http\Controllers\Api\Series\SeasonController;
use App\Http\Controllers\Api\Series\SeriesController;
use App\Http\Controllers\Api\Series\TopRatedController;
use App\Http\Controllers\Api\Series\TrendingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SeriesController::class, 'index'])->name('index');
Route::get('/trending', TrendingController::class)->name('trending');
Route::get('/on-the-air', OnTheAirController::class)->name('on-the-air');
Route::get('/top-rated', TopRatedController::class)->name('top-rated');
Route::get('/airing-today', AiringTodayController::class)->name('airing-today');
Route::get('/genres', GenreController::class)->name('genres');
Route::get('/discover', DiscoverController::class)->name('discover');
Route::get('/{id}', [SeriesController::class, 'show'])->whereNumber('id')->name('show');
Route::get('/{id}/season/{season}', SeasonController::class)->whereNumber(['id', 'season'])->name('season');
