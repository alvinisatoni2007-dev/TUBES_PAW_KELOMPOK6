<?php

use Illuminate\Support\Facades\Route;

Route::middleware('api.auth')->group(function () {
    foreach (glob(__DIR__.'/api/*.php') as $file) {
        require $file;
    }
});
