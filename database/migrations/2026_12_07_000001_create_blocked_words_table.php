<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blocked_words', function (Blueprint $table) {
            $table->id();
            $table->string('word', 100)->index();
            $table->string('type', 20); // PROFANITY | HARASSMENT | OTHER
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_words');
    }
};
