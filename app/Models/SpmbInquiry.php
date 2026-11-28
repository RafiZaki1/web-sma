<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpmbInquiry extends Model
{
    protected $fillable = [
        'name',
        'school_origin',
        'whatsapp',
        'track_interest',
        'question',
        'status',
    ];
}
