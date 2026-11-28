<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

/** Runs the news import for hosts without a long-running scheduler (Vercel Cron). */
class CronController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $this->authorizeSecret($request);

        Artisan::call('news:import');

        return response()->json(['ok' => true, 'output' => trim(Artisan::output())]);
    }

    /**
     * One-time setup for hosts without shell access: runs migrations and, on an empty
     * database, the seeders (which print the generated admin password once).
     */
    public function setup(Request $request): JsonResponse
    {
        $this->authorizeSecret($request);

        Artisan::call('migrate', ['--force' => true]);
        $output = trim(Artisan::output());

        if (! User::exists()) {
            Artisan::call('db:seed', ['--force' => true]);
            $output .= "\n".trim(Artisan::output());
        }

        return response()->json(['ok' => true, 'output' => $output]);
    }

    private function authorizeSecret(Request $request): void
    {
        $secret = (string) config('services.cron.secret');

        abort_if($secret === '' || ! hash_equals("Bearer {$secret}", (string) $request->header('Authorization')), 401);
    }
}
