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
         'src' => route('kesiswaan').'#prestasi', 'icon' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>'],
        ['tag' => 'Kreativitas', 'title' => 'Ruang untuk berkarya',
         'text' => 'Juara 1 Lomba Film Pendek Festival Pemuda dan Juara 1 Yel-Yel Sumpah Pemuda 2025. Suporter Ultras Smansa juga Juara 1 Best Koreo KAJARI Cup 2025.',
         'src' => 'https://sman1mojokerto.sch.id/uncategorized/siswa-sman-1-mojokerto-raih-juara-1-lomba-film-pendek-festival-pemuda-kota-mojokerto/',
         'icon' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="m8 7 1.5-3h5L16 7"/><circle cx="12" cy="13.5" r="3.5"/>'],
        ['tag' => 'Lokasi', 'title' => 'Di jantung Kota Mojokerto',
         'text' => 'Berada di tengah kota, mudah dijangkau angkutan umum, dan bersebelahan dengan TK, SD, SMP, SMK, hingga perguruan tinggi seperti satu kawasan pendidikan.',
         'src' => $bab2, 'icon' => '<path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12Z"/><circle cx="12" cy="9" r="2.5"/>'],
    ];

    $timeline = collect(config('sekolah.sejarah'))->map(fn ($t) => ['year' => $t['tahun'], 'title' => $t['judul'], 'text' => $t['isi'], 'src' => $t['sumber']])->all();

    $emblem = [
        ['part' => 'Segi lima biru', 'meaning' => 'Ketaatan kepada Pancasila, dasar negara Indonesia.'],
        ['part' => 'Lingkaran biru', 'meaning' => 'Satu keutuhan dalam kedamaian.'],
        ['part' => 'Matahari kuning', 'meaning' => 'Setia memberi pencerahan kepada sesama dengan semangat berani dan patriotik.'],
        ['part' => 'Sayap kuning', 'meaning' => 'Optimisme untuk berkembang maju menggapai cita-cita.'],
        ['part' => 'Pilar kuning', 'meaning' => 'Wahana untuk memasuki gerbang kesuksesan.'],
        ['part' => 'Buku', 'meaning' => 'Sumber ilmu bagi siswa.'],
    ];

    $misi = [
        'Menciptakan suasana kondusif untuk pembelajaran yang menghasilkan peserta didik cerdas, terampil, sehat jasmani dan rohani, kreatif, inovatif, produktif, dan berdaya saing.',
        'Menumbuhkan kesadaran warga sekolah akan manfaat positif teknologi dalam aktivitas di sekolah maupun di masyarakat.',
        'Meningkatkan kompetensi peserta didik dalam ilmu pengetahuan yang berwawasan regional, nasional, dan global.',
        'Mengembangkan kompetensi peserta didik dalam ilmu pengetahuan dan teknologi yang peduli serta berbudaya lingkungan.',
        'Mengembangkan bakat, potensi, dan kemampuan peserta didik melalui kegiatan intrakurikuler, ekstrakurikuler, dan pengembangan diri sebagai bekal hidup mandiri.',
        'Mencetak generasi yang terbuka pada pembaruan namun tetap memegang teguh nilai luhur jati diri bangsa.',
        'Mencetak generasi yang melestarikan nilai luhur, kultur, dan budaya daerah setempat.',
        'Meningkatkan kesadaran dan kepedulian warga sekolah dalam melestarikan lingkungan yang sehat, di sekolah maupun di masyarakat.',
        'Mengembangkan pembelajaran berbasis iman dan takwa serta menjunjung nilai luhur budaya masyarakat setempat.',
        'Mengamalkan nilai keagamaan dalam kehidupan sehari-hari di sekolah, keluarga, dan masyarakat.',
    ];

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

<div class="page-hero profile-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span>Profil Sekolah</span>
        </div>
        <h1>Mengenal Smansa</h1>
        <p>Lebih dari empat dekade di jantung Kota Mojokerto, SMAN 1 Kota Mojokerto tumbuh dari 4 ruang kelas menjadi sekolah Adiwiyata Nasional yang mengantar puluhan siswanya ke PTN setiap tahun.</p>
        <nav class="profile-jump" aria-label="Isi halaman profil">
            <a href="#kenapa">Kenapa Smansa</a>
            <a href="#sejarah">Sejarah</a>
            <a href="#lambang">Arti lambang</a>
            <a href="#visi-misi">Visi &amp; misi</a>
            <a href="#pimpinan">Kepala sekolah</a>
            <a href="#struktur">Struktur organisasi</a>
            <a href="{{ route('sarpras') }}">Sarana prasarana</a>
            <a href="{{ route('guru') }}">Data pendidik</a>
        </nav>
    </div>
