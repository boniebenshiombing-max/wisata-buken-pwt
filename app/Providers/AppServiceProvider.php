<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Folder view proyek ini disimpan langsung di resources/ (auth, layouts,
        // admin, pekerja), jadi daftarkan juga sebagai lokasi view.
        View::addLocation(resource_path());
    }
}
