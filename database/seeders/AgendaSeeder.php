<?php

namespace Database\Seeders;

use App\Models\Agenda;
use Illuminate\Database\Seeder;

/**
 * Agenda contoh Desember 2026 – Januari 2027 untuk presentasi. Semuanya bertanda is_sample
 * (tampil label "Data contoh") sampai diganti kalender pendidikan resmi sekolah lewat Admin → Agenda.
 * Aman dijalankan ulang (dicocokkan lewat judul).
 */
class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Penilaian Akhir Semester (PAS) Ganjil', '2026-12-07', '07.00 – 12.00 WIB', 'Ruang kelas & Lab CBT', 'Akademik', 'Asesmen sumatif akhir semester ganjil berbasis CBT untuk kelas X, XI, dan XII, berlangsung 7–11 Desember 2026.'],
            ['Classmeeting & Gelar Karya Kokurikuler', '2026-12-14', '07.30 – 14.00 WIB', 'Lapangan utama & Aula', 'Kesiswaan', 'Pertandingan olahraga antarkelas dan pameran karya kokurikuler siswa, 14–17 Desember 2026.'],
            ['Pembagian Rapor Semester Ganjil', '2026-12-18', '08.00 – 11.30 WIB', 'Ruang kelas masing-masing', 'Akademik', 'Wali kelas menyerahkan laporan hasil belajar kepada orang tua/wali. Orang tua dimohon hadir sesuai jadwal kelas.'],
            ['Libur Semester Ganjil', '2026-12-21', 'Sepanjang hari', 'Kegiatan belajar diliburkan', 'Libur', 'Libur akhir semester ganjil dan libur Natal serta Tahun Baru, 21 Desember 2026 – 2 Januari 2027.'],
            ['Upacara Bendera Awal Semester Genap', '2027-01-04', '06.45 – 08.00 WIB', 'Lapangan upacara', 'Upacara', 'Upacara bendera hari pertama semester genap tahun ajaran 2026/2027, dilanjutkan kegiatan belajar sesuai jadwal.'],
            ['Sosialisasi SNBP 2027 untuk Kelas XII & Orang Tua', '2027-01-13', '09.00 – 11.30 WIB', 'Aula', 'Akademik', 'Guru BK memaparkan tahapan SNBP 2027, pengisian PDSS, dan strategi memilih program studi.'],
            ['Seleksi Tim Basket untuk Liga Pelajar 2027', '2027-01-16', '07.00 – 11.00 WIB', 'Lapangan basket', 'Ekstrakurikuler', 'Seleksi terbuka pemain putra dan putri ekstrakurikuler basket. Peserta membawa perlengkapan olahraga sendiri.'],
            ['Pelantikan Dewan Ambalan Pramuka', '2027-01-23', '07.30 – 12.00 WIB', 'Lapangan utama', 'Ekstrakurikuler', 'Pelantikan pengurus Dewan Ambalan periode 2027 oleh Kamabigus SMAN 1 Kota Mojokerto.'],
        ];

        foreach ($items as [$title, $date, $time, $location, $category, $description]) {
            Agenda::updateOrCreate(['title' => $title], [
                'event_date' => $date,
                'time_range' => $time,
                'location' => $location,
                'category' => $category,
                'description' => $description,
                'source_url' => null,
                'is_published' => true,
                'is_sample' => true,
            ]);
        }

        // Agenda lama yang tidak lagi dipakai (diganti judul di atas).
        Agenda::whereIn('title', [
            'Classmeeting & Gelar Karya Kokurikuler Smansa',
            'Hari Pertama Masuk Semester Genap',
            'Sosialisasi & Simulasi Pengambilan PIN SPMB 2027',
        ])->delete();
    }
}
