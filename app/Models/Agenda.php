<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $fillable = [
        'title',
        'event_date',
        'time_range',
        'location',
        'category',
        'description',
        'source_url',
        'is_published',
        'is_sample',
        'image_url',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_published' => 'boolean',
        'is_sample' => 'boolean',
    ];

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
