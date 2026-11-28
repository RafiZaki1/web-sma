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
        $middleware->redirectUsersTo('/admin/berita');
        // Vercel and most PaaS hosts terminate HTTPS at a proxy.
        $middleware->trustProxies(at: '*');
        // Machine-to-machine endpoint protected by CRON_SECRET instead of a session.
        $middleware->validateCsrfTokens(except: ['cron/setup']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

// Serverless hosts (Vercel) only allow writes under /tmp.
if (getenv('VERCEL')) {
    $storage = '/tmp/storage';
    foreach (['framework/cache/data', 'framework/sessions', 'framework/views', 'logs', 'app/public'] as $dir) {
        if (! is_dir("{$storage}/{$dir}")) {
            @mkdir("{$storage}/{$dir}", 0755, true);
        }
    }
    $app->useStoragePath($storage);
}

return $app;
