<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'source',
        'excerpt',
        'content',
        'image_url',
        'image_credit',
        'author',
        'is_featured',
        'is_published',
        'source_url',
        'views',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'date',
    ];

    /** Kolom ringkas untuk daftar/komponen Vue (tanpa isi lengkap). */
    public const LIST_COLUMNS = ['id', 'title', 'slug', 'category', 'source', 'source_url', 'excerpt', 'image_url', 'author', 'published_at'];

    /** Nama sumber yang ditampilkan: media peliput, atau kanal resmi sekolah. */
    public function sourceName(): string
    {
        return match ($this->source) {
            'media' => $this->author ?: 'Liputan media',
            'instagram' => 'Instagram sekolah',
            default => str_contains((string) $this->source_url, 'sman1mojokerto.sch.id') ? 'Situs resmi SMAN 1 Kota Mojokerto' : 'Humas Smansa',
        };
    }

    public function sourceLabel(): string
    {
        return match ($this->source) {
            'media' => 'Liputan '.$this->sourceName(),
            'instagram' => 'Dari Instagram',
            default => 'Berita Sekolah',
        };
    }

    /**
     * Berita utama beranda: berita bertanda is_featured yang terbit maks. 3 bulan terakhir,
     * selain itu otomatis berita terbaru. Berita lama tidak pernah jadi headline.
     */
    public static function headline(): ?self
    {
        return static::published()->where('is_featured', true)
            ->whereDate('published_at', '>=', now()->subMonths(3))
            ->orderByDesc('published_at')->first()
            ?? static::published()->orderByDesc('published_at')->orderByDesc('id')->first();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->whereDate('published_at', '<=', now());
    }
}
