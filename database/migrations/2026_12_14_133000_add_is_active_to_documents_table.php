<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('documents')) {
            return;
        }

        if (! Schema::hasColumn('documents', 'is_active')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('is_sample');
            });
        }

        // Nonaktifkan dulu seluruh dokumen PPID bawaan agar admin bisa mengaktifkan kapan pun diperlukan.
        DB::table('documents')
            ->whereIn('section', ['ppid_berkala', 'ppid_serta_merta', 'ppid_setiap_saat'])
            ->update(['is_active' => false]);
    }

    public function down(): void
    {
        if (Schema::hasTable('documents') && Schema::hasColumn('documents', 'is_active')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }
};
