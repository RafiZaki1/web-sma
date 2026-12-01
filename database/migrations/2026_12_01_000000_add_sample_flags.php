<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Penanda "Data contoh" untuk konten yang belum berasal dari data resmi sekolah,
 * dan jenis staf (pendidik / tenaga kependidikan) untuk halaman Data Pendidik.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['agendas', 'documents', 'teachers'] as $table) {
            if (! Schema::hasColumn($table, 'is_sample')) {
                Schema::table($table, fn (Blueprint $t) => $t->boolean('is_sample')->default(false));
            }
        }

        if (! Schema::hasColumn('teachers', 'staff_type')) {
            Schema::table('teachers', fn (Blueprint $t) => $t->string('staff_type', 20)->default('pendidik'));
        }
    }

    public function down(): void
    {
        foreach (['agendas', 'documents', 'teachers'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn('is_sample'));
        }
        Schema::table('teachers', fn (Blueprint $t) => $t->dropColumn('staff_type'));
    }
};
