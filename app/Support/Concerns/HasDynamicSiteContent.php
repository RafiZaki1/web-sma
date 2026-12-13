<?php

namespace App\Support\Concerns;

use App\Models\Setting;

trait HasDynamicSiteContent
{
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

        $jadwal = self::parsePipeLines((string) ($vals['spmb_jadwal_lines'] ?? ''), 'tanggal', 'tahap');
        if ($jadwal !== []) {
            $base['jadwal_tahun_lalu'] = $jadwal;
        }

        $alur = self::parsePipeLines((string) ($vals['spmb_alur_lines'] ?? ''), 'judul', 'isi');
        if ($alur !== []) {
            $base['alur'] = $alur;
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

    private static function parsePipeLines(string $raw, string $leftKey, string $rightKey): array
    {
        $raw = trim($raw);
        if ($raw === '') {
            return [];
        }

        $parsed = [];
        foreach (preg_split('/\R/', $raw) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || ! str_contains($line, '|')) {
                continue;
            }
            [$left, $right] = array_map('trim', explode('|', $line, 2));
            if ($left !== '' && $right !== '') {
                $parsed[] = [$leftKey => $left, $rightKey => $right];
            }
        }

        return $parsed;
    }
}
