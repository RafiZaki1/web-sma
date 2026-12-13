<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('faqs')) {
            Schema::create('faqs', function (Blueprint $table) {
                $table->id();
                $table->string('category', 60)->default('Umum');
                $table->string('question', 255);
                $table->text('answer');
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (DB::table('faqs')->count() === 0) {
            $now = now();
            DB::table('faqs')->insert([
                [
                    'category' => 'Kurikulum & Akademik',
                    'question' => 'Kurikulum apa yang diterapkan di SMAN 1 Kota Mojokerto dan bagaimana sistem pemilihan mata pelajarannya?',
                    'answer' => 'SMAN 1 Kota Mojokerto menerapkan Kurikulum Merdeka. Pada jenjang kelas X siswa mengikuti mata pelajaran umum untuk memperkuat fondasi akademik, sedangkan di kelas XI dan XII siswa dapat memilih paket mata pelajaran pilihan sesuai minat, bakat, dan rencana studi lanjut ke perguruan tinggi tanpa sekat jurusan kaku.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'category' => 'Pendaftaran SPMB',
                    'question' => 'Kapan dan bagaimana cara mendaftar siswa baru (SPMB) di SMAN 1 Kota Mojokerto?',
                    'answer' => 'Pendaftaran siswa baru dilakukan secara daring melalui portal resmi SPMB Provinsi Jawa Timur (spmbjatim.net) mengikuti jadwal Dinas Pendidikan Provinsi Jawa Timur. Tersedia jalur Domisili, Afirmasi, Prestasi (nilai rapor & lomba), serta Mutasi. Jadwal terbaru, syarat berkas, dan simulasi jalur dapat dicek langsung di halaman Info SPMB website ini.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'category' => 'Pendaftaran SPMB',
                    'question' => 'Berapa daya tampung penerimaan siswa baru di SMAN 1 Kota Mojokerto?',
                    'answer' => 'Mengacu pada ketentuan tahun ajaran sebelumnya, daya tampung SMAN 1 Kota Mojokerto adalah sekitar 320 peserta didik yang terbagi ke dalam 10 rombongan belajar. Jumlah kuota final setiap tahun mengikuti petunjuk teknis resmi SPMB Dinas Pendidikan Provinsi Jawa Timur.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'category' => 'Kesiswaan & Ekskul',
                    'question' => 'Apa saja kegiatan ekstrakurikuler yang dapat diikuti siswa di SMAN 1 Kota Mojokerto?',
                    'answer' => 'Siswa dapat mengembangkan minat dan bakat melalui beragam ekstrakurikuler di bidang olahraga, seni budaya, karya ilmiah remaja (KIR), keagamaan, Pramuka, Paskibra, PMR, hingga jurnalistik dan media. Daftar lengkap jadwal latihan dan pembina tersedia di halaman Ekstrakurikuler.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'category' => 'Profil & Adiwiyata',
                    'question' => 'Apa keunggulan SMAN 1 Kota Mojokerto sebagai Sekolah Adiwiyata Nasional?',
                    'answer' => 'Sebagai Sekolah Adiwiyata Nasional berakreditasi A yang berdiri sejak 1981, SMAN 1 Kota Mojokerto memadukan capaian akademik (lulusan diterima di berbagai PTN melalui SNBP & SNBT) dengan budaya peduli lingkungan, kawasan sekolah yang hijau dan nyaman, serta pembiasaan karakter ramah lingkungan.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'category' => 'Fasilitas & Lokasi',
                    'question' => 'Di mana alamat SMAN 1 Kota Mojokerto dan bagaimana cara menemukan ruang layanan di sekolah?',
                    'answer' => 'SMAN 1 Kota Mojokerto berlokasi di Jl. Irian Jaya No. 1, Kranggan, Kota Mojokerto, Jawa Timur 61321. Tamu dan orang tua dapat menggunakan peta Google Maps serta Denah Interaktif 2D pada halaman Kontak untuk melihat rute tercepat menuju Tata Usaha, Ruang Guru, perpustakaan, laboratorium, maupun ruang kelas.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'category' => 'Layanan Alumni & TU',
                    'question' => 'Bagaimana jam pelayanan Tata Usaha dan prosedur legalisir ijazah bagi alumni?',
                    'answer' => 'Loket Tata Usaha melayani pada hari Senin–Jumat pukul 07.00–15.00 WIB. Alumni yang membutuhkan legalisir ijazah, surat keterangan, atau ingin mengisi Tracer Study dapat melihat rincian persyaratan dan alur layanan pada menu Layanan Alumni.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'category' => 'Layanan Publik',
                    'question' => 'Bagaimana cara menyampaikan pertanyaan, pengaduan, atau permohonan informasi publik (PPID)?',
                    'answer' => 'Masyarakat, orang tua, dan siswa dapat mengajukan permohonan informasi melalui halaman PPID, menyampaikan aspirasi melalui halaman Pengaduan, memverifikasi kabar sekolah di Cek Fakta, atau menghubungi layanan WhatsApp resmi sekolah di 0813-3024-3882.',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
