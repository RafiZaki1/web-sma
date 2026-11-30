<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo('/admin/login');
        $middleware->redirectUsersTo('/admin');
        // Hosting panels and PaaS often terminate HTTPS at a proxy.
        $middleware->trustProxies(at: '*');
        $middleware->prepend(\App\Http\Middleware\DemoAccess::class);
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        // Machine-to-machine endpoint protected by CRON_SECRET instead of a session.
        $middleware->validateCsrfTokens(except: ['cron/setup']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

if (getenv('VERCEL')) {
    \App\Support\VercelRuntime::configure($app);
}

return $app;
