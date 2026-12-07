<?php

namespace App\Models;

use App\Enums\FactCheckSource;
use App\Enums\FactCheckStatus;
use App\Enums\LinkRisk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FactCheck extends Model
{
    use HasUuids, SoftDeletes;

    public const CATEGORIES = [
        'hoaks_sekolah' => 'Hoaks tentang sekolah',
        'hoaks_guru' => 'Hoaks tentang guru',
        'hoaks_siswa' => 'Hoaks tentang siswa',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'title',
        'claim',
        'status',
        'verdict_explanation',
        'source_url',
        'source',
        'kategori',
        'reporter_note',
        'report_count',
        'link_risk',
        'link_risk_note',
        'published_at',
        'reviewed_at',
    ];

    /** Abuse guard only; the public form shows no limit. */
    public const MAX_NOTE_LENGTH = 100000;

    protected $hidden = ['reporter_note', 'source_url_hash'];

    protected function casts(): array
    {
        return [
            'status' => FactCheckStatus::class,
            'source' => FactCheckSource::class,
            'link_risk' => LinkRisk::class,
            'report_count' => 'integer',
            'published_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $factCheck) {
            $factCheck->source_url_hash = $factCheck->source_url ? self::hashUrl($factCheck->source_url) : null;
        });
    }

    public static function hashUrl(string $normalizedUrl): string
    {
        return hash('sha256', $normalizedUrl);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereNull('published_at');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        // "!" sebagai karakter escape berperilaku sama di MySQL dan SQLite.
        $needle = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($term)).'%';

        return $query->where(function (Builder $where) use ($needle) {
            $where->whereRaw("LOWER(title) LIKE ? ESCAPE '!'", [$needle])
                ->orWhereRaw("LOWER(claim) LIKE ? ESCAPE '!'", [$needle]);
        });
    }
}
