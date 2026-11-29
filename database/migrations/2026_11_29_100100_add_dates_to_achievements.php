<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            // Tanggal mulai lomba (untuk urutan); kosong bila hanya tahun yang diketahui.
            $table->date('achieved_on')->nullable()->after('year');
            // Teks tanggal untuk tampilan, mis. "1–4 September 2026" atau "Oktober 2025".
            $table->string('date_label', 60)->nullable()->after('achieved_on');
            $table->string('source_url', 1000)->nullable()->after('image_url');
        });
    }

    public function down(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->dropColumn(['achieved_on', 'date_label', 'source_url']);
        });
    }
};
