<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Alamat upload lama menyimpan host (http://localhost:8000/storage/...), sehingga foto diblokir
 * bila situs dibuka lewat alamat lain. Sisakan "/storage/..." saja.
 */
return new class extends Migration
{
    private const COLUMNS = [
        'news' => ['id', 'image_url'],
        'achievements' => ['id', 'image_url'],
        'teachers' => ['id', 'photo_url'],
        'galleries' => ['id', 'image_url'],
        'extracurriculars' => ['id', 'image_url'],
        'documents' => ['id', 'file_path'],
        'settings' => ['key', 'value'],
    ];

    public function up(): void
    {
        $hosts = 'https?://(?:localhost|127\.0\.0\.1)(?::\d+)?';
        if ($appUrl = rtrim((string) config('app.url'), '/')) {
            $hosts .= '|'.preg_quote($appUrl, '#');
        }
        $pattern = "#^(?:{$hosts})/storage/#i";

        foreach (self::COLUMNS as $table => [$key, $column]) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            foreach (DB::table($table)->where($column, 'like', 'http%/storage/%')->get([$key, $column]) as $row) {
                DB::table($table)->where($key, $row->{$key})
                    ->update([$column => preg_replace($pattern, '/storage/', $row->{$column})]);
            }
        }

        // Tabel cache bisa belum ada pada database yang baru dibuat.
        rescue(fn () => Cache::forget('site_settings'), report: false);
    }

    public function down(): void
    {
        // Alamat relatif tetap berlaku; tidak ada yang perlu dikembalikan.
    }
};
