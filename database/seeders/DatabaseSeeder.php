<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Extracurricular;
use App\Models\Gallery;
use App\Models\News;
use App\Models\SpmbTrack;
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

        // 2. Seed Achievements
        $achievements = [
            [
                'title' => 'Lomba Film Pendek Festival Pemuda',
                'student_name' => 'Aqsa Madina & Varrel Aghi R.',
                'student_class' => 'XI Merdeka 3',
                'rank' => 1,
                'medal_label' => 'Juara 1',
                'level' => 'Kota',
                'category' => 'Seni & Media',
                'organizer' => 'Disporapar Kota Mojokerto',
                'year' => 2025,
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-30-at-10.10.20.jpeg',
            ],
            [
                'title' => 'Kejuaraan Provinsi Korfball Jawa Timur',
                'student_name' => 'Ananda Kezia & Vega',
                'student_class' => 'XI-5 & XII-4',
                'rank' => 2,
                'medal_label' => 'Juara 2',
                'level' => 'Provinsi',
                'category' => 'Olahraga',
                'organizer' => 'PKSI Jawa Timur',
                'year' => 2025,
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-30-at-09.12.04-1.jpeg',
            ],
            [
                'title' => 'Ramadhan League Piala Radar Mojokerto',
                'student_name' => 'Tim Basket Putra Smansa',
                'student_class' => 'Tim Ekstrakurikuler',
                'rank' => 2,
                'medal_label' => 'Juara 2',
                'level' => 'Kota',
                'category' => 'Olahraga',
                'organizer' => 'Jawa Pos Radar Mojokerto',
                'year' => 2026,
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-29-at-18.34.07.jpeg',
            ],
            [
                'title' => 'Cerdas Cermat Empat Pilar Kebangsaan',
                'student_name' => 'Sherin Nadya Putri Nabila',
                'student_class' => 'XII Merdeka 2',
                'rank' => 2,
                'medal_label' => 'Juara 2',
                'level' => 'Kota',
                'category' => 'Akademik',
                'organizer' => 'Bakesbangpol Kota Mojokerto',
                'year' => 2025,
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-25-at-17.21.26.jpeg',
            ],
            [
                'title' => 'Olimpiade Sains Nasional (OSN-K) Bidang Kebumian',
                'student_name' => 'Muhammad Rafi Pratama',
                'student_class' => 'XI Merdeka 4',
                'rank' => 1,
                'medal_label' => 'Juara 1',
                'level' => 'Kota',
                'category' => 'Akademik',
                'organizer' => 'Puspresnas Kemendikdasmen',
                'year' => 2026,
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-29-at-18.34.07.jpeg',
            ],
            [
                'title' => 'Festival Lomba Seni Siswa Nasional (FLS2N) Tari Kreasi',
                'student_name' => 'Sanggar Tari Smansa',
                'student_class' => 'X & XI Merdeka',
                'rank' => 1,
                'medal_label' => 'Juara 1',
                'level' => 'Kota',
                'category' => 'Seni & Media',
                'organizer' => 'Cabang Dinas Pendidikan Wil. Kab/Kota Mojokerto',
                'year' => 2026,
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-30-at-10.10.20.jpeg',
            ],
            [
                'title' => 'Kejuaraan Karate Inkai Open Se-Jawa Timur',
                'student_name' => 'Bagas Satrio Wibowo',
                'student_class' => 'X Merdeka 5',
                'rank' => 3,
                'medal_label' => 'Juara 3',
                'level' => 'Provinsi',
                'category' => 'Olahraga',
                'organizer' => 'FORKI Jawa Timur',
                'year' => 2026,
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-25-at-17.21.26.jpeg',
            ],
            [
                'title' => 'Kompetisi Esai Ilmiah Pelajar Nusantara',
                'student_name' => 'Nadia Aulia & Dinda Saraswati',
                'student_class' => 'XII Merdeka 1',
                'rank' => 1,
                'medal_label' => 'Medali Emas',
                'level' => 'Nasional',
                'category' => 'Akademik',
                'organizer' => 'Universitas Negeri Surabaya',
                'year' => 2026,
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2026/08/WhatsApp-Image-2026-08-12-at-10.35.28.jpeg',
            ],
        ];

        foreach ($achievements as $ach) {
            Achievement::create($ach);
        }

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

        // 5. Seed Extracurriculars
        $ekskuls = [
            ['name' => 'Basket Smansa (Smansa Basketball)', 'category' => 'Olahraga', 'schedule' => 'Selasa & Jumat, 15.30 WIB', 'coach' => 'Coach Hendra', 'description' => 'Pembinaan atlet bola basket putra dan putri untuk kompetisi DBL dan turnamen regional.', 'achievement_highlight' => 'Runner-up Ramadhan League Piala Radar Mojokerto'],
            ['name' => 'Korfball Smansa', 'category' => 'Olahraga', 'schedule' => 'Rabu & Sabtu, 15.00 WIB', 'coach' => 'Pembina Olahraga Prestasi', 'description' => 'Cabang olahraga bola keranjang campuran yang rutin menyumbang atlet tingkat Provinsi Jawa Timur.', 'achievement_highlight' => 'Juara 2 Kejurprov Korfball Jawa Timur'],
            ['name' => 'Sinematografi & Jurnalistik (Smansa Media)', 'category' => 'Seni & Media', 'schedule' => 'Kamis, 15.30 WIB', 'coach' => 'Tim Humas & Bahasa', 'description' => 'Wadah produksi film pendek, fotografi, majalah sekolah, dan liputan konten media sosial.', 'achievement_highlight' => 'Juara 1 Film Pendek Festival Pemuda Kota Mojokerto'],
            ['name' => 'Kader Adiwiyata & Green Club', 'category' => 'Sains & Lingkungan', 'schedule' => 'Jumat, 14.30 WIB', 'coach' => 'Pokja Adiwiyata', 'description' => 'Penggerak utama konservasi energi, hidroponik, kompos mandiri, dan inovasi daur ulang sekolah.', 'achievement_highlight' => 'Penghargaan Sekolah Adiwiyata Nasional'],
            ['name' => 'KIR & Klub Olimpiade Sains (OSN)', 'category' => 'Sains & Lingkungan', 'schedule' => 'Senin & Rabu, 15.15 WIB', 'coach' => 'Tim Pembina Olimpiade', 'description' => 'Pembinaan riset karya ilmiah remaja dan persiapan intensif 9 bidang Olimpiade Sains Nasional.', 'achievement_highlight' => 'Medali Emas Kompetisi Esai Ilmiah Nasional'],
            ['name' => 'Paskibra Satria Smansa', 'category' => 'Kepemimpinan', 'schedule' => 'Selasa & Kamis, 15.30 WIB', 'coach' => 'Pembina Kesiswaan', 'description' => 'Pelatihan baris-berbaris, tata upacara bendera, dan pembentukan disiplin kepemimpinan.', 'achievement_highlight' => 'Anggota Paskibraka Kota & Provinsi Jawa Timur'],
            ['name' => 'Palang Merah Remaja (PMR Wira)', 'category' => 'Kepemimpinan', 'schedule' => 'Rabu, 15.30 WIB', 'coach' => 'UKS & PMI Kota Mojokerto', 'description' => 'Pelatihan pertolongan pertama, kesehatan remaja, dan aksi donor darah sukarela.', 'achievement_highlight' => 'Juara Umum Jumbara PMR Kota Mojokerto'],
            ['name' => 'Sanggar Tari & Karawitan', 'category' => 'Seni & Media', 'schedule' => 'Jumat, 15.00 WIB', 'coach' => 'Guru Seni Budaya', 'description' => 'Pelestarian seni tari tradisional Majapahitan, tari kreasi baru, dan musik gamelan.', 'achievement_highlight' => 'Juara 1 FLS2N Tari Kreasi Tingkat Kota'],
        ];

        foreach ($ekskuls as $eks) {
            Extracurricular::create($eks);
        }

        // 6. Seed SPMB Tracks
        $tracks = [
            [
                'code' => 'domisili',
                'name' => 'Jalur Domisili (Wilayah)',
                'quota_percent' => 35,
                'quota_seats' => 112,
                'schedule' => '22 – 25 Juni 2027',
                'min_score_info' => 'Prioritas jarak domisili KK ke sekolah & nilai rapor apabila kuota batas sama',
                'description' => 'Diperuntukkan bagi calon murid yang berdomisili di wilayah rayon/zonasi penetapan Kota Mojokerto dan sekitarnya.',
                'requirements' => [
                    'Kartu Keluarga (KK) asli yang diterbitkan minimal 1 tahun sebelum tanggal pendaftaran',
                    'Ijazah SMP/MTs atau Surat Keterangan Lulus (SKL) asli',
                    'Rapor semester 1 s.d. 5 yang telah diverifikasi sekolah asal',
                    'Titik koordinat rumah tinggal yang telah diverifikasi saat pengambilan PIN',
                ],
            ],
            [
                'code' => 'afirmasi',
                'name' => 'Jalur Afirmasi & Disabilitas',
                'quota_percent' => 30,
                'quota_seats' => 96,
                'schedule' => '15 – 17 Juni 2027',
                'min_score_info' => 'Bukti kepesertaan program bantuan pemerintah (KIP/PKH/DTKS) & jarak domisili',
                'description' => 'Jalur khusus bagi calon murid dari keluarga ekonomi tidak mampu serta penyandang disabilitas.',
                'requirements' => [
                    'Terdaftar aktif dalam DTKS atau memiliki Kartu Indonesia Pintar (KIP) / PKH',
                    'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) keabsahan dokumen bermeterai',
                    'Kartu Keluarga (KK) dan Akta Kelahiran asli',
                    'Hasil asesmen psikolog/dokter khusus bagi pendaftar afirmasi disabilitas',
                ],
            ],
            [
                'code' => 'prestasi_akademik',
                'name' => 'Jalur Prestasi Nilai Akademik (Rapor)',
                'quota_percent' => 25,
                'quota_seats' => 80,
                'schedule' => '18 – 20 Juni 2027',
                'min_score_info' => 'Indeks gabungan rerata nilai rapor SMP semester 1–5 (70%) + Indeks Sekolah Asal (30%)',
                'description' => 'Seleksi berbasis pemeringkatan nilai akademik rapor SMP/sederajat dari dalam maupun luar rayon.',
                'requirements' => [
                    'Nilai pengetahuan rapor semester 1 s.d. 5 mata pelajaran wajib yang diinput oleh SMP asal',
                    'Surat Keterangan Lulus (SKL) / Ijazah SMP sederajat',
                    'PIN pendaftaran aktif dari portal spmbjatim.net',
                ],
            ],
            [
                'code' => 'prestasi_lomba',
                'name' => 'Jalur Prestasi Lomba (Akademik & Non-Akademik)',
                'quota_percent' => 5,
                'quota_seats' => 16,
                'schedule' => '15 – 17 Juni 2027',
                'min_score_info' => 'Bobot skor piagam kejuaraan tingkat Kota/Kabupaten, Provinsi, Nasional, atau Internasional',
                'description' => 'Apresiasi bagi siswa berprestasi juara 1, 2, atau 3 pada kejuaraan resmi berjenjang maupun tidak berjenjang.',
                'requirements' => [
                    'Piagam/Sertifikat kejuaraan asli (maksimal diterbitkan 3 tahun terakhir)',
                    'Surat keterangan/legalisir dari induk organisasi cabang olahraga atau penyelenggara resmi',
                    'Dokumentasi foto/video saat penyerahan medali atau pelaksanaan lomba',
                ],
            ],
            [
                'code' => 'mutasi',
                'name' => 'Jalur Mutasi Tugas Orang Tua & Anak Guru',
                'quota_percent' => 5,
                'quota_seats' => 16,
                'schedule' => '15 – 17 Juni 2027',
                'min_score_info' => 'SK Pindah Tugas orang tua/wali maksimal 1 tahun terakhir & jarak tempat tinggal sementara',
                'description' => 'Diperuntukkan bagi calon murid yang mengikuti perpindahan tugas kedinasan orang tua/wali atau anak guru/tenaga kependidikan.',
                'requirements' => [
                    'Surat Keputusan (SK) pindah tugas orang tua dari instansi/perusahaan asal dan tujuan',
                    'Surat Keterangan Domisili dari kelurahan setempat di Kota Mojokerto',
                    'SK penugasan bagi pendaftar kuota anak guru/tenaga kependidikan SMAN 1 Kota Mojokerto',
                ],
            ],
        ];

        foreach ($tracks as $track) {
            SpmbTrack::create($track);
        }
    }
}
