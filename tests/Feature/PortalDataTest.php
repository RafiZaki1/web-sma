<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\News;
use App\Models\Setting;
use App\Models\SpmbInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.site_mode' => 'official']);
        $this->seed();
    }

    public function test_correct_npsn_and_district_everywhere(): void
    {
        foreach (['/', '/profil', '/kontak'] as $url) {
            $this->get($url)->assertSee('20534748')->assertDontSee('20534176')->assertDontSee('Kec. Kranggan');
        }
        $this->get('/kontak')->assertSee('Kec. Prajurit Kulon');
    }

    public function test_contact_channels_and_social_slots(): void
    {
        $page = $this->get('/kontak')->assertOk();
        $page->assertSee('href="tel:+62321322735"', false)
            ->assertSee('https://wa.me/6281330243882', false)
            ->assertSee('mailto:smanegeri1mojokerto@gmail.com', false)
            ->assertSee('Senin–Jumat, 07.00–15.00 WIB')
            ->assertDontSee('aria-label="Instagram', false);

        Setting::saveMany(['instagram_url' => 'https://www.instagram.com/contoh']);
        $this->get('/kontak')->assertSee('href="https://www.instagram.com/contoh"', false);
    }

    public function test_old_story_never_becomes_headline(): void
    {
        News::query()->update(['is_featured' => false]);
        News::where('published_at', '<', '2024-01-01')->update(['is_featured' => true]);
        $latest = News::published()->orderByDesc('published_at')->orderByDesc('id')->first();

        $this->assertSame($latest->id, News::headline()->id);
        $this->assertTrue(News::headline()->published_at->year >= 2026);
    }

    public function test_achievements_are_verified_dated_and_newest_first(): void
    {
        $this->assertDatabaseMissing('achievements', ['student_name' => 'Muhammad Rafi Pratama']);
        $this->assertDatabaseMissing('achievements', ['student_name' => 'Nadia Aulia & Dinda Saraswati']);
        $this->assertSame('Tim Voli Putri', Achievement::latestFirst()->first()->student_name);

        $this->get('/kesiswaan')->assertOk()
            ->assertSee('1–4 September 2026')
            ->assertSee('Oktober 2025')
            ->assertSeeInOrder(['Volleyball Tournament', 'Lomba Film Pendek', 'Soekarno Run']);
    }

    public function test_spmb_has_no_fixed_2027_dates_and_shows_last_year(): void
    {
        $this->get('/spmb')->assertOk()
            ->assertDontSee('22 – 25 Juni 2027')
            ->assertSee('Jadwal 2027 menunggu Juknis Dinas Pendidikan Provinsi Jawa Timur')
            ->assertSee('Gambaran jadwal SPMB 2026 (tahun lalu)')
            ->assertSee('11–12 Juni 2026')
            ->assertSee('dapat berubah')
            ->assertSeeInOrder(['Pra-pendaftaran', 'Jalur Domisili', 'Afirmasi, Mutasi, Prestasi', 'daftar ulang']);
    }

    public function test_inquiry_returns_reference_and_honeypot_is_dropped(): void
    {
        $payload = ['name' => 'Budi', 'school_origin' => 'SMPN 1', 'whatsapp' => '081234567890', 'track_interest' => 'Domisili', 'question' => 'Kapan jadwal?'];

        $this->postJson('/api/portal/spmb-inquiry', $payload)->assertCreated()->assertJsonPath('reference', fn ($r) => str_starts_with($r, 'SPMB-'));
        $this->postJson('/api/portal/spmb-inquiry', $payload + ['website' => 'http://spam'])->assertCreated();
        $this->assertSame(1, SpmbInquiry::count());

        $this->postJson('/api/portal/spmb-inquiry', ['whatsapp' => 'abc'] + $payload)->assertUnprocessable()->assertJsonValidationErrors('whatsapp');
    }
}
