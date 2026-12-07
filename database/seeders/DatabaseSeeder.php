<?php

namespace Database\Seeders;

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

        // 3. Agenda contoh Des 2026 – Jan 2027 (bertanda "Data contoh")
        $this->call(AgendaSeeder::class);

        // 4. Seed Galleries
        $this->call(GallerySeeder::class);

        // 5. Seed Extracurriculars (daftar resmi sekolah)
        $this->call(ExtracurricularSeeder::class);

        // 6. Jalur SPMB
        $this->call(SpmbTrackSeeder::class);

        // 7. Daftar awal moderasi Cek Fakta
        $this->call(BlockedWordSeeder::class);
        $this->call(BlockedDomainSeeder::class);
    }
}
