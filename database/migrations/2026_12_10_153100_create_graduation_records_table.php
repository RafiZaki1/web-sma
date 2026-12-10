<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('graduation_records', function (Blueprint $table) {
            $table->id();
            $table->string('batch_name')->nullable();
            $table->string('nis', 80)->index();
            $table->string('name')->index();
            $table->string('status', 120)->default('LULUS');
            $table->json('attributes_json');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('graduation_records');
    }
};
