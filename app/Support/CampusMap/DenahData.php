<?php

namespace App\Support\CampusMap;

/**
 * Data koordinat denah 2D SMA Negeri 1 Mojokerto (skala 0-100% dari gambar 1024x795).
 * Mencakup titik masuk/gerbang, ruang guru & TU, kelas X-XII, laboratorium,
 * fasilitas ibadah/olahraga, serta jaringan koridor jalan kaki.
 */
final class DenahData
{
    public const IMAGE_URL = '/images/denah-sman1-mojokerto.jpg';

    public const IMAGE_WIDTH = 1024;

    public const IMAGE_HEIGHT = 795;

    public const WIDTH_METERS = 180.0;

    public const WALKING_SPEED_MPS = 1.2;

    /**
     * Kategori ruangan beserta warna sesuai legenda denah.
     *
     * @return array<string, array{label: string, color: string}>
     */
    public static function categories(): array
    {
        return [
            'gerbang' => ['label' => 'Gerbang & Pos', 'color' => '#1D4691'],
            'guru_tu' => ['label' => 'Ruang Guru & Tata Usaha', 'color' => '#E9B796'],
            'kelas_xii' => ['label' => 'Ruang Kelas XII', 'color' => '#EFA36D'],
            'kelas_xi' => ['label' => 'Ruang Kelas XI', 'color' => '#F7DF48'],
            'kelas_x' => ['label' => 'Ruang Kelas X / Perpus 2', 'color' => '#38A5DF'],
            'lab_perpus' => ['label' => 'Laboratorium & Perpustakaan', 'color' => '#5BD4E5'],
            'fasilitas' => ['label' => 'Masjid, Aula & Fasilitas Umum', 'color' => '#F8EC88'],
            'layanan' => ['label' => 'BP, UKS & Toilet', 'color' => '#D4C5E8'],
            'lapangan' => ['label' => 'Lapangan & Taman', 'color' => '#4CAF50'],
        ];
    }

