<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('question_box_messages')) {
            Schema::create('question_box_messages', function (Blueprint $table) {
                $table->id();
                $table->string('ticket', 32)->unique();
                $table->string('type', 20)->default('pertanyaan');
                $table->string('name', 120);
                $table->string('whatsapp', 30);
                $table->string('email', 160);
                $table->string('category', 80);
                $table->text('message');
                $table->string('status', 20)->default('Baru');
                $table->text('admin_note')->nullable();
                $table->timestamps();
            });
        }

        // Perbarui menu header "Kontak" menjadi dropdown "Informasi" berisi FAQ, Kotak Pertanyaan, Kontak & Denah 2D, PPID, Pengaduan, Layanan Alumni.
        if (Schema::hasTable('menu_items')) {
            $now = now();
            $parent = DB::table('menu_items')
                ->whereNull('parent_id')
                ->whereIn('label', ['Kontak', 'Informasi'])
                ->first();

            if ($parent) {
                DB::table('menu_items')->where('id', $parent->id)->update([
                    'label' => 'Informasi',
                    'page' => 'kontak',
                    'visibility' => 'semua',
                    'updated_at' => $now,
                ]);
                $parentId = $parent->id;
            } else {
                $maxOrder = (int) DB::table('menu_items')->whereNull('parent_id')->max('sort_order');
                $parentId = DB::table('menu_items')->insertGetId([
                    'parent_id' => null,
                    'label' => 'Informasi',
                    'page' => 'kontak',
                    'url' => null,
                    'news_category' => null,
                    'visibility' => 'semua',
                    'sort_order' => max(80, $maxOrder + 10),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $desiredSubs = [
                ['label' => 'FAQ (Tanya Jawab)', 'page' => 'faq', 'sort_order' => 10],
                ['label' => 'Kotak Pertanyaan', 'page' => 'kotak-pertanyaan', 'sort_order' => 20],
                ['label' => 'Kontak & Denah 2D', 'page' => 'kontak', 'sort_order' => 30],
                ['label' => 'PPID & Informasi Publik', 'page' => 'ppid', 'sort_order' => 40],
                ['label' => 'Pengaduan & Aspirasi', 'page' => 'pengaduan', 'sort_order' => 50],
                ['label' => 'Layanan Alumni', 'page' => 'alumni', 'sort_order' => 60],
            ];

            foreach ($desiredSubs as $sub) {
                $existing = DB::table('menu_items')
                    ->where('parent_id', $parentId)
                    ->where('page', $sub['page'])
                    ->first();

                if ($existing) {
                    DB::table('menu_items')->where('id', $existing->id)->update([
                        'label' => $sub['label'],
                        'visibility' => 'semua',
                        'sort_order' => $sub['sort_order'],
                        'updated_at' => $now,
                    ]);
                } else {
                    DB::table('menu_items')->insert([
                        'parent_id' => $parentId,
                        'label' => $sub['label'],
                        'page' => $sub['page'],
                        'url' => null,
                        'news_category' => null,
                        'visibility' => 'semua',
                        'sort_order' => $sub['sort_order'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('question_box_messages');
    }
};
