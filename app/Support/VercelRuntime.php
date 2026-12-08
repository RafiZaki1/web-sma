<?php

namespace App\Support;

use Illuminate\Foundation\Application;

/**
 * Vercel runs PHP as a read-only serverless function: only /tmp is writable.
 *
 * Two modes:
 * - Live: DB_HOST and APP_KEY are set in the Vercel project's environment variables, pointing
 *   at an online MySQL database (e.g. TiDB Cloud). Admin login works; uploads are kept in that
 *   database, or in S3-compatible storage when AWS_BUCKET is set (UPLOAD_DISK=s3).
 * - Read-only (default): no online database. The site is served from database/vercel-demo.sqlite,
 *   a snapshot made locally with `php artisan portal:snapshot`. Admin login and forms are disabled.
 */
class VercelRuntime
{
    /** CA bundle on Vercel's Amazon Linux image, needed for TLS connections to cloud MySQL. */
    private const CA_BUNDLE = '/etc/pki/tls/certs/ca-bundle.crt';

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

        if (self::isLive()) {
            $setEnv('READ_ONLY_MODE', 'false');
            if (! getenv('DB_CONNECTION')) {
                $setEnv('DB_CONNECTION', 'mysql');
            }
            if (! getenv('MYSQL_ATTR_SSL_CA') && is_file(self::CA_BUNDLE)) {
                $setEnv('MYSQL_ATTR_SSL_CA', self::CA_BUNDLE);
            }
            if (! getenv('UPLOAD_DISK')) {
                $setEnv('UPLOAD_DISK', getenv('AWS_BUCKET') ? 's3' : 'database');
            }

            return;
        }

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

    /**
     * Live only with an online database AND a real secret key: admin sessions must never be
     * signed with the derived fallback key used by the read-only snapshot.
     */
    public static function isLive(): bool
    {
        $host = (string) getenv('DB_HOST');

        return $host !== '' && ! in_array($host, ['127.0.0.1', 'localhost'], true) && (string) getenv('APP_KEY') !== '';
    }
}
