<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Support\Sekolah;
use App\Support\Seo;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /** Halaman statis: [route, prioritas, frekuensi]. */
    private const PAGES = [
        ['home', '1.0', 'daily'],
        ['spmb', '0.9', 'weekly'],
        ['berita.index', '0.9', 'daily'],
        ['profil', '0.8', 'monthly'],
        ['akademik', '0.8', 'weekly'],
        ['kesiswaan', '0.8', 'weekly'],
        ['guru', '0.6', 'monthly'],
        ['sarpras', '0.6', 'monthly'],
        ['kontak', '0.7', 'monthly'],
        ['ppid', '0.7', 'monthly'],
        ['pengaduan', '0.5', 'monthly'],
        ['alumni', '0.6', 'monthly'],
    ];

    public function sitemap(): Response
    {
        if (Sekolah::isPrototype()) {
            $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>'."\n";

            return response($xml, 200, [
                'Content-Type' => 'application/xml; charset=UTF-8',
                'X-Robots-Tag' => 'noindex, nofollow',
                'Cache-Control' => 'no-store',
            ]);
        }

        $urls = collect(self::PAGES)->map(fn ($p) => [
            'loc' => Seo::url(route($p[0], [], false)),
            'lastmod' => null,
            'priority' => $p[1],
            'changefreq' => $p[2],
        ]);

        News::published()->orderByDesc('published_at')->get(['slug', 'published_at', 'updated_at'])
            ->each(fn ($n) => $urls->push([
                'loc' => Seo::url(route('berita.show', $n->slug, false)),
                'lastmod' => ($n->updated_at ?? $n->published_at)->toDateString(),
                'priority' => '0.6',
                'changefreq' => 'yearly',
            ]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>'.e($u['loc']).'</loc>'
                .($u['lastmod'] ? '<lastmod>'.$u['lastmod'].'</lastmod>' : '')
                .'<changefreq>'.$u['changefreq'].'</changefreq><priority>'.$u['priority'].'</priority></url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']);
    }

    public function robots(): Response
    {
        if (Sekolah::isPrototype()) {
            // Di mode prototipe jangan blokir halaman publik di robots.txt agar crawler tetap bisa membaca tag noindex.
            $body = implode("\n", [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /api/',
                'Disallow: /cron/',
                'Disallow: /terkirim',
                '',
            ]);

            return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']);
        }

        $body = implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /api/',
            'Disallow: /cron/',
            'Disallow: /terkirim',
            '',
            'Sitemap: '.Seo::url('/sitemap.xml'),
            '',
        ]);

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8', 'Cache-Control' => 'public, max-age=86400']);
    }
}
