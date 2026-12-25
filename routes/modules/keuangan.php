<?php

use App\Http\Controllers\Keuangan\Admin\ExpenseController;
use App\Http\Controllers\Keuangan\Admin\ReportController;
use App\Http\Controllers\Keuangan\Admin\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin/keuangan')->name('admin.keuangan.')->group(function () {
    Route::redirect('/', '/admin/keuangan/transaksi');

    Route::resource('transaksi', TransactionController::class)
        ->parameters(['transaksi' => 'transaction'])
        ->except(['show']);
    Route::get('transaksi/{transaction}/struk', [TransactionController::class, 'show'])->name('transaksi.struk');

    Route::resource('pengeluaran', ExpenseController::class)
        ->parameters(['pengeluaran' => 'expense'])
        ->except(['show']);

    Route::get('laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('laporan/unduh', [ReportController::class, 'export'])->name('laporan.export');
});
