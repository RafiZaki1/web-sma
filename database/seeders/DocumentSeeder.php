<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;

/**
 * Daftar dokumen yang direncanakan. Semua belum punya file: tampil "Belum tersedia" /
 * "Dalam proses unggah" sampai admin mengisi path file (letakkan PDF di public/dokumen/)
 * atau mengunggahnya lewat Admin → Dokumen. Aman dijalankan ulang (cocokkan judul + bagian).
 */
class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $docs = [
            ['unduhan', 'Kalender Pendidikan SMAN 1 Kota Mojokerto 2026/2027', 'Kurikulum', '2026/2027'],
            ['unduhan', 'Brosur & Panduan SPMB 2027', 'Panitia SPMB', '2027'],
            ['unduhan', 'Buku Saku Tata Tertib & Budaya Adiwiyata Siswa', 'Kesiswaan', null],

            ['ppid_berkala', 'Profil SMAN 1 Kota Mojokerto', 'Humas', '2026'],
            ['ppid_berkala', 'Struktur Organisasi Sekolah', 'Tata Usaha', '2026'],
            ['ppid_berkala', 'Ringkasan RKAS', 'Tata Usaha', '2026'],
            ['ppid_berkala', 'Laporan Penggunaan Dana BOS', 'Tata Usaha', '2025'],
            ['ppid_berkala', 'Laporan Penggunaan Dana BPOPP', 'Tata Usaha', '2025'],
            ['ppid_berkala', 'Kalender Pendidikan', 'Kurikulum', '2026/2027'],

            ['ppid_serta_merta', 'Prosedur Tanggap Darurat & Evakuasi Sekolah', 'Sarana Prasarana', null],
            ['ppid_serta_merta', 'Pengumuman Perubahan Jadwal Kegiatan Belajar', 'Kurikulum', null],

            ['ppid_setiap_saat', 'Daftar Informasi Publik (DIP)', 'PPID Sekolah', '2026'],
            ['ppid_setiap_saat', 'SOP Layanan Informasi Publik', 'PPID Sekolah', null],
            ['ppid_setiap_saat', 'Tata Tertib Siswa', 'Kesiswaan', null],
            ['ppid_setiap_saat', 'Data Sarana dan Prasarana', 'Sarana Prasarana', null],
        ];

        foreach ($docs as $i => [$section, $title, $category, $year]) {
            Document::firstOrCreate(
                ['section' => $section, 'title' => $title],
                ['category' => $category, 'year' => $year, 'file_path' => null, 'sort_order' => ($i + 1) * 10],
            );
        }
    }
}
