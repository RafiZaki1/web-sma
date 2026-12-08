<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = ['path', 'mime', 'size', 'data'];

    /** Cari lewat alamat "/media/..."; null bila bukan alamat media atau tabelnya belum ada. */
    public static function findByUrl(?string $url, array $columns = ['*']): ?self
    {
        if (! str_starts_with((string) $url, '/media/')) {
            return null;
        }

        return rescue(fn () => static::where('path', substr($url, strlen('/media/')))->first($columns), null, false);
    }
}
