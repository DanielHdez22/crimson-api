<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\DeclineSubscriptionTokenController;
use App\Http\Controllers\Auth\RegisterWithTokenController;
use App\Http\Controllers\Auth\ValidateSubscriptionTokenController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest', 'maintenance'])->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::post('/subscription-tokens/validate', ValidateSubscriptionTokenController::class)
        ->middleware('throttle:10,1')
        ->name('subscription-tokens.validate');
    Route::post('/register/with-token', RegisterWithTokenController::class)
        ->middleware('throttle:10,1')
        ->name('register.with-token');
    Route::post('/subscription-tokens/decline', DeclineSubscriptionTokenController::class)
        ->middleware('throttle:10,1')
        ->name('subscription-tokens.decline');
});

Route::middleware(['auth', 'maintenance'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
