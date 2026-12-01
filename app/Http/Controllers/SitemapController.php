<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Support\PageIndex;
use App\Support\Seo;
use Illuminate\Http\Response;

/**
 * sitemap.xml dan robots.txt. Daftar halaman diambil dari App\Support\PageIndex.
 * Di mode prototipe sitemap tetap lengkap; pengindeksan dicegah lewat meta/X-Robots-Tag noindex.
 */
class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect(PageIndex::all())
            ->filter(fn ($p) => ! $p['is_section'] && $p['priority'] !== null)
            ->map(fn ($p) => [
                'loc' => Seo::url($p['url']),
                'lastmod' => null,
                'priority' => $p['priority'],
                'changefreq' => (float) $p['priority'] >= 0.9 ? 'daily' : ((float) $p['priority'] >= 0.7 ? 'weekly' : 'monthly'),
            ])
            ->values();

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
        $body = implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /admin-demo',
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
