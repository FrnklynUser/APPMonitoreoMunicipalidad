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
        // Set the application timezone to Peru (America/Lima)
        date_default_timezone_set('America/Lima');
        
        // Set Carbon locale for diffForHumans
        \Carbon\Carbon::setLocale(config('app.locale', 'es'));
    }
}
