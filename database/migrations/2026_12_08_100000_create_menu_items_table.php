<?php

use App\Models\MenuItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->string('label', 40);
            $table->string('page', 60)->nullable();
            $table->string('url', 500)->nullable();
            $table->string('news_category', 40)->nullable();
            $table->string('visibility', 10)->default('semua');
            $table->unsignedInteger('sort_order')->default(500);
            $table->timestamps();
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('menu_items')->insert(array_map(fn ($row) => $row + $stamp, MenuItem::defaultRows()));
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
