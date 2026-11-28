<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = [
        'name',
        'category',
        'schedule',
        'coach',
        'description',
        'achievement_highlight',
        'image_url',
        'sort_order',
    ];

    protected $casts = ['sort_order' => 'integer'];

    /** Ikon sampul untuk ekskul yang belum punya foto. */
    public function getIconAttribute(): string
    {
        $n = strtolower($this->name);

        return match (true) {
            str_contains($n, 'basket') => 'ball',
            str_contains($n, 'voll'), str_contains($n, 'voli') => 'ball',
            str_contains($n, 'futsal') => 'ball',
            str_contains($n, 'qur'), str_contains($n, 'ski') => 'book',
            str_contains($n, 'banjari'), str_contains($n, 'paduan') => 'music',
            str_contains($n, 'tari') => 'dance',
            str_contains($n, 'jurnal') => 'pen',
            str_contains($n, 'multimedia') => 'camera',
            str_contains($n, 'kir') => 'flask',
            str_contains($n, 'pramuka') => 'tent',
            default => 'chat',
        };
    }
}
