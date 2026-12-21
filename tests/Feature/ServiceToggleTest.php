<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceToggleTest extends TestCase
{
    use RefreshDatabase;

    private function switchServices(string $elearning, string $cbt, string $konseling): void
    {
        $this->save([
            'service_elearning' => $elearning, 'service_cbt' => $cbt, 'service_konseling' => $konseling,
        ]);
    }

    private function save(array $switches): void
    {
        $this->actingAs(User::factory()->create())->put('/admin/tampilan', $switches)->assertSessionHasNoErrors();
    }

    public function test_calendar_and_download_boxes_can_be_hidden_from_the_homepage(): void
    {
        $this->save(['show_kalender' => '0']);
        $this->get('/')->assertSee('--quick-count: 3', false)->assertDontSee('<b>Kalender akademik</b>', false)->assertSee('<b>Unduhan</b>', false);
        $this->get('/pengumuman')->assertSee('id="kalender"', false);

        $this->save(['show_unduhan' => '0']);
        $this->get('/')->assertSee('--quick-count: 2', false)->assertDontSee('<b>Unduhan</b>', false);
        $this->get('/akademik')->assertSee('Pusat Unduhan');
    }

    public function test_homepage_shortcut_bar_disappears_when_every_box_is_off(): void
    {
        $this->save(['service_elearning' => '0', 'service_cbt' => '0', 'show_kalender' => '0', 'show_unduhan' => '0']);

        $this->get('/')->assertOk()->assertDontSee('class="quick"', false);
    }

    public function test_switches_live_on_their_own_admin_page(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/tampilan')->assertOk()->assertSee('name="show_kalender"', false)->assertSee('name="service_cbt"', false);
        $this->get('/admin/pengaturan')->assertOk()->assertDontSee('name="show_kalender"', false)->assertDontSee('name="service_cbt"', false);
    }

    public function test_all_services_are_shown_by_default(): void
    {
        $this->get('/')->assertSee('--quick-count: 4', false)->assertSee('<b>E-Learning</b>', false)->assertSee('<b>Ujian CBT</b>', false);
        $this->get('/akademik')->assertSee('Ruang Ujian CBT');
        $this->get('/kesiswaan')->assertSee('Konseling Studi');
    }

    public function test_turning_off_one_service_removes_only_that_service(): void
    {
        $this->switchServices('0', '1', '1');

        $this->get('/')->assertSee('--quick-count: 3', false)->assertDontSee('<b>E-Learning</b>', false)->assertSee('<b>Ujian CBT</b>', false);
        $this->get('/akademik')->assertDontSee('E-Learning &amp; Modul Digital', false)->assertSee('Ruang Ujian CBT');
        $this->get('/kesiswaan')->assertSee('Konseling Studi');
        $this->get('/peta-situs')->assertSee('Ujian CBT')->assertDontSee('Materi, tugas, dan kelas daring siswa.');
        $this->assertSame('0', Setting::values()['service_elearning']);
    }

    public function test_turning_off_everything_removes_the_section_and_its_links(): void
    {
        MenuItem::create(['label' => 'Portal Siswa', 'page' => 'akademik#layanan', 'visibility' => 'semua', 'sort_order' => 80]);
        $this->get('/')->assertSee('Portal Siswa');

        $this->switchServices('0', '0', '0');

        $this->get('/')->assertSee('--quick-count: 2', false)->assertDontSee('Portal Siswa')->assertDontSee('akademik#layanan', false);
        $this->get('/akademik')->assertOk()->assertDontSee('id="layanan"', false)->assertSee('Pusat Unduhan')
            ->assertSee('<h1>Kurikulum</h1>', false);
    }

    /** Mengirim seluruh formulir seperti browser: nilai bawaan tidak boleh menggagalkan penyimpanan. */
    public function test_settings_form_saves_with_its_prefilled_values(): void
    {
        $this->save(['service_cbt' => '0']);
        $values = collect(Setting::values())->only(array_keys(Setting::FIELDS))->except(['service_cbt'])->all();

        $this->put('/admin/pengaturan', $values)->assertSessionHasNoErrors()->assertSessionHas('status');

        $this->assertSame('0', Setting::values()['service_cbt']);
        $this->get('/admin/pengaturan')->assertDontSee('type="url" id="news_default_image"', false);
    }
}
