<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Support\Sekolah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_buttons_are_disabled_until_urls_are_filled(): void
    {
        $this->seed();

        $this->get('/akademik')->assertOk()
            ->assertSee('Segera hadir')
            ->assertSee('Hubungi TU untuk akses')
            ->assertDontSee('href="#kalender" class="btn', false);

        config(['sekolah.layanan_digital.elearning_url' => 'https://lms.example.sch.id']);
        $this->get('/akademik')->assertSee('href="https://lms.example.sch.id" target="_blank" rel="noopener"', false);
    }

    public function test_downloads_show_real_file_size_or_not_available(): void
    {
        $this->seed();

        $page = $this->get('/akademik')->assertOk();
        $page->assertSee('Belum tersedia')->assertDontSee('1.4 MB')->assertDontSee('2.1 MB');

        $file = public_path('dokumen/_tes-unduhan.pdf');
        @mkdir(dirname($file), 0755, true);
        file_put_contents($file, str_repeat('x', 2048));

        try {
            Document::where('section', 'unduhan')->first()->update(['file_path' => '/dokumen/_tes-unduhan.pdf']);
            $this->get('/akademik')->assertSee('2 KB')->assertSee('href="/dokumen/_tes-unduhan.pdf" class="dl-btn"  download', false);
        } finally {
            @unlink($file);
        }
    }

    public function test_no_cyrillic_typo_on_spmb_page(): void
    {
        $this->seed();

        $html = $this->get('/spmb')->assertOk()->getContent();
        $this->assertDoesNotMatchRegularExpression('/[\x{0400}-\x{04FF}]/u', $html);
    }

    public function test_branded_404_page(): void
    {
        $this->get('/halaman-yang-tidak-ada')->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('name="q"', false)
            ->assertSee('Info SPMB')
            ->assertSee('bottom-nav', false);
    }

    public function test_placeholders_are_never_rendered(): void
    {
        $this->seed();

        foreach (['/', '/profil', '/akademik', '/kontak', '/spmb', '/kesiswaan', '/berita'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('[[ISI', false);
        }
        $this->assertNotEmpty(Sekolah::placeholders());
    }
}
