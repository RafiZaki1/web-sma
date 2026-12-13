<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\QuestionBoxMessage;
use App\Models\User;
use App\Support\Sekolah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqAndVideoProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_video_below_news_and_keeps_faq_off_landing(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeInOrder(['Kabar dari Smansa', 'Mengenal Lebih Dekat Profil SMAN 1 Kota Mojokerto'])
            ->assertSee('https://www.youtube-nocookie.com/embed/nMkRdiLYahs?rel=0', false)
            ->assertDontSee('id="faq"', false)
            ->assertSee('Menu Utama')
            ->assertSee('Aplikasi Siswa')
            ->assertSee('Informasi Kontak')
            ->assertSee('Lokasi Sekolah');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString('https://www.youtube-nocookie.com', $csp);
        $this->assertStringContainsString('https://www.youtube.com', $csp);
    }

    public function test_dedicated_faq_page_renders_seeded_faqs_and_cta_to_kotak_pertanyaan(): void
    {
        $this->get('/faq')
            ->assertOk()
            ->assertSee('Pertanyaan yang')
            ->assertSee('Sering Diajukan')
            ->assertSee('Kurikulum Merdeka')
            ->assertSee('spmbjatim.net')
            ->assertSee('Jangan Ragu untuk Bertanya')
            ->assertSee('/kotak-pertanyaan', false);
    }

    public function test_kotak_pertanyaan_saves_message_and_appears_in_admin_inbox(): void
    {
        $admin = User::factory()->create();

        $this->get('/kotak-pertanyaan')
            ->assertOk()
            ->assertSee('Ajukan Pertanyaan')
            ->assertSee('Beri Masukan &amp; Saran', false)
            ->assertSee('Informasi Kontak');

        $this->post('/kotak-pertanyaan', [
            'type' => 'pertanyaan',
            'name' => 'Budi Santoso',
            'whatsapp' => '081234567890',
            'email' => 'budi@contoh.com',
            'category' => 'Pendaftaran SPMB',
            'message' => 'Apakah jalur prestasi non akademik menerima sertifikat tingkat kota?',
        ])->assertRedirect('/kotak-pertanyaan');

        $msg = QuestionBoxMessage::where('email', 'budi@contoh.com')->firstOrFail();
        $this->assertStringStartsWith('TNY-', $msg->ticket);

        $this->actingAs($admin)->get('/admin/kotak-pertanyaan')
            ->assertOk()
            ->assertSee($msg->ticket)
            ->assertSee('Budi Santoso');
    }

    public function test_admin_can_crud_faqs_and_visibility_controls_public_faq_page(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/admin/faq')->assertOk()->assertSee('Tanya Jawab (FAQ)');
        $this->actingAs($admin)->get('/admin/faq/tambah')->assertOk()->assertDontSee('Urutan tampil');

        $this->actingAs($admin)->post('/admin/faq', [
            'category' => 'Pendaftaran SPMB',
            'question' => 'Apakah ada biaya pendaftaran SPMB di SMAN 1 Kota Mojokerto?',
            'answer' => 'Pendaftaran SPMB negeri di Jawa Timur tidak dipungut biaya.',
            'is_published' => '1',
        ])->assertRedirect('/admin/faq');

        $this->get('/faq')
            ->assertOk()
            ->assertSee('Apakah ada biaya pendaftaran SPMB di SMAN 1 Kota Mojokerto?')
            ->assertSee('Pendaftaran SPMB negeri di Jawa Timur tidak dipungut biaya.');

        $faq = Faq::where('question', 'Apakah ada biaya pendaftaran SPMB di SMAN 1 Kota Mojokerto?')->firstOrFail();

        $this->actingAs($admin)->put("/admin/faq/{$faq->id}", [
            'category' => 'Pendaftaran SPMB',
            'question' => $faq->question,
            'answer' => $faq->answer,
            'is_published' => '0',
        ])->assertRedirect('/admin/faq');

        $this->get('/faq')
            ->assertOk()
            ->assertDontSee('Apakah ada biaya pendaftaran SPMB di SMAN 1 Kota Mojokerto?');
    }

    public function test_admin_can_update_and_toggle_home_video_profile(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/admin/beranda')
            ->assertOk()
            ->assertSee('Video Profil Sekolah (Beranda)');

        $this->actingAs($admin)->put('/admin/beranda', [
            'hero_title' => 'Smansa pasti bisa.',
            'hero_subtitle' => 'Sekolah unggulan di Kota Mojokerto.',
            'hero_stamp_show' => '1',
            'home_video_enabled' => '1',
            'home_video_badge' => 'Profil Resmi',
            'home_video_title' => 'Profil SMAN 1 Mojokerto 2026',
            'home_video_description' => 'Cuplikan suasana belajar dan prestasi siswa.',
            'home_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'home_video_channel' => 'SMANSA TV Official',
            'home_video_caption' => 'YouTube Resmi · HD',
        ])->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Profil SMAN 1 Mojokerto 2026')
            ->assertSee('SMANSA TV Official')
            ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?rel=0', false);

        $this->actingAs($admin)->put('/admin/beranda', [
            'hero_title' => 'Smansa pasti bisa.',
            'hero_subtitle' => 'Sekolah unggulan di Kota Mojokerto.',
            'hero_stamp_show' => '1',
            'home_video_enabled' => '0',
        ])->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="video-profil"', false);
    }

    public function test_youtube_embed_parser_supports_common_url_formats(): void
    {
        $this->assertSame('https://www.youtube-nocookie.com/embed/nMkRdiLYahs?rel=0', Sekolah::youtubeEmbedUrl('https://youtu.be/nMkRdiLYahs'));
        $this->assertSame('https://www.youtube-nocookie.com/embed/nMkRdiLYahs?rel=0', Sekolah::youtubeEmbedUrl('https://www.youtube.com/watch?v=nMkRdiLYahs&t=10s'));
        $this->assertSame('https://www.youtube-nocookie.com/embed/nMkRdiLYahs?rel=0', Sekolah::youtubeEmbedUrl('https://www.youtube.com/shorts/nMkRdiLYahs'));
        $this->assertSame('https://www.youtube-nocookie.com/embed/nMkRdiLYahs?rel=0', Sekolah::youtubeEmbedUrl('https://www.youtube.com/embed/nMkRdiLYahs'));
        $this->assertNull(Sekolah::youtubeEmbedUrl('https://example.com/not-youtube'));
    }
}