    /**
     * Daftar lengkap ruangan pada denah SMA Negeri 1 Mojokerto.
     *
     * @return array<int, array{slug: string, name: string, short: string, category: string, block: string, x: float, y: float, landmark?: bool}>
     */
    public static function rooms(): array
    {
        return [
            // Gerbang & Pos (Jl. Irian Jaya)
            ['slug' => 'pos-penjagaan', 'name' => 'Pos Penjagaan (Gerbang Utama)', 'short' => 'Pos Penjagaan', 'category' => 'gerbang', 'block' => 'Gerbang Jl. Irian Jaya', 'x' => 46.8, 'y' => 86.2, 'landmark' => true],
            ['slug' => 'r-penjaga', 'name' => 'Ruang Penjaga', 'short' => 'R. Penjaga', 'category' => 'gerbang', 'block' => 'Blok A Tenggara', 'x' => 59.5, 'y' => 85.8],

            // Ruang Guru, Pimpinan & Tata Usaha
            ['slug' => 'ruang-guru', 'name' => 'Ruang Guru (RG-A)', 'short' => 'Ruang Guru', 'category' => 'guru_tu', 'block' => 'Blok A Selatan', 'x' => 50.6, 'y' => 77.6, 'landmark' => true],
            ['slug' => 'ks-a', 'name' => 'Ruang Kepala Sekolah (KS-A)', 'short' => 'KS-A', 'category' => 'guru_tu', 'block' => 'Blok A Selatan', 'x' => 43.3, 'y' => 78.7, 'landmark' => true],
            ['slug' => 'rtu-a', 'name' => 'Ruang Tata Usaha (RTU-A)', 'short' => 'RTU-A', 'category' => 'guru_tu', 'block' => 'Blok A Selatan', 'x' => 42.3, 'y' => 75.5, 'landmark' => true],
            ['slug' => 'ar-a', 'name' => 'Ruang Arsip (AR-A)', 'short' => 'AR-A', 'category' => 'guru_tu', 'block' => 'Blok A Selatan', 'x' => 40.1, 'y' => 78.7],
            ['slug' => 'wk-a', 'name' => 'Ruang Wakil Kepala Sekolah (WK-A)', 'short' => 'WK-A', 'category' => 'guru_tu', 'block' => 'Blok A Selatan', 'x' => 57.2, 'y' => 77.6, 'landmark' => true],

            // Masjid, Aula & Fasilitas Umum
            ['slug' => 'mushola', 'name' => 'Mushola (M-A)', 'short' => 'Mushola', 'category' => 'fasilitas', 'block' => 'Blok A Barat Daya', 'x' => 14.3, 'y' => 84.8, 'landmark' => true],
            ['slug' => 'masjid', 'name' => 'Masjid Sekolah', 'short' => 'Masjid', 'category' => 'fasilitas', 'block' => 'Blok A Tengah', 'x' => 16.0, 'y' => 66.5, 'landmark' => true],
            ['slug' => 'aula-bawah', 'name' => 'Aula Bawah', 'short' => 'Aula Bawah', 'category' => 'fasilitas', 'block' => 'Blok A Tengah', 'x' => 23.0, 'y' => 66.5, 'landmark' => true],
            ['slug' => 'aula-atas', 'name' => 'Aula Atas', 'short' => 'Aula Atas', 'category' => 'fasilitas', 'block' => 'Blok A Tengah', 'x' => 30.0, 'y' => 66.5, 'landmark' => true],
            ['slug' => 'r-pertemuan', 'name' => 'Ruang Pertemuan', 'short' => 'R. Pertemuan', 'category' => 'fasilitas', 'block' => 'Blok A Tengah', 'x' => 41.3, 'y' => 66.0, 'landmark' => true],
            ['slug' => 'kantin-sekolah', 'name' => 'Kantin Sekolah', 'short' => 'Kantin', 'category' => 'fasilitas', 'block' => 'Blok B Utara', 'x' => 46.8, 'y' => 16.0, 'landmark' => true],
            ['slug' => 'kopsis', 'name' => 'Koperasi Siswa (KOPSIS)', 'short' => 'KOPSIS', 'category' => 'fasilitas', 'block' => 'Blok B Barat', 'x' => 41.4, 'y' => 32.5, 'landmark' => true],
            ['slug' => 'green-house', 'name' => 'Green House', 'short' => 'Green House', 'category' => 'fasilitas', 'block' => 'Blok A Timur', 'x' => 62.0, 'y' => 62.8],
            ['slug' => 'r-kop', 'name' => 'Ruang Koperasi (R. KOP)', 'short' => 'R. KOP', 'category' => 'fasilitas', 'block' => 'Blok A Barat', 'x' => 9.8, 'y' => 80.5],
            ['slug' => 'bank-sampah', 'name' => 'Bank Sampah', 'short' => 'Bank Sampah', 'category' => 'fasilitas', 'block' => 'Blok A Barat', 'x' => 5.8, 'y' => 60.2],

            // Laboratorium & Perpustakaan
            ['slug' => 'perpustakaan', 'name' => 'Ruang Perpustakaan', 'short' => 'Perpustakaan', 'category' => 'lab_perpus', 'block' => 'Blok A Barat', 'x' => 7.2, 'y' => 56.2, 'landmark' => true],
            ['slug' => 'perpus-2', 'name' => 'Perpustakaan 2 (Perpus 2)', 'short' => 'Perpus 2', 'category' => 'kelas_x', 'block' => 'Blok B Selatan', 'x' => 72.5, 'y' => 47.6, 'landmark' => true],
            ['slug' => 'lab-bahasa', 'name' => 'Laboratorium Bahasa', 'short' => 'Lab. Bahasa', 'category' => 'lab_perpus', 'block' => 'Blok A Barat', 'x' => 13.3, 'y' => 56.2, 'landmark' => true],
            ['slug' => 'labkom-1', 'name' => 'Lab Komputer 1 (LABKOM 1)', 'short' => 'LABKOM 1', 'category' => 'lab_perpus', 'block' => 'Blok A Barat', 'x' => 10.3, 'y' => 64.5],
            ['slug' => 'labkom-2', 'name' => 'Lab Komputer 2 (LABKOM 2)', 'short' => 'LABKOM 2', 'category' => 'lab_perpus', 'block' => 'Blok A Barat', 'x' => 10.3, 'y' => 70.3],
            ['slug' => 'labkom-3', 'name' => 'Lab Komputer 3 (LABKOM 3)', 'short' => 'LABKOM 3', 'category' => 'lab_perpus', 'block' => 'Blok A Barat', 'x' => 9.8, 'y' => 76.5],
            ['slug' => 'lab-kimia-biologi', 'name' => 'Lab. Kimia & Biologi', 'short' => 'Lab. Kimia & Bio', 'category' => 'lab_perpus', 'block' => 'Blok A Barat', 'x' => 6.0, 'y' => 76.0, 'landmark' => true],
            ['slug' => 'r-gamelan', 'name' => 'Ruang Gamelan', 'short' => 'R. Gamelan', 'category' => 'lab_perpus', 'block' => 'Blok A Barat', 'x' => 5.8, 'y' => 70.3],
            ['slug' => 'podcast', 'name' => 'Ruang Podcast', 'short' => 'Podcast', 'category' => 'lab_perpus', 'block' => 'Blok A Barat Laut', 'x' => 9.2, 'y' => 51.2],
            ['slug' => 'lab-fisika', 'name' => 'Laboratorium Fisika', 'short' => 'Lab. Fisika', 'category' => 'lab_perpus', 'block' => 'Blok B Tengah', 'x' => 54.6, 'y' => 44.5, 'landmark' => true],

            // BP, UKS & Toilet
            ['slug' => 'bp', 'name' => 'Ruang Bimbingan & Konseling (BP)', 'short' => 'BP', 'category' => 'layanan', 'block' => 'Blok B Tengah', 'x' => 53.0, 'y' => 49.2, 'landmark' => true],
            ['slug' => 'uks', 'name' => 'Unit Kesehatan Sekolah (UKS)', 'short' => 'UKS', 'category' => 'layanan', 'block' => 'Blok B Tengah', 'x' => 56.2, 'y' => 49.2, 'landmark' => true],
            ['slug' => 'wc-guru', 'name' => 'WC Guru', 'short' => 'WC Guru', 'category' => 'layanan', 'block' => 'Blok A Timur', 'x' => 57.3, 'y' => 72.2],
            ['slug' => 'km-wc-a', 'name' => 'KM / WC Blok A', 'short' => 'KM/WC-A', 'category' => 'layanan', 'block' => 'Blok A Timur Laut', 'x' => 63.3, 'y' => 56.0],
            ['slug' => 'km-wc-siswa', 'name' => 'KM / WC Siswa (Blok B)', 'short' => 'KM/WC Siswa', 'category' => 'layanan', 'block' => 'Blok B Selatan', 'x' => 63.3, 'y' => 49.2],

            // Lapangan & Taman
            ['slug' => 'lapangan-upacara', 'name' => 'Lapangan Upacara', 'short' => 'Lap. Upacara', 'category' => 'lapangan', 'block' => 'Blok B', 'x' => 74.5, 'y' => 31.5, 'landmark' => true],
            ['slug' => 'lapangan-basket', 'name' => 'Lapangan Basket / Tennis', 'short' => 'Lap. Basket', 'category' => 'lapangan', 'block' => 'Blok B Barat Laut', 'x' => 40.1, 'y' => 20.5, 'landmark' => true],
            ['slug' => 'taman-tengah', 'name' => 'Taman Tengah', 'short' => 'Taman Tengah', 'category' => 'lapangan', 'block' => 'Blok B Tengah', 'x' => 57.2, 'y' => 29.5, 'landmark' => true],

            // Ruang Kelas XII (Blok A)
            ['slug' => 'xii-1', 'name' => 'Kelas XII-1 (RK1-A)', 'short' => 'XII-1', 'category' => 'kelas_xii', 'block' => 'Blok A Selatan', 'x' => 33.2, 'y' => 77.5],
            ['slug' => 'xii-2', 'name' => 'Kelas XII-2 (RK2-A)', 'short' => 'XII-2', 'category' => 'kelas_xii', 'block' => 'Blok A Selatan', 'x' => 26.8, 'y' => 77.5],
            ['slug' => 'xii-3', 'name' => 'Kelas XII-3 (RK3-A)', 'short' => 'XII-3', 'category' => 'kelas_xii', 'block' => 'Blok A Selatan', 'x' => 20.5, 'y' => 77.5],
            ['slug' => 'xii-4', 'name' => 'Kelas XII-4 (RK4-A)', 'short' => 'XII-4', 'category' => 'kelas_xii', 'block' => 'Blok A Selatan', 'x' => 14.5, 'y' => 77.5],
            ['slug' => 'xii-5', 'name' => 'Kelas XII-5 (RK5-A)', 'short' => 'XII-5', 'category' => 'kelas_xii', 'block' => 'Blok A Barat', 'x' => 5.8, 'y' => 65.5],
            ['slug' => 'xii-6', 'name' => 'Kelas XII-6 (RK6-A)', 'short' => 'XII-6', 'category' => 'kelas_xii', 'block' => 'Blok A Barat Laut', 'x' => 5.8, 'y' => 51.2],
            ['slug' => 'xii-7', 'name' => 'Kelas XII-7 (RK15-A)', 'short' => 'XII-7', 'category' => 'kelas_xii', 'block' => 'Blok A Barat Laut', 'x' => 13.5, 'y' => 51.2],
            ['slug' => 'xii-8', 'name' => 'Kelas XII-8 (RK7-A)', 'short' => 'XII-8', 'category' => 'kelas_xii', 'block' => 'Blok A Utara', 'x' => 19.7, 'y' => 56.0],
            ['slug' => 'xii-9', 'name' => 'Kelas XII-9 (RK8-A)', 'short' => 'XII-9', 'category' => 'kelas_xii', 'block' => 'Blok A Utara', 'x' => 26.2, 'y' => 56.0],
            ['slug' => 'xii-10', 'name' => 'Kelas XII-10 (RK9-A)', 'short' => 'XII-10', 'category' => 'kelas_xii', 'block' => 'Blok A Utara', 'x' => 32.8, 'y' => 56.0],

            // Ruang Kelas XI (Blok A & B)
            ['slug' => 'xi-1', 'name' => 'Kelas XI-1 (RK20-B)', 'short' => 'XI-1', 'category' => 'kelas_xi', 'block' => 'Blok B Utara', 'x' => 65.4, 'y' => 16.8],
            ['slug' => 'xi-2', 'name' => 'Kelas XI-2 (RK19-B)', 'short' => 'XI-2', 'category' => 'kelas_xi', 'block' => 'Blok B Utara', 'x' => 59.2, 'y' => 16.8],
            ['slug' => 'xi-3', 'name' => 'Kelas XI-3 (RK18-B)', 'short' => 'XI-3', 'category' => 'kelas_xi', 'block' => 'Blok B Utara', 'x' => 53.2, 'y' => 16.8],
            ['slug' => 'xi-4', 'name' => 'Kelas XI-4 (RK17-B)', 'short' => 'XI-4', 'category' => 'kelas_xi', 'block' => 'Blok B Barat', 'x' => 40.0, 'y' => 39.0],
            ['slug' => 'xi-5', 'name' => 'Kelas XI-5 (RK16-B)', 'short' => 'XI-5', 'category' => 'kelas_xi', 'block' => 'Blok B Barat', 'x' => 40.0, 'y' => 45.2],
            ['slug' => 'xi-6', 'name' => 'Kelas XI-6 (RK10-A)', 'short' => 'XI-6', 'category' => 'kelas_xi', 'block' => 'Blok A Utara', 'x' => 39.4, 'y' => 56.0],
            ['slug' => 'xi-7', 'name' => 'Kelas XI-7 (RK11-A)', 'short' => 'XI-7', 'category' => 'kelas_xi', 'block' => 'Blok A Utara', 'x' => 48.0, 'y' => 56.0],
            ['slug' => 'xi-8', 'name' => 'Kelas XI-8 (RK12-A)', 'short' => 'XI-8', 'category' => 'kelas_xi', 'block' => 'Blok A Utara', 'x' => 54.6, 'y' => 56.0],
            ['slug' => 'xi-9', 'name' => 'Kelas XI-9 (RK13-A)', 'short' => 'XI-9', 'category' => 'kelas_xi', 'block' => 'Blok A Timur', 'x' => 57.3, 'y' => 68.4],
            ['slug' => 'xi-10', 'name' => 'Kelas XI-10 (RK14-A)', 'short' => 'XI-10', 'category' => 'kelas_xi', 'block' => 'Blok A Timur', 'x' => 57.3, 'y' => 63.0],

            // Ruang Kelas X (Blok B)
            ['slug' => 'x-1', 'name' => 'Kelas X-1 (RK29-B)', 'short' => 'X-1', 'category' => 'kelas_x', 'block' => 'Blok B Timur', 'x' => 95.0, 'y' => 48.8],
            ['slug' => 'x-2', 'name' => 'Kelas X-2 (RK28-B)', 'short' => 'X-2', 'category' => 'kelas_x', 'block' => 'Blok B Timur', 'x' => 95.0, 'y' => 43.2],
            ['slug' => 'x-3', 'name' => 'Kelas X-3 (RK27-B)', 'short' => 'X-3', 'category' => 'kelas_x', 'block' => 'Blok B Timur', 'x' => 95.0, 'y' => 36.8],
            ['slug' => 'x-4', 'name' => 'Kelas X-4 (RK26-B)', 'short' => 'X-4', 'category' => 'kelas_x', 'block' => 'Blok B Timur', 'x' => 95.0, 'y' => 30.5],
            ['slug' => 'x-5', 'name' => 'Kelas X-5 (RK25-B)', 'short' => 'X-5', 'category' => 'kelas_x', 'block' => 'Blok B Timur', 'x' => 95.0, 'y' => 24.0],
            ['slug' => 'x-6', 'name' => 'Kelas X-6 (RK24-B)', 'short' => 'X-6', 'category' => 'kelas_x', 'block' => 'Blok B Utara', 'x' => 90.0, 'y' => 16.8],
            ['slug' => 'x-7', 'name' => 'Kelas X-7 (RK23-B)', 'short' => 'X-7', 'category' => 'kelas_x', 'block' => 'Blok B Utara', 'x' => 83.8, 'y' => 16.8],
            ['slug' => 'x-8', 'name' => 'Kelas X-8 (RK22-B)', 'short' => 'X-8', 'category' => 'kelas_x', 'block' => 'Blok B Utara', 'x' => 77.6, 'y' => 16.8],
            ['slug' => 'x-9', 'name' => 'Kelas X-9 (RK21-B)', 'short' => 'X-9', 'category' => 'kelas_x', 'block' => 'Blok B Utara', 'x' => 71.4, 'y' => 16.8],
        ];
    }

