<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

/**
 * Prestasi terverifikasi (sumber: situs resmi sekolah dan Radar Mojokerto).
 * Menghapus entri contoh lama yang tidak bersumber, lalu memasukkan/memperbarui
 * daftar terverifikasi (dicocokkan lewat judul). Aman dijalankan ulang.
 * Jalankan: php artisan db:seed --class=AchievementSeeder
 */
class AchievementSeeder extends Seeder
{
    /** Entri contoh lama: tanpa sumber, atau versi lama dengan kelas/peraih yang tidak sesuai sumber. */
    private const UNSOURCED = [
        'Olimpiade Sains Nasional (OSN-K) Bidang Kebumian',
        'Festival Lomba Seni Siswa Nasional (FLS2N) Tari Kreasi',
        'Kejuaraan Karate Inkai Open Se-Jawa Timur',
        'Kompetisi Esai Ilmiah Pelajar Nusantara',
        'Lomba Film Pendek Festival Pemuda',
        'Cerdas Cermat Empat Pilar Kebangsaan',
    ];

    private const RENAMED = [
        'Volleyball Tournament SMA/MA/SMK se-Jawa Timur, Lustrum IX Unisma' => 'Turnamen Bola Voli SMA/MA/SMK se-Jawa Timur, Lustrum IX Universitas Islam Malang',
        'Lomba Desain Rumah' => 'House Design Competition, Universitas Negeri Malang',
        'Ramadhan League Piala Radar Mojokerto' => 'Ramadhan League Bola Basket Piala Jawa Pos Radar Mojokerto',
        'LCC Empat Pilar Kebangsaan (IPNU-IPPNU)' => 'Lomba Cerdas Cermat Empat Pilar Kebangsaan IPNU-IPPNU',
        'Olimpiade PMR' => 'Olimpiade Palang Merah Remaja (PMR)',
        'Turnamen Voli Kapolres Cup ke-12' => 'Turnamen Bola Voli Kapolres Cup XII',
        'Soekarno Run 5000 m' => 'Lomba Lari Soekarno Run 5.000 m',
    ];

    public function run(): void
    {
        Achievement::whereIn('title', self::UNSOURCED)->delete();

        $radar = 'https://radarmojokerto.jawapos.com/pendidikan/2609250001/sman-1-mojokerto-torehkan-rentetan-prestasi-membanggakan';
        $school = 'https://sman1mojokerto.sch.id/uncategorized/';

        // Judul lama -> nama lomba lengkap (dicocokkan lewat judul, jadi ganti dulu).
        foreach (self::RENAMED as $old => $new) {
            Achievement::where('title', $old)->update(['title' => $new]);
        }

        // [judul, peraih, kelas, urutan, label, tingkat, kategori, penyelenggara, tahun, tanggal, label tanggal, foto, sumber]
        // Format seragam: nama lomba lengkap; peraih = nama siswa atau "Tim ..."; waktu = "tanggal Bulan Tahun", "Bulan Tahun", atau "Tahun".
        $items = [
            ['Turnamen Bola Voli SMA/MA/SMK se-Jawa Timur, Lustrum IX Universitas Islam Malang', 'Tim Voli Putri', null, 3, 'Juara 3', 'Provinsi', 'Olahraga', 'Universitas Islam Malang', 2026, '2026-09-01', '1–4 September 2026', '/images/berita/voli-putri-unisma-2026.webp', $radar],
            ['Karate Open Tournament Piala Bergilir Danrem 082/CPYJ', 'Tim Karate', null, 4, '4 medali kumite', 'Terbuka', 'Olahraga', 'Korem 082/CPYJ', 2026, '2026-08-22', '22–23 Agustus 2026', '/images/berita/karate-piala-danrem-2026.webp', 'https://radarmojokerto.jawapos.com/pendidikan/2609250003/tatap-gelaran-popda-xv-jatim-2026'],
            ['House Design Competition, Universitas Negeri Malang', 'Tim Desain (2 siswa)', null, 3, 'Juara 3', '', 'Akademik', 'Prodi D4 Teknologi Rekayasa Bangunan Gedung, Universitas Negeri Malang', 2026, '2026-09-01', '2026', null, $radar],
            ['Lomba Film Pendek Festival Pemuda Kota Mojokerto', 'Aqsa Madina & Varrel Aghi R.', null, 1, 'Juara 1', 'Kota', 'Seni & Media', 'Festival Pemuda Kota Mojokerto', 2025, '2025-10-01', 'Oktober 2025', '/images/prestasi/film-pendek-2025.webp', $school.'siswa-sman-1-mojokerto-raih-juara-1-lomba-film-pendek-festival-pemuda-kota-mojokerto/'],
            ['Kejuaraan Provinsi Korfball Jawa Timur', 'Kezia & Vega', null, 2, 'Juara 2', 'Provinsi', 'Olahraga', null, 2025, '2025-10-01', 'Oktober 2025', '/images/prestasi/korfball-2025.webp', $school.'%f0%9f%8f%86-siswa-sman-1-mojokerto-raih-juara-2-kejurprov-korfball/'],
            ['Ramadhan League Bola Basket Piala Jawa Pos Radar Mojokerto', 'Tim Basket Putra', null, 2, 'Juara 2', 'Kota', 'Olahraga', 'Jawa Pos Radar Mojokerto', 2025, null, '2025', null, null],
            ['Lomba Cerdas Cermat Empat Pilar Kebangsaan IPNU-IPPNU', 'Sherin Nadya Putri Nabila', null, 2, 'Juara 2', 'Kota', 'Akademik', 'IPNU-IPPNU Kota Mojokerto', 2025, null, '2025', null, null],
            ['Olimpiade Palang Merah Remaja (PMR)', 'Febriana Dwi Fatmawati', null, 4, 'Juara Harapan 2', 'Kota', 'Non-Akademik', null, 2025, null, '2025', null, null],
            ['Turnamen Bola Voli Kapolres Cup XII', 'Tim Voli Putra & Putri', null, 2, 'Juara 2 & 3', 'Kota', 'Olahraga', 'Polres Mojokerto Kota', 2024, '2024-08-01', '2024', '/images/berita/voli-kapolres-cup-2024.webp', $school.'elementor-305/'],
            ["Musabaqah Syarhil Qur'an (MSQ), MTQ ke-VIII Kota Mojokerto", 'Tim MSQ', null, 4, 'Juara Harapan', 'Kota', 'Keagamaan', null, 2024, '2024-05-01', '2024', '/images/berita/msq-mtq-2024.webp', $school.'tim-msq-sman-1-kota-mojokerto-raih-juara-harapan-dalam-musabaqah-tilawatil-quran-mtq-ke-viii-tahun-2024/'],
            ['Lomba Lari Soekarno Run 5.000 m', 'Fiki Ferdian', null, 3, 'Juara 3', 'Kota', 'Olahraga', null, 2023, null, '2023', null, null],
        ];

        foreach ($items as [$title, $who, $class, $rank, $label, $level, $category, $organizer, $year, $on, $dateLabel, $image, $source]) {
            Achievement::updateOrCreate(['title' => $title], [
                'student_name' => $who,
                'student_class' => $class,
                'rank' => $rank,
                'medal_label' => $label,
                'level' => $level,
                'category' => $category,
                'organizer' => $organizer,
                'year' => $year,
                'achieved_on' => $on,
                'date_label' => $dateLabel,
                'image_url' => $image,
                'source_url' => $source,
            ]);
        }
    }
}
