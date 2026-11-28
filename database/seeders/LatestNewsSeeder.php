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
                'featured' => true,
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
