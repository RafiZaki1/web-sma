<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('extracurriculars', function (Blueprint $table) {
            $table->string('image_url')->nullable()->after('achievement_highlight');
            $table->unsignedSmallInteger('sort_order')->default(500)->after('image_url');
            // Jadwal & pembina belum dipublikasikan sekolah untuk semua ekskul.
            $table->string('schedule')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('extracurriculars', function (Blueprint $table) {
            $table->dropColumn(['image_url', 'sort_order']);
        });
    }
};
