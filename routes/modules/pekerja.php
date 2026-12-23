<?php

use App\Http\Controllers\Pekerja\Admin\EmployeeController;
use App\Http\Controllers\Pekerja\Admin\ScheduleController;
use App\Http\Controllers\Pekerja\Worker\DashboardController as WorkerDashboardController;
use App\Http\Controllers\Pekerja\Worker\ScheduleController as WorkerScheduleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin/pekerjaan')->name('admin.pekerjaan.')->group(function () {
    Route::resource('karyawan', EmployeeController::class)
        ->parameters(['karyawan' => 'employee']);
    Route::patch('karyawan/{employee}/status', [EmployeeController::class, 'toggle'])->name('karyawan.status');

    Route::resource('jadwal', ScheduleController::class)
        ->parameters(['jadwal' => 'schedule'])
        ->except(['show']);
});

Route::middleware(['auth', 'role:pekerja'])
    ->prefix('pekerja')
    ->name('pekerja.')
    ->group(function () {
        Route::get('/', WorkerDashboardController::class)
            ->name('dashboard');

        Route::get('jadwal', [WorkerScheduleController::class, 'index'])
            ->name('jadwal.index');

        Route::get('jadwal/semua', [WorkerScheduleController::class, 'all'])
            ->name('jadwal.semua');
    });