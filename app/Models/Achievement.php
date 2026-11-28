<?php

namespace App\Models;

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
        'year',
        'image_url',
    ];
}
