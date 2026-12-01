<?php

/*
|--------------------------------------------------------------------------
| Data resmi SMAN 1 Kota Mojokerto
|--------------------------------------------------------------------------
|
| Satu-satunya sumber data identitas sekolah. Halaman, footer, meta tag, dan
| structured data membaca dari sini (lewat App\Support\Sekolah), jadi cukup ubah
| di satu tempat.
|
| Nilai berawalan "[[ISI" adalah placeholder yang WAJIB diisi pihak sekolah.
| Selama masih placeholder, nilainya TIDAK ditampilkan di web (layanan digital
| tampil sebagai demo, kotak struktur hanya menampilkan jabatan).
| Daftar lengkapnya bisa dilihat dengan:  php artisan sekolah:placeholder
|
| Beberapa nilai (nama kepala sekolah, alamat, WhatsApp, medsos) juga bisa
| ditimpa lewat menu Admin → Pengaturan tanpa mengubah file ini.
|
*/

return [

    'identitas' => [
        'nama' => 'SMA Negeri 1 Kota Mojokerto',
        'nama_pendek' => 'SMAN 1 Kota Mojokerto',
        'julukan' => 'Smansa',
        'npsn' => '20534748',
        'akreditasi' => 'A',
        'status' => 'Negeri',
        'kurikulum' => 'Kurikulum Merdeka',
        'tahun_berdiri' => '1981',
        'sk_pendirian' => '035/O/1997 (7 Maret 1997)',
        'luas_tanah_m2' => 12100,
        'predikat' => 'Sekolah Adiwiyata Nasional',
        'tagline' => 'SMANSA Selalu Gembira Tidak Mengeluh, SMANSA Pasti Bisa, SMANSA Berbenah, SMANSA Ramah, MY SMANSA Go To The Top',
        'website_lama' => 'https://sman1mojokerto.sch.id',
    ],

    'alamat' => [
        'jalan' => 'Jl. Irian Jaya No. 1',
        'kelurahan' => 'Kranggan',
        // TODO: konfirmasi ke sekolah. Dapodik mencatat Kec. Prajurit Kulon; sebagian sumber menulis Kranggan.
        'kecamatan' => 'Prajurit Kulon',
        'kota' => 'Kota Mojokerto',
        'provinsi' => 'Jawa Timur',
        'kode_pos' => '61321',
        'lat' => -7.484232,
        'lng' => 112.435079,
    ],

    'kontak' => [
        'telepon' => '(0321) 322735',
        'telepon_link' => '+62321322735',
        'whatsapp' => '0813-3024-3882',
        'whatsapp_link' => '6281330243882',
        'email' => 'smanegeri1mojokerto@gmail.com',
        'jam_layanan' => 'Senin–Jumat, 07.00–15.00 WIB',
    ],

    /*
    | Tombol WhatsApp (format wa.me + pesan awal otomatis). Ganti "nomor" dengan nomor
    | layanan resmi (format 62…, tanpa spasi/tanda +) atau isi SEKOLAH_WHATSAPP di .env.
    | Admin → Pengaturan → "Nomor WhatsApp" menimpa nilai ini.
    */
    'whatsapp' => [
        'nomor' => env('SEKOLAH_WHATSAPP', '6281330243882'),
        'pesan' => [
            'umum' => 'Halo Admin SMAN 1 Kota Mojokerto, saya ingin bertanya tentang ',
            'spmb' => 'Halo Panitia SPMB SMAN 1 Kota Mojokerto, saya ingin bertanya tentang pendaftaran SPMB ',
            'bk' => 'Halo, saya ingin menjadwalkan konsultasi BK di SMAN 1 Kota Mojokerto. ',
            'alumni' => 'Halo TU SMAN 1 Kota Mojokerto, saya alumni dan ingin bertanya tentang layanan ',
            'pengaduan' => 'Halo SMAN 1 Kota Mojokerto, saya membutuhkan bantuan segera terkait ',
        ],
    ],

    // Ikon hanya tampil jika URL sudah diisi (bukan placeholder).
    // URL di bawah adalah TAUTAN CONTOH (halaman utama platform) sampai akun resmi sekolah diisi;
    // ubah 'sosial_contoh' menjadi false setelah URL resmi dimasukkan.
    'sosial_contoh' => true,
    'sosial' => [
        'instagram' => 'https://www.instagram.com/',
        'tiktok' => '[[ISI: URL TikTok resmi]]',
        'youtube' => 'https://www.youtube.com/',
        'facebook' => 'https://www.facebook.com/',
    ],

    'layanan_digital' => [
        // Kosong / placeholder = tombol membuka tampilan demo (mockup); disambungkan ke sistem sekolah saat implementasi.
        'elearning_url' => '[[ISI: URL E-Learning / LMS sekolah]]',
        'cbt_url' => '[[ISI: URL portal ujian CBT]]',
        'ppid_dindik_url' => '[[ISI: URL PPID Dinas Pendidikan Provinsi Jawa Timur]]',
        'spmb_portal_url' => 'https://spmbjatim.net',
    ],

    'kepala_sekolah' => [
        'nama' => 'Subandi, S.Pd., M.Pd.',
        'jabatan' => 'Kepala SMAN 1 Kota Mojokerto',
        'sejak' => '2025',
        // Ubah ke true hanya setelah naskah sambutan resmi dari sekolah tersedia & diverifikasi
        // (isi naskahnya di Admin → Pengaturan). Selama false, yang tampil adalah draf generik di bawah
        // dengan label "Draf sambutan" dan TANPA nama/foto kepala sekolah.
        'sambutan_terverifikasi' => false,
        'draf_kutipan' => 'Sekolah adalah rumah kedua tempat setiap anak belajar menjadi pribadi yang cerdas, berkarakter, dan peduli lingkungan.',
        'draf_sambutan' => [
            'Selamat datang di website SMA Negeri 1 Kota Mojokerto. Website ini kami hadirkan sebagai pintu informasi bagi siswa, orang tua, alumni, dan masyarakat yang ingin mengenal Smansa lebih dekat.',
            'Melalui pembelajaran Kurikulum Merdeka, kegiatan ekstrakurikuler, dan budaya sekolah Adiwiyata, kami berupaya menumbuhkan generasi yang cerdas, berkarakter, dan siap melanjutkan pendidikan ke jenjang yang lebih tinggi.',
            'Kami mengajak seluruh warga sekolah dan orang tua untuk terus bekerja sama. Semoga website ini memudahkan komunikasi dan menjadi ruang berbagi kabar baik dari Smansa.',
        ],
    ],

    /*
    | Struktur organisasi (/profil#struktur). Nama kosong/placeholder tampil "—".
    | "induk" menentukan baris di bagan: pimpinan → mitra/unsur → koordinator.
    */
    'struktur' => [
        'pimpinan' => ['jabatan' => 'Kepala Sekolah', 'nama' => 'Subandi, S.Pd., M.Pd.'],
        'mitra' => [
            ['jabatan' => 'Ketua Komite Sekolah', 'nama' => '[[ISI: nama Ketua Komite]]'],
            ['jabatan' => 'Kepala Tata Usaha', 'nama' => '[[ISI: nama Kepala TU]]'],
        ],
        'wakil' => [
            ['jabatan' => 'Waka Kurikulum', 'nama' => '[[ISI: nama Waka Kurikulum]]'],
            ['jabatan' => 'Waka Kesiswaan', 'nama' => '[[ISI: nama Waka Kesiswaan]]'],
            ['jabatan' => 'Waka Sarana Prasarana', 'nama' => '[[ISI: nama Waka Sarpras]]'],
            ['jabatan' => 'Waka Humas', 'nama' => '[[ISI: nama Waka Humas]]'],
        ],
        'koordinator' => [
            ['jabatan' => 'Koordinator BK', 'nama' => '[[ISI: nama Koordinator BK]]'],
            ['jabatan' => 'Kepala Perpustakaan', 'nama' => '[[ISI: nama Kepala Perpustakaan]]'],
            ['jabatan' => 'Kepala Laboratorium', 'nama' => '[[ISI: nama Kepala Laboratorium]]'],
            ['jabatan' => 'Wali Kelas & Guru Mapel', 'nama' => '[[ISI: jumlah guru, mis. "62 guru"]]'],
        ],
    ],

    /*
    | Statistik "Smansa dalam Angka". Setiap angka wajib punya sumber/tahun.
    | Angka placeholder tidak ditampilkan.
    */
    'statistik' => [
        // TODO: ambil dari Dapodik terbaru.
        'jumlah_siswa' => ['nilai' => '[[ISI: jumlah siswa aktif dari Dapodik]]', 'label' => 'Siswa aktif', 'sumber' => 'Dapodik'],
        'jumlah_guru' => ['nilai' => '[[ISI: jumlah guru dari Dapodik]]', 'label' => 'Guru', 'sumber' => 'Dapodik'],
        'jumlah_tendik' => ['nilai' => '[[ISI: jumlah tenaga kependidikan dari Dapodik]]', 'label' => 'Tenaga kependidikan', 'sumber' => 'Dapodik'],
        'lolos_ptn' => ['nilai' => '88', 'label' => 'Siswa lolos PTN', 'sumber' => '44 SNBP + 44 SNBT', 'tahun' => 'Data 2025'],
        'guru_serdik' => ['nilai' => '[[ISI: persentase guru bersertifikat pendidik dari Dapodik]]', 'label' => 'Guru bersertifikat pendidik', 'sumber' => 'Dapodik'],
        'lulusan' => ['nilai' => '320', 'label' => 'Lulusan TA 2025/2026', 'sumber' => 'Radar Mojokerto', 'tahun' => 'Data 2026'],
        'tahun_berdiri' => ['nilai' => '1981', 'label' => 'Tahun berdiri', 'sumber' => 'Dokumen profil sekolah', 'tahun' => 'Profil sekolah', 'plain' => true],
    ],

    'spmb' => [
        'tahun' => '2027',
        'tahun_ajaran' => '2027/2028',
        'daya_tampung' => 320,
        'rombel' => 10,
        'daya_tampung_tahun' => 'TA 2026/2027',
        'status_jadwal' => 'Berdasarkan juknis 2026, akan diperbarui',
        'catatan_kuota' => 'Persentase kuota mengacu juknis tahun sebelumnya dan dapat berubah.',

        // Jadwal SPMB Jatim 2026, tampil sebagai timeline berlabel "Berdasarkan juknis 2026, akan diperbarui".
        'jadwal_tahun_lalu' => [
            ['tahap' => 'Verifikasi data fisik terjadwal', 'tanggal' => '29 Mei – 10 Juni 2026'],
            ['tahap' => 'Jalur Domisili: pendaftaran', 'tanggal' => '11–12 Juni 2026'],
            ['tahap' => 'Jalur Domisili: pengumuman', 'tanggal' => '13 Juni 2026'],
            ['tahap' => 'Tahap II (Afirmasi, Mutasi, Prestasi Lomba): pendaftaran', 'tanggal' => '17–18 Juni 2026'],
        ],

        // Urutan "Alur Resmi". Pada 2026 jalur domisili dibuka lebih dulu.
        'alur' => [
            ['judul' => 'Pra-pendaftaran & ambil PIN', 'isi' => 'Daftar akun di portal spmbjatim.net, unggah Kartu Keluarga dan rapor/SKL, tentukan titik koordinat rumah, lalu ikuti verifikasi data fisik di SMA negeri sesuai jadwal untuk mendapatkan PIN.'],
            ['judul' => 'Tahap I: Jalur Domisili', 'isi' => 'Pada SPMB 2026 jalur domisili dibuka lebih dulu. Pilih SMAN 1 Kota Mojokerto bila alamat KK berada di wilayah yang ditetapkan juknis.'],
            ['judul' => 'Tahap II: Afirmasi, Mutasi, Prestasi', 'isi' => 'Jalur afirmasi (KIP/PKH/DTKS dan disabilitas), mutasi tugas orang tua, serta prestasi lomba dan nilai akademik mengikuti jadwal tahap berikutnya sesuai juknis.'],
            ['judul' => 'Pengumuman & daftar ulang', 'isi' => 'Cetak bukti diterima dari portal SPMB Jatim, lalu datang ke SMAN 1 Kota Mojokerto membawa berkas asli untuk daftar ulang tanpa biaya (gratis).'],
        ],
    ],

    // Timeline sejarah (/profil#sejarah). Sumber: dokumen profil sekolah (BAB II) dan Wikipedia.
    'sejarah' => [
        ['tahun' => '1960', 'judul' => 'Akar sejarah', 'isi' => 'SMA Negeri Mojokerto, satu-satunya SMA negeri di Kabupaten dan Kotamadya Mojokerto saat itu, belajar di Gedung Bhinneka Tunggal Ika di timur alun-alun. Kompleks sekolah inilah yang kelak menjadi rumah Smansa.', 'sumber' => 'https://id.wikipedia.org/wiki/SMA_Negeri_1_Mojokerto'],
        ['tahun' => '1981', 'judul' => 'Lahir sebagai SMA 2 Filial', 'isi' => 'Didirikan sebagai SMA 2 Filial di Jl. Irian Jaya No. 1 dengan 4 ruang kelas.', 'sumber' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/BAB-II.pdf'],
        ['tahun' => 'Januari 1982', 'judul' => 'Gedung baru', 'isi' => 'Sekolah pindah ke gedung baru dengan 6 ruang kelas.', 'sumber' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/BAB-II.pdf'],
        ['tahun' => 'September 1983', 'judul' => 'SMA Negeri 2 Mojokerto', 'isi' => 'Status filial dilepas karena sekolah sudah memiliki kepala sekolah sendiri.', 'sumber' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/BAB-II.pdf'],
        ['tahun' => '7 Maret 1997', 'judul' => 'SK Mendikbud No. 035/O/1997', 'isi' => 'Berganti nama menjadi SMU Negeri 2 Kota Mojokerto sesuai SK Mendikbud No. 035/O/1997.', 'sumber' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/BAB-II.pdf'],
        ['tahun' => '12 Januari 2004', 'judul' => 'SMA Negeri 1 Kota Mojokerto', 'isi' => 'Nama yang dipakai hingga kini, sesuai SK Wali Kota Mojokerto No. 188.45/7/417.104/2004.', 'sumber' => 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/BAB-II.pdf'],
        ['tahun' => 'Kini', 'judul' => 'Smansa Pasti Bisa', 'isi' => 'Sekolah Adiwiyata Nasional dengan 88 siswa lolos PTN pada 2025.', 'sumber' => 'https://sman1mojokerto.sch.id/'],
    ],

    /*
    | Sarana prasarana (/sarana-prasarana). Kartu tanpa jumlah DAN tanpa foto
    | diberi label "Data menyusul". Foto: path di public/, mis. /images/sarpras/lab.webp
    */
    'sarpras' => [
        ['nama' => 'Ruang kelas', 'jumlah' => '[[ISI: jumlah ruang kelas]]', 'foto' => '', 'deskripsi' => 'Ruang belajar reguler untuk kelas X, XI, dan XII.'],
        ['nama' => 'Laboratorium Fisika', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Praktikum mekanika, listrik, dan optik.'],
        ['nama' => 'Laboratorium Kimia', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Praktikum reaksi kimia dengan perlengkapan keselamatan.'],
        ['nama' => 'Laboratorium Biologi', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Pengamatan mikroskop dan praktikum makhluk hidup.'],
        ['nama' => 'Laboratorium Komputer / CBT', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Pembelajaran TIK dan pelaksanaan ujian berbasis komputer.'],
        ['nama' => 'Laboratorium Bahasa', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Latihan menyimak dan berbicara bahasa asing.'],
        ['nama' => 'Perpustakaan', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Koleksi buku pelajaran, fiksi, dan ruang baca.'],
        ['nama' => 'Masjid / Musala', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Tempat ibadah dan kegiatan keagamaan siswa.'],
        ['nama' => 'Aula', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Ruang pertemuan, seminar, dan pentas seni.'],
        ['nama' => 'Lapangan olahraga', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Lapangan upacara, basket, dan voli.'],
        ['nama' => 'UKS', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Pertolongan pertama dan layanan kesehatan siswa.'],
        ['nama' => 'Ruang BK', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Layanan bimbingan konseling pribadi, belajar, dan karier.'],
        ['nama' => 'Kantin', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Kantin sekolah.'],
        ['nama' => 'Area Adiwiyata / green house', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Taman, green house, dan pengelolaan sampah bagian dari program Adiwiyata.'],
        ['nama' => 'Area parkir', 'jumlah' => '[[ISI]]', 'foto' => '', 'deskripsi' => 'Parkir kendaraan siswa, guru, dan tamu.'],
    ],

    'alumni' => [
        'highlight' => 'Sejak 2025, lulusan Smansa dapat langsung menerima ijazah saat dinyatakan lulus.',
        // Persyaratan & alur di bawah adalah CONTOH prosedur umum (tampil label "Contoh prosedur").
        // Ganti dengan SOP resmi TU, lalu ubah 'layanan_contoh' menjadi false.
        'layanan_contoh' => true,
        'layanan' => [
            [
                'judul' => 'Legalisir ijazah',
                'persyaratan' => ['Ijazah asli', 'Fotokopi ijazah yang akan dilegalisir', 'Kartu identitas (KTP/kartu pelajar)'],
                'alur' => ['Serahkan berkas ke loket TU', 'Petugas mencocokkan fotokopi dengan ijazah asli', 'Legalisir diambil sesuai waktu yang diinformasikan petugas'],
            ],
            [
                'judul' => 'Surat keterangan pengganti / keterangan lulus',
                'persyaratan' => ['Surat kehilangan dari kepolisian (untuk ijazah hilang)', 'Fotokopi ijazah atau data diri lulusan', 'Kartu identitas (KTP)'],
                'alur' => ['Ajukan permohonan ke TU', 'Sekolah memeriksa arsip kelulusan', 'Surat keterangan diterbitkan dan ditandatangani kepala sekolah'],
            ],
            [
                'judul' => 'Pengambilan ijazah',
                'persyaratan' => ['Kartu identitas (KTP/kartu pelajar)', 'Surat kuasa bila diwakilkan'],
                'alur' => ['Datang ke TU pada jam layanan', 'Petugas mencocokkan data lulusan', 'Ijazah diserahkan dan dicatat di buku ekspedisi'],
            ],
        ],
        // Tampil hanya jika terisi. Format: ['nama' => '', 'angkatan' => '', 'kini' => '', 'kutipan' => '', 'foto' => '']
        'berkesan' => [],
        // Ringkasan tracer study baru ditampilkan jika jumlah respons minimal segini.
        'tracer_min_respons' => 10,
    ],

    // Kontak pengembang di halaman /tentang-proposal. Isi lewat .env agar tidak tertanam di kode.
    'pengembang' => [
        'nama' => env('PENGEMBANG_NAMA', 'Tim Pengembang Website'),
        'peran' => env('PENGEMBANG_PERAN', 'Perancang & pengembang website'),
        'email' => env('PENGEMBANG_EMAIL', ''),
        'whatsapp' => env('PENGEMBANG_WHATSAPP', ''),
    ],

    // Notifikasi ke admin saat ada formulir masuk (opsional).
    'notifikasi' => [
        'email_admin' => env('SEKOLAH_NOTIF_EMAIL', ''),
    ],

];
