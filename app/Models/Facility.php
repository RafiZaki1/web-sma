<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class Facility extends Model
{
    protected $fillable = [
        'name',
        'quantity',
        'description',
        'photo_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function activeList(): ?Collection
    {
        try {
            if (! Schema::hasTable('facilities')) {
                return null;
            }

            $rows = static::query()->where('is_active', true)->orderBy('id')->get();

            return $rows->isNotEmpty() ? $rows : null;
        } catch (\Throwable) {
            return null;
        }
    }
}
