<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Teacher extends Model
{
    public const STAFF_TYPES = ['pendidik' => 'Tenaga Pendidik', 'tendik' => 'Tenaga Kependidikan'];

    protected $fillable = ['name', 'role', 'nip', 'photo_url', 'motto', 'sort_order', 'is_active', 'is_sample', 'staff_type'];

    protected $casts = ['is_active' => 'boolean', 'is_sample' => 'boolean'];

    /** Name without academic titles, e.g. "Dra. Dyah Renaningtyas" -> "Dyah Renaningtyas". */
    public function getPlainNameAttribute(): string
    {
        $name = Str::before($this->name, ',');
        $name = preg_replace('/^((Dra?s?|Dr|Ir|Hj?|Prof)\.\s*)+/i', '', trim($name));

        return trim($name);
    }

    /** Short display name for the big card title: first word, or first two if the first is an initial. */
    public function getCardNameAttribute(): string
    {
        $words = preg_split('/\s+/', $this->plain_name);
        $first = $words[0] ?? $this->plain_name;

        return (strlen(rtrim($first, '.')) <= 2 && isset($words[1])) ? $first.' '.$words[1] : $first;
    }

    public function getInitialsAttribute(): string
    {
        return collect(preg_split('/\s+/', $this->plain_name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
    }
}
