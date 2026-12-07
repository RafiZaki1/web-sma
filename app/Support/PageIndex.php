<?php

namespace App\Support;

/**
 * Daftar halaman publik: satu sumber untuk Peta Situs, sitemap.xml, dan pencarian halaman.
 * Setiap entri: [route, anchor, judul, kelompok, deskripsi singkat, kata kunci tambahan, prioritas sitemap].
 * anchor null = halaman sendiri (ikut sitemap.xml); anchor terisi = bagian halaman (hanya peta situs & pencarian).
 */
class PageIndex
{
    public const PAGES = [
        ['home', null, 'Beranda', 'Utama', 'Ringkasan sekolah, berita, prestasi, agenda, dan galeri.', 'smansa sman 1 mojokerto', '1.0'],
        ['spmb', null, 'Informasi & Simulasi SPMB', 'Utama', 'Jalur, kuota, jadwal, simulasi jalur, dan helpdesk SPMB.', 'pendaftaran ppdb siswa baru zonasi domisili afirmasi kip pkh prestasi mutasi', '0.9'],
        ['berita.index', null, 'Berita', 'Utama', 'Kabar sekolah dan liputan media.', 'kabar artikel liputan', '0.9'],
        ['kontak', null, 'Kontak & Lokasi', 'Utama', 'Alamat, telepon, WhatsApp, email, peta, dan formulir kontak.', 'alamat telepon whatsapp email peta lokasi jam layanan', '0.7'],

        ['profil', null, 'Profil Sekolah', 'Profil', 'Sejarah, lambang, visi misi, dan kepala sekolah.', 'tentang sejarah', '0.8'],
        ['profil', 'sejarah', 'Sejarah Sekolah', 'Profil', 'Perjalanan Smansa sejak 1981.', 'sejarah berdiri 1981', null],
        ['profil', 'visi-misi', 'Visi & Misi', 'Profil', 'Visi dan sepuluh misi sekolah.', 'visi misi tujuan', null],
        ['profil', 'pimpinan', 'Sambutan Kepala Sekolah', 'Profil', 'Sambutan dan daftar kepala sekolah dari masa ke masa.', 'kepala sekolah sambutan', null],
        ['profil', 'struktur', 'Struktur Organisasi', 'Profil', 'Bagan organisasi sekolah.', 'struktur organisasi wakil kepala', null],
        ['guru', null, 'Data Pendidik & Tenaga Kependidikan', 'Profil', 'Daftar guru per mata pelajaran dan staf tata usaha.', 'guru pengajar tendik staf tu', '0.6'],
        ['sarpras', null, 'Sarana & Prasarana', 'Profil', 'Fasilitas belajar: laboratorium, perpustakaan, lapangan.', 'fasilitas laboratorium perpustakaan lab', '0.6'],

        ['akademik', null, 'Akademik & Layanan Digital', 'Akademik', 'E-Learning, ujian CBT, kalender, dan unduhan.', 'kurikulum merdeka', '0.8'],
        ['akademik', 'layanan', 'E-Learning', 'Akademik', 'Materi, tugas, dan kelas daring siswa.', 'elearning lms tugas materi kelas daring', null],
        ['akademik', 'cbt', 'Ujian CBT', 'Akademik', 'Ruang ujian berbasis komputer.', 'cbt ujian online asesmen pas pts', null],
        ['akademik', 'kalender', 'Agenda & Kalender Akademik', 'Akademik', 'Jadwal kegiatan sekolah terdekat.', 'agenda kalender jadwal libur rapor ujian', null],
        ['akademik', 'unduhan', 'Pusat Unduhan', 'Akademik', 'Kalender pendidikan, brosur SPMB, tata tertib, dan formulir.', 'unduh download dokumen pdf brosur formulir', null],

        ['kesiswaan', null, 'Kesiswaan & Prestasi', 'Kesiswaan', 'Papan prestasi siswa dan ekstrakurikuler.', 'siswa', '0.8'],
        ['kesiswaan', 'prestasi', 'Prestasi Siswa', 'Kesiswaan', 'Capaian lomba siswa dari yang terbaru.', 'juara lomba medali prestasi', null],
        ['kesiswaan', 'ekskul', 'Ekstrakurikuler', 'Kesiswaan', 'Pilihan ekstrakurikuler olahraga, seni, keagamaan, dan ilmiah.', 'ekskul basket voli pramuka pmr', null],

        ['ppid', null, 'PPID & Informasi Publik', 'Layanan', 'Daftar informasi publik dan formulir permohonan informasi.', 'ppid keterbukaan informasi publik rkas bos', '0.7'],
        ['pengaduan', null, 'Pengaduan & Aspirasi', 'Layanan', 'Sampaikan keluhan atau saran, boleh anonim.', 'aduan lapor perundungan bullying saran aspirasi', '0.5'],
        ['cek-fakta', null, 'Cek Fakta', 'Layanan', 'Klarifikasi kabar seputar sekolah dan formulir lapor hoaks.', 'hoaks hoax klarifikasi lapor link penipuan berita palsu', '0.6'],
        ['alumni', null, 'Layanan Alumni & Tracer Study', 'Layanan', 'Legalisir ijazah, surat keterangan, dan tracer study.', 'alumni legalisir ijazah tracer', '0.6'],

        ['proposal', null, 'Tentang Proposal Website', 'Informasi', 'Manfaat, fitur, dan tahapan pengerjaan website.', 'proposal manfaat fitur tahapan pengembang', '0.4'],
        ['admin-demo', null, 'Demo Panel Admin', 'Informasi', 'Simulasi cara staf menambah berita, agenda, dan dokumen.', 'admin kelola cms dashboard', null],
        ['privasi', null, 'Kebijakan Privasi', 'Informasi', 'Cara website mengelola data pengunjung.', 'privasi data pribadi cookie', '0.3'],
        ['peta-situs', null, 'Peta Situs', 'Informasi', 'Daftar seluruh halaman website.', 'sitemap daftar halaman', '0.3'],
    ];

    /** Semua entri sebagai array asosiatif dengan URL relatif. */
    public static function all(): array
    {
        return array_map(fn ($p) => [
            'route' => $p[0],
            'url' => route($p[0], [], false).($p[1] ? '#'.$p[1] : ''),
            'title' => $p[2],
            'group' => $p[3],
            'description' => $p[4],
            'keywords' => $p[5],
            'priority' => $p[6],
            'is_section' => $p[1] !== null,
        ], self::PAGES);
    }

    /** Halaman yang cocok dengan kata kunci (judul, deskripsi, kata kunci). */
    public static function search(string $q, int $limit = 5): array
    {
        $words = array_filter(preg_split('/\s+/', mb_strtolower(trim($q))));
        if (! $words) {
            return [];
        }

        return collect(self::all())
            ->map(function ($p) use ($words) {
                $hay = mb_strtolower($p['title'].' '.$p['description'].' '.$p['keywords']);
                $title = mb_strtolower($p['title']);
                $score = 0;
                foreach ($words as $w) {
                    if (! str_contains($hay, $w)) {
                        return null;
                    }
                    $score += str_contains($title, $w) ? 2 : 1;
                }

                return $p + ['score' => $score];
            })
            ->filter()
            ->sortByDesc('score')
            ->take($limit)
            ->map(fn ($p) => ['title' => $p['title'], 'url' => $p['url'], 'group' => $p['group'], 'description' => $p['description']])
            ->values()
            ->all();
    }
}
