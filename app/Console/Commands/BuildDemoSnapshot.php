<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Publishes the current site content for static hosting (Vercel).
 *
 * Copies every content table from the working database (MySQL in Laragon) into
 * database/vercel-demo.sqlite, and copies admin-uploaded images to public/uploads so they
 * ship with the deployment. User accounts, sessions and SPMB inquiries are never exported.
 *
 *   php artisan portal:snapshot  ->  git add -A && git commit && git push  ->  Vercel redeploys
 */
class BuildDemoSnapshot extends Command
{
    protected $signature = 'portal:snapshot';
    protected $description = 'Ekspor isi web (tanpa akun & data pribadi) ke file database untuk Vercel';

    /** Content tables published to the static site. */
    private const TABLES = ['news', 'achievements', 'agendas', 'galleries', 'extracurriculars', 'spmb_tracks', 'teachers', 'settings', 'documents', 'fact_checks', 'menu_items'];

    public function handle(): int
    {
        $source = DB::connection();
        $path = database_path('vercel-demo.sqlite');
        $tmp = $path.'.building';
        @unlink($tmp);
        touch($tmp);

        config(['database.connections.snapshot' => [
            'driver' => 'sqlite', 'database' => $tmp, 'prefix' => '', 'foreign_key_constraints' => false,
        ]]);

        Artisan::call('migrate', ['--database' => 'snapshot', '--force' => true]);
        $target = DB::connection('snapshot');

        $uploadsCopied = 0;
        foreach (self::TABLES as $table) {
            if (! Schema::connection($source->getName())->hasTable($table)) {
                continue;
            }
            $query = $source->table($table);
            if ($table === 'fact_checks') {
                // Antrean laporan dan catatan pelapor tidak boleh ikut terbit.
                $query->whereNotNull('published_at')->whereNull('deleted_at');
            }
            $rows = $query->get()->map(fn ($row) => (array) $row)->all();
            if ($table === 'fact_checks') {
                $rows = array_map(fn ($row) => ['reporter_note' => null, 'link_risk_note' => null] + $row, $rows);
            }
            foreach ($rows as &$row) {
                foreach ($row as $col => $value) {
                    if (is_string($value) && str_contains($value, '/storage/')) {
                        $row[$col] = $this->publishUploads($value, $uploadsCopied);
                    }
                }
            }
            unset($row);
            // Migrasi sudah mengisi sebagian tabel (menu header); ganti dengan isi sumber.
            $target->table($table)->delete();
            foreach (array_chunk($rows, 100) as $chunk) {
                $target->table($table)->insert($chunk);
            }
            $this->line(sprintf('  %-18s %d baris', $table, count($rows)));
        }

        $target->statement('VACUUM');
        DB::purge('snapshot');
        File::move($tmp, $path, true) || rename($tmp, $path);

        $this->info(sprintf('Snapshot siap: database/vercel-demo.sqlite (%d KB), %d foto upload disalin ke public/uploads.', round(filesize($path) / 1024), $uploadsCopied));
        $this->line('Langkah berikutnya: git add -A, git commit -m "Update konten", git push');

        return self::SUCCESS;
    }

    /** Rewrite "/storage/x/y.jpg" to "/uploads/x/y.jpg" and copy the file into public/uploads. */
    private function publishUploads(string $value, int &$copied): string
    {
        return preg_replace_callback('#/storage/([\w\-./]+\.(?:jpe?g|png|webp|gif|svg))#i', function ($m) use (&$copied) {
            $from = storage_path('app/public/'.$m[1]);
            $to = public_path('uploads/'.$m[1]);
            if (is_file($from)) {
                File::ensureDirectoryExists(dirname($to));
                if (! is_file($to) || filesize($to) !== filesize($from)) {
                    File::copy($from, $to);
                    $copied++;
                }
            }

            return '/uploads/'.$m[1];
        }, $value);
    }
}
