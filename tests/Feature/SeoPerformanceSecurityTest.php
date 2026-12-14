<?php

namespace Tests\Feature;

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoPerformanceSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_render_canonical_og_twitter_and_school_jsonld(): void
    {
        config(['app.url' => 'https://sman1mojokerto.sch.id', 'app.site_mode' => 'official']);
        $this->seed();

        $html = $this->get('/profil')->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="https://sman1mojokerto.sch.id/profil">', $html);
        $this->assertStringContainsString('property="og:image" content="https://sman1mojokerto.sch.id/images/og/profil.jpg"', $html);
        $this->assertStringContainsString('name="twitter:card" content="summary_large_image"', $html);
        $this->assertStringContainsString('"@type":["HighSchool","EducationalOrganization"]', $html);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $html);
        $this->assertFileExists(public_path('images/og/profil.jpg'));
    }

    public function test_news_detail_renders_article_jsonld_and_og_image(): void
    {
        config(['app.url' => 'https://sman1mojokerto.sch.id', 'app.site_mode' => 'official']);
        $this->seed();

        $news = News::published()->firstOrFail();
        $html = $this->get(route('berita.show', $news->slug))->assertOk()->getContent();

        $this->assertStringContainsString('property="og:type" content="article"', $html);
        $this->assertStringContainsString('"@type":"NewsArticle"', $html);
        $this->assertStringContainsString(e($news->excerpt), $html);
    }

    public function test_sitemap_and_robots_txt_are_served_dynamically(): void
    {
        config(['app.url' => 'https://sman1mojokerto.sch.id', 'app.site_mode' => 'official']);
        $this->seed();

        $news = News::published()->firstOrFail();

        $sitemap = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->getContent();

        $this->assertStringContainsString('<loc>https://sman1mojokerto.sch.id/</loc>', $sitemap);
        $this->assertStringContainsString('<loc>https://sman1mojokerto.sch.id/spmb</loc>', $sitemap);
        $this->assertStringNotContainsString('<loc>https://sman1mojokerto.sch.id/ppid</loc>', $sitemap);
        $this->assertStringContainsString('<loc>https://sman1mojokerto.sch.id/berita/'.$news->slug.'</loc>', $sitemap);

        $robots = $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->getContent();

        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Sitemap: https://sman1mojokerto.sch.id/sitemap.xml', $robots);
        $this->assertFileDoesNotExist(public_path('robots.txt'));
    }

    public function test_security_headers_are_attached_to_responses(): void
    {
        $res = $this->get('/')->assertOk();

        $res->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');

        if (! is_file(public_path('hot'))) {
            $csp = (string) $res->headers->get('Content-Security-Policy');
            $this->assertStringContainsString("default-src 'self'", $csp);
            $this->assertStringContainsString("object-src 'none'", $csp);
        }
    }

    public function test_fonts_and_hero_images_are_self_hosted_without_external_google_fonts(): void
    {
        $this->seed();
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('fonts.googleapis.com', $html);
        $this->assertStringNotContainsString('fonts.gstatic.com', $html);
        $this->assertStringContainsString('/fonts/plus-jakarta-sans.woff2', $html);
        $this->assertStringContainsString('/fonts/bricolage-grotesque.woff2', $html);
        $this->assertStringContainsString('/images/hero/smansa-hero-1920.webp', $html);

        $this->assertFileExists(public_path('fonts/plus-jakarta-sans.woff2'));
        $this->assertFileExists(public_path('fonts/bricolage-grotesque.woff2'));
        $this->assertFileExists(public_path('images/hero/smansa-hero-1280.webp'));
    }
}
