<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Arr;

/**
 * Akses ke config/sekolah.php. Nilai berawalan "[[ISI" adalah placeholder dan
 * diperlakukan sebagai kosong supaya tidak pernah tampil di halaman publik.
 */
class Sekolah
{
    public static function siteMode(): string
    {
        return config('app.site_mode', 'prototype') === 'official' ? 'official' : 'prototype';
    }

    public static function isPrototype(): bool
    {
        return self::siteMode() !== 'official';
    }

    public static function formsDisabled(): bool
    {
        return (bool) config('app.read_only') || self::isPrototype();
    }

    /**
     * Formulir publik berjalan dalam mode demo: validasi + notifikasi sukses di browser,
     * tanpa mengirim data ke mana pun (prototipe, atau Vercel tanpa database online).
     */
    public static function demoForms(): bool
    {
        return self::formsDisabled();
    }

    /** Nomor WhatsApp layanan (format 62…): Admin → Pengaturan, lalu config sekolah.whatsapp.nomor. */
    public static function waNumber(): string
    {
        $number = Setting::get('whatsapp_number') ?: (string) self::get('whatsapp.nomor', '');

        return preg_replace('/\D+/', '', $number);
    }

    /** Tautan wa.me dengan pesan awal otomatis. $topic = kunci di config sekolah.whatsapp.pesan. */
    public static function waUrl(string $topic = 'umum', string $suffix = ''): string
    {
        // Spasi di akhir pesan sengaja dipertahankan agar pengunjung bisa langsung melanjutkan kalimat.
        $text = ltrim(((string) self::get("whatsapp.pesan.{$topic}", self::get('whatsapp.pesan.umum', ''))).$suffix);

        return 'https://wa.me/'.self::waNumber().($text !== '' ? '?text='.rawurlencode($text) : '');
    }

    /** true selama URL media sosial masih tautan contoh (bukan akun resmi sekolah). */
    public static function sosialIsSample(): bool
    {
        return (bool) self::get('sosial_contoh', false);
    }

    public static function officialSiteUrl(): string
    {
        $url = trim((string) self::get('identitas.website_lama', 'https://sman1mojokerto.sch.id/'));

        return rtrim($url, '/').'/';
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return config("sekolah.{$key}", $default);
    }

    /** Nilai dianggap terisi jika tidak kosong dan bukan placeholder [[ISI…]]. */
    public static function filled(mixed $value): bool
    {
        if (is_array($value)) {
            return $value !== [] && collect($value)->every(fn ($v) => self::filled($v));
        }

        $value = trim((string) $value);

        return $value !== '' && ! str_starts_with($value, '[[');
    }

    /** Nilai config bila terisi, selain itu $fallback. Untuk URL layanan digital, menimpa dari Admin Setting bila diisi. */
    public static function value(string $key, mixed $fallback = null): mixed
    {
        $settingOverrideMap = [
            'layanan_digital.elearning_url' => 'elearning_url',
            'layanan_digital.cbt_url' => 'cbt_url',
            'layanan_digital.ppid_dindik_url' => 'ppid_dindik_url',
            'layanan_digital.spmb_portal_url' => 'spmb_portal_url',
        ];
        if (isset($settingOverrideMap[$key])) {
            $override = trim((string) (Setting::get($settingOverrideMap[$key]) ?? ''));
            if (self::filled($override)) {
                return $override;
            }
        }

        $value = self::get($key);

        return self::filled($value) ? $value : $fallback;
    }

