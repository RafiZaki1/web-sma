<?php

namespace App\Http\Middleware;

use App\Support\Sekolah;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Opsional: mengunci akses demo prototipe dengan HTTP Basic Auth ketika
 * DEMO_ACCESS_PASSWORD diisi di environment dan SITE_MODE=prototype.
 */
class DemoAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Sekolah::isPrototype()) {
            return $next($request);
        }

        $password = (string) config('app.demo_access.password', '');
        if ($password === '' || $request->is('up', 'robots.txt')) {
            return $next($request);
        }

        $expectedUser = (string) config('app.demo_access.user', 'demo');
        $user = (string) ($request->getUser() ?? '');
        $pass = (string) ($request->getPassword() ?? '');

        if (hash_equals($expectedUser, $user) && hash_equals($password, $pass)) {
            return $next($request);
        }

        return response('Akses demo prototipe memerlukan kata sandi.', 401, [
            'WWW-Authenticate' => 'Basic realm="Prototipe Web SMAN 1 Kota Mojokerto"',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
