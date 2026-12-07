<?php

namespace App\Services\Moderation;

use App\Enums\LinkRisk;
use App\Models\BlockedDomain;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Memeriksa link TANPA pernah membukanya. Satu-satunya permintaan keluar adalah ke
 * Google Safe Browsing.
 */
class LinkInspector
{
    public const MAX_LENGTH = 2048;

    /** Cukup khas untuk dicocokkan di mana pun dalam nama host. */
    private const GAMBLING_ANYWHERE = [
        'gacor', 'maxwin', 'togel', 'sbobet', 'jackpot', 'judionline', 'judibola', 'situsjudi',
        'agenjudi', 'bandarjudi', 'slotonline', 'slotresmi', 'rtpslot', 'rtplive',
    ];

    /** Bisa menjadi bagian kata lain ("smartphone", "prejudice"), jadi hanya cocok sebagai kata utuh. */
    private const GAMBLING_WORDS = ['slot', 'judi', 'scatter', 'rtp', 'casino', 'poker', 'toto'];

    private const LOCAL_SUFFIXES = [
        'local', 'localhost', 'localdomain', 'internal', 'intranet', 'lan', 'home', 'corp', 'arpa', 'test', 'invalid',
    ];

    /** Domain bersama: satu halaman berbahaya tidak boleh membuat seluruh domainnya masuk daftar blokir. */
    private const SHARED_HOSTS = [
        'google.com', 'drive.google.com', 'docs.google.com', 'sites.google.com', 'forms.gle', 'youtube.com',
        'youtu.be', 'facebook.com', 'instagram.com', 'tiktok.com', 'x.com', 'twitter.com', 'whatsapp.com',
        'chat.whatsapp.com', 'wa.me', 't.me', 'github.com', 'bit.ly', 's.id', 'tinyurl.com',
    ];

    /**
     * @param  bool  $persist  false untuk precheck: tidak menulis apa pun ke database.
     */
    public function inspect(string $url, bool $persist = true, bool $external = true): LinkInspection
    {
        $parsed = $this->parse($url);
        if ($parsed instanceof LinkInspection) {
            return $parsed;
        }
        ['url' => $normalized, 'host' => $host, 'tail' => $tail, 'idn' => $idn] = $parsed;

        if ($domain = $this->blockedDomain($host)) {
            return LinkInspection::rejected('DOMAIN_BLOCKED', 'Alamat situs ini ada dalam daftar blokir sekolah sehingga tidak dapat dikirim.', $domain);
        }

        if ($token = $this->gamblingToken($host)) {
            return LinkInspection::rejected('GAMBLING_HOST', 'Link ini terindikasi situs judi daring sehingga tidak dapat dikirim.', $token);
        }

        $notes = [];
        $matched = null;
        if ($idn) {
            $notes[] = 'Nama domain memakai karakter internasional (punycode) yang bisa meniru domain lain.';
            $matched = $host;
        }
        if ($token = $this->gamblingToken(rawurldecode($tail))) {
            $notes[] = "Alamat halaman memuat istilah \"{$token}\".";
            $matched ??= $token;
        }

        $threat = $external ? $this->safeBrowsing($normalized) : null;
        if (is_string($threat) && $threat !== '') {
            if ($persist) {
                $this->rememberDomain($host, $threat);
            }

            return LinkInspection::rejected('SAFE_BROWSING', 'Link ini terdeteksi berbahaya sehingga tidak dapat dikirim. Jangan membukanya.', $host);
        }

        $risk = match (true) {
            $notes !== [] => LinkRisk::SUSPICIOUS,
            $threat === '' => LinkRisk::CLEAN,
            default => LinkRisk::UNVERIFIED,
        };

        return new LinkInspection(
            ok: true,
            risk: $risk,
            note: $notes ? implode(' ', $notes) : null,
            normalizedUrl: $normalized,
            host: $host,
            matchedTerm: $matched,
        );
    }

