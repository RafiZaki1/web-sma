<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class AlumniService extends Model
{
    protected $fillable = [
        'title',
        'requirements',
        'steps',
        'is_sample',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'requirements' => 'array',
            'steps' => 'array',
            'is_sample' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public static function activeList(): ?Collection
    {
        try {
            if (! Schema::hasTable('alumni_services')) {
                return null;
            }

            $rows = static::query()->where('is_active', true)->orderBy('id')->get();

            return $rows->isNotEmpty() ? $rows : null;
        } catch (\Throwable) {
            return null;
        }
    }
}
