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
    }
}
