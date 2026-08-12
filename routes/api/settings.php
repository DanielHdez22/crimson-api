<?php

use App\Http\Controllers\Api\Settings\SettingsController;
use Illuminate\Support\Facades\Route;

Route::patch('/', SettingsController::class)->name('update');
