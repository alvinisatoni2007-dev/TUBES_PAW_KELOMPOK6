<?php

use App\Http\Controllers\Api\PenjualanController;
use Illuminate\Support\Facades\Route;

// Pemilik & Staf
Route::middleware('role:owner,staff')->group(function () {
    Route::get('penjualan', [PenjualanController::class, 'index']);
    Route::get('penjualan/{penjualan}', [PenjualanController::class, 'show']);
});
