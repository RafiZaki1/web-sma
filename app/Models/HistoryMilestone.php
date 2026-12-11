<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class HistoryMilestone extends Model
{
    protected $fillable = [
        'year_label',
        'title',
        'description',
        'source_url',
    ];

    public static function listForProfile(): ?Collection
    {
        try {
            if (! Schema::hasTable('history_milestones')) {
                return null;
            }

            $rows = static::query()->orderBy('id')->get();

            return $rows->isNotEmpty() ? $rows : null;
        } catch (\Throwable) {
            return null;
        }
    }
}