    /**
     * Titik waypoint koridor jalan kaki (0-100%).
     *
     * @return array<int, array{id: int, x: float, y: float, label?: string}>
     */
    public static function nodes(): array
    {
        return [
            // Koridor Depan Selatan (sejajar Jl. Irian Jaya)
            1 => ['id' => 1, 'x' => 12.2, 'y' => 82.0, 'label' => 'Simpang Mushola'],
            2 => ['id' => 2, 'x' => 37.8, 'y' => 82.0, 'label' => 'Simpang Utama Selatan'],
            3 => ['id' => 3, 'x' => 46.8, 'y' => 82.0, 'label' => 'Depan Pos Penjagaan'],
            4 => ['id' => 4, 'x' => 50.6, 'y' => 82.0, 'label' => 'Depan Ruang Guru'],
            5 => ['id' => 5, 'x' => 59.5, 'y' => 82.0, 'label' => 'Depan Ruang Penjaga'],

            // Koridor Tengah Blok A (utara ruang guru / selatan masjid-aula)
            6 => ['id' => 6, 'x' => 12.2, 'y' => 72.8, 'label' => 'Simpang Lab Komputer'],
            7 => ['id' => 7, 'x' => 37.8, 'y' => 72.8, 'label' => 'Simpang RTU & R. Pertemuan'],
            8 => ['id' => 8, 'x' => 45.5, 'y' => 72.8, 'label' => 'Koridor Utara Ruang Guru'],
            9 => ['id' => 9, 'x' => 54.0, 'y' => 72.8, 'label' => 'Simpang Timur Blok A'],
            10 => ['id' => 10, 'x' => 59.5, 'y' => 72.8, 'label' => 'Depan WC Guru'],

            // Koridor Utara Blok A (depan kelas XII-8..XI-8)
            11 => ['id' => 11, 'x' => 8.2, 'y' => 59.8, 'label' => 'Depan Perpustakaan'],
            12 => ['id' => 12, 'x' => 12.2, 'y' => 59.8, 'label' => 'Simpang Lab Bahasa'],
            13 => ['id' => 13, 'x' => 37.8, 'y' => 59.8, 'label' => 'Simpang Aula & R. Pertemuan'],
            14 => ['id' => 14, 'x' => 44.3, 'y' => 59.8, 'label' => 'Gerbang Koridor Blok B'],
            15 => ['id' => 15, 'x' => 54.0, 'y' => 59.8, 'label' => 'Simpang XI-8 & XI-10'],
            16 => ['id' => 16, 'x' => 60.5, 'y' => 59.8, 'label' => 'Simpang Gudang & Green House'],

            // Koridor Barat (sepanjang Lab Kimia, Gamelan, XII-5, Perpustakaan, XII-6)
            17 => ['id' => 17, 'x' => 8.2, 'y' => 82.0],
            18 => ['id' => 18, 'x' => 8.2, 'y' => 72.8],
            19 => ['id' => 19, 'x' => 8.2, 'y' => 53.6, 'label' => 'Depan Podcast & XII-6'],
            20 => ['id' => 20, 'x' => 13.5, 'y' => 53.6],

            // Koridor Penghubung Blok A ke Blok B (vertikal x = 44.3)
            21 => ['id' => 21, 'x' => 44.3, 'y' => 52.0, 'label' => 'Simpang BP & UKS'],
            22 => ['id' => 22, 'x' => 44.3, 'y' => 41.5, 'label' => 'Koridor XI-4 & XI-5'],
            23 => ['id' => 23, 'x' => 44.3, 'y' => 32.5, 'label' => 'Depan KOPSIS'],
            24 => ['id' => 24, 'x' => 44.3, 'y' => 20.5, 'label' => 'Simpang Kantin & Lap. Basket'],

            // Koridor Selatan Blok B (BP, UKS, Lab Fisika, Perpus 2)
            25 => ['id' => 25, 'x' => 54.6, 'y' => 52.0, 'label' => 'Depan BP & UKS'],
            26 => ['id' => 26, 'x' => 62.0, 'y' => 52.0, 'label' => 'Depan KM/WC Siswa'],
            27 => ['id' => 27, 'x' => 72.5, 'y' => 44.2, 'label' => 'Depan Perpus 2'],
            28 => ['id' => 28, 'x' => 91.5, 'y' => 44.2, 'label' => 'Sudut Tenggara Blok B'],

            // Koridor Utara Blok B (depan XI-3..X-6)
            29 => ['id' => 29, 'x' => 53.2, 'y' => 20.5, 'label' => 'Koridor Utara Blok B'],
            30 => ['id' => 30, 'x' => 65.4, 'y' => 20.5, 'label' => 'Depan Lapangan Upacara'],
            31 => ['id' => 31, 'x' => 91.5, 'y' => 20.5, 'label' => 'Sudut Timur Laut Blok B'],

            // Koridor Tengah Blok B (sekitar Taman Tengah & Lap. Upacara)
            32 => ['id' => 32, 'x' => 65.4, 'y' => 44.2, 'label' => 'Simpang Taman Tengah & Lap. Upacara'],
            33 => ['id' => 33, 'x' => 54.6, 'y' => 41.5, 'label' => 'Depan Lab Fisika'],
            34 => ['id' => 34, 'x' => 91.5, 'y' => 49.0],
        ];
    }

