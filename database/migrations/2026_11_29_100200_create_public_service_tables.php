<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Permohonan informasi publik (PPID).
        Schema::create('information_requests', function (Blueprint $table) {
            $table->id();
            $table->string('ticket', 30)->unique();
            $table->string('name', 120);
            $table->string('nik', 16)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->text('details');
            $table->text('purpose');
            $table->string('status', 30)->default('Baru');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        // Pengaduan & aspirasi (boleh anonim).
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket', 30)->unique();
            $table->string('category', 40);
            $table->text('body');
            $table->string('attachment_path', 500)->nullable(); // disimpan privat
            $table->boolean('is_anonymous')->default(false);
            $table->string('name', 120)->nullable();
            $table->string('contact', 150)->nullable();
            $table->string('status', 30)->default('Diterima');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        // Tracer study alumni.
        Schema::create('tracer_responses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->unsignedSmallInteger('graduation_year');
            $table->string('status', 30); // Kuliah, Bekerja, Wirausaha, Lainnya
            $table->string('institution', 150)->nullable();
            $table->string('city', 100)->nullable();
            $table->boolean('contactable')->default(false);
            $table->string('contact', 150)->nullable();
            $table->text('testimonial')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracer_responses');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('information_requests');
    }
};
