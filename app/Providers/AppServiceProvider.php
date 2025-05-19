<?php

namespace App\Providers;

use App\Models\Pengaduan;
use App\Observers\PengaduanObserver;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register Pengaduan Observer
        Pengaduan::observe(PengaduanObserver::class);
    }
}
