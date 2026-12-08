@extends('layouts.app')

@section('title', 'Tentang Proposal Website — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Mengapa SMAN 1 Kota Mojokerto membutuhkan website ini: manfaat, ringkasan fitur, tahapan pengerjaan, dan kontak pengembang.')
@section('meta_robots', 'noindex, follow')

@php
    $dev = config('sekolah.pengembang');
    $devWa = preg_replace('/\D+/', '', (string) $dev['whatsapp']);
    $benefits = [
        ['Mudah dikelola', 'Staf humas atau TU menambah berita, agenda, dan dokumen lewat panel admin berbentuk formulir. Tidak perlu keahlian teknis.', route('admin-demo'), 'Coba demo panel admin', '<path d="M4 20h16M14.5 4.5l5 5L9 20H4v-5L14.5 4.5Z"/>'],
        ['Cepat dibuka', 'Foto dikompres ke format WebP dan dimuat saat digulir, huruf dan aset disajikan dari server sendiri, dan halaman tetap tampil walau JavaScript lambat.', null, null, '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z"/>'],
        ['Ramah HP', 'Tampilan menyesuaikan layar 360 px hingga desktop, dengan navigasi bawah ala aplikasi untuk calon siswa dan orang tua.', null, null, '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>'],
        ['Mudah ditemukan di Google', 'Judul dan deskripsi tiap halaman, sitemap.xml, data terstruktur sekolah (schema.org), dan pratinjau tautan saat dibagikan ke WhatsApp.', route('peta-situs'), 'Lihat peta situs', '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>'],
        ['Aksesibel untuk semua', 'Bisa dipakai dengan keyboard dan pembaca layar, kontras warna mengikuti WCAG AA, dan teks berjalan dapat dijeda.', null, null, '<circle cx="12" cy="4" r="2"/><path d="M5 8h14M12 8v6m0 0-3 7m3-7 3 7"/>'],
        ['Terhubung SPMB Jatim', 'Informasi jalur dan kuota, simulasi jalur yang sesuai, checklist dokumen, helpdesk, dan tautan langsung ke spmbjatim.net.', route('spmb'), 'Coba simulasi SPMB', '<path d="M22 9 12 4 2 9l10 5 10-5Z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/>'],
    ];
    $features = [
        ['Simulasi jalur SPMB', 'Rekomendasi jalur dan dokumen dari data calon siswa.', route('spmb').'#simulasi'],
        ['Pencarian menyeluruh', 'Satu kotak cari untuk berita, guru, unduhan, agenda, dan halaman (Ctrl + K).', route('home')],
        ['Pusat unduhan', 'Dokumen PDF dengan ukuran dan tanggal terbit otomatis.', route('akademik').'#unduhan'],
        ['Agenda & kalender', 'Kegiatan sekolah terurut dari yang terdekat.', route('pengumuman').'#kalender'],
        ['Data pendidik', 'Kartu guru per mapel dan tenaga kependidikan, bisa disaring.', route('guru')],
        ['E-Learning & CBT', 'Pintu masuk ke LMS dan ujian sekolah (tampilan demo).', route('akademik').'#layanan'],
        ['PPID & pengaduan', 'Keterbukaan informasi publik dan aduan anonim bernomor tiket.', route('ppid')],
        ['Layanan alumni', 'Prosedur legalisir dan tracer study lulusan.', route('alumni')],
        ['Berita & prestasi', 'Ringkasan kabar sekolah dengan tautan ke sumber asli.', route('berita.index')],
        ['Mode terang & gelap', 'Pengunjung bisa beralih mode lewat tombol di bagian atas halaman.', null],
    ];
    $phases = [
        ['Persetujuan & pengumpulan data', 'Minggu 1–2', 'Sekolah menyerahkan naskah sambutan, data guru, agenda, dokumen, dan izin foto.'],
        ['Pengisian konten & penyesuaian', 'Minggu 2–4', 'Semua data contoh diganti data resmi; tampilan disesuaikan masukan sekolah.'],
        ['Pelatihan admin', 'Minggu 4', 'Staf humas/TU berlatih menulis berita, mengubah agenda, dan mengunggah dokumen.'],
        ['Uji coba bersama', 'Minggu 5', 'Guru, siswa, dan orang tua mencoba; perbaikan dari masukan uji coba.'],
        ['Peluncuran & pendampingan', 'Minggu 6', 'Website tayang di domain sekolah (.sch.id), dilanjutkan pendampingan pemeliharaan.'],
    ];
    $needs = [
        'Naskah sambutan kepala sekolah dan foto resmi',
        'Data guru dan tenaga kependidikan lengkap (Dapodik)',
        'Kalender pendidikan dan agenda resmi semester ini',
        'Dokumen untuk pusat unduhan dan PPID (PDF)',
        'Juknis SPMB 2027 setelah terbit',
        'Izin publikasi foto siswa dan kegiatan',
        'Alamat akun media sosial resmi sekolah',
        'Akses domain .sch.id dan nomor WhatsApp layanan',
    ];
