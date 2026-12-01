<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

/**
 * Teaching staff as listed on https://sman1mojokerto.sch.id/data-pendidik/ (Nov 2026).
 * Motivational quotes are intentionally empty: they must come from each teacher (fill via /admin/guru).
 * Safe to re-run: matches on name and keeps admin-edited fields.
 */
class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            ['name' => 'Subandi, S.Pd., M.Pd.', 'role' => 'Kepala Sekolah', 'photo_url' => '/images/kepala-sekolah.webp'],
            ['name' => 'Dra. Dyah Renaningtyas', 'role' => 'Guru Sejarah', 'photo_url' => '/images/guru/mg-7386-683x1024.webp'],
            ['name' => 'Titik Muslikah, S.Pd.I.', 'role' => 'Guru PAI', 'photo_url' => '/images/guru/mg-7178-683x1024.webp'],
            ['name' => 'Drs. Suwarno', 'role' => 'Guru Sejarah', 'photo_url' => '/images/guru/salinan-mg-7775-683x1024.webp'],
            ['name' => 'Pujianto, S.Pd.', 'role' => 'Guru Geografi', 'photo_url' => '/images/guru/salinan-mg-7770-683x1024.webp'],
            ['name' => 'Dhesy Purwandhany, S.Pd.I.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => '/images/guru/mg-7235-683x1024.webp'],
            ['name' => 'Agus Budi Setiawan, S.Pd.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => '/images/guru/mg-7253-683x1024.webp'],
            ['name' => 'Heny Tri Mayasari, M.Pd.', 'role' => 'Guru Bahasa Indonesia dan Bahasa Jawa', 'photo_url' => '/images/guru/mg-7328-683x1024.webp'],
            ['name' => 'Hilda Purnamasari, S.Pd.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => '/images/guru/hilda.webp'],
            ['name' => "Issya'idah, S.Pd.", 'role' => 'Guru Bahasa Indonesia', 'photo_url' => '/images/guru/mg-7321-683x1024.webp'],
            ['name' => 'Tutik Rochana, S.Pd.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => '/images/guru/mg-7184-683x1024.webp'],
            ['name' => 'Adri Nirmala, S.Pd.', 'role' => 'Guru Bahasa Indonesia dan Bahasa Jawa', 'photo_url' => '/images/guru/mg-7201-683x1024.webp'],
            ['name' => 'Aida Wulaningsih, S.Pd.', 'role' => 'Guru Bahasa Inggris', 'photo_url' => '/images/guru/mg-7271-683x1024.webp'],
            ['name' => 'Cahyanti Lusiandri, S.Pd.', 'role' => 'Guru Bahasa Inggris', 'photo_url' => '/images/guru/mg-7209-683x1024.webp'],
            ['name' => 'Drs. Teguh Widodo', 'role' => 'Guru Bahasa Inggris', 'photo_url' => '/images/guru/mg-7221-683x1024.webp'],
            ['name' => 'Arif Suryanto, S.Pd.', 'role' => 'Guru Bahasa Jawa', 'photo_url' => '/images/guru/mg-7219-683x1024.webp'],
            ['name' => 'Rifdah Awaliyah Zuhroh, S.Pd.', 'role' => 'Guru Bahasa Jawa', 'photo_url' => '/images/guru/mg-7267-683x1024.webp'],
            ['name' => 'Yuli Amalia, S.Pd.', 'role' => 'Guru Bahasa Jepang', 'photo_url' => '/images/guru/mg-7280-683x1024.webp'],
            ['name' => 'Dra. Sukmi Aminatun', 'role' => 'Guru Biologi', 'photo_url' => '/images/guru/mg-7194-683x1024.webp'],
            ['name' => 'Lailatul Maqfiroh, S.Pd.', 'role' => 'Guru Biologi', 'photo_url' => '/images/guru/mg-7190-683x1024.webp'],
            ['name' => 'Setiawan Aji Saputra, S.Pd.', 'role' => 'Guru Biologi dan PKWU', 'photo_url' => '/images/guru/mg-7275-683x1024.webp'],
            ['name' => 'Sri Suyanti, S.Pd.', 'role' => 'Guru Biologi', 'photo_url' => '/images/guru/mg-7197-683x1024.webp'],
            ['name' => "Alfiyah Mu'arofah, S.Pd.", 'role' => 'Guru BK', 'photo_url' => '/images/guru/mg-7203-683x1024.webp'],
            ['name' => 'M. Dwi Maulidan', 'role' => 'Guru BK dan PKWU', 'photo_url' => '/images/guru/mg-7215-683x1024.webp'],
        ];

        foreach ($teachers as $i => $t) {
            $teacher = Teacher::firstOrCreate(['name' => $t['name']], $t + ['sort_order' => ($i + 1) * 10]);
            if ($teacher->photo_url && (str_starts_with($teacher->photo_url, 'http') || $teacher->photo_url === '/images/kepala-sekolah.jpg')) {
                $teacher->update(['photo_url' => $t['photo_url']]);
            }
        }

        // Data contoh untuk presentasi: melengkapi mapel yang belum tercantum di situs sekolah.
        // Bertanda is_sample (label "Data contoh") dan diganti data Dapodik saat implementasi.
        foreach (self::SAMPLE_TEACHERS as $i => [$name, $role]) {
            Teacher::updateOrCreate(['name' => $name], [
                'role' => $role, 'staff_type' => 'pendidik', 'is_sample' => true, 'is_active' => true, 'sort_order' => 600 + $i * 10,
            ]);
        }
        foreach (self::SAMPLE_STAFF as $i => [$name, $role]) {
            Teacher::updateOrCreate(['name' => $name], [
                'role' => $role, 'staff_type' => 'tendik', 'is_sample' => true, 'is_active' => true, 'sort_order' => 900 + $i * 10,
            ]);
        }
    }

    /** [nama contoh, mata pelajaran] — bukan data resmi. */
    private const SAMPLE_TEACHERS = [
        ['Bambang Prasetyo, S.Pd., M.Pd.', 'Guru Matematika'],
        ['Dwi Rahmawati, S.Pd.', 'Guru Matematika'],
        ['Nur Aini Fitriyah, S.Pd.', 'Guru Matematika'],
        ['Hendra Kurniawan, S.Pd.', 'Guru Fisika'],
        ['Ratna Sari Wijayanti, S.Pd., M.Si.', 'Guru Fisika'],
        ['Endang Wahyuningsih, S.Pd.', 'Guru Kimia'],
        ['Fajar Nugroho, S.Pd.', 'Guru Kimia'],
        ['Siti Mardiyah, S.Pd.', 'Guru Ekonomi'],
        ['Yudha Pratama, S.Pd.', 'Guru Ekonomi'],
        ['Anik Susanti, S.Pd.', 'Guru Sosiologi'],
        ['Rizky Amalia, S.Pd.', 'Guru Sosiologi'],
        ['Agung Wibowo, S.Pd.', 'Guru PJOK'],
        ['Dimas Arya Putra, S.Pd.', 'Guru PJOK'],
        ['Wulan Septiani, S.Sn.', 'Guru Seni Budaya'],
        ['Eko Haryanto, S.Pd.', 'Guru Seni Budaya'],
        ['Taufik Hidayat, S.Kom.', 'Guru Informatika'],
        ['Nanda Puspitasari, S.Kom., Gr.', 'Guru Informatika'],
        ['Sri Wahyuni Handayani, S.Pd.', 'Guru PPKn'],
        ['Lukman Hakim, S.Pd.', 'Guru Geografi'],
        ['Ahmad Fauzi, S.Pd.I.', 'Guru PAI'],
    ];

    /** [nama contoh, jabatan] — bukan data resmi. */
    private const SAMPLE_STAFF = [
        ['Rina Oktaviani, S.E.', 'Staf Tata Usaha, Keuangan'],
        ['Lilik Indrawati', 'Staf Tata Usaha, Kepegawaian'],
        ['Ari Setiawan, S.Kom.', 'Operator Dapodik'],
        ['Mochammad Ilham', 'Staf Administrasi Kesiswaan'],
        ['Puji Rahayu, A.Md.', 'Pustakawan'],
        ['Yoga Saputra, A.Md.', 'Laboran IPA'],
        ['Hari Wicaksono, A.Md.', 'Teknisi Laboratorium Komputer'],
        ['Sugeng Riyadi', 'Petugas Keamanan Sekolah'],
    ];
}
