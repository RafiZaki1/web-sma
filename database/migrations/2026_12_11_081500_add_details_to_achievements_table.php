<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('achievements')) {
            return;
        }

        Schema::table('achievements', function (Blueprint $table) {
            if (! Schema::hasColumn('achievements', 'summary')) {
                $table->text('summary')->nullable()->after('organizer');
            }
            if (! Schema::hasColumn('achievements', 'details')) {
                $table->text('details')->nullable()->after('summary');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('achievements')) {
            return;
        }

        Schema::table('achievements', function (Blueprint $table) {
            $drop = array_values(array_filter(['summary', 'details'], fn ($col) => Schema::hasColumn('achievements', $col)));
            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });
    }
};
