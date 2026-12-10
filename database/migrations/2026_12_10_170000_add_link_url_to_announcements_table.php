<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('announcements') && ! Schema::hasColumn('announcements', 'link_url')) {
            Schema::table('announcements', function (Blueprint $table) {
                $table->string('link_url', 500)->nullable()->after('attachment_url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('announcements') && Schema::hasColumn('announcements', 'link_url')) {
            Schema::table('announcements', function (Blueprint $table) {
                $table->dropColumn('link_url');
            });
        }
    }
};
