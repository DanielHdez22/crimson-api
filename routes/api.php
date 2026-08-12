<?php

use App\Http\Controllers\Api\Backdrop\BackdropController;
use Illuminate\Support\Facades\Route;

// User authentication and profile management — requires Sanctum auth
Route::middleware(['auth:sanctum'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        require __DIR__ . '/api/user.php';
    });

// User settings management — requires Sanctum auth and active profile
Route::middleware(['auth:sanctum', 'active.profile'])
    ->prefix('settings')
    ->name('settings.')
    ->group(function () {
        require __DIR__ . '/api/settings.php';
    });

// Global system settings (admin-managed) — requires Sanctum auth, reachable before a profile is selected
Route::middleware(['auth:sanctum'])
    ->prefix('system-settings')
    ->name('system-settings.')
    ->group(function () {
        require __DIR__ . '/api/system-settings.php';
    });

// Watchlist management (add, remove, update status) — requires Sanctum auth and active profile
Route::middleware(['auth:sanctum', 'active.profile'])
    ->name('watchlist.')
    ->group(function () {
        require __DIR__ . '/api/watchlist.php';
    });

// Custom lists management (create, edit, add items) — requires Sanctum auth and active profile
Route::middleware(['auth:sanctum', 'active.profile'])
    ->name('custom-lists.')
    ->group(function () {
        require __DIR__ . '/api/custom-lists.php';
    });

// Movie browsing — TMDB proxy for movies (trending, popular, genres, detail) — no auth required
Route::prefix('movies')
    ->name('movies.')
    ->group(function () {
        require __DIR__ . '/api/movies.php';
    });

// Series browsing — TMDB proxy for TV series (trending, popular, genres, detail) — no auth required
Route::prefix('series')
    ->name('series.')
    ->group(function () {
        require __DIR__ . '/api/series.php';
    });

// Trending content — day/week trending for movies and series — no auth required
Route::prefix('trending')
    ->name('trending.')
    ->group(function () {
        require __DIR__ . '/api/trending.php';
    });

// Search — search across movies, series, people — no auth required
Route::prefix('search')
    ->name('search.')
    ->group(function () {
        require __DIR__ . '/api/search.php';
    });

// Person detail — actor/director/crew details from TMDB — no auth required
Route::prefix('person')
    ->name('person.')
    ->group(function () {
        require __DIR__ . '/api/person.php';
    });

// Hero backdrops — cached backdrop collection for SpotlightCarousel — no auth required
Route::get('/backdrops', BackdropController::class)->name('backdrops');

// Library (personal media) — manage library items, stream video/audio/subtitles, progress tracking — requires Sanctum auth
Route::middleware(['auth:sanctum'])
    ->prefix('library')
    ->name('library.')
    ->group(function () {
        require __DIR__ . '/api/library.php';
    });
