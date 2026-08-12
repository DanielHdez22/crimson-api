<?php

use App\Http\Controllers\Api\CustomList\CustomListController;
use App\Http\Controllers\Api\CustomList\ItemAddController;
use App\Http\Controllers\Api\CustomList\ItemRemoveController;
use App\Http\Controllers\Api\CustomList\ItemsController;
use Illuminate\Support\Facades\Route;

Route::apiResource('custom-lists', CustomListController::class);
Route::get('custom-lists/{customList}/items', ItemsController::class)->name('custom-lists.items.index');
Route::post('custom-lists/{customList}/items/add', ItemAddController::class)->name('custom-lists.items.add');
Route::post('custom-lists/{customList}/items/remove', ItemRemoveController::class)->name('custom-lists.items.remove');
