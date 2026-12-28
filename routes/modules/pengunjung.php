<?php

use App\Http\Controllers\Pengunjung\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::get('/pengunjung', [ReservasiController::class, 'beranda'])->name('beranda');

Route::prefix('reservasi')->name('pengunjung.reservasi.')->group(function () {
    Route::get('/tiket', [ReservasiController::class, 'tiket'])->name('tiket');
    Route::post('/tiket', [ReservasiController::class, 'storeTiket'])->name('tiket.store');
    Route::get('/homestay', [ReservasiController::class, 'homestay'])->name('homestay');
    Route::post('/homestay', [ReservasiController::class, 'storeHomestay'])->name('homestay.store');
    Route::get('/cek', [ReservasiController::class, 'cekKode'])->name('cek');
    Route::get('/bukti/{kode}', [ReservasiController::class, 'bukti'])->name('bukti');
    Route::get('/bukti/{kode}/edit', [ReservasiController::class, 'edit'])->name('edit');
    Route::put('/bukti/{kode}', [ReservasiController::class, 'update'])->name('update');
    Route::patch('/bukti/{kode}/batalkan', [ReservasiController::class, 'batalkan'])->name('batalkan');
});
