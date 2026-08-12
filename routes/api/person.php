<?php

use App\Http\Controllers\Api\Person\PersonController;
use Illuminate\Support\Facades\Route;

Route::get('/{id}', PersonController::class)->whereNumber('id')->name('show');
