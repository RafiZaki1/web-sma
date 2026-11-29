<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            // unduhan, ppid_berkala, ppid_serta_merta, ppid_setiap_saat
            $table->string('section')->default('unduhan');
            $table->string('category')->nullable(); // unit penerbit: Kurikulum, Kesiswaan, Panitia SPMB, ...
            $table->string('year', 20)->nullable();
            // Path di public/ (mis. /dokumen/kalender.pdf), hasil upload (/storage/...), atau URL penuh.
            $table->string('file_path', 1000)->nullable();
            $table->date('published_at')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(500);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
