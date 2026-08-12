<?php

use App\Http\Controllers\Api\Search\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', SearchController::class)->name('index');
