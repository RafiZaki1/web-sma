<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpmbTrack extends Model
{
    protected $fillable = [
        'code',
        'name',
        'quota_percent',
        'quota_seats',
        'schedule',
        'min_score_info',
        'description',
        'requirements',
    ];

    protected $casts = [
        'requirements' => 'array',
    ];
}
