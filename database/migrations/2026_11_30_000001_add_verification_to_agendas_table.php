<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            if (! Schema::hasColumn('agendas', 'source_url')) {
                $table->string('source_url')->nullable()->after('description');
            }
            if (! Schema::hasColumn('agendas', 'is_published')) {
                $table->boolean('is_published')->default(true)->after('source_url');
            }
        });

        // Non-destruktif: ubah istilah P5 menjadi kokurikuler dan sembunyikan agenda bawaan yang belum bersumber.
        if (Schema::hasTable('agendas')) {
            DB::table('agendas')
                ->where('title', 'like', '%P5%')
                ->update(['title' => 'Classmeeting & Gelar Karya Kokurikuler Smansa']);

            DB::table('agendas')
                ->whereNull('source_url')
                ->whereIn('title', [
                    'Penilaian Akhir Semester (PAS) Ganjil',
                    'Classmeeting & Gelar Karya Kokurikuler Smansa',
                    'Pembagian Rapor Semester Ganjil',
                    'Hari Pertama Masuk Semester Genap',
                    'Sosialisasi & Simulasi Pengambilan PIN SPMB 2027',
                ])
                ->update(['is_published' => false]);
        }
    }

    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->dropColumn(['source_url', 'is_published']);
        });
    }
};
