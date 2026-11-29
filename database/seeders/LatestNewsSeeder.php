<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Verified news about SMAN 1 Kota Mojokerto. Every item is summarised from its source
 * (school website or press) and uses the photo published with that story.
 * Safe to re-run: matches on source URL or title.
 * Run: php artisan db:seed --class=LatestNewsSeeder
 */
class LatestNewsSeeder extends Seeder
{
    /** Stories removed because they had no verifiable source (hidden, not deleted). */
    private const UNVERIFIED = [
        'SMAN 1 Kota Mojokerto gaungkan nilai Pancasila',
        '88 Siswa SMAN 1 Kota Mojokerto lolos PTN',
        'Aksi nyata Sekolah Adiwiyata Nasional',
    ];

    public function run(): void
    {
        foreach ($this->items() as $item) {
            $this->upsert($item);
        }

        foreach (self::UNVERIFIED as $prefix) {
            News::whereRaw('lower(title) like ?', [Str::lower($prefix).'%'])
                ->update(['is_published' => false, 'is_featured' => false]);
        }

        // Berita lama tidak boleh jadi headline; headline otomatis = berita terbaru (News::headline()).
        News::where('published_at', '<', now()->subMonths(3)->toDateString())->update(['is_featured' => false]);
        if (! News::where('is_featured', true)->where('is_published', true)->exists()) {
            News::where('source_url', 'like', '%2609250001%')->update(['is_featured' => true]);
        }
    }

