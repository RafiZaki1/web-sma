<?php

namespace App\Models;

use App\Support\MenuDefaults;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/** Menu header situs publik, diatur dari panel admin. Maksimal dua tingkat. */
class MenuItem extends Model
{
    protected $fillable = ['parent_id', 'label', 'page', 'url', 'news_category', 'visibility', 'sort_order'];

    public const VISIBILITY = ['semua' => 'Komputer & HP', 'hp' => 'Hanya di HP', 'sembunyi' => 'Disembunyikan'];

    /** Tujuan yang bisa dipilih admin: "nama-route" atau "nama-route#bagian". */
    public const PAGES = [
        'home' => 'Beranda',
        'profil' => 'Profil',
        'profil#sejarah' => 'Profil: Sejarah',
        'profil#visi-misi' => 'Profil: Visi & Misi',
        'profil#struktur' => 'Profil: Struktur Organisasi',
        'guru' => 'Data Pendidik',
        'guru#tendik' => 'Data Tenaga Kependidikan',
        'sarpras' => 'Sarana Prasarana',
        'prestasi' => 'Prestasi',
        'prestasi#akademik' => 'Prestasi: Akademik',
        'prestasi#non-akademik' => 'Prestasi: Non Akademik',
        'pengumuman' => 'Pengumuman',
        'pengumuman#info' => 'Pengumuman: Info Sekolah',
        'pengumuman#kalender' => 'Pengumuman: Kalender Akademik',
        'berita.index' => 'Berita',
        'cek-fakta' => 'Cek Fakta & Lapor Hoaks',
        'akademik' => 'Akademik & Kurikulum',
        'akademik#layanan' => 'Akademik: E-Learning & CBT',
        'akademik#unduhan' => 'Akademik: Pusat Unduhan',
        'kesiswaan' => 'Kesiswaan',
        'ekskul' => 'Ekstrakurikuler',
        'humas' => 'Humas',
        'administrasi' => 'Administrasi',
        'spmb' => 'SPMB',
        'faq' => 'FAQ (Tanya Jawab)',
        'kotak-pertanyaan' => 'Kotak Pertanyaan',
        'kontak' => 'Kontak & Denah 2D',
        'ppid' => 'PPID & Informasi Publik',
        'pengaduan' => 'Pengaduan & Aspirasi',
        'alumni' => 'Layanan Alumni',
    ];

    protected static function booted(): void
    {
        static::deleting(fn (self $item) => static::where('parent_id', $item->id)->delete());
    }

    /** Baris datar siap simpan; dipakai migrasi dan sebagai cadangan bila tabel belum ada. */
    public static function defaultRows(): array
    {
        return MenuDefaults::rows();
    }

    /**
     * Menu utama beserta submenunya. Satu menu utama ditandai aktif: yang tujuannya halaman ini,
     * atau yang pertama punya submenu ke halaman ini.
     */
    public static function tree(): Collection
    {
        // Snapshot demo lama belum punya tabel ini; header tetap harus tampil.
        $items = rescue(fn () => static::orderBy('sort_order')->orderBy('id')->get(), null, false);
        if (! $items || $items->isEmpty()) {
            $items = collect(self::defaultRows())->map(fn ($r) => (new static)->forceFill($r));
        }

        // Tautan ke portal ikut hilang bila E-Learning dan CBT sama-sama dimatikan; PPID ikut hilang bila dinonaktifkan.
        $services = Setting::services();
        $ppidEnabled = Setting::ppidEnabled();
        $visible = $items->where('visibility', '!=', 'sembunyi')
            ->reject(fn (self $item) => $item->page === 'akademik#layanan' && ! $services['elearning'] && ! $services['cbt'])
            ->reject(fn (self $item) => $item->page === 'ppid' && ! $ppidEnabled);
        $tree = $visible->whereNull('parent_id')->values()->each(
            fn (self $top) => $top->setRelation('children', $visible->where('parent_id', $top->id)->values())
        );

        $active = $tree->first(fn (self $top) => $top->matchesRoute())
            ?? $tree->first(fn (self $top) => $top->children->contains(fn (self $child) => $child->matchesRoute()));

        return $tree->each(fn (self $top) => $top->setAttribute('is_active', $top === $active));
    }

    public static function newsCategories(): array
    {
        return rescue(fn () => static::whereNotNull('news_category')->orderBy('sort_order')->pluck('news_category')->all(), [], false);
    }

    public function href(): string
    {
        if ($this->news_category) {
            return route('berita.index', ['kategori' => $this->news_category]);
        }
        if ($this->url) {
            return $this->url;
        }
        if (isset(self::PAGES[$this->page])) {
            if ($this->page === 'prestasi#akademik') {
                return route('prestasi', ['bidang' => 'akademik']);
            }
            if ($this->page === 'prestasi#non-akademik') {
                return route('prestasi', ['bidang' => 'non-akademik']);
            }
            if ($this->page === 'guru#tendik') {
                return route('guru', ['kelompok' => 'tendik']);
            }
            [$route] = array_pad(explode('#', $this->page, 2), 2, null);

            return route($route);
        }

        return '#';
    }

    public function matchesRoute(): bool
    {
        if ($this->news_category) {
            return request()->routeIs('berita.*');
        }
        if ($this->url || ! $this->page) {
            return false;
        }
        $route = explode('#', $this->page)[0];

        return request()->routeIs($route === 'berita.index' ? 'berita.*' : $route);
    }

    /** Untuk aria-current: tautan ini persis halaman yang sedang dibuka. */
    public function isCurrent(): bool
    {
        if ($this->news_category) {
            return request()->routeIs('berita.index') && request()->query('kategori') === $this->news_category;
        }

        return ! $this->url && $this->page && ! str_contains($this->page, '#')
            && request()->routeIs($this->page) && ! request()->query('kategori');
    }

    public function setParentIdAttribute($value): void
    {
        $this->attributes['parent_id'] = $value ?: null;
    }

    public function getParentLabelAttribute(): string
    {
        return $this->parent_id ? (string) static::whereKey($this->parent_id)->value('label') : 'Menu utama';
    }

    public function getTargetLabelAttribute(): string
    {
        return match (true) {
            (bool) $this->news_category => 'Berita kategori '.$this->news_category,
            (bool) $this->url => $this->url,
            default => self::PAGES[$this->page] ?? '—',
        };
    }

    public function getVisibilityLabelAttribute(): string
    {
        return self::VISIBILITY[$this->visibility] ?? $this->visibility;
    }
}
