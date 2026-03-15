<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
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
        Vite::macro('logo', function (string $asset) {
            return Vite::asset('resources/images/logos/' . $asset);
        });
        Vite::macro('rcImg', function (string $asset) {
            return Vite::asset('resources/images/redcell/' . $asset);
        });
        Vite::macro('techImg', function (string $asset) {
            return Vite::asset('resources/images/surveillance/technical/' . $asset);
        });
        Vite::macro('physImg', function (string $asset) {
            return Vite::asset('resources/images/surveillance/physical/' . $asset);
        });
        Vite::macro('bannerImg', function (string $asset) {
            return Vite::asset('resources/images/banners/' . $asset);
        });
    }
}
