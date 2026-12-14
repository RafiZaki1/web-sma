<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/**
 * Dokumen pusat unduhan dan PPID. Untuk presentasi, setiap judul punya file PDF contoh
 * berlogo sekolah di public/dokumen/ (dibuat sekali dengan docs/tools/buat-pdf-contoh.php)
 * dan bertanda is_sample. Ganti file resminya lewat Admin → Dokumen; ukuran dihitung otomatis.
 * Aman dijalankan ulang (dicocokkan lewat judul + bagian).
 */
class DocumentSeeder extends Seeder
{
    /** [bagian, judul, unit penerbit, tahun, nama file di public/dokumen, tanggal terbit] */
    public const DOCS = [
        ['unduhan', 'Kalender Pendidikan 2026/2027', 'Kurikulum', '2026/2027', 'kalender-pendidikan-2026-2027.pdf', '2026-07-06'],
        ['unduhan', 'Brosur & Panduan SPMB 2027', 'Panitia SPMB', '2027', 'brosur-panduan-spmb-2027.pdf', '2026-11-20'],
        ['unduhan', 'Jadwal Penilaian Akhir Semester Ganjil', 'Kurikulum', '2026/2027', 'jadwal-pas-ganjil-2026.pdf', '2026-11-25'],
        ['unduhan', 'Tata Tertib & Budaya Adiwiyata Siswa', 'Kesiswaan', '2026', 'tata-tertib-siswa-2026.pdf', '2026-07-13'],
        ['unduhan', 'Panduan E-Learning untuk Siswa', 'Kurikulum', '2026', 'panduan-elearning-siswa.pdf', '2026-08-03'],
        ['unduhan', 'Formulir Izin Tidak Masuk Sekolah', 'Kesiswaan', '2026', 'formulir-izin-siswa.pdf', '2026-07-13'],

        ['ppid_berkala', 'Profil SMAN 1 Kota Mojokerto', 'Humas', '2026', 'ppid-profil-sekolah-2026.pdf', '2026-08-01'],
        ['ppid_berkala', 'Struktur Organisasi Sekolah', 'Tata Usaha', '2026', 'ppid-struktur-organisasi-2026.pdf', '2026-08-01'],
        ['ppid_berkala', 'Ringkasan RKAS', 'Tata Usaha', '2026', 'ppid-ringkasan-rkas-2026.pdf', '2026-02-02'],
        ['ppid_berkala', 'Laporan Penggunaan Dana BOS', 'Tata Usaha', '2025', 'ppid-laporan-bos-2025.pdf', '2026-01-15'],
        ['ppid_berkala', 'Laporan Penggunaan Dana BPOPP', 'Tata Usaha', '2025', 'ppid-laporan-bpopp-2025.pdf', '2026-01-15'],
        ['ppid_berkala', 'Kalender Pendidikan', 'Kurikulum', '2026/2027', 'kalender-pendidikan-2026-2027.pdf', '2026-07-06'],

        ['ppid_serta_merta', 'Prosedur Tanggap Darurat & Evakuasi Sekolah', 'Sarana Prasarana', '2026', 'ppid-prosedur-evakuasi.pdf', '2026-07-20'],
        ['ppid_serta_merta', 'Pengumuman Perubahan Jadwal Kegiatan Belajar', 'Kurikulum', '2026', 'ppid-perubahan-jadwal-kbm.pdf', '2026-11-02'],

        ['ppid_setiap_saat', 'Daftar Informasi Publik (DIP)', 'PPID Sekolah', '2026', 'ppid-daftar-informasi-publik-2026.pdf', '2026-03-02'],
        ['ppid_setiap_saat', 'SOP Layanan Informasi Publik', 'PPID Sekolah', '2026', 'ppid-sop-layanan-informasi.pdf', '2026-03-02'],
        ['ppid_setiap_saat', 'Tata Tertib Siswa', 'Kesiswaan', '2026', 'tata-tertib-siswa-2026.pdf', '2026-07-13'],
        ['ppid_setiap_saat', 'Data Sarana dan Prasarana', 'Sarana Prasarana', '2026', 'ppid-data-sarpras-2026.pdf', '2026-08-01'],
    ];

    public function run(): void
    {
        // Judul lama yang diganti.
        Document::where('section', 'unduhan')->whereIn('title', [
            'Kalender Pendidikan SMAN 1 Kota Mojokerto 2026/2027',
            'Buku Saku Tata Tertib & Budaya Adiwiyata Siswa',
        ])->delete();

        $hasIsActive = Schema::hasColumn('documents', 'is_active');

        foreach (self::DOCS as $i => [$section, $title, $category, $year, $file, $date]) {
            $doc = Document::firstOrNew(['section' => $section, 'title' => $title]);
            // File resmi yang sudah diunggah admin tidak ditimpa.
            if ($doc->exists && $doc->file_path && ! $doc->is_sample) {
                continue;
            }
            $attrs = [
                'category' => $category,
                'year' => $year,
                'file_path' => '/dokumen/'.$file,
                'published_at' => $date,
                'sort_order' => ($i + 1) * 10,
                'is_sample' => true,
            ];
            if ($hasIsActive && ! $doc->exists) {
                $attrs['is_active'] = ! str_starts_with($section, 'ppid_');
            }
            $doc->fill($attrs)->save();
        }
    }
}
