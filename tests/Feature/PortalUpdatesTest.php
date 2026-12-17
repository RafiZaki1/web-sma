<?php

namespace Tests\Feature;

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
}
