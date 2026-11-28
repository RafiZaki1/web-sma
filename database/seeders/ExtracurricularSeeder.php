<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use Illuminate\Database\Seeder;

/**
 * Daftar ekstrakurikuler resmi sesuai https://sman1mojokerto.sch.id/extrakulikuler/,
 * ditambah Pramuka (Ambalan Hayam Wuruk – Srikandi) yang aktif menurut berita sekolah.
 * Foto hanya dipasang bila ada dokumentasi asli dari sekolah; sisanya diunggah lewat admin.
 * Jadwal & pembina dikosongkan karena belum dipublikasikan sekolah.
 */
class ExtracurricularSeeder extends Seeder
{
    public function run(): void
    {
        $ekskuls = [
            ['name' => 'Basket', 'category' => 'Olahraga', 'image_url' => '/images/ekskul/basket.webp',
                'description' => 'Tim bola basket putra dan putri Smansa yang rutin bertanding di DBL, liga Ramadhan, dan turnamen pelajar se-Mojokerto.',
                'achievement_highlight' => 'Juara 3 putra KAJARI Cup 2025 · Runner-up Ramadhan League Piala Radar Mojokerto'],
            ['name' => 'Volly', 'category' => 'Olahraga', 'image_url' => '/images/ekskul/voli.webp',
                'description' => 'Pembinaan bola voli putra dan putri: teknik dasar, strategi tim, dan persiapan kejuaraan antarpelajar.',
                'achievement_highlight' => 'Juara 2 putri & Juara 3 putra Kapolres Mojokerto Kota Cup XII 2024'],
            ['name' => 'Pramuka', 'category' => 'Kepemimpinan', 'image_url' => '/images/ekskul/pramuka.webp',
                'description' => 'Gugus depan Smansa dengan Ambalan Hayam Wuruk – Srikandi: latihan kepemimpinan, kemandirian, dan aksi peduli lingkungan.',
                'achievement_highlight' => 'Juara 1 Lomba Wirausaha Lingkungan Hidup Kwarda Jawa Timur 2025'],
            ['name' => 'Futsal', 'category' => 'Olahraga',
                'description' => 'Latihan futsal untuk membangun kerja sama tim, kebugaran, dan sportivitas siswa.'],
            ['name' => "Baca Tulis Qur'an", 'category' => 'Keagamaan', 'image_url' => '/images/ekskul/btq.webp',
                'description' => "Bimbingan membaca dan menulis Al-Qur'an dengan tajwid yang benar, sekaligus wadah persiapan lomba keagamaan seperti MSQ.",
                'achievement_highlight' => 'Juara Harapan Musabaqah Syarhil Qur\'an MTQ ke-VIII 2024'],
            ['name' => 'Banjari', 'category' => 'Keagamaan',
                'description' => 'Seni hadrah dan sholawat banjari yang tampil di acara keagamaan sekolah maupun lomba.'],
            ['name' => 'SKI', 'category' => 'Keagamaan',
                'description' => 'Sie Kerohanian Islam: kajian rutin, peringatan hari besar Islam, dan kegiatan sosial keagamaan di sekolah.'],
            ['name' => 'Tari Tradisional', 'category' => 'Seni & Budaya',
                'description' => 'Latihan tari tradisional Nusantara untuk pentas sekolah, festival budaya, dan lomba seni.'],
            ['name' => 'Paduan Suara', 'category' => 'Seni & Budaya',
                'description' => 'Paduan suara sekolah yang mengisi upacara, wisuda, dan acara resmi Smansa.'],
            ['name' => 'Jurnalistik', 'category' => 'Media & Teknologi',
                'description' => 'Belajar menulis berita, wawancara, dan fotografi untuk liputan kegiatan sekolah.'],
            ['name' => 'Multimedia', 'category' => 'Media & Teknologi',
                'description' => 'Produksi desain grafis, video, dan konten digital untuk publikasi sekolah.'],
            ['name' => 'KIR (Karya Tulis Ilmiah)', 'category' => 'Ilmiah',
                'description' => 'Kelompok Ilmiah Remaja: meneliti, menulis karya ilmiah, dan menyiapkan lomba riset pelajar.'],
            ['name' => 'PIK-R Kompas', 'category' => 'Ilmiah',
                'description' => 'Pusat Informasi dan Konseling Remaja: edukasi kesehatan remaja dan konseling sebaya bersama BKKBN.'],
        ];

        Extracurricular::query()->delete();
        foreach ($ekskuls as $i => $eks) {
            Extracurricular::create($eks + ['sort_order' => ($i + 1) * 10]);
        }
    }
}