    /** Konfigurasi SPMB (menggabungkan pengaturan dinamis admin di atas bawaan config/sekolah.php). */
    public static function spmbConfig(): array
    {
        $base = config('sekolah.spmb', []);
        $vals = Setting::values();

        foreach ([
            'tahun' => 'spmb_tahun',
            'tahun_ajaran' => 'spmb_tahun_ajaran',
            'daya_tampung' => 'spmb_daya_tampung',
            'rombel' => 'spmb_rombel',
            'daya_tampung_tahun' => 'spmb_daya_tampung_tahun',
            'status_jadwal' => 'spmb_status_jadwal',
            'catatan_kuota' => 'spmb_catatan_kuota',
        ] as $cfgKey => $setKey) {
            if (trim((string) ($vals[$setKey] ?? '')) !== '') {
                $base[$cfgKey] = trim((string) $vals[$setKey]);
            }
        }

        $jadwalLines = trim((string) ($vals['spmb_jadwal_lines'] ?? ''));
        if ($jadwalLines !== '') {
            $parsed = [];
            foreach (preg_split('/\R/', $jadwalLines) ?: [] as $line) {
                $line = trim($line);
                if ($line === '' || ! str_contains($line, '|')) {
                    continue;
                }
                [$tanggal, $tahap] = array_map('trim', explode('|', $line, 2));
                if ($tanggal !== '' && $tahap !== '') {
                    $parsed[] = ['tanggal' => $tanggal, 'tahap' => $tahap];
                }
            }
            if ($parsed !== []) {
                $base['jadwal_tahun_lalu'] = $parsed;
            }
        }

        $alurLines = trim((string) ($vals['spmb_alur_lines'] ?? ''));
        if ($alurLines !== '') {
            $parsed = [];
            foreach (preg_split('/\R/', $alurLines) ?: [] as $line) {
                $line = trim($line);
                if ($line === '' || ! str_contains($line, '|')) {
                    continue;
                }
                [$judul, $isi] = array_map('trim', explode('|', $line, 2));
                if ($judul !== '' && $isi !== '') {
                    $parsed[] = ['judul' => $judul, 'isi' => $isi];
                }
            }
            if ($parsed !== []) {
                $base['alur'] = $parsed;
            }
        }

        return $base;
    }

    /** Statistik "Smansa dalam Angka" (menimpa config/sekolah.php jika sudah diisi di admin). */
    public static function homeStats(): array
    {
        $base = config('sekolah.statistik', []);
        $raw = trim((string) (Setting::get('home_stats_json') ?? ''));
        if ($raw === '') {
            return $base;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return $base;
        }

        foreach ($base as $key => $item) {
            if (! isset($decoded[$key]) || ! is_array($decoded[$key])) {
                continue;
            }
            $base[$key] = array_merge($item, [
                'nilai' => trim((string) ($decoded[$key]['nilai'] ?? '')),
                'label' => trim((string) ($decoded[$key]['label'] ?? $item['label'])),
                'sumber' => trim((string) ($decoded[$key]['sumber'] ?? $item['sumber'])),
                'tahun' => trim((string) ($decoded[$key]['tahun'] ?? ($item['tahun'] ?? ''))),
            ]);
        }

        return $base;
    }

    public static function sambutanTerverifikasi(): bool
    {
        return (bool) config('sekolah.kepala_sekolah.sambutan_terverifikasi')
            || Setting::get('principal_verified') === '1';
    }

    public static function alamatLengkap(): string
    {
        $a = self::get('alamat');

        return "{$a['jalan']}, {$a['kelurahan']}, Kec. {$a['kecamatan']}, {$a['kota']}, {$a['provinsi']} {$a['kode_pos']}";
    }

    /** Medsos yang sudah terisi: ['instagram' => url, ...]. */
    public static function sosial(): array
    {
        $settings = Setting::values();

        return collect(['instagram', 'tiktok', 'youtube', 'facebook'])
            ->mapWithKeys(fn ($k) => [$k => $settings["{$k}_url"] ?? null])
            ->filter(fn ($url) => self::filled($url) && filter_var($url, FILTER_VALIDATE_URL))
            ->all();
    }

    /** Ekstrak ID video YouTube (11 karakter) dari URL watch/youtu.be/embed/shorts. */
    public static function youtubeId(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    /** URL embed aman (youtube-nocookie) untuk iframe profil sekolah di beranda. */
    public static function youtubeEmbedUrl(?string $url): ?string
    {
        $id = self::youtubeId($url);

        return $id ? "https://www.youtube-nocookie.com/embed/{$id}?rel=0" : null;
    }

    /** Semua placeholder yang belum diisi, sebagai [kunci.bertitik => teks]. */
    public static function placeholders(): array
    {
        return collect(Arr::dot(config('sekolah')))
            ->filter(fn ($v) => is_string($v) && str_starts_with(trim($v), '[['))
            ->all();
    }
}
