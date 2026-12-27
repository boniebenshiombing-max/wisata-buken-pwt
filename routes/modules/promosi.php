<?php

use App\Http\Controllers\Promosi\Admin\FacilityController;
use App\Http\Controllers\Promosi\Admin\PromoController;
use App\Http\Controllers\Public\FacilityController as PublicFacilityController;
use Illuminate\Support\Facades\Route;

Route::get('/fasilitas', [PublicFacilityController::class, 'index'])->name('facilities.index');
Route::get('/fasilitas/{facility}', [PublicFacilityController::class, 'show'])->name('facilities.show');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/promosi')
    ->name('admin.promosi.')
    ->group(function () {
        Route::resource('fasilitas', FacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->except(['show']);

        Route::resource('promo', PromoController::class)
            ->parameters(['promo' => 'promo'])
            ->except(['show']);
    });