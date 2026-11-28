<?php

namespace App\Support;

use Illuminate\Foundation\Application;

/**
 * Vercel runs PHP as a read-only serverless function: only /tmp is writable and there is
 * no database server. The site is served from database/vercel-demo.sqlite, a snapshot of
 * the content managed in the local admin (`php artisan portal:snapshot`, then git push).
 * Admin login and form submissions are disabled there (READ_ONLY_MODE).
 */
class VercelRuntime
{
    public static function configure(Application $app): void
    {
        $setEnv = static function (string $key, string $value): void {
            putenv("{$key}={$value}");
            $_ENV[$key] = $_SERVER[$key] = $value;
        };

        $storage = '/tmp/storage';
        foreach (['framework/cache/data', 'framework/sessions', 'framework/views', 'logs', 'app/public'] as $dir) {
            if (! is_dir("{$storage}/{$dir}")) {
                @mkdir("{$storage}/{$dir}", 0755, true);
            }
        }
        $app->useStoragePath($storage);

        $snapshot = $app->basePath('database/vercel-demo.sqlite');
        $runtime = '/tmp/portal.sqlite';
        if (! is_file($runtime) && is_file($snapshot)) {
            @copy($snapshot, $runtime);
        }

        $setEnv('READ_ONLY_MODE', 'true');
        $setEnv('DB_CONNECTION', 'sqlite');
        $setEnv('DB_DATABASE', $runtime);
        $setEnv('DB_URL', '');

        // The snapshot holds no user accounts, so a derived key protects nothing sensitive.
        if (! getenv('APP_KEY')) {
            $seed = getenv('VERCEL_PROJECT_ID') ?: (getenv('VERCEL_URL') ?: 'smansa-portal');
            $setEnv('APP_KEY', 'base64:'.base64_encode(hash('sha256', 'smansa-portal|'.$seed, true)));
        }
    }
}
