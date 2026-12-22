<?php

use App\Http\Controllers\Admin\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin/reservasi')->name('admin.reservasi.')->group(function () {
    Route::get('/', [ReservasiController::class, 'index'])->name('index');
    Route::post('/', [ReservasiController::class, 'storeManual'])->name('manual.store');
    Route::patch('/{reservasi}/bayar', [ReservasiController::class, 'konfirmasiPembayaran'])->name('bayar');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin/reservasi-tiket')->name('admin.reservasi-tiket.')->group(function () {
    Route::get('/', [ReservasiController::class, 'index'])->name('index');
    Route::patch('/{reservasi}/bayar', [ReservasiController::class, 'konfirmasiPembayaran'])->name('bayar');
});
