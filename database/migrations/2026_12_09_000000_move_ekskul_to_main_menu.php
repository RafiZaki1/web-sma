<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Ekstrakurikuler naik dari submenu menjadi menu utama, tepat setelah induk lamanya. */
return new class extends Migration
{
    public function up(): void
    {
        $item = DB::table('menu_items')->where('page', 'ekskul')->whereNotNull('parent_id')->first();
        if (! $item) {
            return;
        }

        $parentOrder = DB::table('menu_items')->where('id', $item->parent_id)->value('sort_order');

        DB::table('menu_items')->where('id', $item->id)->update([
            'parent_id' => null,
            'sort_order' => $parentOrder + 5,
            'updated_at' => now(),
        ]);
    }
};
