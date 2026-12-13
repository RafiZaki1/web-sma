<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class Faq extends Model
{
    public const CATEGORIES = [
        'Pendaftaran SPMB',
        'Kurikulum & Akademik',
        'Kesiswaan & Ekskul',
        'Profil & Adiwiyata',
        'Fasilitas & Lokasi',
        'Layanan Alumni & TU',
        'Layanan Publik',
        'Umum',
    ];

    protected $fillable = [
        'category',
        'question',
        'answer',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public static function publishedList(): Collection
    {
        try {
            if (! Schema::hasTable('faqs')) {
                return collect();
            }

            return static::query()
                ->where('is_published', true)
                ->orderBy('id')
                ->get();
        } catch (\Throwable) {
            return collect();
        }
    }
}
