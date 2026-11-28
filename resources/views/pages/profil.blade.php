@extends('layouts.app')

@section('title', 'Profil & Sejarah — SMAN 1 Kota Mojokerto')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span>Profil Sekolah</span>
        </div>
        <h1>Mengenal SMAN 1 Kota Mojokerto</h1>
        <p>Berdiri sejak {{ $stats['founded_year'] }}, menjadi rumah tumbuh ribuan alumni yang berkiprah di tingkat nasional maupun global dengan semangat "Smansa Pasti Bisa".</p>
    </div>
</div>

<section id="pimpinan">
    <div class="wrap">
        <div class="welcome welcome-principal" style="background:transparent;padding:0">
            <div class="wrap" style="padding:0">
                <figure>
                    <img src="{{ $stats['principal_photo'] }}" alt="Foto {{ $stats['principal_name'] }}, {{ $stats['principal_role'] }}">
                </figure>
                <div>
                    <span class="pill-leaf">Sambutan Kepala Sekolah</span>
                    <h2 style="margin-top:12px">Pendidikan Bermutu yang Berakar pada Karakter &amp; Lingkungan</h2>
                    @foreach(preg_split('/\R{2,}/', trim($stats['principal_message'])) as $paragraph)
                        <p style="margin-top:14px;color:var(--muted)">{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                    <cite style="margin-top:18px">{{ $stats['principal_name'] }}<span>{{ $stats['principal_role'] }}</span></cite>
                    <a href="{{ route('guru') }}" class="btn btn-ink" style="margin-top:22px">Kenali para pendidik Smansa &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="background:var(--sky)">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Visi, Misi &amp; Identitas Sekolah</h2>
                <p class="lead">Landasan filosofis dalam mendidik generasi unggul di Kota Mojokerto.</p>
            </div>
        </div>

        <div class="grid-3">
            <div class="surface-card" style="background:#fff">
                <span class="src">Visi Sekolah</span>
                <h3 style="margin-top:12px">Unggul dalam Prestasi, Berkarakter Pancasila, dan Berbudaya Lingkungan</h3>
                <p style="color:var(--muted);margin-top:10px;font-size:15px">
                    Terwujudnya insan akademis yang beriman, menguasai ilmu pengetahuan dan teknologi, kompetitif di tingkat nasional, serta pelopor pelestarian lingkungan hidup.
                </p>
            </div>

            <div class="surface-card" style="background:#fff">
                <span class="src">Misi Utama</span>
                <h3 style="margin-top:12px">Transformasi Akademik &amp; Bina Minat Bakat</h3>
                <ul style="margin-top:10px;padding-left:18px;color:var(--muted);font-size:14px;display:grid;gap:6px">
                    <li>Melaksanakan pembelajaran berbasis teknologi dan riset ilmiah.</li>
                    <li>Mengoptimalkan bimbingan masuk PTN (SNBP, SNBT, Kedinasan).</li>
                    <li>Mengembangkan potensi olahraga, seni, dan kepemimpinan siswa.</li>
                </ul>
            </div>

            <div class="surface-card" style="background:#fff">
                <span class="pill-leaf">Adiwiyata Nasional</span>
                <h3 style="margin-top:12px">Gerakan Sekolah Hijau &amp; Ramah Anak</h3>
                <p style="color:var(--muted);margin-top:10px;font-size:15px">
                    Menerapkan konservasi energi, pengelolaan bank sampah terpilah, rumah kompos mandiri, serta hutan sekolah sebagai laboratorium alam biologi dan geografi.
                </p>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="wrap">
        <div class="head">
            <h2>Data Pokok Satuan Pendidikan</h2>
        </div>
        <div class="grid-2">
            <div class="surface-card">
                <h3>Identitas Resmi</h3>
                <ul class="list" style="margin-top:14px">
                    <li style="grid-template-columns:160px 1fr"><span>Nama Sekolah</span><b>SMA Negeri 1 Kota Mojokerto</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>NPSN</span><b>{{ $stats['npsn'] }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Peringkat Akreditasi</span><b>{{ $stats['accreditation'] }} — BAN-PDM</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Kurikulum</span><b>Kurikulum Merdeka</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Alamat</span><b>{{ $stats['address'] }}</b></li>
                </ul>
            </div>
            <div class="surface-card">
                <h3>Sarana &amp; Fasilitas Unggulan</h3>
                <ul class="list" style="margin-top:14px">
                    <li style="grid-template-columns:1fr auto"><b>36 Ruang Kelas Representatif Ber-LCD &amp; Wi-Fi</b><span class="level">Aktif</span></li>
                    <li style="grid-template-columns:1fr auto"><b>Laboratorium Fisika, Kimia, Biologi &amp; Komputer CBT</b><span class="level">Lengkap</span></li>
                    <li style="grid-template-columns:1fr auto"><b>Perpustakaan Digital &amp; Ruang Baca Terbuka</b><span class="level">Terintegrasi</span></li>
                    <li style="grid-template-columns:1fr auto"><b>Masjid Sekolah, Aula Utama &amp; Lapangan Basket/Korfball</b><span class="level">Standar</span></li>
                    <li style="grid-template-columns:1fr auto"><b>Greenhouse Hidroponik &amp; Rumah Kompos Adiwiyata</b><span class="level">Adiwiyata</span></li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
