<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    public const SECTIONS = [
        'unduhan' => 'Pusat Unduhan (Akademik)',
        'ppid_berkala' => 'PPID: Informasi Berkala',
        'ppid_serta_merta' => 'PPID: Informasi Serta Merta',
        'ppid_setiap_saat' => 'PPID: Informasi Tersedia Setiap Saat',
    ];

    protected $fillable = ['title', 'section', 'category', 'year', 'file_path', 'published_at', 'sort_order', 'is_sample', 'is_active'];

    protected $casts = ['published_at' => 'date', 'is_sample' => 'boolean', 'is_active' => 'boolean'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSection(Builder $query, string $section): Builder
    {
        return $query->where('section', $section)->orderBy('sort_order')->orderByDesc('published_at')->orderBy('title');
    }

    /** Path lokal file jika file benar-benar ada di server, selain itu null. */
    public function localPath(): ?string
    {
        $path = (string) $this->file_path;
        if ($path === '' || preg_match('#^https?://#i', $path)) {
            return null;
        }

        $path = '/'.ltrim($path, '/');
        if (str_contains($path, '..')) {
            return null;
        }
        $candidate = str_starts_with($path, '/storage/')
            ? storage_path('app/public/'.substr($path, strlen('/storage/')))
            : public_path(ltrim($path, '/'));

        return is_file($candidate) ? $candidate : null;
    }

    /** Dokumen dianggap tersedia jika aktif dan file lokalnya ada, berada di /dokumen/ (aset statis CDN), media DB, atau URL eksternal. */
    public function isAvailable(): bool
    {
        if ($this->is_active === false) {
            return false;
        }

        if ($this->localPath() !== null || $this->isExternal()) {
            return true;
        }

        $path = '/'.ltrim((string) $this->file_path, '/');
        if (str_starts_with($path, '/dokumen/') && ! str_contains($path, '..')) {
            return true;
        }

        return Media::findByUrl($this->file_path, ['id']) !== null;
    }

    public function isExternal(): bool
    {
        return (bool) preg_match('#^https?://#i', (string) $this->file_path);
    }

    public function url(): ?string
    {
        if (! $this->isAvailable()) {
            return null;
        }

        return $this->isExternal() ? $this->file_path : '/'.ltrim($this->file_path, '/');
    }

    public function extension(): string
    {
        return strtoupper(pathinfo(parse_url((string) $this->file_path, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)) ?: 'FILE';
    }

    /** Ukuran dihitung dari file asli; null bila file tidak ada di server. */
    public function sizeLabel(): ?string
    {
        $file = $this->localPath();
        $bytes = $file ? filesize($file) : Media::findByUrl($this->file_path, ['size'])?->size;
        if ($bytes === null) {
            return null;
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1, ',', '.').' MB';
        }

        return max(1, (int) round($bytes / 1024)).' KB';
    }
}
