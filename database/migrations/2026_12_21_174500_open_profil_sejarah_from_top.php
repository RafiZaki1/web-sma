<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menu_items')) {
            return;
        }

        DB::table('menu_items')
            ->where('page', 'profil#sejarah')
            ->update(['page' => 'profil']);
    }

    public function down(): void
    {
        // Tidak perlu mengembalikan hash auto-scroll.
    }
};
