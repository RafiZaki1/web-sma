<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $official = [
            'facebook_url' => [
                'placeholders' => ['', 'https://www.facebook.com', 'https://www.facebook.com/'],
                'value' => 'https://www.facebook.com/share/195nA6KYFt/',
            ],
            'instagram_url' => [
                'placeholders' => ['', 'https://www.instagram.com', 'https://www.instagram.com/'],
                'value' => 'https://www.instagram.com/smanegeri1mojokerto?evlk=MWgwbWMzNGpvcW9udQ==',
            ],
            'youtube_url' => [
                'placeholders' => ['', 'https://www.youtube.com', 'https://www.youtube.com/', 'https://youtube.com/@smanegeri1mojokerto01?si=ARpFjSKizHeNyvxy'],
                'value' => 'https://youtube.com/@smanegeri1mojokerto01?si=Zbc5r95nMRR7irr9',
            ],
        ];

        $now = now();
        foreach ($official as $key => $cfg) {
            $existing = DB::table('settings')->where('key', $key)->value('value');
            if ($existing === null || in_array(trim((string) $existing), $cfg['placeholders'], true)) {
                DB::table('settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $cfg['value'], 'updated_at' => $now, 'created_at' => $now]
                );
            }
        }

        Cache::forget('site_settings');
    }

    public function down(): void
    {
        // Tidak perlu dikembalikan ke tautan contoh.
    }
};
