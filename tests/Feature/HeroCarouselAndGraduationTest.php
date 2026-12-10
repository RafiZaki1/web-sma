<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use ZipArchive;

class HeroCarouselAndGraduationTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_carousel_renders_active_slides_and_admin_can_manage_them(): void
    {
        // Foto latar bawaan sudah terdaftar di hero_slides (1 slide aktif -> belum mode carousel).
        $this->assertDatabaseHas('hero_slides', [
            'image_url' => '/images/hero/smansa-hero-1920.webp',
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('smansa-hero-1920.webp')
            ->assertDontSee('data-hero-carousel');

        $admin = User::factory()->create();
        $this->actingAs($admin)
            ->get('/admin/slider-hero')
            ->assertOk()
            ->assertSee('Foto Latar Beranda')
            ->assertSee('smansa-hero-1920.webp');

        HeroSlide::create([
            'title' => 'Lapangan Utama Pagi',
            'image_url' => '/images/denah-sman1-mojokerto.jpg',
            'sort_order' => 20,
            'is_active' => true,
        ]);
        HeroSlide::create([
            'title' => 'Slide Disembunyikan',
            'image_url' => '/images/hidden.webp',
            'sort_order' => 30,
            'is_active' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-hero-carousel')
            ->assertSee('smansa-hero-1920.webp')
            ->assertSee('Lapangan Utama Pagi')
            ->assertDontSee('Slide Disembunyikan');
    }

    public function test_graduation_checker_can_be_toggled_on_off_and_imports_csv_xlsx_and_pdf(): void
    {
        $admin = User::factory()->create();

        // Default OFF: tidak tampil di halaman pengumuman & API ditolak.
        $this->get('/pengumuman')
            ->assertOk()
            ->assertDontSee('vue-graduation-checker');

        $this->postJson('/api/kelulusan/cek', ['name' => 'Alya', 'nis' => '2026001'])
            ->assertStatus(403);

        // Admin mengaktifkan Cek Kelulusan.
        $this->actingAs($admin)
            ->put('/admin/kelulusan/pengaturan', [
                'show_kelulusan' => '1',
                'kelulusan_title' => 'Cek Kelulusan Angkatan 2026',
                'kelulusan_year' => '2025/2026',
                'kelulusan_note' => 'Masukkan nama lengkap dan NIS.',
            ])
            ->assertRedirect();

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('vue-graduation-checker')
            ->assertSee('Cek Kelulusan Angkatan 2026');

        // 1) Impor CSV dengan kolom dinamis (Nama, NIS, Alamat, Status).
        $csvContent = "Nama,NIS,Alamat,Status\nAlya Rahmawati,2026001,\"Jl. Mojopahit No. 12\",LULUS\nBima Pratama,2026002,\"Jl. Pahlawan No. 8\",TIDAK LULUS\n";
        $csvFile = UploadedFile::fake()->createWithContent('kelulusan.csv', $csvContent);

        $this->actingAs($admin)
            ->post('/admin/kelulusan/impor', ['file' => $csvFile, 'replace' => '1'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->postJson('/api/kelulusan/cek', ['name' => 'alya rahmawati', 'nis' => '2026001'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Alya Rahmawati')
            ->assertJsonPath('data.nis', '2026001')
            ->assertJsonPath('data.status', 'LULUS')
            ->assertJsonPath('data.status_tone', 'lulus')
            ->assertJsonFragment(['label' => 'Alamat', 'value' => 'Jl. Mojopahit No. 12']);

        $this->postJson('/api/kelulusan/cek', ['name' => 'Bima Pratama', 'nis' => '2026002'])
            ->assertOk()
            ->assertJsonPath('data.status_tone', 'tidak_lulus');

        // Nama tidak cocok dengan NIS -> 404.
        $this->postJson('/api/kelulusan/cek', ['name' => 'Salah Nama', 'nis' => '2026001'])
            ->assertStatus(404);

        // 2) Impor Excel (.xlsx) asli.
        $xlsxPath = $this->makeTempXlsx([
            ['NIS', 'Nama', 'Kelas', 'Alamat', 'Status'],
            ['2026099', 'Nadia Kusuma', 'XII-1', 'Jl. Majapahit 77', 'LULUS'],
        ]);
        $xlsxFile = new UploadedFile($xlsxPath, 'kelulusan-2026.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

        $this->actingAs($admin)
            ->post('/admin/kelulusan/impor', ['file' => $xlsxFile, 'replace' => '1'])
            ->assertRedirect()
            ->assertSessionHas('status');

        @unlink($xlsxPath);

        $this->postJson('/api/kelulusan/cek', ['name' => 'Nadia Kusuma', 'nis' => '2026099'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Nadia Kusuma')
            ->assertJsonFragment(['label' => 'Kelas', 'value' => 'XII-1'])
            ->assertJsonFragment(['label' => 'Alamat', 'value' => 'Jl. Majapahit 77']);

        // 3) Impor PDF berbasis teks (FlateDecode stream).
        $pdfPath = $this->makeTempPdf([
            'NIS | Nama | Alamat | Status',
            '2026123 | Raka Mahendra | Jl. Brawijaya 9 | LULUS',
        ]);
        $pdfFile = new UploadedFile($pdfPath, 'kelulusan.pdf', 'application/pdf', null, true);

        $this->actingAs($admin)
            ->post('/admin/kelulusan/impor', ['file' => $pdfFile, 'replace' => '1'])
            ->assertRedirect()
            ->assertSessionHas('status');

        @unlink($pdfPath);

        $this->postJson('/api/kelulusan/cek', ['name' => 'Raka Mahendra', 'nis' => '2026123'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Raka Mahendra')
            ->assertJsonFragment(['label' => 'Alamat', 'value' => 'Jl. Brawijaya 9']);

        // Matikan kembali (OFF) -> hilang dari halaman Pengumuman.
        Setting::saveMany(['show_kelulusan' => '0']);
        $this->get('/pengumuman')
            ->assertOk()
            ->assertDontSee('vue-graduation-checker');
    }

    public function test_graduation_stress_edge_cases_kop_surat_scientific_nis_nisn_punctuation_and_pdf_multiline(): void
    {
        $admin = User::factory()->create();
        Setting::saveMany(['show_kelulusan' => '1']);

        // 1) Excel .xlsx dengan 3 baris kop surat, NIS angka/scientific, kolom NIS + NISN, nama bertanda baca, & duplikat nama kolom.
        $xlsxPath = $this->makeTempXlsxRaw([
            [['t' => 'inlineStr', 'v' => 'PEMERINTAH PROVINSI JAWA TIMUR']],
            [['t' => 'inlineStr', 'v' => 'DAFTAR KELULUSAN SMA NEGERI 1 KOTA MOJOKERTO']],
            [['t' => 'inlineStr', 'v' => 'TAHUN AJARAN 2025/2026']],
            [
                ['t' => 'inlineStr', 'v' => 'No'],
                ['t' => 'inlineStr', 'v' => 'NIS'],
                ['t' => 'inlineStr', 'v' => 'NISN'],
                ['t' => 'inlineStr', 'v' => 'Nama Lengkap'],
                ['t' => 'inlineStr', 'v' => 'Alamat'],
                ['t' => 'inlineStr', 'v' => 'Nilai'],
                ['t' => 'inlineStr', 'v' => 'Nilai'],
                ['t' => 'inlineStr', 'v' => 'Status'],
            ],
            [
                ['t' => 'n', 'v' => '1'],
                ['t' => 'n', 'v' => '2.026001E+6'],
                ['t' => 'n', 'v' => '0081234567'],
                ['t' => 'inlineStr', 'v' => "M. Rizky A'isyah"],
                ['t' => 'inlineStr', 'v' => 'Jl. Irian Jaya No. 1, Mojokerto'],
                ['t' => 'n', 'v' => '91.5'],
                ['t' => 'n', 'v' => '94.0'],
                ['t' => 'str', 'v' => 'LULUS'],
            ],
        ]);
        $xlsxFile = new UploadedFile($xlsxPath, 'kop-surat-kelulusan.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

        $this->actingAs($admin)
            ->post('/admin/kelulusan/impor', ['file' => $xlsxFile, 'replace' => '1'])
            ->assertRedirect()
            ->assertSessionHas('status');
        @unlink($xlsxPath);

        // Pencarian dengan tanda hubung di NIS & tanpa tanda baca di Nama.
        $this->postJson('/api/kelulusan/cek', ['name' => 'M Rizky Aisyah', 'nis' => '2026-001'])
            ->assertOk()
            ->assertJsonPath('data.nis', '2026001')
            ->assertJsonPath('data.status_tone', 'lulus')
            ->assertJsonFragment(['label' => 'Alamat', 'value' => 'Jl. Irian Jaya No. 1, Mojokerto'])
            ->assertJsonFragment(['label' => 'Nilai', 'value' => '91.5'])
            ->assertJsonFragment(['label' => 'Nilai (2)', 'value' => '94']);

        // Pencarian memakai NISN juga berhasil.
        $this->postJson('/api/kelulusan/cek', ['name' => 'Rizky', 'nis' => '0081234567'])
            ->assertOk()
            ->assertJsonPath('data.name', "M. Rizky A'isyah");

        // Cegah tebakan nama terlalu pendek (< 3 huruf) atau potongan tengah kata.
        $this->postJson('/api/kelulusan/cek', ['name' => 'Ri', 'nis' => '2026001'])
            ->assertStatus(422);
        $this->postJson('/api/kelulusan/cek', ['name' => 'zky', 'nis' => '2026001'])
            ->assertStatus(404);

        // 2) CSV ber-BOM dengan pemisah titik koma (;).
        $bomCsv = "\xEF\xBB\xBFNIS;Nama;Kelas;Status\r\n2026555;Siti Nurhaliza;XII-4;LULUS\r\n";
        $csvFile = UploadedFile::fake()->createWithContent('semicolon.csv', $bomCsv);
        $this->actingAs($admin)
            ->post('/admin/kelulusan/impor', ['file' => $csvFile, 'replace' => '1'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->postJson('/api/kelulusan/cek', ['name' => 'Siti Nurhaliza', 'nis' => '2026555'])
            ->assertOk()
            ->assertJsonFragment(['label' => 'Kelas', 'value' => 'XII-4']);

        // 3) PDF multi-baris di dalam satu blok BT..ET menggunakan operator Td / T* (format ekspor Excel/Word).
        $pdfPath = $this->makeTempMultilinePdf([
            'NIS | Nama | Kelas | Status',
            '2026777 | Dimas Prakoso | XII-5 | LULUS',
            '2026778 | Fajar Nugroho | XII-5 | TIDAK LULUS',
        ]);
        $pdfFile = new UploadedFile($pdfPath, 'tabel-excel.pdf', 'application/pdf', null, true);
        $this->actingAs($admin)
            ->post('/admin/kelulusan/impor', ['file' => $pdfFile, 'replace' => '1'])
            ->assertRedirect()
            ->assertSessionHas('status');
        @unlink($pdfPath);

        $this->postJson('/api/kelulusan/cek', ['name' => 'Dimas Prakoso', 'nis' => '2026777'])
            ->assertOk()
            ->assertJsonPath('data.status_tone', 'lulus');
        $this->postJson('/api/kelulusan/cek', ['name' => 'Fajar Nugroho', 'nis' => '2026778'])
            ->assertOk()
            ->assertJsonPath('data.status_tone', 'tidak_lulus');

        // 4) File rusak / tanpa kolom NIS & Nama -> error ramah (tidak 500).
        $badCsv = UploadedFile::fake()->createWithContent('rusak.csv', "KolomA,KolomB\nFoo,Bar\n");
        $this->actingAs($admin)
            ->post('/admin/kelulusan/impor', ['file' => $badCsv, 'replace' => '1'])
            ->assertRedirect()
            ->assertSessionHas('error');

        // 5) Admin bisa mengunduh template CSV dan mengosongkan data.
        $this->actingAs($admin)
            ->get('/admin/kelulusan/template')
            ->assertOk()
            ->assertSee('NIS,Nama,Kelas,Alamat,Status');

        // 6) Jadwal hitung mundur di masa depan mengunci API cek kelulusan sampai waktunya tiba.
        $future = now('Asia/Jakarta')->addDays(10)->setTime(0, 0);
        $this->actingAs($admin)
            ->put('/admin/kelulusan/pengaturan', [
                'show_kelulusan' => '1',
                'kelulusan_title' => 'Cek Kelulusan Siswa',
                'kelulusan_year' => '2025/2026',
                'kelulusan_open_at' => $future->format('Y-m-d\TH:i'),
                'kelulusan_note' => 'Tunggu jadwal buka.',
            ])
            ->assertRedirect();

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('openAtIso')
            ->assertSee($future->format('Y-m-d'));

        $this->postJson('/api/kelulusan/cek', ['name' => 'Dimas Prakoso', 'nis' => '2026777'])
            ->assertStatus(403)
            ->assertSee('baru dibuka pada');

        // Begitu jadwal buka sudah lewat (atau dikosongkan), cek kelulusan & link eksternal terbuka.
        $this->actingAs($admin)
            ->put('/admin/kelulusan/pengaturan', [
                'show_kelulusan' => '1',
                'kelulusan_title' => 'Cek Kelulusan Siswa',
                'kelulusan_year' => '2025/2026',
                'kelulusan_open_at' => '',
                'kelulusan_external_url' => 'https://kelulusan.sman1mojokerto.sch.id/2026',
                'kelulusan_note' => 'Sudah dibuka.',
            ])
            ->assertRedirect();

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('kelulusan.sman1mojokerto.sch.id\/2026', false);

        $this->postJson('/api/kelulusan/cek', ['name' => 'Dimas Prakoso', 'nis' => '2026777'])
            ->assertOk()
            ->assertJsonPath('data.status_tone', 'lulus');

        $this->actingAs($admin)
            ->delete('/admin/kelulusan/kosongkan')
            ->assertRedirect()
            ->assertSessionHas('status');
    }

    /**
     * @param  array<int, array<int, array{t: string, v: string}>>  $rows
     */
    private function makeTempXlsxRaw(array $rows): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'grad_xlsx_raw_').'.xlsx';
        $zip = new ZipArchive;
        $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $sheetRows = '';
        foreach ($rows as $rIdx => $cols) {
            $rowNum = $rIdx + 1;
            $sheetRows .= '<row r="'.$rowNum.'">';
            foreach ($cols as $cIdx => $cell) {
                $colLetter = chr(ord('A') + $cIdx);
                $escaped = htmlspecialchars($cell['v'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                if ($cell['t'] === 'inlineStr') {
                    $sheetRows .= '<c r="'.$colLetter.$rowNum.'" t="inlineStr"><is><t>'.$escaped.'</t></is></c>';
                } elseif ($cell['t'] === 'str') {
                    $sheetRows .= '<c r="'.$colLetter.$rowNum.'" t="str"><v>'.$escaped.'</v></c>';
                } else {
                    $sheetRows .= '<c r="'.$colLetter.$rowNum.'"><v>'.$escaped.'</v></c>';
                }
            }
            $sheetRows .= '</row>';
        }

        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$sheetRows.'</sheetData></worksheet>');
        $zip->close();

        return $tmp;
    }

    /**
     * @param  array<int, string>  $lines
     */
    private function makeTempMultilinePdf(array $lines): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'grad_pdf_multi_').'.pdf';
        $body = "BT\n";
        foreach ($lines as $idx => $line) {
            $esc = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            if ($idx > 0) {
                $body .= "0 -14 Td\n";
            }
            $body .= "({$esc}) Tj\n";
        }
        $body .= "ET\n";
        $compressed = gzcompress($body);
        $pdf = "%PDF-1.4\n1 0 obj\n<< /Length ".strlen($compressed)." /Filter /FlateDecode >>\nstream\n{$compressed}\nendstream\nendobj\n%%EOF";
        file_put_contents($tmp, $pdf);

        return $tmp;
    }

    /**
     * @param  array<int, array<int, string>>  $rows
     */
    private function makeTempXlsx(array $rows): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'grad_xlsx_').'.xlsx';
        $zip = new ZipArchive;
        $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $sheetRows = '';
        foreach ($rows as $rIdx => $cols) {
            $rowNum = $rIdx + 1;
            $sheetRows .= '<row r="'.$rowNum.'">';
            foreach ($cols as $cIdx => $val) {
                $colLetter = chr(ord('A') + $cIdx);
                $escaped = htmlspecialchars($val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheetRows .= '<c r="'.$colLetter.$rowNum.'" t="inlineStr"><is><t>'.$escaped.'</t></is></c>';
            }
            $sheetRows .= '</row>';
        }

        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$sheetRows.'</sheetData></worksheet>');
        $zip->close();

        return $tmp;
    }

    /**
     * @param  array<int, string>  $lines
     */
    private function makeTempPdf(array $lines): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'grad_pdf_').'.pdf';
        $ops = '';
        foreach ($lines as $line) {
            $esc = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            $ops .= "BT ({$esc}) Tj ET\n";
        }
        $compressed = gzcompress($ops);
        $pdf = "%PDF-1.4\n1 0 obj\n<< /Length ".strlen($compressed)." /Filter /FlateDecode >>\nstream\n{$compressed}\nendstream\nendobj\n%%EOF";
        file_put_contents($tmp, $pdf);

        return $tmp;
    }
}
