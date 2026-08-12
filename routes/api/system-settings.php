<?php

use App\Http\Controllers\Api\SystemSetting\SystemSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', SystemSettingController::class)->name('index');
