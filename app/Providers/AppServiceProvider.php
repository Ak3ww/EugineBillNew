<?php

namespace App\Providers;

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
        // Fix CSS Mixed Content over Tunnelmole (memaksa HTTPS jika dibuka dari Internet)
        if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https' 
            || str_contains(request()->getHost(), 'tunnelmole.net')
            || str_contains(request()->getHost(), 'loca.lt')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}
