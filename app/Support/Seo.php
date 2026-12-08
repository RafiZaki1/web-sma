<?php

namespace App\Support;

use Illuminate\Support\Str;

/** URL kanonik, gambar OG, breadcrumb, dan structured data (JSON-LD). */
class Seo
{
    /**
     * Basis URL publik. Memakai APP_URL bila diisi (mis. domain .sch.id), supaya canonical,
     * OG, dan sitemap tidak menunjuk ke alamat sementara seperti *.vercel.app.
     */
    public static function base(): string
    {
        $app = rtrim((string) config('app.url'), '/');
        $isLocal = $app === '' || Str::contains($app, ['localhost', '127.0.0.1']);

        return $isLocal ? rtrim(request()->getSchemeAndHttpHost(), '/') : $app;
    }

    public static function url(string $path = ''): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return self::base().'/'.ltrim($path, '/');
    }

    public static function canonical(): string
    {
        $path = request()->path();

        return self::url($path === '/' ? '' : $path);
    }

    /** Route => [slug gambar OG, label breadcrumb, route induk]. */
    private const PAGES = [
        'home' => ['beranda', null, null],
        'profil' => ['profil', 'Profil', null],
        'guru' => ['guru', 'Data Pendidik', 'profil'],
        'sarpras' => ['sarpras', 'Sarana Prasarana', 'profil'],
        'akademik' => ['akademik', 'Akademik', null],
        'prestasi' => ['kesiswaan', 'Prestasi', null],
        'pengumuman' => ['berita', 'Pengumuman', null],
        'kesiswaan' => ['kesiswaan', 'Kesiswaan', null],
        'ekskul' => ['kesiswaan', 'Ekstrakurikuler', null],
        'humas' => ['berita', 'Humas', null],
        'administrasi' => ['akademik', 'Administrasi', null],
        'berita.index' => ['berita', 'Berita', null],
        'berita.show' => ['berita', null, 'berita.index'],
        'spmb' => ['spmb', 'SPMB', null],
        'kontak' => ['kontak', 'Kontak', null],
        'ppid' => ['ppid', 'PPID', null],
        'pengaduan' => ['pengaduan', 'Pengaduan', null],
        'alumni' => ['alumni', 'Layanan Alumni', null],
        'proposal' => ['beranda', 'Tentang Proposal', null],
        'admin-demo' => ['beranda', 'Demo Panel Admin', 'proposal'],
        'privasi' => ['beranda', 'Kebijakan Privasi', null],
        'peta-situs' => ['beranda', 'Peta Situs', null],
    ];

    /** Gambar OG per halaman (1200×630); berita memakai fotonya sendiri. */
    public static function ogImage(?string $override = null): string
    {
        if ($override) {
            return self::url($override);
        }
        $slug = self::PAGES[request()->route()?->getName()][0] ?? 'beranda';

        return self::url("/images/og/{$slug}.jpg");
    }

    /** Daftar [label, url] dari Beranda sampai halaman ini. */
    public static function breadcrumbs(?string $currentLabel = null): array
    {
        $name = request()->route()?->getName();
        if (! $name || $name === 'home' || ! isset(self::PAGES[$name])) {
            return [];
        }

        $trail = [];
        $parent = self::PAGES[$name][2];
        while ($parent) {
            array_unshift($trail, [self::PAGES[$parent][1], self::url(route($parent, [], false))]);
            $parent = self::PAGES[$parent][2];
        }
        array_unshift($trail, ['Beranda', self::url()]);
        $trail[] = [$currentLabel ?: self::PAGES[$name][1], self::canonical()];

        return $trail;
    }

    public static function breadcrumbLd(?string $currentLabel = null): ?array
    {
        $trail = self::breadcrumbs($currentLabel);
        if (! $trail) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($trail)->values()->map(fn ($c, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1],
            ])->all(),
        ];
    }

    public static function schoolLd(array $site): array
    {
        $a = config('sekolah.alamat');

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => ['HighSchool', 'EducationalOrganization'],
            '@id' => self::url().'#sekolah',
            'name' => config('sekolah.identitas.nama'),
            'alternateName' => ['SMAN 1 Kota Mojokerto', 'Smansa'],
            'url' => self::url(),
            'logo' => self::url('/images/logo-smansa.png'),
            'image' => self::url('/images/og/beranda.jpg'),
            'telephone' => config('sekolah.kontak.telepon_link'),
            'email' => $site['email'] ?? config('sekolah.kontak.email'),
            'foundingDate' => config('sekolah.identitas.tahun_berdiri'),
            'identifier' => ['@type' => 'PropertyValue', 'propertyID' => 'NPSN', 'value' => $site['npsn'] ?? config('sekolah.identitas.npsn')],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $a['jalan'].', '.$a['kelurahan'],
                'addressLocality' => $a['kota'],
                'addressRegion' => $a['provinsi'],
                'postalCode' => $a['kode_pos'],
                'addressCountry' => 'ID',
            ],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $a['lat'], 'longitude' => $a['lng']],
            // Tautan medsos contoh tidak dimasukkan ke structured data.
            'sameAs' => Sekolah::sosialIsSample() ? null : (array_values(Sekolah::sosial()) ?: null),
        ]);
    }

    public static function json(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
