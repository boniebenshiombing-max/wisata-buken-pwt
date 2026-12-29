<?php

use App\Http\Controllers\Admin\ReservasiController;
use App\Http\Controllers\Admin\ReservasiCrudController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin/reservasi')->name('admin.reservasi.')->group(function () {
    Route::get('/create', [ReservasiCrudController::class, 'create'])->name('create');
    Route::post('/', [ReservasiCrudController::class, 'store'])->name('store');
    Route::get('/', [ReservasiController::class, 'index'])->name('index');
    Route::get('/{reservasi}/edit', [ReservasiCrudController::class, 'edit'])->name('edit');
    Route::put('/{reservasi}', [ReservasiCrudController::class, 'update'])->name('update');
    Route::delete('/{reservasi}', [ReservasiCrudController::class, 'destroy'])->name('destroy');
    Route::patch('/{reservasi}/bayar', [ReservasiController::class, 'konfirmasiPembayaran'])->name('bayar');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin/reservasi-tiket')->name('admin.reservasi-tiket.')->group(function () {
    Route::get('/create', [ReservasiCrudController::class, 'create'])->name('create');
    Route::post('/', [ReservasiCrudController::class, 'store'])->name('store');
    Route::get('/', [ReservasiController::class, 'index'])->name('index');
    Route::get('/{reservasi}/edit', [ReservasiCrudController::class, 'edit'])->name('edit');
    Route::put('/{reservasi}', [ReservasiCrudController::class, 'update'])->name('update');
    Route::delete('/{reservasi}', [ReservasiCrudController::class, 'destroy'])->name('destroy');
    Route::patch('/{reservasi}/bayar', [ReservasiController::class, 'konfirmasiPembayaran'])->name('bayar');
});
