<?php

use App\Http\Controllers\Api\User\ContinueWatchingController;
use App\Http\Controllers\Api\User\OnboardingController;
use App\Http\Controllers\Api\User\PasswordController;
use App\Http\Controllers\Api\User\ProfileActivateController;
use App\Http\Controllers\Api\User\ProfileAvatarController;
use App\Http\Controllers\Api\User\ProfileController;
use App\Http\Controllers\Api\User\ProfileDefaultController;
use App\Http\Controllers\Api\User\ProgressController;
use App\Http\Controllers\Api\User\UserController;
use Illuminate\Support\Facades\Route;

Route::apiSingleton('account', UserController::class)->only(['show', 'update'])->middleware('active.profile');
Route::patch('password', PasswordController::class)->name('password.update');
Route::post('onboarding/complete', OnboardingController::class)->name('onboarding.complete');

Route::apiResource('profiles', ProfileController::class);
Route::post('profiles/{profile}/activate', ProfileActivateController::class)->name('profiles.activate');
Route::post('profiles/{profile}/avatar', ProfileAvatarController::class)->name('profiles.avatar');
Route::patch('profiles/{profile}/default', ProfileDefaultController::class)->name('profiles.default');

Route::middleware(['active.profile'])->group(function () {
    Route::get('progress', ContinueWatchingController::class)->name('progress.continue-watching');
    Route::get('progress/{libraryItem}', [ProgressController::class, 'index'])->name('progress.index');
    Route::put('progress/{libraryItem}', [ProgressController::class, 'update'])->name('progress.update');
});
