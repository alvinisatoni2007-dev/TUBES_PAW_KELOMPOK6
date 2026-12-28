<?php

use App\Http\Controllers\Api\PembelianController;
use Illuminate\Support\Facades\Route;

// Pemilik saja
Route::middleware('role:owner')->group(function () {
    Route::get('pembelian', [PembelianController::class, 'index']);
    Route::get('pembelian/{pembelian}', [PembelianController::class, 'show']);
});
