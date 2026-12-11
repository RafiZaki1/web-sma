@extends('layouts.app')

@section('title', 'Kontak & Lokasi — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Alamat, telepon, WhatsApp, email, jam layanan, dan peta lokasi SMAN 1 Kota Mojokerto.')

@php
    $lat = config('sekolah.alamat.lat');
    $lng = config('sekolah.alamat.lng');
    $phoneLink = config('sekolah.kontak.telepon_link');
    $demoForms = \App\Support\Sekolah::demoForms();
@endphp

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Kontak &amp; Lokasi</span>
        </nav>
        <h1>Hubungi SMAN 1 Kota Mojokerto</h1>
        <p>Layanan tata usaha, informasi publik, peta lokasi, dan denah interaktif 2D Smansa.</p>
        <nav class="profile-jump" aria-label="Isi halaman Kontak">
            <a href="#info-kontak">Informasi kontak</a>
            <a href="#peta-lokasi">Google Maps</a>
            <a href="#denah">Denah 2D sekolah</a>
            <a href="#form-kontak">Kirim pesan</a>
        </nav>
    </div>
</div>

<section>
    <div class="wrap two">
        <div style="display:grid;gap:20px;align-content:start">
            <div id="info-kontak" class="surface-card">
                <span class="src">Kantor Tata Usaha &amp; Humas</span>
                <h2 style="margin-top:10px;font-size:24px">Informasi kontak</h2>
                <ul class="list contact-list" style="margin-top:14px">
                    <li><span>Alamat</span><b>{{ $stats['address'] }}</b></li>
                    <li><span>Telepon TU</span><b><a href="tel:{{ $phoneLink }}">{{ $stats['phone_display'] }}</a></b></li>
                    <li><span>WhatsApp layanan</span><b><a href="{{ \App\Support\Sekolah::waUrl() }}" target="_blank" rel="noopener">{{ $stats['whatsapp_display'] }}<span class="sr-only"> (membuka WhatsApp)</span></a></b></li>
                    <li><span>Email</span><b><a href="mailto:{{ $stats['email'] }}">{{ $stats['email'] }}</a></b></li>
                    <li><span>Jam layanan</span><b>{{ $stats['office_hours'] }}</b></li>
                    <li><span>NPSN</span><b>{{ $stats['npsn'] }}</b></li>
                </ul>
                <div style="margin-top:18px;display:flex;gap:12px;flex-wrap:wrap">
                    <a href="{{ \App\Support\Sekolah::waUrl() }}" target="_blank" rel="noopener" class="btn btn-sun">Chat WhatsApp<span class="sr-only"> (membuka WhatsApp)</span></a>
                    <a href="tel:{{ $phoneLink }}" class="btn btn-outline">Telepon TU</a>
                    <a href="mailto:{{ $stats['email'] }}" class="btn btn-outline">Kirim email</a>
                </div>
                @include('partials.social-links', ['class' => 'social-inline'])
            </div>

            <div id="peta-lokasi" class="surface-card" style="height:320px;padding:0;overflow:hidden">
                <iframe
                    title="Peta lokasi SMAN 1 Kota Mojokerto"
                    src="https://www.google.com/maps?q={{ $lat }},{{ $lng }}&z=17&output=embed"
                    style="width:100%;height:100%;border:0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
            <a class="more-link" href="https://www.google.com/maps/search/?api=1&query={{ $lat }},{{ $lng }}" target="_blank" rel="noopener">Buka di Google Maps &nearr;</a>
        </div>

        <div style="display:grid;gap:20px;align-content:start">
            {{-- Belum ada backend email: mode demo hanya memvalidasi; mode resmi meneruskan pesan ke WhatsApp sekolah. --}}
            <form id="form-kontak" class="surface-card public-form" novalidate action="{{ route('kontak') }}" method="get"
                  @if($demoForms) data-demo-form data-ref-prefix="KTK" data-success-title="Pesan terkirim" data-success-msg="Terima kasih. Petugas TU akan membalas melalui kontak yang Anda cantumkan pada jam layanan."
                  @else data-wa-form="{{ \App\Support\Sekolah::waNumber() }}" @endif>
                <h2 style="font-size:22px;margin-bottom:6px">Kirim pesan</h2>
                <p class="muted-note" style="margin-bottom:14px">Pertanyaan umum untuk tata usaha. Untuk aduan, gunakan halaman <a href="{{ route('pengaduan') }}">Pengaduan</a>.</p>
                @include('partials.form-status', ['readOnly' => $demoForms])
                @include('partials.field', ['name' => 'name', 'label' => 'Nama lengkap *', 'autocomplete' => 'name', 'required' => true, 'max' => 120])
                <div class="form-row">
                    @include('partials.field', ['name' => 'contact', 'label' => 'Email atau WhatsApp *', 'autocomplete' => 'email', 'required' => true, 'max' => 150, 'pattern' => '([^\s@]+@[^\s@]+\.[^\s@]+)|([0-9+\-\s]{8,30})', 'patternMessage' => 'Isi alamat email yang valid atau nomor WhatsApp (angka saja).'])
                    @include('partials.field', ['name' => 'topic', 'label' => 'Topik *', 'type' => 'select', 'required' => true, 'options' => ['Informasi umum' => 'Informasi umum', 'Akademik' => 'Akademik', 'Kesiswaan' => 'Kesiswaan', 'SPMB' => 'SPMB', 'Alumni' => 'Alumni', 'Lainnya' => 'Lainnya']])
                </div>
                @include('partials.field', ['name' => 'message', 'label' => 'Pesan *', 'type' => 'textarea', 'required' => true, 'minlength' => 10, 'max' => 2000, 'rows' => 4])
                <button type="submit" class="btn btn-ink">Kirim pesan</button>
            </form>

            @include('partials.contact-services')

            <div id="info-kontak" class="surface-card">
                <span class="pill-leaf">Maklumat layanan</span>
                <h3 style="margin-top:10px">Tanpa pungutan biaya</h3>
                <p style="color:var(--muted);margin-top:6px;font-size:15px">
                    Seluruh layanan informasi, pendaftaran SPMB, verifikasi berkas, dan daftar ulang di SMAN 1 Kota Mojokerto tidak dipungut biaya.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Denah Interaktif 2D SMAN 1 Mojokerto (di bawah Google Maps) -->
<section id="denah" style="background:var(--sky)">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <h2>Denah interaktif sekolah</h2>
                <p class="lead">Cari jalur terpendek dan petunjuk arah dari Pos Penjagaan ke Ruang Guru, Tata Usaha, kelas, atau fasilitas sekolah.</p>
            </div>
            <a href="{{ route('denah') }}" class="more-link">Buka halaman denah &rarr;</a>
        </div>

        <div
            id="vue-campus-map" data-reveal
            data-prop-config='@json($mapConfig)'
        >
            <noscript>
                <img src="/images/denah-sman1-mojokerto.jpg" alt="Denah SMA Negeri 1 Mojokerto" style="width:100%;height:auto;border-radius:16px;">
            </noscript>
        </div>
    </div>
</section>
@endsection
