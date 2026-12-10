<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    public const CATEGORIES = [
        'Umum',
        'Parenting',
        'Akademik',
        'Kesiswaan',
        'Orang Tua / Wali',
        'Jadwal & Libur',
        'Ujian',
    ];

    protected $fillable = [
        'title',
        'category',
        'audience',
        'published_at',
        'body',
        'attachment_url',
        'link_url',
        'is_pinned',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_pinned' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }
}
