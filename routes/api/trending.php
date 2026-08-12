<?php

use App\Http\Controllers\Api\Trending\DayController;
use App\Http\Controllers\Api\Trending\WeekController;
use Illuminate\Support\Facades\Route;

Route::get('/day', DayController::class)->name('day');
Route::get('/week', WeekController::class)->name('week');
