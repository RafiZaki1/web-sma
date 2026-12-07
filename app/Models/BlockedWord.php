<?php

namespace App\Models;

use App\Services\Moderation\ProfanityFilter;
use Illuminate\Database\Eloquent\Model;

class BlockedWord extends Model
{
    public const TYPES = ['PROFANITY', 'HARASSMENT', 'OTHER'];

    protected $fillable = ['word', 'type', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => ProfanityFilter::flush());
        static::deleted(fn () => ProfanityFilter::flush());
    }
}
