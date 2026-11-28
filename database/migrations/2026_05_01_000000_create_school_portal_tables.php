<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Sekolah'); // Akademik, Kesiswaan, Adiwiyata, Prestasi
            $table->string('source')->default('instagram'); // instagram, manual
            $table->text('excerpt');
            $table->longText('content');
            $table->string('image_url');
            $table->string('author')->default('Humas Smansa');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('views')->default(0);
            $table->date('published_at');
            $table->timestamps();
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('student_name');
            $table->string('student_class')->nullable();
            $table->unsignedTinyInteger('rank')->default(1); // 1, 2, 3
            $table->string('medal_label')->default('Juara 1');
            $table->string('level')->default('Kota'); // Kota, Provinsi, Nasional, Internasional
            $table->string('category')->default('Non-Akademik'); // Akademik, Non-Akademik, Olahraga, Seni
            $table->string('organizer')->nullable();
            $table->unsignedSmallInteger('year')->default(2026);
            $table->string('image_url')->nullable();
            $table->timestamps();
        });

        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('event_date');
            $table->string('time_range');
            $table->string('location');
            $table->string('category')->default('Akademik'); // Akademik, Kesiswaan, SPMB, Upacara
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('Kegiatan'); // Kegiatan, Prestasi, Adiwiyata, GTK, Ekstrakurikuler
            $table->text('caption')->nullable();
            $table->string('image_url');
            $table->string('grid_class')->nullable(); // g1, g2, g3, g5
            $table->date('taken_at')->nullable();
            $table->timestamps();
        });

        Schema::create('extracurriculars', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // Olahraga, Seni & Media, Sains & Akademik, Kepemimpinan
            $table->string('schedule');
            $table->string('coach')->nullable();
            $table->text('description');
            $table->string('achievement_highlight')->nullable();
            $table->timestamps();
        });

        Schema::create('spmb_tracks', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // domisili, afirmasi, prestasi_akademik, prestasi_lomba, mutasi
            $table->string('name');
            $table->unsignedTinyInteger('quota_percent');
            $table->unsignedSmallInteger('quota_seats');
            $table->string('schedule');
            $table->string('min_score_info');
            $table->text('description');
            $table->json('requirements');
            $table->timestamps();
        });

        Schema::create('spmb_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('school_origin');
            $table->string('whatsapp');
            $table->string('track_interest');
            $table->text('question');
            $table->string('status')->default('Baru');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spmb_inquiries');
        Schema::dropIfExists('spmb_tracks');
        Schema::dropIfExists('extracurriculars');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('agendas');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('news');
    }
};
