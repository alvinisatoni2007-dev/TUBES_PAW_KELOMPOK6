<?php

use App\Http\Controllers\Api\MenuController;
use Illuminate\Support\Facades\Route;

// Pemilik saja
Route::middleware('role:owner')->group(function () {
    Route::get('menu', [MenuController::class, 'index']);
    Route::get('menu/{menu}', [MenuController::class, 'show']);
});
