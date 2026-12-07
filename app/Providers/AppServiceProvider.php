<?php

namespace App\Providers;

use App\Services\Moderation\ModerationAiClient;
use App\Services\Moderation\NullClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ModerationAiClient::class, fn ($app) => $app->make(
            config('moderation.ai.clients.'.config('moderation.ai.driver'), NullClient::class)
        ));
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
