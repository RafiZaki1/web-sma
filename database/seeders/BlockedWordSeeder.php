<?php

namespace Database\Seeders;

use App\Models\BlockedWord;
use Illuminate\Database\Seeder;

/** Daftar awal; admin menambah atau menonaktifkan lewat panel. Aman dijalankan berulang. */
class BlockedWordSeeder extends Seeder
{
    public const WORDS = [
        'PROFANITY' => [
            'anjing', 'anjg', 'anjir', 'bangsat', 'bajingan', 'brengsek', 'kontol', 'memek', 'ngentot',
            'jancok', 'jancuk', 'dancok', 'asu', 'goblok', 'tolol', 'bacot', 'tai', 'keparat',
            'anjeng', 'anjay', 'ajg', 'asw', 'kntl', 'mmk', 'ngtd', 'ngentod', 'cok', 'cuk',
            'kampret', 'bangke', 'pepek', 'jembut', 'fuck', 'shit', 'bitch',
        ],
        'HARASSMENT' => ['lonte', 'pelacur', 'sundal', 'perek', 'idiot', 'bodoh', 'cacat mental', 'anak haram'],
    ];

    public function run(): void
    {
        foreach (self::WORDS as $type => $words) {
            foreach ($words as $word) {
                // updateOrCreate hanya untuk jenis: kata yang dinonaktifkan admin tetap nonaktif.
                BlockedWord::query()->updateOrCreate(['word' => $word], ['type' => $type]);
            }
        }
    }
}
