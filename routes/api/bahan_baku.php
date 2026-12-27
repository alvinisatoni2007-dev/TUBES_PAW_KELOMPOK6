<?php

use App\Http\Controllers\Api\BahanBakuController;
use Illuminate\Support\Facades\Route;

// Pemilik & Staf
Route::middleware('role:owner,staff')->group(function () {
    Route::get('bahan-baku', [BahanBakuController::class, 'index']);
    Route::get('bahan-baku/{bahanBaku}', [BahanBakuController::class, 'show']);
});
