<?php

use App\Http\Controllers\Api\PenggunaController;
use Illuminate\Support\Facades\Route;

// Pemilik saja
Route::middleware('role:owner')->group(function () {
    Route::get('pengguna', [PenggunaController::class, 'index']);
    Route::get('pengguna/{user}', [PenggunaController::class, 'show']);
});
