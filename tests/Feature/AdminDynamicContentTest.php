<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\News;
use App\Models\Setting;
use App\Models\SpmbInquiry;
use App\Models\SpmbTrack;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminDynamicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_admin_screen_renders(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/admin', '/admin/akun', '/admin/berita', '/admin/berita/create', '/admin/pengaturan', '/admin/prestasi', '/admin/prestasi/tambah',
                  '/admin/agenda', '/admin/galeri', '/admin/ekskul', '/admin/jalur-spmb', '/admin/jalur-spmb/tambah', '/admin/inbox-spmb'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/inbox-spmb/tambah')->assertNotFound();
        $this->get('/admin/tidak-ada')->assertNotFound();
    }

    public function test_achievement_crud_shows_on_public_page(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/prestasi', [
            'title' => 'Lomba Robotik Jatim', 'student_name' => 'Tim Robotik', 'rank' => 1, 'medal_label' => 'Juara 1',
            'level' => 'Provinsi', 'category' => 'Akademik', 'year' => 2026, 'image_url' => 'https://example.com/a.jpg',
        ])->assertRedirect('/admin/prestasi');

        $this->get('/prestasi')->assertSee('Lomba Robotik Jatim');

        $id = Achievement::firstOrFail()->id;
        $this->put("/admin/prestasi/{$id}", [
            'title' => 'Lomba Robotik Nasional', 'student_name' => 'Tim Robotik', 'rank' => 2, 'medal_label' => 'Juara 2',
            'level' => 'Nasional', 'category' => 'Akademik', 'year' => 2026,
        ])->assertRedirect('/admin/prestasi');
        $this->assertSame('https://example.com/a.jpg', Achievement::find($id)->image_url);

        $this->delete("/admin/prestasi/{$id}")->assertRedirect();
        $this->assertSame(0, Achievement::count());
    }

    public function test_spmb_requirements_are_saved_as_list_and_inbox_status_updates(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/jalur-spmb', [
            'code' => 'uji', 'name' => 'Jalur Uji', 'quota_percent' => 10, 'quota_seats' => 20, 'schedule' => 'Juni',
            'min_score_info' => 'Nilai', 'description' => 'Desk', 'requirements' => "KK asli\n\nIjazah\n",
        ])->assertRedirect();
        $this->assertSame(['KK asli', 'Ijazah'], SpmbTrack::where('code', 'uji')->first()->requirements);

        $inq = SpmbInquiry::create(['name' => 'Budi', 'school_origin' => 'SMPN 1', 'whatsapp' => '0812', 'track_interest' => 'domisili', 'question' => 'Kapan?']);
        $this->put("/admin/inbox-spmb/{$inq->id}", ['status' => 'Selesai', 'name' => 'diubah'])->assertRedirect();
        $this->assertSame('Selesai', $inq->fresh()->status);
        $this->assertSame('Budi', $inq->fresh()->name);
    }

    public function test_settings_drive_public_pages(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put('/admin/pengaturan', [
            'principal_name' => 'Kepala Uji Coba',
            'instagram_url' => 'https://instagram.com/smansa_uji',
        ])->assertRedirect();

        $this->get('/admin/link-spmb')->assertOk()->assertSee('Info, Jadwal');
        $this->put('/admin/link-spmb', [
            'spmb_tahun' => '2027',
            'spmb_tahun_ajaran' => '2027/2028',
            'spmb_daya_tampung' => '320',
            'spmb_rombel' => '10',
            'spmb_daya_tampung_tahun' => 'TA 2026/2027',
            'spmb_status_jadwal' => 'Berdasarkan juknis 2026',
            'spmb_portal_url' => 'https://spmbjatim.net/portal-2027',
            'spmb_daftar_url' => 'https://spmbjatim.net/daftar-pin',
        ])->assertRedirect();

        $this->assertSame('Kepala Uji Coba', Setting::get('principal_name'));
        $this->get('/profil')->assertSee('Kepala Uji Coba');
        $this->get('/')->assertSee('https://instagram.com/smansa_uji', false);
        $this->get('/spmb')
            ->assertOk()
            ->assertSee('Tautan Resmi SPMB Jawa Timur')
            ->assertSee('https://spmbjatim.net/portal-2027', false)
            ->assertSee('https://spmbjatim.net/daftar-pin', false);
    }

    public function test_hidden_news_is_not_public(): void
    {
        News::create(['title' => 'Rahasia', 'slug' => 'rahasia', 'excerpt' => 'x', 'content' => 'x', 'image_url' => 'x', 'published_at' => now(), 'is_published' => false]);

        $this->get('/berita/rahasia')->assertNotFound();
        $this->get('/berita')->assertDontSee('Rahasia');
    }

    public function test_import_adds_relevant_news_and_skips_duplicates_and_other_schools(): void
    {
        $date = now()->subDays(2)->toRfc2822String();
        $item = fn ($title, $link, $source = 'Radar Mojokerto') => "<item><title>{$title}</title><link>{$link}</link><pubDate>{$date}</pubDate><source url=\"https://x\">{$source}</source></item>";

        Http::fake([
            'sman1mojokerto.sch.id/*' => Http::response('<?xml version="1.0"?><rss xmlns:content="http://purl.org/rss/1.0/modules/content/"><channel>'
                ."<item><title>Upacara Hari Guru di Smansa</title><link>https://sman1mojokerto.sch.id/hari-guru</link><pubDate>{$date}</pubDate>"
                .'<description>Upacara hari guru</description><content:encoded><![CDATA[<p onclick="x()">Isi lengkap</p><img src="https://sman1mojokerto.sch.id/a.jpg"><script>bad()</script>]]></content:encoded></item>'
                .'</channel></rss>'),
            'news.google.com/*' => Http::response('<?xml version="1.0"?><rss><channel>'
                .$item('SMAN 1 Kota Mojokerto Juara Debat Jatim - Radar Mojokerto', 'https://g/1')
                .$item('Siswi SMAN 1 Sooko Mojokerto Jadi Duta', 'https://g/2')
                .$item('Biaya Sekolah di Mojokerto Naik - detikNews', 'https://g/3', 'detikNews')
                .'</channel></rss>'),
        ]);

        $this->artisan('news:import')->assertSuccessful();

        $this->assertSame(2, News::count());
        $school = News::where('source_url', 'https://sman1mojokerto.sch.id/hari-guru')->firstOrFail();
        $this->assertSame('https://sman1mojokerto.sch.id/a.jpg', $school->image_url);
        $this->assertStringNotContainsString('script', $school->content);
        $this->assertStringNotContainsString('onclick', $school->content);

        $media = News::where('source_url', 'https://g/1')->firstOrFail();
        $this->assertSame('SMAN 1 Kota Mojokerto Juara Debat Jatim', $media->title);
        $this->assertSame('Prestasi', $media->category);
        $this->assertSame('Radar Mojokerto', $media->author);

        $this->artisan('news:import')->assertSuccessful();
        $this->assertSame(2, News::count());
    }
}