    private function items(): array
    {
        $school = 'Situs Resmi SMANSA';

        return [
            [
                'title' => 'SMAN 1 Kota Mojokerto, Sekolah dengan Siswa Lolos SNBP Terbanyak',
                'match' => ['SMAN 1 Kota Mojokerto, sekolah dengan siswa lolos SNBP'],
                'category' => 'Prestasi',
                'source' => 'media',
                'source_url' => 'https://radarmojokerto.jawapos.com/nasional/2304270002/sman-1-kota-mojokerto-sekolah-dengan-siswa-lolos-snbp-terbanyak',
                'publisher' => 'Radar Mojokerto',
                'author' => 'Radar Mojokerto',
                'published_at' => '2023-04-27',
                'image_url' => '/images/berita/snbp-2023.webp',
                'image_credit' => 'Gedung SMAN 1 Kota Mojokerto. Foto: Sofan Kurniawan/JPRM',
                'excerpt' => '49 siswa SMAN 1 Kota Mojokerto lolos SNBP 2023, terbanyak di Kota Mojokerto dan naik dua kali lipat dibanding tahun sebelumnya.',
                'paragraphs' => [
                    'Sebanyak 49 siswa SMAN 1 Kota Mojokerto diterima di perguruan tinggi negeri melalui Seleksi Nasional Berbasis Prestasi (SNBP) 2023. Menurut Kepala SMAN 1 Kota Mojokerto saat itu, Raden Imam Wahjudi, jumlah tersebut menjadikan Smansa sekolah dengan siswa terbanyak yang diterima SNBP di wilayah Kota Mojokerto.',
                    'Para siswa diterima di Universitas Airlangga, Politeknik Elektronika Negeri Surabaya, Universitas Negeri Malang, UPN Veteran Jatim, Politeknik Negeri Malang, Universitas Negeri Surabaya, Universitas Trunojoyo Madura, Institut Teknologi Sepuluh Nopember, dan Universitas Negeri Jember. Program studinya beragam, antara lain Kebidanan, Rekayasa Multimedia, Pendidikan Fisika, Teknik Listrik, Sastra Inggris, Gizi, Farmasi, Hukum, Sistem Informasi, Teknik Sipil, Desain Komunikasi Visual, Akuntansi, dan Ilmu Komunikasi.',
                    'Imam menyebut persentase kelolosan ini tertinggi se-Kota Mojokerto, dan jumlah siswa yang diterima naik dua kali lipat dibanding tahun sebelumnya, meski jumlah rombel Smansa lebih sedikit dibanding sekolah lain. Ia berharap capaian ini menambah semangat siswa kelas X dan XI agar jumlah siswa yang lolos PTN terus meningkat.',
                ],
            ],
            [
                'title' => 'SMAN 1 Mojokerto Torehkan Rentetan Prestasi Membanggakan',
                'match' => ['SMAN 1 Mojokerto torehkan rentetan prestasi'],
                'category' => 'Prestasi',
                'source' => 'media',
                'source_url' => 'https://radarmojokerto.jawapos.com/pendidikan/2609250001/sman-1-mojokerto-torehkan-rentetan-prestasi-membanggakan',
                'publisher' => 'Radar Mojokerto',
                'published_at' => '2026-09-25',
                'image_url' => '/images/berita/voli-putri-unisma-2026.webp',
                'image_credit' => 'Tim voli putri SMAN 1 Mojokerto dengan trofi Juara 3 Putri, Lustrum IX Unisma 2026. Foto: Radar Mojokerto',
                'excerpt' => 'Tim voli putri juara 3 se-Jatim di Lustrum IX Unisma, tim karate meraih empat medali kumite, dan dua siswa juara 3 House Design Competition UM.',
                'paragraphs' => [
                    'Tim bola voli putri SMAN 1 Kota Mojokerto meraih juara 3 pada turnamen bola voli tingkat SMA/MA/SMK se-Jawa Timur dalam rangka Lustrum IX Universitas Islam Malang (Unisma), 1–4 September 2026 di Malang.',
                    'Di cabang karate, siswa Smansa meraih empat medali nomor kumite pada Karate Open Tournament Piala Bergilir Komandan Korem 082/CPYJ, 22–23 Agustus 2026 di GOR dan Seni Majapahit Mojokerto.',
                    'Dua siswa juga meraih juara 3 House Design Competition yang diselenggarakan Program Studi D4 Teknologi Rekayasa Bangunan Sipil, Universitas Negeri Malang. Kepala SMAN 1 Kota Mojokerto, Subandi, mengapresiasi rentetan capaian tersebut.',
                ],
            ],
            [
                'title' => 'Tatap POPDA XV Jatim 2026, Karateka Smansa Raih Emas di Piala Danrem 082',
                'match' => ['Tatap Gelaran POPDA'],
                'category' => 'Prestasi',
                'source' => 'media',
                'source_url' => 'https://radarmojokerto.jawapos.com/pendidikan/2609250003/tatap-gelaran-popda-xv-jatim-2026',
                'publisher' => 'Radar Mojokerto',
                'published_at' => '2026-09-25',
                'image_url' => '/images/berita/karate-piala-danrem-2026.webp',
                'image_credit' => 'Karateka SMAN 1 Mojokerto dengan medali dan piagam Karate Open Tournament Piala Bergilir Danrem 082/CPYJ. Foto: Radar Mojokerto',
                'excerpt' => 'Emas karate kelas -63 kg diraih Keysha di Piala Danrem 082/CPYJ, sementara 16 atlet kelas X dan XI dipanggil memperkuat POPDA XV Jatim 2026.',
                'paragraphs' => [
                    'Medali emas diraih Keysha di kelas -63 kg pada Karate Open Tournament Piala Bergilir Komandan Korem 082/CPYJ, Agustus 2026. Siswa SMAN 1 Kota Mojokerto lainnya menambah dua medali perak dan satu perunggu.',
                    'Menjelang POPDA XV Jawa Timur 2026, sebanyak 16 atlet kelas X dan XI Smansa dipanggil dari cabang sepak bola, basket, silat, voli, dan catur.',
                    'Wakil Kepala Sekolah Bidang Kesiswaan, Adri Nirmala, menyebut capaian ini buah dari latihan yang konsisten.',
                ],
            ],
            [
                'title' => 'Ultras Smansa Hidupkan Kisah Majapahit di Tribun DBL Arena',
                'category' => 'Kesiswaan',
                'source' => 'media',
                'source_url' => 'https://www.dbl.id/r/31052/ultras-smansa-hidupkan-kisah-majapahit-di-tribun-dbl-arena',
                'publisher' => 'DBL.ID',
                'published_at' => '2026-08-30',
                'image_url' => '/images/berita/ultras-smansa-dbl-2026.jpg',
                'image_credit' => 'Koreografi Raden Wijaya karya Ultras Smansa di DBL Arena Surabaya. Foto: DBL.ID',
                'excerpt' => 'Suporter SMAN 1 Mojokerto membentangkan koreografi 4D bertema Majapahit, dari Raden Wijaya hingga Hayam Wuruk, di DBL East Java-North 2026.',
                'paragraphs' => [
                    'Ultras Smansa, kelompok suporter SMAN 1 Kota Mojokerto, menampilkan koreografi bertema Kerajaan Majapahit di tribun DBL Arena Surabaya pada Sabtu, 29 Agustus 2026, saat mendukung tim basket putra dan putri di Honda DBL with Kopi Good Day 2026 East Java-North.',
                    'Koreografi menampilkan Raden Wijaya di atas kuda, adegan peperangan, serta tokoh Tribhuwana Tunggadewi dan Hayam Wuruk. Lebih dari 80 orang mengerjakannya selama sepekan. Menurut koordinator Muhammad Abrizal Ilham, sekitar 500 potongan kayu disiapkan, lalu diangkut dari Mojokerto ke Surabaya dengan dua mobil pikap dan satu truk.',
                    'Ini pertama kalinya Ultras Smansa membawa konsep koreografi 4D di DBL Surabaya. Musim sebelumnya mereka memakai media kain dan 3D.',
                ],
            ],
            [
                'title' => 'Bukan Cuma Dance, Cintya Ramadhani Juga Lihai Lempar Cakram',
                'match' => ['Keren! Dancer SMAN 1 Mojokerto', 'Bukan Cuma Dance, Cintya'],
                'category' => 'Kesiswaan',
                'source' => 'media',
                'source_url' => 'https://www.dbl.id/r/30081/bukan-cuma-dance-cintya-ramadhani-juga-lihai-lempar-cakram',
                'publisher' => 'DBL.ID',
                'published_at' => '2026-08-07',
                'image_url' => '/images/berita/cintya-ramadhani-dbl-dance-2026.jpg',
                'image_credit' => 'Cintya Ramadhani tampil bersama Glow Dance Crew di AQUA DBL Dance 2026 East Java-North. Foto: DBL.ID',
                'excerpt' => 'Anggota Glow Dance Crew SMAN 1 Mojokerto ini debut di AQUA DBL Dance 2026, sekaligus peraih medali perunggu lempar cakram POPKOT Mojokerto 2026.',
                'paragraphs' => [
                    'Cintya Ramadhani, anggota tim dance SMAN 1 Kota Mojokerto, Glow Dance Crew (GLDC 122), tampil untuk pertama kalinya di panggung AQUA DBL Dance 2026 East Java-North. "Aku sudah suka dance dari dulu, tapi baru bisa ikut DBL Dance sekarang," ujarnya.',
                    'Selain menari, siswi kelahiran 2009 dengan tinggi 170 cm ini juga atlet lempar cakram. Ia meraih medali perunggu cabang lempar cakram di Pekan Olahraga Pelajar Kota Mojokerto (POPKOT) I 2026, dengan persiapan hanya sekitar satu minggu.',
                    'Cintya mulai menekuni lempar cakram sejak SMP. Menurutnya, kunci prestasinya adalah berlatih dengan disiplin, meningkatkan teknik, dan menjaga kondisi fisik.',
                ],
            ],
            [
                'title' => 'SMAN 1 Mojokerto Sambut Siswa Baru lewat MPLS Penuh Ceria dan Edukasi',
                'category' => 'Kesiswaan',
                'source' => 'media',
                'source_url' => 'https://radarmojokerto.jawapos.com/pendidikan/2607200016/sman-1-mojokerto-sambut-siswa-baru-lewat-mpls-penuh-ceria-dan-edukasi',
                'publisher' => 'Radar Mojokerto',
                'published_at' => '2026-07-20',
                'image_url' => '/images/berita/mpls-2026.webp',
                'image_credit' => 'Kepala SMAN 1 Mojokerto, Subandi, menyematkan tanda peserta MPLS kepada perwakilan siswa baru. Foto: Radar Mojokerto',
                'excerpt' => 'MPLS tahun ajaran 2026/2027 berlangsung 13–17 Juli 2026 dengan materi Wiyata Mandala, tes kebugaran, literasi-numerasi, bahaya Napza, hingga outbound.',
                'paragraphs' => [
                    'SMAN 1 Kota Mojokerto menyambut peserta didik baru tahun ajaran 2026/2027 melalui Masa Pengenalan Lingkungan Sekolah (MPLS) pada 13–17 Juli 2026. Kepala sekolah Subandi membuka kegiatan dengan menyematkan tanda peserta kepada perwakilan siswa baru.',
                    'Hari pertama diisi materi Wawasan Wiyata Mandala. Hari kedua berisi cek denyut jantung, tes fleksibilitas, dan materi bahaya game online. Hari ketiga diisi tes numerasi dan literasi, materi Napza, serta pengenalan HIMO. MPLS ditutup pada 17 Juli dengan unjuk karya, outbound, dan apel.',
                    'Subandi berpesan kepada siswa baru untuk membawa nama baik dan menjaga almamater.',
                ],
            ],
            [
                'title' => 'SMAN 1 Mojokerto Lepas 320 Lulusan dengan Raihan Segudang Prestasi',
                'category' => 'Akademik',
                'source' => 'media',
                'source_url' => 'https://radarmojokerto.jawapos.com/pendidikan/2605180012/sman-1-mojokerto-lepas-320-lulusan-dengan-raihan-segudang-prestasi',
                'publisher' => 'Radar Mojokerto',
                'published_at' => '2026-05-18',
                'image_url' => '/images/berita/tasyakuran-kelulusan-2026.webp',
                'image_credit' => 'Foto bersama dalam Tasyakuran Kelulusan SMAN 1 Mojokerto 2026. Foto: Radar Mojokerto',
                'excerpt' => 'Seluruh 320 siswa kelas XII lulus 100 persen; 37 siswa lolos SNBP dan 4 siswa diterima lewat golden ticket UIN Maulana Malik Ibrahim Malang.',
                'paragraphs' => [
                    'SMAN 1 Kota Mojokerto melepas 320 siswa kelas XII tahun ajaran 2025/2026 dalam tasyakuran kelulusan pada Rabu, 13 Mei 2026. Kepala sekolah Subandi menyampaikan bahwa seluruh siswa dinyatakan lulus 100 persen.',
                    'Sebanyak 37 siswa lolos SNBP, 4 siswa diterima melalui jalur golden ticket UIN Maulana Malik Ibrahim Malang, dan 2 siswa melalui SPMB Prestasi.',
                    'Acara diawali kirab, lalu penyerahan ijazah dan Buku Tahunan Siswa secara simbolis. Perwakilan Cabang Dinas Pendidikan Jatim Wilayah Kabupaten/Kota Mojokerto, Imron Rosadi, juga mengucapkan selamat atas gelar juara umum FLS3N tingkat Kota 2026.',
                ],
            ],
            [
                'title' => 'SMAN 1 Mojokerto Gelar Workshop Optimalisasi Rapor Pendidikan dan Platform Rumah Pendidikan',
                'match' => ['SMAN 1 Mojokerto gelar workshop optimalisasi'],
                'category' => 'Akademik',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/sman-1-mojokerto-gelar-workshop-optimalisasi-rapor-pendidikan-dan-platform-rumah-pendidikan/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2026-08-20',
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2026/08/WhatsApp-Image-2026-08-12-at-10.35.28.jpeg',
                'image_credit' => 'Suasana workshop optimalisasi Rapor Pendidikan. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Pendidik dan tenaga kependidikan belajar membaca indikator Rapor Pendidikan, menentukan prioritas pembenahan, dan memanfaatkan Platform Rumah Pendidikan.',
                'paragraphs' => [
                    'SMAN 1 Kota Mojokerto menggelar Workshop Optimalisasi Rapor Pendidikan dan Platform Rumah Pendidikan yang diikuti jajaran pendidik dan tenaga kependidikan, sebagai bagian dari komitmen perencanaan pendidikan berbasis data.',
                    'Peserta mempelajari cara membaca dan menganalisis indikator Rapor Pendidikan, mengidentifikasi akar masalah, menentukan prioritas pembenahan, dan menyusun langkah tindak lanjut. Workshop juga memperkuat pemanfaatan Platform Rumah Pendidikan untuk pembelajaran, pengembangan kompetensi, dan pengelolaan sekolah.',
                    '"Rapor Pendidikan bukan sekadar laporan, tetapi menjadi cermin bagi sekolah untuk melihat kondisi yang sebenarnya. Dari data tersebut kita dapat menentukan prioritas perbaikan dan menyusun program yang lebih tepat sasaran," ujar Kepala SMAN 1 Mojokerto.',
                ],
            ],
            [
                'title' => 'Gaspoll Jatim: Kolaborasi SMAN 1 Mojokerto dan SLB Kranggan lewat Olahraga Bersama GTK',
                'match' => ['Gaspoll Jatim'],
                'category' => 'Sekolah',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/prestasi/gaspoll-jatim-kolaborasi-sman-1-mojokerto-dan-slb-kranggan-lewat-olahraga-bersama-gtk/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2026-04-22',
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2026/04/WhatsApp-Image-2026-04-17-at-09.12.36-1.jpeg',
                'image_credit' => 'GTK SMAN 1 Mojokerto dan SLB Kranggan dalam olahraga bersama Gaspoll Jatim. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Mengusung tema "Sehat Bersama GTK, Kuatkan Kolaborasi", guru dan tenaga kependidikan kedua sekolah senam bersama dan bermain fun games.',
                'paragraphs' => [
                    'Guru dan Tenaga Kependidikan (GTK) SMAN 1 Kota Mojokerto dan SLB Kranggan berolahraga bersama dalam kegiatan Gaspoll Jatim bertema "Sehat Bersama GTK, Kuatkan Kolaborasi".',
                    'Kegiatan diawali senam bersama, lalu dilanjutkan permainan olahraga ringan dan fun games seperti estafet bola, permainan koordinasi, dan lomba kebersamaan.',
                    '"Kolaborasi antar pendidik sangat penting dalam membangun ekosistem pendidikan yang saling mendukung, termasuk dalam mengembangkan pendidikan inklusif," ujar Kepala SMAN 1 Mojokerto. Perwakilan SLB Kranggan juga mengapresiasi kegiatan ini sebagai langkah memperkuat sinergi antarlembaga.',
                ],
            ],
            [
                'title' => 'Siswa SMAN 1 Mojokerto Raih Juara 1 Lomba Film Pendek Festival Pemuda Kota Mojokerto',
                'match' => ['Siswa raih juara 1 lomba film pendek'],
                'category' => 'Prestasi',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/siswa-sman-1-mojokerto-raih-juara-1-lomba-film-pendek-festival-pemuda-kota-mojokerto/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-10-30',
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-30-at-10.10.20.jpeg',
                'image_credit' => 'Poster pemenang lomba video "Youth in Action: Kota Mojokerto", Festival Pemuda Kota Mojokerto. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Aqsa Madina dan Varrel Aghi R. menjuarai lomba video "Youth in Action: Kota Mojokerto" bertema peran pemuda dalam pembangunan kota.',
                'paragraphs' => [
                    'Dua siswa SMAN 1 Kota Mojokerto, Aqsa Madina dan Varrel Aghi R., meraih Juara 1 Lomba Film Pendek dalam ajang Festival Pemuda Kota Mojokerto yang diikuti sekolah tingkat SMA/SMK se-Kota Mojokerto.',
                    'Lomba video bertajuk "Youth in Action: Kota Mojokerto" ini mengusung tema "Peran Pemuda dalam Pembangunan Kota Mojokerto".',
                    'Karya mereka memikat dewan juri lewat ide cerita yang menarik, sinematografi yang kuat, serta pesan moral yang positif bagi generasi muda.',
                    '"Kami bangga atas capaian Aqsa dan Varrel. Karya mereka membuktikan bahwa siswa SMAN 1 Mojokerto tidak hanya cerdas secara akademik, tetapi juga kreatif dan peka terhadap isu sosial di lingkungan sekitar," ujar Kepala SMAN 1 Mojokerto.',
                ],
            ],
            [
                'title' => 'Kezia dan Vega Raih Juara 2 Kejurprov Korfball Jawa Timur',
                'match' => ['Delegasi Smansa raih medali perak'],
                'category' => 'Prestasi',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/%f0%9f%8f%86-siswa-sman-1-mojokerto-raih-juara-2-kejurprov-korfball/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-10-30',
                'image_url' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/10/WhatsApp-Image-2025-10-30-at-09.12.04-1.jpeg',
                'image_credit' => 'Kezia dan Vega dengan medali dan banner Juara 2 Kejurprov Korfball Jawa Timur 2025. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Ananda Kezia (XI-5) dan Vega (XII-4) membawa pulang medali perak Kejuaraan Provinsi Korfball Jawa Timur.',
                'paragraphs' => [
                    'Dua siswa SMAN 1 Kota Mojokerto, Ananda Kezia (kelas XI-5) dan Vega (kelas XII-4), meraih Juara 2 dalam Kejuaraan Provinsi (Kejurprov) Korfball Jawa Timur.',
                    'Lewat latihan intensif, keduanya menunjukkan kerja sama, strategi, dan ketangkasan dalam olahraga beregu ini hingga membawa pulang medali perak.',
                    '"Kami sangat mengapresiasi perjuangan Kezia dan Vega. Prestasi ini menjadi bukti bahwa siswa SMAN 1 Mojokerto tidak hanya unggul dalam akademik, tetapi juga berprestasi di bidang olahraga," ujar Kepala SMAN 1 Mojokerto.',
                ],
            ],
            [
                'title' => 'Smansa Borong Juara 1 FLS3N dan Kirim Dua Siswa ke OSN Provinsi',
                'match' => ['Siswa SMAN 1 Kota Mojokerto Borong Juara FLS3N'],
                'category' => 'Prestasi',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/siswa-sman-1-kota-mojokerto-borong-juara-fls3-dan-wakili-kota-ke-tingkat-provinsi/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-07-24',
                'image_url' => '/images/berita/fls3n-osn-2025.webp',
                'image_credit' => 'Siswa peraih juara FLS3N dan peserta OSN 2025. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Juara 1 di lima cabang FLS3N tingkat kota mengantar siswa Smansa mewakili Kota Mojokerto ke tingkat Provinsi Jawa Timur.',
                'paragraphs' => [
                    'Siswa SMAN 1 Kota Mojokerto meraih juara 1 di sejumlah cabang Festival dan Lomba Seni dan Sastra Siswa Nasional (FLS3N) tingkat SMA/SMK se-Kota Mojokerto 2025, sehingga resmi mewakili Kota Mojokerto ke tingkat Provinsi Jawa Timur.',
                    'Para juara 1 tersebut adalah An Zahra Arisanti S. (desain poster); Varel Agi Raisa, Achmad Al-Khalifi, dan Vicky Brian Afrildiansyah (film pendek); Aura Nafi\'atul Zahra (menulis cerita pendek); Prayoga Dwi Suwito (menyanyi solo); serta Gaza Rizki Wibowo (LDI bahasa Inggris).',
                    'Di bidang akademik, dua siswa juga mewakili Kota Mojokerto di Olimpiade Sains Nasional (OSN) 2025: Adi Kerto Raharjo untuk Geografi dan Mafatihur Rizqiyah untuk Astronomi. Kepala sekolah menyebut capaian ini buah pembinaan yang intens dan dukungan seluruh warga sekolah.',
                ],
            ],
            [
                'title' => 'Pramuka Smansa Juara Wirausaha Lingkungan Hidup Kwarda Jatim lewat "EcoPreneur"',
                'match' => ['SMAN 1 Mojokerto Raih Juara Lomba Wirausaha Lingkungan Hidup', 'Pangkalan SMAN 1 Mojokerto Raih Juara 1 Lomba Wirausaha'],
                'category' => 'Prestasi',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/sman-1-mojokerto-raih-juara-lomba-wirausaha-lingkungan-hidup-pramuka-tingkat-jawa-timur/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-10-02',
                'image_url' => '/images/berita/pramuka-ecopreneur-2025.webp',
                'image_credit' => 'Anggota Pramuka SMAN 1 Mojokerto bersama pembina di stan bazar. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Mengolah sampah plastik jadi pot, kerajinan, dan tas ramah lingkungan, tim Pramuka Smansa menjuarai lomba tingkat Jawa Timur.',
                'paragraphs' => [
                    'Tim Pramuka Gugus Depan SMAN 1 Mojokerto meraih juara Lomba Wirausaha Lingkungan Hidup yang digelar Kwartir Daerah Gerakan Pramuka Jawa Timur 2025, bersaing dengan SMA/SMK dari seluruh Jawa Timur.',
                    'Tim mengusung program "EcoPreneur: Bisnis Hijau Berbasis Daur Ulang", yaitu mengolah sampah plastik menjadi produk bernilai jual seperti pot tanaman, kerajinan tangan, dan tas ramah lingkungan.',
                    '"Prestasi ini sekaligus menjadi bukti bahwa pramuka bukan hanya soal baris-berbaris, tapi juga tentang membentuk jiwa wirausaha dan cinta alam," kata Ketua Gugus Depan, Kak Subandi.',
                ],
            ],
            [
                'title' => 'Tim Yel-Yel Smansa Juara 1 Lomba Sumpah Pemuda 2025 Pemkot Mojokerto',
                'match' => ['SMAN 1 Mojokerto Raih Juara 1 Lomba Yel-Yel'],
                'category' => 'Prestasi',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/sman-1-mojokerto-raih-juara-1-lomba-yel-yel-sumpah-pemuda-2025-yang-diselenggarakan-pemkot-mojokerto/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-10-29',
                'image_url' => '/images/berita/yel-yel-sumpah-pemuda-2025.webp',
                'image_credit' => 'Tim yel-yel SMAN 1 Mojokerto di GOR Seni Kota Mojokerto. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Membawakan tema "Semangat Pemuda, Wujudkan Indonesia Maju", tim yel-yel Smansa menjadi yang terbaik se-Kota Mojokerto.',
                'paragraphs' => [
                    'Memperingati Hari Sumpah Pemuda ke-97, Pemerintah Kota Mojokerto menggelar Lomba Yel-Yel Sumpah Pemuda di GOR Seni Kota Mojokerto yang diikuti SMA dan organisasi kepemudaan se-Kota Mojokerto.',
                    'Tim SMAN 1 Mojokerto mengusung tema "Semangat Pemuda, Wujudkan Indonesia Maju" dengan koreografi enerjik, lagu penyemangat, dan pesan kebangsaan, hingga dinobatkan sebagai Juara 1.',
                    'Selain trofi dan piagam, tim juga menerima uang pembinaan dari Pemerintah Kota Mojokerto.',
                ],
            ],
            [
                'title' => 'Smansa Panen Medali di Kejurkot Atletik 2025',
                'match' => ['Siswa SMAN 1 Mojokerto Sabet Juara 1 dan 2 Lompat Jauh'],
                'category' => 'Prestasi',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/siswa-sman-1-mojokerto-sabet-juara-1-dan-2-lompat-jauh-putra-di-kejurkot-atletik-2025/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-10-27',
                'image_url' => '/images/berita/kejurkot-atletik-2025.webp',
                'image_credit' => 'Podium lompat jauh putra Kejurkot Atletik 2025. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Dari lompat jauh sampai lempar lembing, atlet Smansa naik podium di banyak nomor Kejuaraan Kota Atletik 2025.',
                'paragraphs' => [
                    'Atlet SMAN 1 Mojokerto mendominasi podium Kejuaraan Kota (Kejurkot) Atletik 2025. Di nomor lompat jauh putra, Zaidaan Taajuddiin Fakhri (XI-5) meraih Juara 1 dan Muhammad Dimas Lucky Aditya (X-7) meraih Juara 2.',
                    'Medali juga datang dari nomor lain: Juara 2 lari 100 meter putra, tolak peluru putra, lompat jauh putri, dan lempar lembing putri; Juara 2 dan 3 lempar lembing putra; serta Juara 3 lempar cakram putra, lari 400 meter putri, dan lari 3.000 meter putri.',
                    'Pihak sekolah menyebut capaian ini hasil latihan intensif bersama guru pembina olahraga, sekaligus menegaskan Smansa sebagai salah satu pusat pembinaan atlet muda di Kota Mojokerto.',
                ],
            ],
            [
                'title' => 'Achmad Al-Khalifi Terpilih Jadi Duta Kamtibmas Polresta Mojokerto 2025',
                'match' => ['Siswa SMAN 1 Mojokerto Terpilih Menjadi Duta Kamtibmas'],
                'category' => 'Kesiswaan',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/siswa-sman-1-mojokerto-terpilih-menjadi-duta-kamtibmas-polresta-kota-mojokerto/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-10-20',
                'image_url' => '/images/berita/duta-kamtibmas-2025.webp',
                'image_credit' => 'Para Duta Kamtibmas Polresta Mojokerto 2025. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Siswa kelas X-1 ini dipilih menjadi teladan pelajar yang menjauhi perundungan, narkoba, dan tawuran.',
                'paragraphs' => [
                    'Achmad Al-Khalifi, siswa kelas X-1 SMAN 1 Mojokerto, resmi terpilih sebagai Duta Keamanan dan Ketertiban Masyarakat (Kamtibmas) Polresta Mojokerto tahun 2025. Ia dinilai menonjol berkat keaktifan di sekolah dan kemampuan komunikasinya.',
                    'Kapolresta Mojokerto berharap para duta menjadi teladan bagi teman sebaya untuk menjauhi perundungan, narkoba, dan tawuran.',
                    '"Ini adalah kebanggaan bagi keluarga besar SMAN 1 Mojokerto. Kami mendukung penuh setiap kegiatan positif yang menumbuhkan karakter disiplin dan tanggung jawab," kata Kepala SMAN 1 Mojokerto, Subandi.',
                ],
            ],
            [
                'title' => 'Tim Basket Putri Smansa Melaju ke Round 2 Honda DBL Surabaya 2025',
                'match' => ['SMAN 1 Mojokerto Amankan Tiket Round 2', 'SMAN 1 Mojokerto Raih Kemenangan Telak atas SMAN 1 Gresik'],
                'category' => 'Prestasi',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/sman-1-mojokerto-amankan-tiket-round-2-usai-tumbangkan-sma-mawar-sharon-christian-school-18-9/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-09-25',
                'image_url' => '/images/berita/dbl-putri-2025.webp',
                'image_credit' => 'Tim putri SMAN 1 Mojokerto di DBL Arena Surabaya. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Menang 17-3 atas SMAN 1 Gresik lalu 18-9 atas SMA Mawar Sharon, tim putri Smansa memastikan tiket Round 2.',
                'paragraphs' => [
                    'Tim basket putri SMAN 1 Mojokerto tampil meyakinkan di Honda DBL Surabaya 2025. Pada 5 September 2025 mereka menang telak 17-3 atas SMAN 1 Gresik di DBL Arena.',
                    'Pada 25 September 2025, tim putri kembali menang 18-9 atas SMA Mawar Sharon Christian School sekaligus memastikan langkah ke Round 2. Banyu Bening menjadi salah satu pencetak poin penting dengan 6 poin.',
                    'Usai laga, Banyu menyebut masih banyak aspek permainan yang perlu dibenahi menjelang lawan-lawan yang lebih tangguh di babak berikutnya.',
                ],
            ],
            [
                'title' => 'Basket Smansa Bawa Pulang Dua Trofi KAJARI Cup 2025',
                'match' => ['Tim Basket Putra SMAN 1 Mojokerto Raih Juara 3 di KAJARI', 'Tim Basket Putri SMAN 1 Mojokerto Dinobatkan sebagai Harapan I'],
                'category' => 'Prestasi',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/tim-basket-putra-sman-1-mojokerto-raih-juara-3-di-kajari-cup-2025/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-08-10',
                'image_url' => '/images/berita/basket-kajari-2025.webp',
                'image_credit' => 'Tim basket putra SMAN 1 Mojokerto di KAJARI Cup 2025. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Tim putra meraih Juara 3 dan tim putri menyabet Harapan I di turnamen yang diikuti 61 tim se-Mojokerto.',
                'paragraphs' => [
                    'Tim basket SMAN 1 Mojokerto pulang dengan dua trofi dari KAJARI Cup 2025: tim putra meraih Juara 3, sementara tim putri dinobatkan sebagai Harapan I.',
                    'KAJARI Cup 2025 diikuti 61 tim dari berbagai sekolah di Mojokerto dan berlangsung selama 28 hari di GOR Majapahit Mojokerto.',
                    'Sekolah menyebut capaian ini hasil kerja keras pemain serta bimbingan pelatih dan guru, dan tim akan terus berlatih untuk kompetisi berikutnya.',
                ],
            ],
            [
                'title' => 'Ultras Smansa Juara 1 Best Koreo dan Juara 2 Best Suporter KAJARI Cup 2025',
                'match' => ['Suporter Ultras SMANSA Borong Piala'],
                'category' => 'Kesiswaan',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/seporter-ultras-smansa-borong-piala-sebagai-juara-1-best-koreo-dan-juara-2-best-suporter-dalam-kajari-cup-2025/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-08-10',
                'image_url' => '/images/berita/ultras-kajari-2025.webp',
                'image_credit' => 'Koreografi bentang Ultras Smansa di tribun KAJARI Cup 2025. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Bukan cuma timnya, suporter Smansa juga juara: koreografi tribun mereka dinilai terbaik di KAJARI Cup 2025.',
                'paragraphs' => [
                    'Kelompok suporter Ultras SMANSA meraih dua gelar di KAJARI Cup 2025: Juara 1 Best Koreo dan Juara 2 Best Suporter.',
                    'Juri menilai koreografi tribun Ultras menarik dan terkoordinasi rapi, sementara semangat mereka membuat suasana pertandingan tim basket Smansa makin meriah.',
                ],
            ],
            [
                'title' => 'Sertijab Dewan Ambalan Hayam Wuruk – Srikandi, Regenerasi Pemimpin Pramuka Smansa',
                'match' => ['Sertijab Dewan Ambalan Hayam Wuruk'],
                'category' => 'Kesiswaan',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/sertijab-dewan-ambalan-hayam-wuruk-srikandi-sman-1-mojokerto-regenerasi-kepemimpinan-pramuka-menuju-ambalan-yang-lebih-berprestasi/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2025-10-17',
                'image_url' => '/images/berita/sertijab-ambalan-2025.webp',
                'image_credit' => 'Upacara serah terima jabatan Dewan Ambalan di lapangan sekolah. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Pengurus Dewan Ambalan periode 2024/2025 resmi menyerahkan tongkat estafet kepada pengurus baru 2025/2026.',
                'paragraphs' => [
                    'Gugus Depan Pramuka SMAN 1 Mojokerto menggelar Serah Terima Jabatan (Sertijab) Dewan Ambalan Hayam Wuruk – Srikandi pada Jumat, 17 Oktober 2025, di lapangan sekolah. Acara ini menutup masa bakti pengurus 2024/2025 dan membuka kepengurusan 2025/2026.',
                    'Rangkaian acara meliputi upacara pembukaan, menyanyikan Indonesia Raya dan Hymne Pramuka, laporan pertanggungjawaban pengurus lama, serta penandatanganan berita acara serah terima.',
                    '"Regenerasi dalam organisasi Pramuka adalah bagian penting untuk menjaga semangat kepemimpinan dan tanggung jawab," kata Pembina Ambalan, Subandi.',
                ],
            ],
            [
                'title' => 'Dream Education Fair Hadirkan 42 Kampus untuk Siswa Smansa',
                'match' => ['SMAN 1 Mojokerto Motivasi Siswa dengan Pameran Pendidikan'],
                'category' => 'Akademik',
                'source' => 'media',
                'source_url' => 'https://radarmojokerto.jawapos.com/pendidikan/823721514/sman-1-mojokerto-motivasi-siswa-dengan-pameran-pendidikan',
                'publisher' => 'Radar Mojokerto',
                'published_at' => '2024-01-12',
                'image_url' => '/images/berita/education-fair-2024.webp',
                'image_credit' => 'Kepala SMAN 1 Mojokerto Raden Imam Wahjudi membuka Dream Education Fair. Foto: Radar Mojokerto',
                'excerpt' => 'Pameran pendidikan bertema "Merencanakan Studi, Mempersiapkan Masa Depan" membantu siswa kelas XII memilih jurusan kuliah.',
                'paragraphs' => [
                    'SMAN 1 Mojokerto menggelar Dream Education Fair bertema "Merencanakan Studi, Mempersiapkan Masa Depan" pada Rabu, 10 Januari 2024. Pameran yang terbuka untuk umum ini menghadirkan 42 institusi pendidikan, dari perguruan tinggi negeri hingga swasta.',
                    '"Acara ini dipersiapkan untuk mengetahui minat dan bakat para siswa, sehingga tidak salah jurusan ketika berada di perguruan tinggi maupun sekolah kedinasan," kata Kepala SMAN 1 Mojokerto saat itu, Raden Imam Wahjudi.',
                    'Kegiatan ini terutama ditujukan bagi siswa kelas XII agar bisa merencanakan studi lanjut dengan matang dan mendapat gambaran kehidupan belajar di kampus.',
                ],
            ],
            [
                'title' => 'Layanan Gercep Smansa: Lulusan Ambil Ijazah Tanpa Syarat',
                'match' => ['SMA Negeri 1 Mojokerto Gercep Memberi Manfaat'],
                'category' => 'Sekolah',
                'source' => 'media',
                'source_url' => 'https://radarmojokerto.jawapos.com/berita-terbaru/826176583/sma-negeri-1-mojokerto-gercep-memberi-manfaat-pengambilan-ijazah-tanpa-syarat',
                'publisher' => 'Radar Mojokerto',
                'published_at' => '2025-06-23',
                'image_url' => '/images/berita/ijazah-tanpa-syarat-2025.webp',
                'image_credit' => 'Kegiatan siswa SMAN 1 Mojokerto. Foto: Radar Mojokerto',
                'excerpt' => 'Seluruh alumni bisa langsung menerima ijazah begitu lulus, tanpa syarat administrasi apa pun.',
                'paragraphs' => [
                    'SMAN 1 Mojokerto menerapkan layanan administrasi gerak cepat (gercep): seluruh lulusan tahun 2025 bisa langsung menerima ijazah begitu dinyatakan lulus. Terobosan ini digagas Kepala SMAN 1 Mojokerto Subandi, yang saat itu baru hampir sebulan menjabat.',
                    '"Semua alumni bisa mengambil ijazah tanpa syarat apa pun," kata Subandi. Sekolah berkomitmen tidak ada lagi ijazah alumni yang tertinggal atau menumpuk di sekolah.',
                    'Layanan ini disebut sebagai perwujudan slogan "Smansa Go to the Top" dan bentuk pelayanan pendidikan yang profesional serta ramah bagi siswa dan keluarga.',
                ],
            ],
            [
                'title' => 'MPLS 2025 Smansa Hadirkan Polres, Koramil, dan IDI untuk Siswa Baru',
                'match' => ['SMA Negeri 1 Mojokerto Bangun Generasi Unggul'],
                'category' => 'Kesiswaan',
                'source' => 'media',
                'source_url' => 'https://radarmojokerto.jawapos.com/pendidikan/826364885/sma-negeri-1-mojokerto-bangun-generasi-unggul-berkarakter-dan-berintegritas',
                'publisher' => 'Radar Mojokerto',
                'published_at' => '2025-07-30',
                'image_url' => '/images/berita/mpls-2025.webp',
                'image_credit' => 'Kepala SMAN 1 Mojokerto Subandi menyematkan tanda peserta MPLS. Foto: Radar Mojokerto',
                'excerpt' => 'Lima hari MPLS diisi materi dari Polres, Koramil, dan IDI, motivasi dari Pemprov Jatim, hingga outbound.',
                'paragraphs' => [
                    'Masa Pengenalan Lingkungan Sekolah (MPLS) 2025 di SMAN 1 Mojokerto berlangsung selama lima hari, diawali apel pagi, doa bersama, dan senam Anak Indonesia Hebat.',
                    'Siswa baru mendapat materi edukasi dari Polres Mojokerto Kota, Koramil Mojokerto, dan Ikatan Dokter Indonesia (IDI) Cabang Mojokerto. Motivasi utama disampaikan Asisten Administrasi Umum Sekdaprov Jawa Timur, Akhmad Jazuli.',
                    'Untuk mempererat kebersamaan, MPLS juga diisi kegiatan outbound. "Pesan-pesan inspiratifnya diharapkan mampu membakar semangat belajar dan berprestasi para siswa," kata Kepala SMAN 1 Mojokerto, Subandi.',
                ],
            ],
            [
                'title' => 'Voli Putri dan Putra Smansa Raih Juara 2 dan 3 Kapolres Cup XII 2024',
                'match' => ['Tim Voli Putra dan Putri SMAN 1 Kota Mojokerto Raih Juara 2 dan 3'],
                'category' => 'Prestasi',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/elementor-305/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2024-08-13',
                'image_url' => '/images/berita/voli-kapolres-cup-2024.webp',
                'image_credit' => 'Tim voli putri (Juara 2) dan putra (Juara 3) Kapolres Mojokerto Kota Cup XII 2024. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Bersaing dengan tim SMA/SMK se-Kota dan Kabupaten Mojokerto, voli putri meraih Juara 2 dan voli putra Juara 3.',
                'paragraphs' => [
                    'Tim bola voli SMAN 1 Kota Mojokerto naik podium di Kapolres Cup ke-12 Tahun 2024 yang digelar di GOR Gajah Mada Mojokerto: tim putri meraih Juara 2 dan tim putra Juara 3.',
                    'Turnamen ini diikuti tim pelajar SMA/SMK se-Kota dan Kabupaten Mojokerto. Tim putra melaju hingga semifinal sebelum memenangi perebutan tempat ketiga.',
                    '"Ini adalah bukti bahwa semangat sportivitas dan kerja keras yang ditanamkan selama ini membuahkan hasil," kata kepala sekolah.',
                ],
            ],
            [
                'title' => 'Tim MSQ Smansa Raih Juara Harapan II MTQ ke-VIII Kota Mojokerto',
                'match' => ['Tim MSQ SMAN 1 Kota Mojokerto Raih Juara Harapan'],
                'category' => 'Prestasi',
                'source' => 'manual',
                'source_url' => 'https://sman1mojokerto.sch.id/uncategorized/tim-msq-sman-1-kota-mojokerto-raih-juara-harapan-dalam-musabaqah-tilawatil-quran-mtq-ke-viii-tahun-2024/',
                'publisher' => $school,
                'author' => 'Tim Humas Smansa',
                'published_at' => '2024-05-12',
                'image_url' => '/images/berita/msq-mtq-2024.webp',
                'image_credit' => 'Tim MSQ SMAN 1 Kota Mojokerto dengan trofi Juara Harapan. Foto: Humas SMAN 1 Mojokerto',
                'excerpt' => 'Tim Musabaqah Syarhil Qur\'an Smansa tampil percaya diri dan meraih Juara Harapan II di MTQ ke-VIII Kota Mojokerto.',
                'paragraphs' => [
                    'Tim Musabaqah Syarhil Qur\'an (MSQ) SMAN 1 Kota Mojokerto meraih Juara Harapan II dalam Musabaqah Tilawatil Qur\'an (MTQ) ke-VIII Tahun 2024 yang diselenggarakan Pemerintah Kota Mojokerto.',
                    'Dalam MSQ, peserta tidak hanya membaca Al-Qur\'an, tetapi juga menjelaskan maknanya dan menyampaikan pesan dakwah secara komunikatif. Tim Smansa tampil dengan persiapan matang dan tema dakwah yang relevan.',
                    '"Prestasi ini adalah hasil dari kerja keras dan cinta mereka terhadap Al-Qur\'an," kata kepala sekolah.',
                ],
            ],
        ];
    }

