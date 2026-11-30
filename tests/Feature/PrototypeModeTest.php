<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Complaint;
use App\Models\InformationRequest;
use App\Models\SpmbInquiry;
use App\Models\TracerResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrototypeModeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_default_site_mode_is_prototype_with_banner_noindex_and_no_official_claims(): void
    {
        $this->assertSame('prototype', config('app.site_mode'));

        foreach (['/', '/profil', '/akademik', '/kesiswaan', '/guru', '/berita', '/spmb', '/kontak', '/ppid', '/pengaduan', '/layanan-alumni', '/sarana-prasarana'] as $url) {
            $res = $this->get($url)->assertOk();
            $res->assertHeader('X-Robots-Tag', 'noindex, nofollow');

            $html = $res->getContent();
            $this->assertStringContainsString('Prototipe untuk presentasi. Bukan situs resmi SMAN 1 Kota Mojokerto.', $html);
            $this->assertStringContainsString('https://sman1mojokerto.sch.id/', $html);
            $this->assertStringContainsString('<meta name="robots" content="noindex, nofollow">', $html);
            $this->assertStringContainsString('property="og:site_name" content="Prototipe — SMAN 1 Kota Mojokerto"', $html);
            $this->assertStringContainsString('/images/og/prototype.jpg', $html);
            $this->assertStringNotContainsString('Website resmi', $html);
            $this->assertStringNotContainsString('portal resmi', $html);
            $this->assertStringNotContainsString('Kontak resmi', $html);
            $this->assertStringNotContainsString('Identitas resmi', $html);
            $this->assertStringNotContainsString('Hak cipta dilindungi', $html);
            $this->assertStringNotContainsString('wa.me/', $html);
        }
    }

    public function test_robots_allows_crawling_so_noindex_can_be_read_in_prototype_mode(): void
    {
        $robots = $this->get('/robots.txt')->assertOk()->getContent();
        $this->assertStringNotContainsString("Disallow: /\n", $robots);
        $this->assertStringNotContainsString('Sitemap:', $robots);
    }

    public function test_forms_are_disabled_in_ui_and_rejected_on_server_in_prototype_mode(): void
    {
        $this->get('/ppid')->assertOk()->assertSee('Mode prototipe:')->assertSee('<fieldset class="proto-fieldset" disabled>', false);
        $this->get('/pengaduan')->assertOk()
            ->assertSee('Prototipe ini tidak menerima atau memproses laporan apa pun')
            ->assertSee('guru BK')
            ->assertSee('wali kelas')
            ->assertSee('orang dewasa tepercaya');

        $this->post('/ppid', ['name' => 'A', 'email' => 'a@b.co', 'details' => 'x', 'purpose' => 'y'])->assertSessionHasErrors('form');
        $this->post('/pengaduan', ['category' => 'lainnya', 'body' => 'Uji'])->assertSessionHasErrors('form');
        $this->post('/layanan-alumni/tracer-study', ['name' => 'A', 'graduation_year' => 2024, 'status' => 'Kuliah'])->assertSessionHasErrors('form');
        $this->postJson('/api/portal/spmb-inquiry', [
            'name' => 'Budi', 'school_origin' => 'SMPN 1', 'whatsapp' => '081234567890', 'track_interest' => 'Domisili', 'question' => 'Tanya',
        ])->assertStatus(503);

        $this->assertSame(0, InformationRequest::count());
        $this->assertSame(0, Complaint::count());
        $this->assertSame(0, TracerResponse::count());
        $this->assertSame(0, SpmbInquiry::count());
    }

    public function test_principal_welcome_uses_neutral_placeholder_without_attribution(): void
    {
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Contoh teks sambutan, menunggu naskah sekolah.', $home);
        $this->assertStringNotContainsString('Kami ingin setiap siswa pulang dari Smansa', $home);

        $profil = $this->get('/profil')->assertOk()->getContent();
        $this->assertStringContainsString('Contoh teks sambutan, menunggu naskah sekolah.', $profil);
        $this->assertStringNotContainsString('Selamat datang di portal resmi', $profil);
    }

    public function test_unverified_agendas_and_p5_are_hidden_and_search_skips_past_agendas(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Agenda menunggu konfirmasi sekolah.')
            ->assertDontSee('Penilaian Akhir Semester (PAS) Ganjil')
            ->assertDontSee('Pengambilan PIN SPMB 2027');

        $this->get('/akademik')->assertOk()
            ->assertSee('Agenda menunggu konfirmasi sekolah.')
            ->assertDontSee('Gelar Karya P5')
            ->assertDontSee('Pengambilan PIN SPMB 2027');

        Agenda::create([
            'title' => 'Agenda Lewat Terverifikasi',
            'event_date' => now()->subDays(5),
            'time_range' => '08.00',
            'location' => 'Aula',
            'category' => 'Akademik',
            'is_published' => true,
        ]);

        $search = $this->getJson('/api/portal/search?q=Agenda')->assertOk()->json('agendas');
        $this->assertSame([], $search);
    }

    public function test_serdik_100_percent_claims_are_removed_across_pages(): void
    {
        foreach (['/', '/profil', '/guru'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('bersertifikat pendidik', $html);
            $this->assertStringNotContainsString('Serdik', $html);
        }
    }

    public function test_optional_demo_access_password_protects_prototype_when_configured(): void
    {
        config(['app.demo_access.user' => 'penguji', 'app.demo_access.password' => 'rahasia-demo']);

        $this->get('/')->assertStatus(401);
        $this->withHeaders([
            'Authorization' => 'Basic '.base64_encode('penguji:rahasia-demo'),
        ])->get('/')->assertOk();
    }
}