    /**
     * Pemeriksaan bentuk URL saja (skema, host, userinfo) tanpa database dan jaringan.
     *
     * @return array{url: string, host: string, tail: string, idn: bool}|LinkInspection
     */
    public function parse(string $url): array|LinkInspection
    {
        $url = trim($url);
        $invalid = fn () => LinkInspection::rejected('LINK_INVALID', 'Link belum benar. Salin alamat lengkapnya, contoh: https://contoh.com/berita.');

        if (strlen($url) > self::MAX_LENGTH) {
            return LinkInspection::rejected('LINK_TOO_LONG', 'Link terlalu panjang (maksimal 2048 karakter).');
        }
        // Spasi, karakter kontrol, dan backslash dibaca berbeda oleh browser dan parser PHP.
        if ($url === '' || preg_match('/[\x00-\x20\x7F\\\\]/', $url) || ! mb_check_encoding($url, 'UTF-8')) {
            return $invalid();
        }
        if (! preg_match('~^(https?)://([^/?#]*)([^#]*)~i', $url, $m)) {
            return LinkInspection::rejected('LINK_SCHEME', 'Link harus diawali http:// atau https://.');
        }
        [, $scheme, $authority, $tail] = $m;
        $scheme = strtolower($scheme);

        if (str_contains($authority, '@')) {
            return LinkInspection::rejected('LINK_USERINFO', 'Link yang memuat nama pengguna atau kata sandi (tanda @) tidak diterima.');
        }
        if (str_starts_with($authority, '[')) {
            return $this->ipRejected();
        }
        if (! preg_match('/^([^:]+)(?::(\d{1,5}))?$/', $authority, $a) || str_contains($authority, '%')) {
            return $invalid();
        }
        $host = rtrim(mb_strtolower($a[1]), '.');
        $port = isset($a[2]) ? (int) $a[2] : null;

        $idn = (bool) preg_match('/[^\x00-\x7F]/', $host);
        if ($idn) {
            $ascii = function_exists('idn_to_ascii') ? idn_to_ascii($host, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46) : false;
            if ($ascii === false) {
                return $invalid();
            }
            $host = rtrim(strtolower($ascii), '.');
        }
        $idn = $idn || preg_match('/(^|\.)xn--/', $host) === 1;

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return $this->ipRejected();
        }

        $labels = explode('.', $host);
        $tld = end($labels);
        if ($host === 'localhost' || count($labels) < 2 || in_array($tld, self::LOCAL_SUFFIXES, true)) {
            // Angka tunggal seperti http://2130706433 adalah bentuk lain dari alamat IP.
            return preg_match('/^(0x[0-9a-f]+|\d+)$/', $tld) ? $this->ipRejected()
                : LinkInspection::rejected('LINK_LOCAL', 'Alamat jaringan lokal tidak dapat dilaporkan.');
        }
        // TLD berupa angka/heksadesimal berarti alamat IP yang disamarkan (127.1, 0x7f.0.0.1).
        if (preg_match('/^(0x[0-9a-f]*|\d+)$/', $tld)) {
            return $this->ipRejected();
        }
        if (strlen($host) > 253 || ($port !== null && ($port < 1 || $port > 65535))) {
            return $invalid();
        }
        foreach ($labels as $label) {
            if (! preg_match('/^[a-z0-9_](?:[a-z0-9_-]{0,61}[a-z0-9_])?$/', $label)) {
                return $invalid();
            }
        }

        $defaultPort = $scheme === 'https' ? 443 : 80;
        $normalized = $scheme.'://'.$host.($port !== null && $port !== $defaultPort ? ':'.$port : '').$this->cleanTail($tail);
        if (strlen($normalized) > self::MAX_LENGTH) {
            return LinkInspection::rejected('LINK_TOO_LONG', 'Link terlalu panjang (maksimal 2048 karakter).');
        }

