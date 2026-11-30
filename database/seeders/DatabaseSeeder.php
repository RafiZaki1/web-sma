<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Gallery;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Admin account for /admin. Set ADMIN_EMAIL / ADMIN_PASSWORD in .env before seeding;
        //    without a password a random one is generated and printed once.
        $email = env('ADMIN_EMAIL', 'admin@sman1mojokerto.sch.id');
        $password = env('ADMIN_PASSWORD');
        if (! User::where('email', $email)->exists() || $password) {
            if (! $password) {
                $password = Str::password(16, symbols: false);
                $this->command?->warn("Akun admin dibuat: {$email} / {$password}  (simpan sekarang, ganti di /admin/akun)");
            }
            User::updateOrCreate(['email' => $email], ['name' => 'Admin Humas', 'password' => Hash::make($password)]);
        }

        // 1. Seed News

        $this->call(LatestNewsSeeder::class);
        $this->call(TeacherSeeder::class);
        $this->call(DocumentSeeder::class);

        // 2. Prestasi terverifikasi
        $this->call(AchievementSeeder::class);

        // 3. Seed Agendas (disembunyikan hingga terkonfirmasi sumber resmi sekolah)
        $agendas = [
            [
                'title' => 'Penilaian Akhir Semester (PAS) Ganjil',
                'event_date' => '2026-12-05',
                'time_range' => '07.00 – 12.00 WIB',
                'location' => 'Ruang kelas & CBT Lab',
                'category' => 'Akademik',
                'description' => 'Pelaksanaan asesmen sumatif akhir semester ganjil berbasis CBT untuk kelas X, XI, dan XII.',
                'is_published' => false,
            ],
            [
                'title' => 'Classmeeting & Gelar Karya Kokurikuler Smansa',
                'event_date' => '2026-12-14',
                'time_range' => '07.30 – 14.00 WIB',
                'location' => 'Lapangan Utama & Aula',
                'category' => 'Kesiswaan',
                'description' => 'Pertandingan olahraga antar-kelas dan gelar karya kegiatan kokurikuler siswa.',
                'is_published' => false,
            ],
            [
                'title' => 'Pembagian Rapor Semester Ganjil',
                'event_date' => '2026-12-19',
                'time_range' => '08.00 – 11.30 WIB',
                'location' => 'Aula & Ruang Kelas',
                'category' => 'Akademik',
                'description' => 'Penyerahan laporan hasil belajar siswa kepada orang tua/wali murid.',
                'is_published' => false,
            ],
            [
                'title' => 'Hari Pertama Masuk Semester Genap',
                'event_date' => '2027-01-05',
                'time_range' => '06.45 – 15.00 WIB',
                'location' => 'Lapangan Upacara',
                'category' => 'Upacara',
                'description' => 'Upacara bendera pembukaan semester genap tahun ajaran 2026/2027.',
                'is_published' => false,
            ],
            [
                'title' => 'Sosialisasi & Simulasi Pengambilan PIN SPMB 2027',
                'event_date' => '2027-05-18',
                'time_range' => '08.00 – 14.00 WIB',
                'location' => 'Posko Layanan SPMB Smansa',
                'category' => 'SPMB',
                'description' => 'Layanan pendampingan verifikasi berkas dan pengambilan PIN bagi calon peserta didik baru.',
                'is_published' => false,
            ],
        ];

        foreach ($agendas as $agenda) {
            Agenda::create($agenda);
        }

        // 4. Seed Galleries
        $this->call(GallerySeeder::class);

        // 5. Seed Extracurriculars (daftar resmi sekolah)
        $this->call(ExtracurricularSeeder::class);

        // 6. Jalur SPMB
        $this->call(SpmbTrackSeeder::class);
    }
}
