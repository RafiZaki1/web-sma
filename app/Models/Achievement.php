<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title',
        'student_name',
        'student_class',
        'rank',
        'medal_label',
        'level',
        'category',
        'organizer',
        'summary',
        'details',
        'year',
        'achieved_on',
        'date_label',
        'image_url',
        'source_url',
    ];

    protected $casts = [
        'achieved_on' => 'date:Y-m-d',
    ];

    protected $appends = ['when'];

    /** Terbaru dulu: tahun, lalu tanggal (entri yang hanya bertahun di akhir tahunnya). */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('year')->orderByDesc('achieved_on')->orderBy('rank');
    }

    /** Label waktu yang selalu memuat tahun. */
    public function getWhenAttribute(): string
    {
        return $this->date_label ?: (string) $this->year;
    }
}
