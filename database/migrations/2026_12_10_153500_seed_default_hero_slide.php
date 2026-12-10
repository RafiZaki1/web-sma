<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('hero_slides')) {
            return;
        }

        if (DB::table('hero_slides')->count() === 0) {
            $now = now();
            DB::table('hero_slides')->insert([
                'title' => 'Kepala sekolah dan wakil kepala sekolah SMAN 1 Kota Mojokerto di depan gedung sekolah',
                'image_url' => '/images/hero/smansa-hero-1920.webp',
                'caption' => 'Latar utama beranda',
                'sort_order' => 10,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('hero_slides')) {
            return;
        }

        DB::table('hero_slides')
            ->where('image_url', '/images/hero/smansa-hero-1920.webp')
            ->delete();
    }
};
