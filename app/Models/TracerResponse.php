<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TracerResponse extends Model
{
    public const STATUSES = ['Kuliah', 'Bekerja', 'Wirausaha', 'Lainnya'];

    protected $fillable = ['name', 'graduation_year', 'status', 'institution', 'city', 'contactable', 'contact', 'testimonial'];

    protected $casts = ['contactable' => 'boolean'];

    /** Ringkasan untuk dashboard publik; null bila respons belum cukup. */
    public static function summary(int $minimum): ?array
    {
        $total = static::count();
        if ($total < $minimum) {
            return null;
        }

        $byStatus = static::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return [
            'total' => $total,
            'per_year' => static::selectRaw('graduation_year, count(*) as n')->groupBy('graduation_year')->orderByDesc('graduation_year')->pluck('n', 'graduation_year')->all(),
            'status' => collect(self::STATUSES)->mapWithKeys(fn ($s) => [$s => round(100 * ($byStatus[$s] ?? 0) / $total)])->all(),
        ];
    }
}
