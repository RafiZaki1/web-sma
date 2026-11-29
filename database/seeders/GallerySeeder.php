<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Olahraga Bersama Gaspoll Jatim',
                'category' => 'GTK',
                'caption' => 'Kegiatan senam pagi dan olahraga persahabatan GTK SMAN 1 Kota Mojokerto bersama SLB Kranggan.',
                'image_url' => '/images/berita/foto-2026-04-17-at-09-12-36-1.webp',
                'grid_class' => 'g1',
                'taken_at' => '2026-04-17',
            ],
            [
                'title' => 'Apresiasi Siswa Berprestasi di Lapangan Utama',
                'category' => 'Prestasi',
                'caption' => 'Penyerahan piala dan piagam penghargaan oleh Kepala Sekolah kepada para juara lomba tingkat kota dan provinsi.',
                'image_url' => '/images/galeri/foto-2025-10-29-at-18-34-07.webp',
                'grid_class' => 'g2',
                'taken_at' => '2025-10-29',
            ],
            [
                'title' => 'Kebersamaan Pendidik & Tenaga Kependidikan',
                'category' => 'GTK',
                'caption' => 'Kekompakan dewan guru SMAN 1 Kota Mojokerto dalam mendukung budaya sekolah sehat dan ramah anak.',
                'image_url' => '/images/galeri/foto-2026-04-17-at-09-12-17-1.webp',
                'grid_class' => 'g3',
                'taken_at' => '2026-04-17',
            ],
            [
                'title' => 'Medali Perak Kejurprov Korfball Jatim',
                'category' => 'Prestasi',
                'caption' => 'Atlet pelajar Smansa bersama trofi dan medali Kejuaraan Provinsi Korfball Jawa Timur.',
                'image_url' => '/images/berita/foto-2025-10-30-at-09-12-04-1.webp',
                'grid_class' => '',
                'taken_at' => '2025-10-30',
            ],
            [
                'title' => 'Workshop Optimalisasi Rapor Pendidikan',
                'category' => 'Kegiatan',
                'caption' => 'Sesi diskusi dan pemetaan program prioritas sekolah berbasis Rapor Pendidikan dan Rumah Pendidikan.',
                'image_url' => '/images/berita/foto-2026-08-12-at-10-35-28.webp',
                'grid_class' => 'g5',
                'taken_at' => '2026-08-12',
            ],
            [
                'title' => 'Juara Cerdas Cermat Empat Pilar Kebangsaan',
                'category' => 'Ekstrakurikuler',
                'caption' => 'Tim debat dan cerdas cermat Smansa pada kompetisi tingkat Kota Mojokerto.',
                'image_url' => '/images/galeri/foto-2025-10-25-at-17-21-26.webp',
                'grid_class' => '',
                'taken_at' => '2025-10-25',
            ],
        ];

        foreach ($galleries as $gal) {
            Gallery::updateOrCreate(['title' => $gal['title']], $gal);
        }
    }
}
