<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fact_checks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 200);
            $table->text('claim');
            $table->string('status', 20)->default('UNCONFIRMED');
            $table->text('verdict_explanation')->nullable();
            $table->string('source_url', 2048)->nullable();
            // URL 2048 karakter melebihi batas panjang index MySQL, jadi yang diindeks hash-nya.
            $table->char('source_url_hash', 64)->nullable()->index();
            $table->string('source', 10)->default('ADMIN');
            $table->string('kategori', 30)->nullable();
            $table->text('reporter_note')->nullable();
            $table->unsignedInteger('report_count')->default(1);
            $table->string('link_risk', 20)->default('UNVERIFIED');
            $table->string('link_risk_note', 500)->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['source', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fact_checks');
    }
};
