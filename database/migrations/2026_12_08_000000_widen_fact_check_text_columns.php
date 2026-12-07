<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // TEXT holds about 64 KB, too small for long reporter notes.
    public function up(): void
    {
        Schema::table('fact_checks', function (Blueprint $table) {
            $table->mediumText('claim')->change();
            $table->mediumText('reporter_note')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('fact_checks', function (Blueprint $table) {
            $table->text('claim')->change();
            $table->text('reporter_note')->nullable()->change();
        });
    }
};
