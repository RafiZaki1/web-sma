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
            ['name' => 'Subandi, S.Pd., M.Pd.', 'role' => 'Kepala Sekolah', 'photo_url' => '/images/kepala-sekolah.jpg'],
            ['name' => 'Dra. Dyah Renaningtyas', 'role' => 'Guru Sejarah', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7386-683x1024.jpg'],
            ['name' => 'Titik Muslikah, S.Pd.I.', 'role' => 'Guru PAI', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7178-683x1024.jpg'],
            ['name' => 'Drs. Suwarno', 'role' => 'Guru Sejarah', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/Salinan-_MG_7775-683x1024.jpg'],
            ['name' => 'Pujianto, S.Pd.', 'role' => 'Guru Geografi', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/Salinan-_MG_7770-683x1024.jpg'],
            ['name' => 'Dhesy Purwandhany, S.Pd.I.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7235-683x1024.jpg'],
            ['name' => 'Agus Budi Setiawan, S.Pd.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7253-683x1024.jpg'],
            ['name' => 'Heny Tri Mayasari, M.Pd.', 'role' => 'Guru Bahasa Indonesia dan Bahasa Jawa', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7328-683x1024.jpg'],
            ['name' => 'Hilda Purnamasari, S.Pd.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/Hilda.jpg'],
            ['name' => "Issya'idah, S.Pd.", 'role' => 'Guru Bahasa Indonesia', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7321-683x1024.jpg'],
            ['name' => 'Tutik Rochana, S.Pd.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7184-683x1024.jpg'],
            ['name' => 'Adri Nirmala, S.Pd.', 'role' => 'Guru Bahasa Indonesia dan Bahasa Jawa', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7201-683x1024.jpg'],
            ['name' => 'Aida Wulaningsih, S.Pd.', 'role' => 'Guru Bahasa Inggris', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7271-683x1024.jpg'],
            ['name' => 'Cahyanti Lusiandri, S.Pd.', 'role' => 'Guru Bahasa Inggris', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7209-683x1024.jpg'],
            ['name' => 'Drs. Teguh Widodo', 'role' => 'Guru Bahasa Inggris', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7221-683x1024.jpg'],
            ['name' => 'Arif Suryanto, S.Pd.', 'role' => 'Guru Bahasa Jawa', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7219-683x1024.jpg'],
            ['name' => 'Rifdah Awaliyah Zuhroh, S.Pd.', 'role' => 'Guru Bahasa Jawa', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7267-683x1024.jpg'],
            ['name' => 'Yuli Amalia, S.Pd.', 'role' => 'Guru Bahasa Jepang', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7280-683x1024.jpg'],
            ['name' => 'Dra. Sukmi Aminatun', 'role' => 'Guru Biologi', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7194-683x1024.jpg'],
            ['name' => 'Lailatul Maqfiroh, S.Pd.', 'role' => 'Guru Biologi', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7190-683x1024.jpg'],
            ['name' => 'Setiawan Aji Saputra, S.Pd.', 'role' => 'Guru Biologi dan PKWU', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7275-683x1024.jpg'],
            ['name' => 'Sri Suyanti, S.Pd.', 'role' => 'Guru Biologi', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7197-683x1024.jpg'],
            ['name' => "Alfiyah Mu'arofah, S.Pd.", 'role' => 'Guru BK', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7203-683x1024.jpg'],
            ['name' => 'M. Dwi Maulidan', 'role' => 'Guru BK dan PKWU', 'photo_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/MG_7215-683x1024.jpg'],
        ];

        foreach ($teachers as $i => $t) {
            Teacher::firstOrCreate(['name' => $t['name']], $t + ['sort_order' => ($i + 1) * 10]);
        }
    }
}
