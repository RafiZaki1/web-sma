<?php

namespace Tests\Feature;

use App\Models\Agenda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiTechnicalTest extends TestCase
{
    use RefreshDatabase;

    public function test_dates_are_indonesian_and_agenda_shows_year_grouped_by_month(): void
    {
        $this->seed();
        Agenda::query()->delete();
        Agenda::create(['title' => 'Rapat Desember', 'event_date' => now()->addYear()->setDate(now()->year + 1, 12, 5), 'time_range' => '08.00', 'location' => 'Aula', 'category' => 'Akademik']);
        Agenda::create(['title' => 'Kegiatan Mei', 'event_date' => now()->addYear()->setDate(now()->year + 1, 5, 2), 'time_range' => '08.00', 'location' => 'Aula', 'category' => 'Akademik']);
        $year = now()->year + 1;

        $this->get('/pengumuman')->assertOk()
            ->assertSeeInOrder(["Mei {$year}", 'Kegiatan Mei', "Desember {$year}", 'Rapat Desember'])
            ->assertSee("Des {$year}")
            ->assertDontSee('Dec')->assertDontSee('May ');
    }

    public function test_statistics_are_rendered_with_real_numbers_and_sources(): void
    {
        $this->seed();

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/data-count="88"[^>]*>88</', $html);
        $this->assertStringContainsString('Data 2025', $html);
        $this->assertStringNotContainsString('1.080', $html);
    }

    public function test_reveal_animation_never_hides_content_without_js(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));
        $this->assertStringNotContainsString('.js [data-reveal]', $css);
        $this->assertStringContainsString('.js-reveal [data-reveal]', $css);
        $this->assertStringContainsString("classList.add('js-reveal')", file_get_contents(resource_path('js/app.js')));
    }

    public function test_ticker_has_pause_button_and_hidden_duplicate(): void
    {
        $this->seed();

        $this->get('/')->assertSee('class="marquee-pause"', false)
            ->assertSee('<ul class="ticker-list"  aria-hidden="true" >', false)
            ->assertSee('tabindex="-1"', false);
    }

    public function test_content_islands_have_server_rendered_fallback(): void
    {
        $this->seed();

        $this->get('/berita')
            ->assertSee('Torehkan Rentetan Prestasi')
            ->assertSee('<div class="gallery"><figure', false);
        $this->get('/prestasi')->assertSee('Volleyball Tournament');
        $this->get('/')
            ->assertSee('<div class="gallery"><figure', false);
        $this->get('/kontak')->assertSee('denah-sman1-mojokerto.jpg', false);
    }
}
