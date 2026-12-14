<?php

use Database\Seeders\DocumentSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('documents')) {
            return;
        }

        // Hanya isi dokumen bawaan PPID/unduhan bila bagian PPID di database masih kosong.
        $hasPpid = DB::table('documents')
            ->whereIn('section', ['ppid_berkala', 'ppid_serta_merta', 'ppid_setiap_saat'])
            ->exists();

        if (! $hasPpid) {
            (new DocumentSeeder)->run();
        }
    }

    public function down(): void
    {
        // Tidak menghapus dokumen yang sudah ada.
    }
};
