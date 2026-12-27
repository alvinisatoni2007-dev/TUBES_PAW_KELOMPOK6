<?php

use App\Http\Controllers\Api\BiayaTetapController;
use Illuminate\Support\Facades\Route;

// Pemilik saja
Route::middleware('role:owner')->group(function () {
    Route::get('biaya-tetap', [BiayaTetapController::class, 'index']);
    Route::get('biaya-tetap/{biayaTetap}', [BiayaTetapController::class, 'show']);
});