    private function upsert(array $item): void
    {
        $titles = array_merge([$item['title']], $item['match'] ?? []);
        $existing = News::where('source_url', $item['source_url'])
            ->orWhere(function ($q) use ($titles) {
                foreach ($titles as $t) {
                    $q->orWhereRaw('lower(title) like ?', [Str::lower($t).'%']);
                }
            })
            ->first();

        $data = [
            'title' => $item['title'],
            'category' => $item['category'],
            'source' => $item['source'],
            'source_url' => $item['source_url'],
            'excerpt' => $item['excerpt'],
            'content' => collect($item['paragraphs'])->map(fn ($p) => '<p>'.e($p).'</p>')->implode('')
                .'<p><em>Sumber: <a href="'.e($item['source_url']).'" target="_blank" rel="noopener">'.e($item['publisher']).'</a></em></p>',
            'image_url' => $item['image_url'],
            'image_credit' => $item['image_credit'],
            'author' => $item['author'] ?? $item['publisher'],
            'published_at' => $item['published_at'],
            'is_published' => true,
        ];

        if ($existing) {
            $existing->update($data);
        } else {
            $existing = News::create($data + ['slug' => $this->uniqueSlug($item['title']), 'is_featured' => false, 'views' => 0]);
        }

        // Berita utama beranda: hanya satu yang boleh aktif.
        if (! empty($item['featured'])) {
            News::where('id', '!=', $existing->id)->update(['is_featured' => false]);
            $existing->update(['is_featured' => true]);
        }
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        for ($i = 2; News::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
