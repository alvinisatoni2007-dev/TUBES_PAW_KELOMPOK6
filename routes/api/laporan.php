<?php

use App\Http\Controllers\Api\LaporanController;
use Illuminate\Support\Facades\Route;

// Pemilik saja
Route::middleware('role:owner')->group(function () {
    Route::get('laporan/penjualan', [LaporanController::class, 'penjualan']);
    Route::get('laporan/hpp', [LaporanController::class, 'hpp']);
});