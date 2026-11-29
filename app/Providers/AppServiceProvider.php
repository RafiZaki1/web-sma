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
        // Semua tanggal (translatedFormat) dalam Bahasa Indonesia, apa pun env server-nya.
        \Carbon\Carbon::setLocale(config('app.locale', 'id'));
    }
}
