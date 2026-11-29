<?php

namespace Database\Seeders;

use App\Models\SpmbTrack;
use Illuminate\Database\Seeder;

/**
 * Jalur SPMB. Kuota mengacu juknis tahun sebelumnya; jadwal 2027 belum terbit sehingga
 * kolom jadwal berisi status menunggu juknis. Aman dijalankan ulang (cocokkan kode jalur).
 * Jalankan: php artisan db:seed --class=SpmbTrackSeeder
 */
class SpmbTrackSeeder extends Seeder
{
    public const SCHEDULE = 'Menunggu juknis SPMB 2027';

    public function run(): void
    {
        $tracks = [
            [
                'code' => 'domisili',
                'name' => 'Jalur Domisili (Wilayah)',
                'quota_percent' => 35,
                'quota_seats' => 112,
                'schedule' => self::SCHEDULE,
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
                'schedule' => self::SCHEDULE,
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
                'schedule' => self::SCHEDULE,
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
                'schedule' => self::SCHEDULE,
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
                'schedule' => self::SCHEDULE,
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
            SpmbTrack::updateOrCreate(['code' => $track['code']], $track);
        }
    }
}
