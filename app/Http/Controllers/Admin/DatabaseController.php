<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;

/** Server tanpa terminal (Vercel): admin menjalankan migrasi dari panel. Hanya struktur, tanpa seeder. */
class DatabaseController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        abort_if(config('app.read_only'), 403);

        try {
            Artisan::call('migrate', ['--force' => true]);
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Database belum bisa diperbarui: '.$e->getMessage());
        }

        return back()->with('status', 'Database sudah diperbarui.');
    }

    public static function hasPending(): bool
    {
        return rescue(function () {
            $migrator = app('migrator');
            $files = $migrator->getMigrationFiles(array_merge($migrator->paths(), [database_path('migrations')]));

            return array_diff(array_keys($files), $migrator->getRepository()->getRan()) !== [];
        }, false, false);
    }
}
