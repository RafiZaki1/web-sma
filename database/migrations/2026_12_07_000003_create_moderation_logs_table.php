<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sengaja tanpa kolom isi: teks pengguna tidak pernah disimpan di log.
        Schema::create('moderation_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('context', 30);
            $table->string('field', 10); // catatan | link
            $table->string('verdict', 10); // BLOCKED | FLAGGED
            $table->string('reason_code', 40)->index();
            $table->string('matched_term', 191)->nullable();
            $table->string('ip_hash', 64)->nullable()->index();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('moderation_logs');
    }
};
