<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class HeroSlide extends Model
{
    protected $fillable = [
        'title',
        'image_url',
        'caption',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Daftar slide aktif untuk hero beranda, aman bila tabel belum dimigrasi.
     */
    public static function activeForHome(): Collection
    {
        try {
            if (! Schema::hasTable('hero_slides')) {
                return collect();
            }

            return static::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->get();
        } catch (\Throwable) {
            return collect();
        }
    }
}
