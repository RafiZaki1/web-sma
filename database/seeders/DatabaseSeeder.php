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

        // 3. Seed Agendas
        $agendas = [
            [
                'title' => 'Penilaian Akhir Semester (PAS) Ganjil',
                'event_date' => '2026-12-05',
                'time_range' => '07.00 – 12.00 WIB',
                'location' => 'Ruang kelas & CBT Lab',
                'category' => 'Akademik',
                'description' => 'Pelaksanaan asesmen sumatif akhir semester ganjil berbasis CBT untuk kelas X, XI, dan XII.',
            ],
            [
                'title' => 'Classmeeting & Gelar Karya P5 Smansa',
                'event_date' => '2026-12-14',
                'time_range' => '07.30 – 14.00 WIB',
                'location' => 'Lapangan Utama & Aula',
                'category' => 'Kesiswaan',
                'description' => 'Pertandingan olahraga antar-kelas dan pameran Projek Penguatan Profil Pelajar Pancasila.',
            ],
            [
                'title' => 'Pembagian Rapor Semester Ganjil',
                'event_date' => '2026-12-19',
                'time_range' => '08.00 – 11.30 WIB',
                'location' => 'Aula & Ruang Kelas',
                'category' => 'Akademik',
                'description' => 'Penyerahan laporan hasil belajar siswa kepada orang tua/wali murid.',
            ],
            [
                'title' => 'Hari Pertama Masuk Semester Genap',
                'event_date' => '2027-01-05',
                'time_range' => '06.45 – 15.00 WIB',
                'location' => 'Lapangan Upacara',
                'category' => 'Upacara',
                'description' => 'Upacara bendera pembukaan semester genap tahun ajaran 2026/2027.',
            ],
            [
                'title' => 'Sosialisasi & Simulasi Pengambilan PIN SPMB 2027',
                'event_date' => '2027-05-18',
                'time_range' => '08.00 – 14.00 WIB',
                'location' => 'Posko Layanan SPMB Smansa',
                'category' => 'SPMB',
                'description' => 'Layanan pendampingan verifikasi berkas dan pengambilan PIN bagi calon peserta didik baru.',
            ],
        ];

        foreach ($agendas as $agenda) {
            Agenda::create($agenda);
        }

        // 4. Seed Galleries
        $galleries = [
            [
                'title' => 'Olahraga Bersama Gaspoll Jatim',
                'category' => 'GTK',
                'caption' => 'Kegiatan senam pagi dan olahraga persahabatan GTK SMAN 1 Kota Mojokerto bersama SLB Kranggan.',
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2026/04/WhatsApp-Image-2026-04-17-at-09.12.36-1.jpeg',
                'grid_class' => 'g1',
                'taken_at' => '2026-04-17',
            ],
            [
                'title' => 'Apresiasi Siswa Berprestasi di Lapangan Utama',
                'category' => 'Prestasi',
                'caption' => 'Penyerahan piala dan piagam penghargaan oleh Kepala Sekolah kepada para juara lomba tingkat kota dan provinsi.',
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-29-at-18.34.07.jpeg',
                'grid_class' => 'g2',
                'taken_at' => '2025-10-29',
            ],
            [
                'title' => 'Kebersamaan Pendidik & Tenaga Kependidikan',
                'category' => 'GTK',
                'caption' => 'Kekompakan dewan guru SMAN 1 Kota Mojokerto dalam mendukung budaya sekolah sehat dan ramah anak.',
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2026/04/WhatsApp-Image-2026-04-17-at-09.12.17-1.jpeg',
                'grid_class' => 'g3',
                'taken_at' => '2026-04-17',
            ],
            [
                'title' => 'Medali Perak Kejurprov Korfball Jatim',
                'category' => 'Prestasi',
                'caption' => 'Atlet pelajar Smansa bersama trofi dan medali Kejuaraan Provinsi Korfball Jawa Timur.',
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-30-at-09.12.04-1.jpeg',
                'grid_class' => '',
                'taken_at' => '2025-10-30',
            ],
            [
                'title' => 'Workshop Optimalisasi Rapor Pendidikan',
                'category' => 'Kegiatan',
                'caption' => 'Sesi diskusi dan pemetaan program prioritas sekolah berbasis Rapor Pendidikan dan Rumah Pendidikan.',
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2026/08/WhatsApp-Image-2026-08-12-at-10.35.28.jpeg',
                'grid_class' => 'g5',
                'taken_at' => '2026-08-12',
            ],
            [
                'title' => 'Juara Cerdas Cermat Empat Pilar Kebangsaan',
                'category' => 'Ekstrakurikuler',
                'caption' => 'Tim debat dan cerdas cermat Smansa pada kompetisi tingkat Kota Mojokerto.',
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-25-at-17.21.26.jpeg',
                'grid_class' => '',
                'taken_at' => '2025-10-25',
            ],
        ];

        foreach ($galleries as $gal) {
            Gallery::create($gal);
        }

        // 5. Seed Extracurriculars (daftar resmi sekolah)
        $this->call(ExtracurricularSeeder::class);

        // 6. Jalur SPMB
        $this->call(SpmbTrackSeeder::class);
    }
}