</div>

<div class="slogan-band" role="region" aria-label="Semboyan sekolah" data-marquee>
    <button type="button" class="marquee-pause" aria-pressed="false" aria-label="Jeda animasi semboyan">
        <svg class="icon-pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
        <svg class="icon-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5v14l12-7z"/></svg>
    </button>
    <div class="slogan-track">
        @foreach([false, true] as $copy)
        <ul @if($copy) aria-hidden="true" @endif>
            @foreach($slogans as $slogan)<li>{{ $slogan }}</li>@endforeach
        </ul>
        @endforeach
    </div>
</div>

<section id="kenapa">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <span class="eyebrow">Untuk calon siswa</span>
                <h2>Alasan memilih Smansa</h2>
                <p class="lead">Setiap poin di bawah disertai tautan rujukan yang dapat dibuka langsung.</p>
            </div>
        </div>
        <p class="swipe-hint" aria-hidden="true">Geser untuk lihat semua <span>&rarr;</span></p>
        <div class="why-grid">
            @foreach($reasons as $r)
            <article class="why-card" data-reveal style="--d: {{ ($loop->index % 3) * 90 }}ms">
                <div class="why-top">
                    <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $r['icon'] !!}</svg></span>
                    <span class="why-tag">{{ $r['tag'] }}</span>
                </div>
                <h3>{{ $r['title'] }}</h3>
                <p>{{ $r['text'] }}</p>
                <a href="{{ $r['src'] }}" class="why-src" @if(str_starts_with($r['src'], 'http')) target="_blank" rel="noopener" @endif>Lihat buktinya &rarr;</a>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section id="sejarah" style="background:var(--sky)">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <span class="eyebrow">Jejak perjalanan</span>
                <h2>Dari 4 ruang kelas di Jl. Irian Jaya</h2>
                <p class="lead">Empat nama, satu alamat yang sama sejak 1981.</p>
            </div>
        </div>
        <ol class="timeline">
            @foreach($timeline as $t)
            <li data-reveal style="--d: {{ min($loop->index, 3) * 70 }}ms">
                <span class="timeline-year">{{ $t['year'] }}</span>
                <div class="timeline-body">
                    <h3>{{ $t['title'] }}</h3>
                    <p>{{ $t['text'] }} <a href="{{ $t['src'] }}" target="_blank" rel="noopener" class="cite">sumber</a></p>
                </div>
            </li>
            @endforeach
        </ol>
    </div>
</section>

<section id="lambang">
    <div class="wrap emblem">
        <figure class="emblem-logo" data-reveal>
            <img src="/images/logo-smansa.webp" alt="Lambang SMA Negeri 1 Kota Mojokerto" width="240" height="210" loading="lazy" decoding="async">
        </figure>
        <div>
            <div data-reveal>
                <span class="eyebrow">Makna di balik lambang</span>
                <h2>Setiap warna punya pesan</h2>
                <p class="lead">Berlandaskan Pancasila, siswa Smansa dibina untuk bercita-cita tinggi, maju, dan memberi pencerahan bagi bangsa dengan semangat yang berapi namun tetap damai.</p>
            </div>
            <ol class="emblem-list">
                @foreach($emblem as $e)
                <li data-reveal style="--d: {{ $loop->index * 70 }}ms">
                    <b>{{ $e['part'] }}</b>
                    <span>{{ $e['meaning'] }}</span>
                </li>
                @endforeach
            </ol>
            <p class="source-note">Sumber: <a href="{{ $bab2 }}" target="_blank" rel="noopener">dokumen profil SMAN 1 Kota Mojokerto</a></p>
        </div>
    </div>
</section>