    /**
     * Ruas koridor jalan kaki antar waypoint (dua arah).
     *
     * @return array<int, array{id: int, from: int, to: int, name: string}>
     */
    public static function edges(): array
    {
        return [
            // Koridor Depan Selatan
            ['id' => 1, 'from' => 17, 'to' => 1, 'name' => 'Koridor Selatan Barat'],
            ['id' => 2, 'from' => 1, 'to' => 2, 'name' => 'Koridor Depan Kelas XII'],
            ['id' => 3, 'from' => 2, 'to' => 3, 'name' => 'Koridor Utama Depan'],
            ['id' => 4, 'from' => 3, 'to' => 4, 'name' => 'Koridor Depan Ruang Guru'],
            ['id' => 5, 'from' => 4, 'to' => 5, 'name' => 'Koridor Depan Ruang Guru'],

            // Penghubung Vertikal Blok A
            ['id' => 6, 'from' => 17, 'to' => 18, 'name' => 'Koridor Lab & Gamelan'],
            ['id' => 7, 'from' => 18, 'to' => 11, 'name' => 'Koridor Barat Blok A'],
            ['id' => 8, 'from' => 11, 'to' => 19, 'name' => 'Koridor Perpustakaan'],
            ['id' => 9, 'from' => 19, 'to' => 20, 'name' => 'Koridor Podcast & XII-7'],
            ['id' => 10, 'from' => 1, 'to' => 6, 'name' => 'Koridor Lab Komputer'],
            ['id' => 11, 'from' => 6, 'to' => 12, 'name' => 'Koridor Masjid & Labkom'],
            ['id' => 12, 'from' => 2, 'to' => 7, 'name' => 'Koridor Utama Tengah'],
            ['id' => 13, 'from' => 7, 'to' => 13, 'name' => 'Koridor Taman & R. Pertemuan'],
            ['id' => 14, 'from' => 5, 'to' => 10, 'name' => 'Koridor Timur Blok A'],

            // Koridor Tengah Blok A
            ['id' => 15, 'from' => 18, 'to' => 6, 'name' => 'Koridor Lab Komputer'],
            ['id' => 16, 'from' => 6, 'to' => 7, 'name' => 'Koridor Masjid & Aula'],
            ['id' => 17, 'from' => 7, 'to' => 8, 'name' => 'Koridor Belakang Ruang Guru'],
            ['id' => 18, 'from' => 8, 'to' => 9, 'name' => 'Koridor Belakang Ruang Guru'],
            ['id' => 19, 'from' => 9, 'to' => 10, 'name' => 'Koridor WC Guru'],
            ['id' => 20, 'from' => 9, 'to' => 15, 'name' => 'Koridor Kelas XI Timur'],

            // Koridor Utara Blok A
            ['id' => 21, 'from' => 11, 'to' => 12, 'name' => 'Koridor Perpustakaan & Lab Bahasa'],
            ['id' => 22, 'from' => 12, 'to' => 13, 'name' => 'Koridor Utara Blok A'],
            ['id' => 23, 'from' => 13, 'to' => 14, 'name' => 'Koridor Utara Blok A'],
            ['id' => 24, 'from' => 14, 'to' => 15, 'name' => 'Koridor Utara Blok A'],
            ['id' => 25, 'from' => 15, 'to' => 16, 'name' => 'Koridor Timur Utara Blok A'],

            // Koridor Penghubung Blok A <-> Blok B
            ['id' => 26, 'from' => 14, 'to' => 21, 'name' => 'Koridor Penghubung Blok B'],
            ['id' => 27, 'from' => 21, 'to' => 22, 'name' => 'Koridor Barat Blok B'],
            ['id' => 28, 'from' => 22, 'to' => 23, 'name' => 'Koridor KOPSIS & Taman'],
            ['id' => 29, 'from' => 23, 'to' => 24, 'name' => 'Koridor Kantin & Lap. Basket'],

            // Koridor Selatan & Tengah Blok B
            ['id' => 30, 'from' => 21, 'to' => 25, 'name' => 'Koridor BP & UKS'],
            ['id' => 31, 'from' => 25, 'to' => 26, 'name' => 'Koridor BP & UKS'],
            ['id' => 32, 'from' => 26, 'to' => 32, 'name' => 'Koridor Selatan Lap. Upacara'],
            ['id' => 33, 'from' => 22, 'to' => 33, 'name' => 'Koridor Lab Fisika'],
            ['id' => 34, 'from' => 33, 'to' => 32, 'name' => 'Koridor Taman Tengah'],
            ['id' => 35, 'from' => 32, 'to' => 27, 'name' => 'Koridor Perpus 2'],
            ['id' => 36, 'from' => 27, 'to' => 28, 'name' => 'Koridor Selatan Blok B'],
            ['id' => 37, 'from' => 28, 'to' => 34, 'name' => 'Koridor Kelas X Timur'],

            // Koridor Utara & Timur Blok B (keliling Lapangan Upacara)
            ['id' => 38, 'from' => 24, 'to' => 29, 'name' => 'Koridor Utara Blok B'],
            ['id' => 39, 'from' => 29, 'to' => 30, 'name' => 'Koridor Utara Blok B'],
            ['id' => 40, 'from' => 30, 'to' => 31, 'name' => 'Koridor Utara Lap. Upacara'],
            ['id' => 41, 'from' => 30, 'to' => 32, 'name' => 'Jalur Tengah Lap. Upacara'],
            ['id' => 42, 'from' => 31, 'to' => 28, 'name' => 'Koridor Timur Blok B (Kelas X)'],
        ];
    }
}
