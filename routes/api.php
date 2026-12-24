<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/pengunjung', function () {
        return response()->json([
            'success' => true,
            'message' => 'API Pengunjung berhasil diakses.',
        ]);
    });
});