<section id="pimpinan" style="background:var(--sky)">
    <div class="wrap">
        @php($hasVerifiedMessage = (bool) config('sekolah.kepala_sekolah.sambutan_terverifikasi') && filled($stats['principal_message'] ?? ''))
        <div class="welcome welcome-principal" style="background:transparent;padding:0">
            <div class="wrap {{ $hasVerifiedMessage ? '' : 'is-draft' }}" style="padding:0">
                @if($hasVerifiedMessage)
                <figure data-reveal>
                    <img src="{{ $stats['principal_photo'] }}" alt="Foto {{ $stats['principal_name'] }}, {{ $stats['principal_role'] }}" loading="lazy" width="800" height="1427">
                </figure>
                <div data-reveal style="--d: 120ms">
                    <span class="pill-leaf">Sambutan Kepala Sekolah</span>
                    <h2 style="margin-top:12px">Pendidikan bermutu yang berakar pada karakter &amp; lingkungan</h2>
                    @foreach(preg_split('/\R{2,}/', trim($stats['principal_message'])) as $paragraph)
                        <p style="margin-top:14px;color:var(--muted)">{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                    <cite style="margin-top:18px">{{ $stats['principal_name'] }}<span>{{ $stats['principal_role'] }}</span></cite>
                    <a href="{{ route('guru') }}" class="btn btn-ink" style="margin-top:22px">Kenali para pendidik Smansa &rarr;</a>
                </div>
                @else
                {{-- Draf generik tanpa nama/foto pejabat sampai naskah resmi diverifikasi (config sekolah.kepala_sekolah). --}}
                <figure class="welcome-emblem" data-reveal>
                    <img src="/images/logo-smansa.webp" alt="" loading="lazy" decoding="async" width="240" height="210">
                </figure>
                <div data-reveal style="--d: 120ms">
                    <span class="pill-leaf">Sambutan Kepala Sekolah</span>
                    <h2 style="margin-top:12px">Pendidikan bermutu yang berakar pada karakter &amp; lingkungan</h2>
                    @foreach(config('sekolah.kepala_sekolah.draf_sambutan') as $paragraph)
                        <p style="margin-top:14px;color:var(--muted)">{{ $paragraph }}</p>
                    @endforeach
                    <cite style="margin-top:18px">Kepala SMAN 1 Kota Mojokerto<span>Sekolah Adiwiyata Nasional</span></cite>
                    @include('partials.sample-tag', ['label' => 'Draf sambutan, akan diganti naskah resmi sekolah', 'class' => 'sample-tag-block'])
                    <a href="{{ route('guru') }}" class="btn btn-ink" style="margin-top:22px">Kenali para pendidik Smansa &rarr;</a>
                </div>
                @endif
            </div>
        </div>

        <div class="principals" data-reveal>
            <h3>Kepala sekolah dari masa ke masa</h3>
            <ol>
                @foreach($principals as [$name, $period])
                <li class="{{ $loop->last ? 'is-current' : '' }}"><b>{{ $name }}</b><span>{{ $period }}</span></li>
                @endforeach
            </ol>
            <p class="source-note">Sumber: <a href="{{ $bab2 }}" target="_blank" rel="noopener">dokumen profil sekolah</a> (hingga 2011), <a href="{{ $radarSnbp }}" target="_blank" rel="noopener">Radar Mojokerto</a> (2023–2025), dan situs resmi sekolah (2025–kini). Rentang jabatan 2011–2023 dilengkapi dari arsip sekolah.</p>
        </div>
    </div>
</section>

<section id="struktur">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <span class="eyebrow">Organisasi sekolah</span>
                <h2>Struktur organisasi</h2>
                <p class="lead">Kepala sekolah dibantu unsur tata usaha, komite, para wakil kepala sekolah, dan koordinator bidang.</p>
            </div>
        </div>
        @include('partials.org-chart')
    </div>
</section>

<section id="visi-misi">
    <div class="wrap">
        <div class="vision" data-reveal>
            <span class="eyebrow">Visi sekolah</span>
            <blockquote>Meningkatnya kecerdasan, penguasaan IPTEK, keterampilan, budi pekerti luhur, wawasan lingkungan dan global dengan berlandaskan iman dan takwa.</blockquote>
        </div>
        <div class="head" data-reveal style="margin-top:48px">
            <h2>Sepuluh misi Smansa</h2>
        </div>
        <ol class="misi-list">
            @foreach($misi as $m)
            <li data-reveal style="--d: {{ ($loop->index % 2) * 80 }}ms">{{ $m }}</li>
            @endforeach
        </ol>
        <p class="source-note">Sumber: <a href="https://sman1mojokerto.sch.id/visi-misi/" target="_blank" rel="noopener">sman1mojokerto.sch.id/visi-misi</a></p>
    </div>
</section>

<section style="background:var(--sky)">
    <div class="wrap">
        <div class="head" data-reveal>
            <h2>Data pokok sekolah</h2>
        </div>
        <div class="grid-2">
            <div class="surface-card" style="background:var(--paper)" data-reveal>
                <h3>Identitas sekolah</h3>
                <ul class="list" style="margin-top:14px">
                    <li style="grid-template-columns:160px 1fr"><span>Nama sekolah</span><b>{{ config('sekolah.identitas.nama') }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>NPSN</span><b>{{ $stats['npsn'] }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Akreditasi</span><b>{{ $stats['accreditation'] }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Status</span><b>Negeri</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Kurikulum</span><b>Kurikulum Merdeka</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Alamat</span><b>{{ $stats['address'] }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Telepon</span><b><a href="tel:{{ config('sekolah.kontak.telepon_link') }}">{{ $stats['phone_display'] }}</a></b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Email</span><b><a href="mailto:{{ $stats['email'] }}">{{ $stats['email'] }}</a></b></li>
                    <li style="grid-template-columns:160px 1fr"><span>SK pendirian</span><b>{{ config('sekolah.identitas.sk_pendirian') }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Luas tanah</span><b>{{ number_format(config('sekolah.identitas.luas_tanah_m2'), 0, ',', '.') }} m²</b></li>
                </ul>
            </div>
            <div class="surface-card env-card" style="background:var(--paper);--d: 120ms" data-reveal>
                <h3>Lingkungan belajar</h3>
                <p style="color:var(--muted);margin-top:14px">Smansa terletak di tengah kota, di kawasan perumahan yang berdampingan langsung dengan TK, SD, SMP, SMK, dan perguruan tinggi. Penataan sekolahnya modern, asri, dan penuh cita rasa seni, sehingga sekolah ini terus diminati dari tahun ke tahun.</p>
                <p style="color:var(--muted);margin-top:12px">Selain kelas reguler Kurikulum Merdeka, siswa bisa memilih {{ $stats['extracurricular_count'] }} ekstrakurikuler, dari basket dan Pramuka sampai KIR dan multimedia.</p>
                <ul class="env-facts">
                    <li><b>{{ number_format(config('sekolah.identitas.luas_tanah_m2'), 0, ',', '.') }} m²</b><span>Luas lahan sekolah</span></li>
                    <li><b>{{ $stats['extracurricular_count'] }}</b><span>Ekstrakurikuler aktif</span></li>
                    <li><b>Adiwiyata</b><span>Predikat nasional</span></li>
                    <li><b>Sejak {{ $stats['founded_year'] }}</b><span>Di Jl. Irian Jaya No. 1</span></li>
                </ul>
                <div class="env-actions">
                    <a href="{{ route('kesiswaan') }}#ekskul" class="btn btn-ink">Lihat ekstrakurikuler</a>
                    <a href="{{ route('spmb') }}" class="btn btn-sun">Info SPMB</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="spmb">
    <div class="wrap">
        <div data-reveal>
            <h2>Siap jadi bagian dari cerita Smansa?</h2>
            <p>Cek jalur pendaftaran, kuota, dan simulasi rekomendasi jalur SPMB. Masih ragu? Tanyakan langsung ke panitia lewat WhatsApp.</p>
            <div class="spmb-actions">
                <a href="{{ route('spmb') }}" class="btn btn-ink">Buka panduan SPMB</a>
                <a href="{{ \App\Support\Sekolah::waUrl('spmb') }}" target="_blank" rel="noopener" class="btn btn-wa">Tanya via WhatsApp<span class="sr-only"> (membuka WhatsApp)</span></a>
            </div>
        </div>
        <div class="sources" data-reveal style="--d: 150ms">
            <h3>Sumber halaman ini</h3>
            <ul>
                <li><a href="{{ $bab2 }}" target="_blank" rel="noopener">Dokumen profil SMAN 1 Kota Mojokerto (BAB II)</a></li>
                <li><a href="https://sman1mojokerto.sch.id/visi-misi/" target="_blank" rel="noopener">Visi &amp; misi, situs resmi sekolah</a></li>
                <li><a href="{{ $wiki }}" target="_blank" rel="noopener">Wikipedia: SMA Negeri 1 Mojokerto</a></li>
                <li><a href="{{ $radarSnbp }}" target="_blank" rel="noopener">Radar Mojokerto, 27 April 2023</a></li>
                <li><a href="{{ $home }}" target="_blank" rel="noopener">Beranda situs resmi sekolah</a></li>
            </ul>
        </div>
    </div>
</section>
@endsection
