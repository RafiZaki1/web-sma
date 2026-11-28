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

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->whereDate('published_at', '<=', now());
    }
}
