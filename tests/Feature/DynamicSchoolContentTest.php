<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DynamicSchoolContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_new_dynamic_admin_pages_and_public_views_work_end_to_end(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        // 1. Sarana & Prasarana CRUD -> tampil di /sarana-prasarana
        $this->get('/admin/sarpras')->assertOk()->assertSee('Sarana &amp; Prasarana', false);
        $this->post('/admin/sarpras', [
            'name' => 'Studio Podcast Smansa',
            'quantity' => '1 ruang',
            'description' => 'Ruang produksi audio visual dan siaran siswa.',
            'is_active' => '1',
        ])->assertRedirect('/admin/sarpras');

        $this->get('/sarana-prasarana')
            ->assertOk()
            ->assertSee('Studio Podcast Smansa')
            ->assertSee('1 ruang');

        // 2. Struktur Organisasi CRUD -> tampil di /profil#struktur
        $this->get('/admin/struktur')->assertOk()->assertSee('Struktur Organisasi');
        $this->post('/admin/struktur', [
            'group_key' => 'wakil',
            'position' => 'Waka Digitalisasi',
            'name' => 'Drs. Ahmad Santoso, M.Pd.',
            'is_active' => '1',
        ])->assertRedirect('/admin/struktur');

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Waka Digitalisasi')
            ->assertSee('Drs. Ahmad Santoso, M.Pd.');

        // 3. Timeline Sejarah CRUD -> tampil di /profil#sejarah
        $this->get('/admin/sejarah')->assertOk()->assertSee('Timeline Sejarah');
        $this->post('/admin/sejarah', [
            'year_label' => '2026',
            'title' => 'Transformasi Portal Digital',
            'description' => 'Peluncuran portal sekolah terpadu dan denah interaktif 2D.',
        ])->assertRedirect('/admin/sejarah');

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Transformasi Portal Digital');

        // 4. Layanan Alumni CRUD -> tampil di /layanan-alumni
        $this->get('/admin/layanan-alumni')->assertOk()->assertSee('Layanan Alumni');
        $this->post('/admin/layanan-alumni', [
            'title' => 'Verifikasi Ijazah Online',
            'requirements' => "Scan ijazah asli\nKTP alumni",
            'steps' => "Kirim berkas ke TU\nTerima surat verifikasi",
            'is_sample' => '0',
            'is_active' => '1',
        ])->assertRedirect('/admin/layanan-alumni');

        $this->get('/layanan-alumni')
            ->assertOk()
            ->assertSee('Verifikasi Ijazah Online')
            ->assertSee('Scan ijazah asli');

        // 5. Konten Beranda, Statistik & URL Layanan Digital
        $this->get('/admin/beranda')->assertOk()->assertSee('Konten Beranda');
        $this->put('/admin/beranda', [
            'hero_title' => 'Smansa Maju Bersama.',
            'hero_subtitle' => 'Sekolah unggulan di jantung Kota Mojokerto.',
            'hero_stamp_show' => '1',
            'hero_stamp_top' => 'Dibuka',
            'hero_stamp_main' => 'SPMB 2028',
            'hero_stamp_bottom' => 'cek syaratnya',
            'elearning_url' => 'https://lms.sman1mojokerto.sch.id',
            'cbt_url' => 'https://cbt.sman1mojokerto.sch.id',
            'stats' => [
                'lolos_ptn' => ['nilai' => '95', 'label' => 'Siswa lolos PTN', 'tahun' => 'Data 2026', 'sumber' => 'BK Smansa'],
            ],
        ])->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Smansa Maju Bersama.')
            ->assertSee('SPMB')
            ->assertSee('2028')
            ->assertSee('95');

        $this->get('/akademik')
            ->assertOk()
            ->assertSee('https://lms.sman1mojokerto.sch.id', false)
            ->assertSee('https://cbt.sman1mojokerto.sch.id', false);

        // 6. Visi, Misi & Profil
        $this->get('/admin/profil-sekolah')->assertOk()->assertSee('Visi, Misi');
        $this->put('/admin/profil-sekolah', [
            'profil_visi' => 'Visi Baru Smansa Unggul dan Berkarakter.',
            'profil_misi' => "Misi Pertama Unggul\nMisi Kedua Peduli Lingkungan",
            'principal_verified' => '0',
            'alumni_highlight' => 'Pengambilan ijazah cepat tanpa pungutan biaya.',
        ])->assertRedirect();

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Visi Baru Smansa Unggul dan Berkarakter.')
            ->assertSee('Misi Pertama Unggul');

        $this->get('/layanan-alumni')
            ->assertOk()
            ->assertSee('Pengambilan ijazah cepat tanpa pungutan biaya.');

        // 7. Info, Jadwal, Alur & Link SPMB
        $this->get('/admin/link-spmb')->assertOk()->assertSee('Info, Jadwal');
        $this->put('/admin/link-spmb', [
            'spmb_tahun' => '2028',
            'spmb_tahun_ajaran' => '2028/2029',
            'spmb_daya_tampung' => '360',
            'spmb_rombel' => '11',
            'spmb_daya_tampung_tahun' => 'TA 2027/2028',
            'spmb_status_jadwal' => 'Jadwal resmi 2028',
            'spmb_catatan_kuota' => 'Mengacu juknis resmi.',
            'spmb_portal_url' => 'https://spmbjatim.net/2028',
            'spmb_jadwal_lines' => "1–5 Juni 2028 | Ambil PIN\n10–12 Juni 2028 | Pendaftaran Tahap I",
            'spmb_alur_lines' => "Langkah 1 | Buat akun resmi di portal",
        ])->assertRedirect();

        $this->get('/spmb')
            ->assertOk()
            ->assertSee('SPMB 2028')
            ->assertSee('360 siswa')
            ->assertSee('11 rombel')
            ->assertSee('1–5 Juni 2028')
            ->assertSee('Buat akun resmi di portal')
            ->assertSee('https://spmbjatim.net/2028', false);
    }
}
