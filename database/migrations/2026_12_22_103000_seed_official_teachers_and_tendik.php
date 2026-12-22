<?php

use Database\Seeders\TeacherSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('teachers') || app()->runningUnitTests()) {
            return;
        }

        TeacherSeeder::syncOfficialDirectory();
    }

    public function down(): void
    {
        // Tidak menghapus data pendidik atau tendik agar suntingan admin aman.
    }
};
