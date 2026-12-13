@extends('layouts.app')

@section('title', 'Mengenal Smansa: Profil & Sejarah — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Kenali SMAN 1 Kota Mojokerto: sejarah sejak 1981, arti lambang, visi misi, prestasi, dan alasan memilih Smansa.')

@section('content')
@php
    $wiki = 'https://id.wikipedia.org/wiki/SMA_Negeri_1_Mojokerto';
    $bab2 = 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/BAB-II.pdf';
    $radarSnbp = 'https://radarmojokerto.jawapos.com/nasional/2304270002/sman-1-kota-mojokerto-sekolah-dengan-siswa-lolos-snbp-terbanyak';
    $home = 'https://sman1mojokerto.sch.id/';

    $reasons = [
        ['tag' => 'Tembus PTN', 'title' => 'Lolos PTN di 2025',
         'text' => '44 siswa lewat SNBP dan 44 siswa lewat SNBT. Pada 2023, Smansa menjadi sekolah dengan siswa lolos SNBP terbanyak se-Kota Mojokerto (49 siswa).',
         'src' => $radarSnbp, 'icon' => '<path d="M22 9 12 4 2 9l10 5 10-5Z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/>'],
        ['tag' => 'Lingkungan', 'title' => 'Sekolah Adiwiyata Nasional',
         'text' => 'Peduli lingkungan jadi budaya. Pramuka Smansa meraih Juara 1 Wirausaha Lingkungan Hidup Kwarda Jatim 2025 lewat program daur ulang "EcoPreneur".',
         'src' => 'https://sman1mojokerto.sch.id/uncategorized/sman-1-mojokerto-raih-juara-lomba-wirausaha-lingkungan-hidup-pramuka-tingkat-jawa-timur/',
         'icon' => '<path d="M5 19c8 0 14-6 14-14-8 0-14 6-14 14Z"/><path d="M5 19 13 11"/>'],
        ['tag' => 'Olahraga', 'title' => 'Arena prestasi olahraga',
         'text' => 'Basket di Honda DBL dan KAJARI Cup, voli di Kapolres Cup, Juara 2 Kejurprov Korfball, dan deretan medali Kejurkot Atletik 2025.',
         'src' => route('prestasi'), 'icon' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>'],
        ['tag' => 'Kreativitas', 'title' => 'Ruang untuk berkarya',
         'text' => 'Juara 1 Lomba Film Pendek Festival Pemuda dan Juara 1 Yel-Yel Sumpah Pemuda 2025. Suporter Ultras Smansa juga Juara 1 Best Koreo KAJARI Cup 2025.',
         'src' => 'https://sman1mojokerto.sch.id/uncategorized/siswa-sman-1-mojokerto-raih-juara-1-lomba-film-pendek-festival-pemuda-kota-mojokerto/',
         'icon' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="m8 7 1.5-3h5L16 7"/><circle cx="12" cy="13.5" r="3.5"/>'],
        ['tag' => 'Lokasi', 'title' => 'Di jantung Kota Mojokerto',
         'text' => 'Berada di tengah kota, mudah dijangkau angkutan umum, dan bersebelahan dengan TK, SD, SMP, SMK, hingga perguruan tinggi seperti satu kawasan pendidikan.',
         'src' => $bab2, 'icon' => '<path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12Z"/><circle cx="12" cy="9" r="2.5"/>'],
    ];

    $dbHistory = \App\Models\HistoryMilestone::listForProfile();
    $timeline = $dbHistory
        ? $dbHistory->map(fn ($t) => ['year' => $t->year_label, 'title' => $t->title, 'text' => $t->description, 'src' => $t->source_url])->all()
        : collect(config('sekolah.sejarah'))->map(fn ($t) => ['year' => $t['tahun'], 'title' => $t['judul'], 'text' => $t['isi'], 'src' => $t['sumber']])->all();

    $emblem = [
        ['part' => 'Segi lima biru', 'meaning' => 'Ketaatan kepada Pancasila, dasar negara Indonesia.'],
        ['part' => 'Lingkaran biru', 'meaning' => 'Satu keutuhan dalam kedamaian.'],
        ['part' => 'Matahari kuning', 'meaning' => 'Setia memberi pencerahan kepada sesama dengan semangat berani dan patriotik.'],
        ['part' => 'Sayap kuning', 'meaning' => 'Optimisme untuk berkembang maju menggapai cita-cita.'],
        ['part' => 'Pilar kuning', 'meaning' => 'Wahana untuk memasuki gerbang kesuksesan.'],
        ['part' => 'Buku', 'meaning' => 'Sumber ilmu bagi siswa.'],
    ];

    $visi = trim((string) ($stats['profil_visi'] ?? '')) ?: \App\Http\Controllers\Admin\SiteContentController::DEFAULT_VISI;
    $rawMisi = trim((string) ($stats['profil_misi'] ?? ''));
    $misi = $rawMisi !== ''
        ? array_values(array_filter(array_map('trim', preg_split('/\R/', $rawMisi) ?: [])))
        : \App\Http\Controllers\Admin\SiteContentController::DEFAULT_MISI;

    $principals = [
        ['Soejito, BA', 'Masa SMA Filial'],
        ['Soekamto', '1981–1983'],
        ['Setijono, BA', '1985–1986'],
        ['Kastoeri, BA', '1986–1992'],
        ['Drs. Boediharso', '1992–1994'],
        ['Rr. Soewarno, BA', '1994–1996'],
        ['Drs. Arifin Subkhi, M.Si', '1996–2002'],
        ['Drs. Hj. Choirun Nisa', '2002–2006'],
        ['Drs. Agus Effendy, M.Si', '2006–2007'],
        ['Drs. Hj. Moch. Dahlan, MMP', '2007–2011'],
        ['Suhariyono, S.Pd', 'Mulai 2011'],
        ['Raden Imam Wahjudi, S.Pd., M.M.', '2023–2024'],
        [$stats['principal_name'], 'Sejak '.config('sekolah.kepala_sekolah.sejak')],
    ];

    $slogans = ['Smansa Pasti Bisa', 'Selalu Gembira, Tidak Mengeluh', 'Smansa Berbenah', 'Smansa Ramah', 'My Smansa Go To The Top'];
@endphp

@include('pages.profil.sections-top')
@include('pages.profil.sections-bottom')
@endsection
