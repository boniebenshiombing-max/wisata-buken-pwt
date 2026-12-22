<?php

use App\Http\Controllers\Pengunjung\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::view('/pengunjung', 'pengunjung.beranda')->name('beranda');

Route::prefix('reservasi')->name('pengunjung.reservasi.')->group(function () {
    Route::get('/tiket', [ReservasiController::class, 'tiket'])->name('tiket');
    Route::post('/tiket', [ReservasiController::class, 'storeTiket'])->name('tiket.store');
    Route::get('/homestay', [ReservasiController::class, 'homestay'])->name('homestay');
    Route::post('/homestay', [ReservasiController::class, 'storeHomestay'])->name('homestay.store');
    Route::get('/cek', [ReservasiController::class, 'cekKode'])->name('cek');
    Route::get('/bukti/{kode}', [ReservasiController::class, 'bukti'])->name('bukti');
});