        return ['url' => $normalized, 'host' => $host, 'tail' => $tail, 'idn' => $idn];
    }

    private function ipRejected(): LinkInspection
    {
        return LinkInspection::rejected('LINK_IP', 'Link berupa alamat IP tidak diterima. Gunakan alamat dengan nama domain.');
    }

    /** Buang parameter pelacak dan garis miring di ujung path. Fragmen sudah dibuang saat parsing. */
    private function cleanTail(string $tail): string
    {
        [$path, $query] = array_pad(explode('?', $tail, 2), 2, '');
        $path = rtrim($path, '/');

        $kept = array_filter(explode('&', $query), function (string $pair) {
            $name = strtolower(rawurldecode(explode('=', $pair, 2)[0]));

            return $pair !== '' && ! str_starts_with($name, 'utm_') && ! in_array($name, ['fbclid', 'gclid'], true);
        });

        return $path.($kept ? '?'.implode('&', $kept) : '');
    }

    /** Cocokkan host beserta semua domain induknya, tanpa pernah mencocokkan TLD saja. */
    private function blockedDomain(string $host): ?string
    {
        $labels = explode('.', $host);
        $candidates = [];
        for ($i = 0; $i < count($labels) - 1; $i++) {
            $candidates[] = implode('.', array_slice($labels, $i));
        }

        if (config('app.read_only') && ! Schema::hasTable('blocked_domains')) {
            return null;
        }

        return BlockedDomain::query()->whereIn('domain', $candidates)->value('domain');
    }

    private function gamblingToken(string $text): ?string
    {
        $text = strtolower($text);
        $joined = str_replace(['-', '_'], '', $text);

        foreach (self::GAMBLING_ANYWHERE as $token) {
            if (str_contains($joined, $token)) {
                return $token;
            }
        }

        // Angka ikut menjadi pemisah: "slot88" terbaca "slot".
        $words = preg_split('/[^a-z]+/', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_intersect(self::GAMBLING_WORDS, $words))[0] ?? null;
    }

    /**
     * @return string|null jenis ancaman, '' bila bersih, null bila tidak bisa diperiksa (fail-open)
     */
    private function safeBrowsing(string $url): ?string
    {
        $key = (string) config('moderation.safe_browsing.key');
        if ($key === '') {
            return null;
        }

        $cacheKey = 'moderation.safebrowsing.'.hash('sha256', $url);
        if (is_string($cached = Cache::get($cacheKey))) {
            return $cached;
        }

        try {
            $timeout = (int) config('moderation.safe_browsing.timeout', 3);
            $response = Http::timeout($timeout)->connectTimeout($timeout)
                // Kunci lewat header agar tidak ikut tercatat di log URL.
                ->withHeaders(['X-Goog-Api-Key' => $key])
                ->post(config('moderation.safe_browsing.endpoint'), [
                    'client' => ['clientId' => 'portal-sekolah', 'clientVersion' => '1.0'],
                    'threatInfo' => [
                        'threatTypes' => ['MALWARE', 'SOCIAL_ENGINEERING', 'UNWANTED_SOFTWARE', 'POTENTIALLY_HARMFUL_APPLICATION'],
                        'platformTypes' => ['ANY_PLATFORM'],
                        'threatEntryTypes' => ['URL'],
                        'threatEntries' => [['url' => $url]],
                    ],
                ]);

            if (! $response->successful() || ! is_array($response->json())) {
                Log::warning('Safe Browsing tidak dapat dipakai.', ['status' => $response->status()]);

                return null;
            }

            $threat = (string) data_get($response->json(), 'matches.0.threatType', '');
            Cache::put($cacheKey, $threat, now()->addMinutes(5));

            return $threat;
        } catch (\Throwable $e) {
            Log::warning('Safe Browsing gagal dihubungi.', ['error' => $e::class]);

            return null;
        }
    }

    private function rememberDomain(string $host, string $threat): void
    {
        $bare = preg_replace('/^www\./', '', $host);
        // 191 = panjang kolom blocked_domains.domain.
        if (in_array($bare, self::SHARED_HOSTS, true) || strlen($host) > 191) {
            return;
        }

        BlockedDomain::query()->firstOrCreate(['domain' => $host], [
            'type' => $threat === 'SOCIAL_ENGINEERING' ? 'PHISHING' : 'OTHER',
            'source' => 'SAFE_BROWSING',
            'note' => 'Terdeteksi Safe Browsing: '.$threat,
        ]);
    }
}
