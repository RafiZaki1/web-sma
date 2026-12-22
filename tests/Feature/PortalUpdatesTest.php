<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\News;
use App\Models\Setting;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalUpdatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_bk_card_is_in_kesiswaan_not_akademik(): void
    {
        $this->get('/akademik')->assertOk()->assertDontSee('Konseling Studi');
        $this->get('/kesiswaan')->assertOk()->assertSee('Konseling Studi')->assertSee('Bimbingan Konseling');

        Setting::saveMany(['service_konseling' => '0']);
        $this->get('/kesiswaan')->assertOk()->assertDontSee('Konseling Studi');
    }

    public function test_admin_can_toggle_graduation_print_button(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->put('/admin/kelulusan/pengaturan', [
            'show_kelulusan' => '1',
            'kelulusan_show_print' => '0',
            'kelulusan_title' => 'Cek Kelulusan Siswa',
            'kelulusan_year' => '2025/2026',
            'kelulusan_note' => 'Catatan',
        ])->assertRedirect();

        $this->assertSame('0', Setting::get('kelulusan_show_print'));
        $this->get('/pengumuman')->assertOk()->assertSee('"showPrint":false', false);

        $this->actingAs($admin)->put('/admin/kelulusan/pengaturan', [
            'show_kelulusan' => '1',
            'kelulusan_show_print' => '1',
            'kelulusan_title' => 'Cek Kelulusan Siswa',
            'kelulusan_year' => '2025/2026',
            'kelulusan_note' => 'Catatan',
        ])->assertRedirect();

        $this->assertSame('1', Setting::get('kelulusan_show_print'));
        $this->get('/pengumuman')->assertOk()->assertSee('"showPrint":true', false);
    }

    public function test_hero_stamp_supports_custom_links_and_deactivation(): void
    {
        $admin = User::factory()->create();

        // Aktifkan link baru Portal SPMB Jatim dan nonaktifkan link lama /spmb
        $this->actingAs($admin)->put('/admin/beranda', [
            'hero_title' => 'Smansa pasti bisa.',
            'hero_subtitle' => 'Deskripsi sekolah.',
            'hero_stamp_show' => '1',
            'hero_stamp_top' => 'Pendaftaran',
            'hero_stamp_main' => 'SPMB 2027',
            'hero_stamp_bottom' => 'segera dibuka',
            'stamp_links' => [
                ['label' => 'Halaman SPMB Sekolah', 'url' => '/spmb', 'active' => '0'],
                ['label' => 'Portal SPMB Jatim', 'url' => 'https://spmbjatim.net/', 'active' => '1'],
            ],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/')->assertOk()->assertSee('href="https://spmbjatim.net/"', false);

        // Nonaktifkan semua link -> stempel tetap tampil tapi tidak mengarah ke link
        $this->actingAs($admin)->put('/admin/beranda', [
            'hero_title' => 'Smansa pasti bisa.',
            'hero_subtitle' => 'Deskripsi sekolah.',
            'hero_stamp_show' => '1',
            'stamp_links' => [
                ['label' => 'Halaman SPMB Sekolah', 'url' => '/spmb', 'active' => '0'],
                ['label' => 'Portal SPMB Jatim', 'url' => 'https://spmbjatim.net/', 'active' => '0'],
            ],
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/')->assertOk()
            ->assertSee('<div class="stamp" role="note"', false)
            ->assertDontSee('href="https://spmbjatim.net/"', false);
    }

    public function test_admin_can_toggle_guru_card_zoom_button(): void
    {
        $admin = User::factory()->create();
        Teacher::create([
            'name' => 'Drs. Budi Santoso',
            'role' => 'Guru Matematika',
            'staff_type' => 'pendidik',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->get('/guru')->assertOk()
            ->assertSee('data-staff-zoom', false)
            ->assertSee('id="staff-zoom-modal"', false);

        $this->actingAs($admin)->patch('/admin/guru-zoom-visibilitas', ['guru_zoom_enabled' => '0'])
            ->assertRedirect()->assertSessionHas('status');

        $this->get('/guru')->assertOk()
            ->assertDontSee('data-staff-zoom', false)
            ->assertDontSee('id="staff-zoom-modal"', false);

        $this->actingAs($admin)->patch('/admin/guru-zoom-visibilitas', ['guru_zoom_enabled' => '1'])
            ->assertRedirect()->assertSessionHas('status');

        $this->get('/guru')->assertOk()->assertSee('data-staff-zoom', false);
    }

    public function test_news_opens_full_article_directly_without_read_more_step(): void
    {
        $longBody = '<p>Paragraf pembuka yang lengkap dan panjang untuk memastikan tidak terpotong di 260 karakter. '.str_repeat('Detail kegiatan siswa SMAN 1 Kota Mojokerto sangat lengkap. ', 8).'</p>';
        $news = News::create([
            'title' => 'Berita Lengkap Langsung',
            'slug' => 'berita-lengkap-langsung',
            'category' => 'Sekolah',
            'source' => 'manual',
            'excerpt' => 'Ringkasan singkat berita sekolah.',
            'content' => $longBody,
            'image_url' => '/images/logo-smansa.png',
            'author' => 'Humas',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get('/berita/'.$news->slug)
            ->assertOk()
            ->assertSee('Detail kegiatan siswa SMAN 1 Kota Mojokerto sangat lengkap.')
            ->assertDontSee('Baca selengkapnya')
            ->assertDontSee('/selengkapnya', false);

        $this->get('/berita/'.$news->slug.'/selengkapnya')
            ->assertRedirect(route('berita.show', $news->slug));
    }

    public function test_mobile_header_uses_dropdown_and_sejarah_opens_from_top(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $mobileNav = explode('id="mobileNav"', $html)[1] ?? '';

        $this->assertStringContainsString('class="mobile-drop-toggle', $mobileNav);
        $this->assertStringContainsString('id="mobile-sub-', $mobileNav);
        $this->assertStringContainsString('hidden', $mobileNav);
        $this->assertStringNotContainsString("history.scrollRestoration = 'manual'", $html);
        $this->assertStringNotContainsString('window.scrollTo', $html);

        $sejarah = MenuItem::where('label', 'Sejarah')->firstOrFail();
        $this->assertSame(route('profil'), $sejarah->href());
        $this->assertStringNotContainsString('#sejarah', $sejarah->href());

        foreach (['Visi & Misi', 'Struktur Organisasi', 'Data Kependidikan'] as $label) {
            $item = MenuItem::where('label', $label)->first();
            if ($item) {
                $this->assertStringNotContainsString('#', $item->href());
            }
        }
    }

    public function test_berita_paginates_at_twenty_per_page_across_all_news(): void
    {
        $rows = [];
        for ($i = 1; $i <= 100; $i++) {
            $rows[] = [
                'title' => "Berita Uji #{$i}",
                'slug' => "berita-uji-{$i}",
                'category' => 'Sekolah',
                'source' => 'manual',
                'excerpt' => 'Ringkasan',
                'content' => '<p>Isi</p>',
                'image_url' => '/images/logo-smansa.png',
                'author' => 'Humas',
                'is_featured' => false,
                'is_published' => true,
                'views' => 0,
                'published_at' => now()->subMinutes($i),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        News::insert($rows);

        $page1 = $this->get('/berita')->assertOk();
        $page1->assertSee('Berita Uji #1')
            ->assertSee('Berita Uji #20')
            ->assertSee('class="news-pagination"', false)
            ->assertDontSee('20 per halaman')
            ->assertDontSee('Berita Uji #21<', false);

        $this->get('/berita?halaman=5')->assertOk()
            ->assertSee('Berita Uji #81')
            ->assertSee('Berita Uji #100')
            ->assertSee('class="news-page-btn is-active"', false);
    }

    public function test_legacy_school_site_news_hides_source_labels(): void
    {
        $legacy = News::create([
            'title' => 'Berita Dari Situs Lama',
            'slug' => 'berita-dari-situs-lama',
            'category' => 'Akademik',
            'source' => 'manual',
            'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/contoh/',
            'excerpt' => 'Ringkasan berita lama.',
            'content' => '<p>Isi lengkap berita lama.</p><p><em>Sumber: <a href="https://sman1mojokerto.sch.id/uncategorized/contoh/" target="_blank" rel="noopener">SMAN 1 Kota Mojokerto</a></em></p>',
            'image_url' => '/images/logo-smansa.png',
            'author' => 'Tim Humas Smansa',
            'is_featured' => false,
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get('/berita/'.$legacy->slug)
            ->assertOk()
            ->assertSee('Berita Dari Situs Lama')
            ->assertSee('Isi lengkap berita lama.')
            ->assertDontSee('Situs resmi SMAN 1 Kota Mojokerto')
            ->assertDontSee('Redaksi Humas')
            ->assertDontSee('Baca artikel asli')
            ->assertDontSee('Baca di sumber');

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Dari Situs Lama')
            ->assertDontSee('<span class="src manual">Berita Sekolah</span>', false);

        $this->get('/profil')
            ->assertOk()
            ->assertDontSee('dokumen profil SMAN 1 Kota Mojokerto')
            ->assertDontSee('sman1mojokerto.sch.id/visi-misi')
            ->assertSee('Wikipedia: SMA Negeri 1 Mojokerto')
            ->assertSee('Radar Mojokerto');

        $this->get('/guru')
            ->assertOk()
            ->assertDontSee('Data Pendidik situs sekolah');
    }

    public function test_admin_dashboard_uses_jakarta_wib_timezone(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));

        $admin = User::factory()->create();
        $nowWib = now('Asia/Jakarta')->locale('id');
        $hour = (int) $nowWib->format('G');
        $expectedGreet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee($nowWib->translatedFormat('l, d F Y'))
            ->assertSee($expectedGreet)
            ->assertSee('WIB');
    }

    public function test_guru_and_tendik_limit_initial_visible_cards_to_twenty_with_pagination(): void
    {
        for ($i = 1; $i <= 25; $i++) {
            Teacher::create([
                'name' => sprintf('Pendidik %02d', $i),
                'role' => 'Guru Matematika',
                'staff_type' => 'pendidik',
                'is_active' => true,
                'sort_order' => $i,
            ]);
            Teacher::create([
                'name' => sprintf('Tendik %02d', $i),
                'role' => 'Staf TU',
                'staff_type' => 'tendik',
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }

        $html = $this->get('/guru')->assertOk()
            ->assertSee('Pendidik 20')
            ->assertSee('Tendik 20')
            ->assertSee('data-staff-pagination', false)
            ->getContent();

        $this->assertSame(10, preg_match_all('/<li class="guru-item"[^>]*\bhidden\b/', $html));
    }
}
