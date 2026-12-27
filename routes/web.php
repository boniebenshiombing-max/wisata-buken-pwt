<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pengunjung\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = auth()->user();

    if (! $user) {
        return app(ReservasiController::class)->beranda();
    }

    if ($user->isPekerja()) {
        return redirect()->route('pekerja.dashboard');
    }

    if ($user->isAdmin()) {
        return redirect()->route('admin.reservasi.index');
    }

    return app(ReservasiController::class)->beranda();
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
});

Route::get('/daftar', fn () => redirect()->route('login'))->name('register');

Route::post('/keluar', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

require __DIR__.'/modules/pekerja.php';
require __DIR__.'/modules/pengunjung.php';
require __DIR__.'/modules/reservasi.php';
require __DIR__.'/modules/keuangan.php';
require __DIR__.'/modules/promosi.php';