@endphp

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Tentang Proposal</span>
        </nav>
        <h1>Website baru untuk SMAN 1 Kota Mojokerto</h1>
        <p>Rancangan ini menunjukkan bagaimana website sekolah dapat menjadi pusat informasi yang rapi, cepat dibuka di HP, dan dikelola sendiri oleh staf sekolah.</p>
        <div class="hero-actions">
            <a href="{{ route('admin-demo') }}" class="btn btn-sun">Coba demo panel admin</a>
            <a href="#tahapan" class="btn btn-ghost">Lihat tahapan pengerjaan</a>
        </div>
    </div>
</div>

<section id="mengapa">
    <div class="wrap">
        <div class="head">
            <div>
                <span class="eyebrow">Mengapa website ini</span>
                <h2>Enam manfaat untuk sekolah</h2>
            </div>
        </div>
        <ul class="benefit-grid" role="list">
            @foreach($benefits as [$title, $text, $url, $cta, $icon])
            <li class="benefit-card">
                <span class="benefit-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg></span>
                <h3>{{ $title }}</h3>
                <p>{{ $text }}</p>
                @if($url)<a href="{{ $url }}" class="more-link">{{ $cta }} &rarr;</a>@endif
            </li>
            @endforeach
        </ul>
    </div>
</section>

<section id="fitur" style="background:var(--sky)">
    <div class="wrap">
        <div class="head">
            <div>
                <span class="eyebrow">Ringkasan fitur</span>
                <h2>Semua sudah bisa dicoba di rancangan ini</h2>
            </div>
        </div>
        <ul class="feature-list" role="list">
            @foreach($features as [$title, $text, $url])
            <li>
                @if($url)<a href="{{ $url }}"><b>{{ $title }}</b><span>{{ $text }}</span></a>
                @else<div><b>{{ $title }}</b><span>{{ $text }}</span></div>@endif
            </li>
            @endforeach
        </ul>
    </div>
</section>

<section id="tahapan">
    <div class="wrap">
        <div class="head">
            <div>
                <span class="eyebrow">Tahapan pengerjaan</span>
                <h2>Dari persetujuan sampai tayang</h2>
                <p class="lead">Perkiraan waktu, disepakati bersama sekolah.</p>
            </div>
        </div>
        <ol class="sched-timeline phase-timeline">
            @foreach($phases as [$title, $when, $text])
            <li>
                <span class="sched-dot" aria-hidden="true">{{ $loop->iteration }}</span>
                <div class="sched-card">
                    <time>{{ $when }}</time>
                    <b>{{ $title }}</b>
                    <p>{{ $text }}</p>
                </div>
            </li>
            @endforeach
        </ol>
    </div>
</section>

<section id="data" style="background:var(--sky)">
    <div class="wrap two" style="align-items:start">
        <div>
            <span class="eyebrow">Yang dibutuhkan dari sekolah</span>
            <h2>Data untuk mengganti konten contoh</h2>
            <p class="lead">Konten berlabel “Data contoh” di rancangan ini diganti setelah data berikut diterima.</p>
            <ul class="check-list" style="margin-top:18px">
                @foreach($needs as $need)<li>{{ $need }}</li>@endforeach
            </ul>
        </div>

        <div class="surface-card dev-card" id="kontak-pengembang" style="background:var(--paper)">
            <span class="src">Kontak pengembang</span>
            <h3>{{ $dev['nama'] }}</h3>
            <p class="muted">{{ $dev['peran'] }}</p>
            <div class="dev-actions">
                @if($devWa)
                <a href="https://wa.me/{{ $devWa }}?text={{ rawurlencode('Halo, saya dari SMAN 1 Kota Mojokerto ingin berdiskusi tentang proposal website sekolah.') }}" target="_blank" rel="noopener" class="btn btn-wa">WhatsApp pengembang<span class="sr-only"> (membuka WhatsApp)</span></a>
                @endif
                @if(filter_var($dev['email'], FILTER_VALIDATE_EMAIL))
                <a href="mailto:{{ $dev['email'] }}?subject={{ rawurlencode('Proposal website SMAN 1 Kota Mojokerto') }}" class="btn btn-outline">{{ $dev['email'] }}</a>
                @endif
            </div>
            @if(! $devWa && ! filter_var($dev['email'], FILTER_VALIDATE_EMAIL))
            <p class="muted" style="margin-top:12px">Diskusikan proposal ini langsung dengan pengembang yang mempresentasikannya.</p>
            @endif
        </div>
    </div>
</section>
@endsection
