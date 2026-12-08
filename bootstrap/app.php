<?php

use App\Support\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        // Grup "web" (bukan "api") agar admin memakai login sesi dan CSRF yang sudah ada.
        then: function () {
            Route::middleware('web')->prefix('api')->group(__DIR__.'/../routes/api.php');
            // Tanpa grup "web" agar tidak mengirim cookie dan bisa di-cache.
            Route::get('media/{path}', \App\Http\Controllers\MediaController::class)
                ->where('path', '[A-Za-z0-9_\-]+/[A-Za-z0-9]+\.[A-Za-z0-9]+')->name('media');
        },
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
        // Galat API Cek Fakta dalam bentuk ApiResponse berbahasa Indonesia; galat 500 tetap bawaan.
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/fact-checks', 'api/fact-checks/*', 'api/admin/*')) {
                return null;
            }
            if ($e instanceof ValidationException) {
                return ApiResponse::error((string) collect($e->errors())->flatten()->first(), $e->errors(), 422);
            }
            if ($e instanceof AuthenticationException) {
                return ApiResponse::error('Silakan masuk sebagai admin terlebih dahulu.', [], 401);
            }
            if (! $e instanceof HttpExceptionInterface) {
                return null;
            }
            $message = match ($e->getStatusCode()) {
                404 => 'Data tidak ditemukan.',
                405 => 'Metode tidak didukung.',
                419 => 'Sesi halaman sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.',
                429 => 'Terlalu banyak permintaan. Tunggu sebentar lalu coba lagi; Anda tidak diblokir permanen.',
                default => 'Permintaan tidak dapat diproses.',
            };

            return ApiResponse::error($message, [], $e->getStatusCode())->withHeaders($e->getHeaders());
        });
    })->create();

if (getenv('VERCEL')) {
    \App\Support\VercelRuntime::configure($app);
}

return $app;
