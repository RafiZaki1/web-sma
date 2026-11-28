<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pull new SMAN 1 Kota Mojokerto news every hour (requires `php artisan schedule:run` via cron/Task Scheduler).
Schedule::command('news:import')->hourly()->withoutOverlapping()->onOneServer();
