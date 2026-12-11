@extends('layouts.app')

@php
    $spmb = \App\Support\Sekolah::spmbConfig();
    $demoForms = \App\Support\Sekolah::demoForms();
@endphp

@section('title', 'Informasi & Simulasi SPMB '.$spmb['tahun'].' — SMAN 1 Kota Mojokerto')
@section('meta_description', 'SPMB SMAN 1 Kota Mojokerto: jalur dan kuota, simulasi jalur yang sesuai, dokumen yang perlu disiapkan, jadwal, dan helpdesk panitia.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">SPMB {{ $spmb['tahun'] }}</span>
        </nav>
        <div class="hero-chips">
            <span class="badge badge-sun">Tahun Ajaran {{ $spmb['tahun_ajaran'] }}</span>
            <span class="badge">Daya tampung {{ $spmb['daya_tampung_tahun'] }}: {{ $spmb['daya_tampung'] }} siswa ({{ $spmb['rombel'] }} rombel)</span>
        </div>
        <h1>Informasi &amp; Simulasi SPMB {{ $spmb['tahun'] }}</h1>
        <p>Kenali lima jalur pendaftaran, cek jalur yang paling sesuai lewat simulasi, siapkan dokumennya, lalu tanyakan ke panitia bila masih ragu.</p>
        <nav class="profile-jump" aria-label="Isi halaman SPMB">
            <a href="#jalur">Jalur &amp; kuota</a>
            <a href="#simulasi">Simulasi jalur</a>
            <a href="#helpdesk">Tanya panitia</a>
            <a href="#jadwal">Jadwal</a>
            <a href="#tautan-resmi">Tautan SPMB Jatim</a>
            <a href="#alur">Alur pendaftaran</a>
        </nav>
    </div>
</div>

<section id="jalur" style="background:var(--sky)">
    <div class="wrap">
        <!-- Vue 3: jalur, simulasi, helpdesk. Isi di dalamnya tampil bila JavaScript tidak aktif. -->
        <div
            id="vue-spmb-simulator"
            data-prop-tracks='@json($spmbTracks)'
            data-prop-whatsapp-url="{{ \App\Support\Sekolah::waUrl('spmb') }}"
            data-prop-demo-mode="{{ $demoForms ? 'true' : 'false' }}"
        >
            <div class="grid-2">
                @foreach($spmbTracks as $track)
                <div class="surface-card" style="background:var(--paper)">
                    <span class="pill-leaf">Kuota {{ $track->quota_percent }}% ({{ $track->quota_seats }} kursi)</span>
                    <h3 style="margin-top:10px">{{ $track->name }}</h3>
                    <p style="color:var(--muted);margin-top:6px">{{ $track->description }}</p>
                    <ul style="margin-top:10px;padding-left:18px;font-size:14px;display:grid;gap:4px">
                        @foreach($track->requirements as $req)<li>{{ $req }}</li>@endforeach
                    </ul>
                </div>
                @endforeach
            </div>
            <p style="margin-top:18px">Simulasi jalur membutuhkan JavaScript. Pertanyaan? <a href="{{ \App\Support\Sekolah::waUrl('spmb') }}" target="_blank" rel="noopener">Hubungi panitia lewat WhatsApp {{ $stats['whatsapp_display'] }}</a>.</p>
        </div>
        <p class="muted-note" style="margin-top:16px">{{ $spmb['catatan_kuota'] }}</p>
    </div>
</section>

<section id="jadwal">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Jadwal SPMB</h2>
                <p class="lead">Gambaran tahapan dan tanggal dari SPMB Jawa Timur 2026.</p>
            </div>
            <span class="juknis-label">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                {{ $spmb['status_jadwal'] }}
            </span>
        </div>
        <ol class="sched-timeline">
            @foreach($spmb['jadwal_tahun_lalu'] as $row)
            <li>
                <span class="sched-dot" aria-hidden="true">{{ $loop->iteration }}</span>
                <div class="sched-card">
                    <time>{{ $row['tanggal'] }}</time>
                    <b>{{ $row['tahap'] }}</b>
                </div>
            </li>
            @endforeach
        </ol>
    </div>
</section>

@php
    $spmbLinks = collect([
        [
            'title' => 'Portal Resmi SPMB Jatim',
            'desc' => 'Situs resmi pendaftaran online, pemantauan hasil seleksi, dan informasi pengumuman SPMB Jawa Timur.',
            'url' => $stats['spmb_portal_url'] ?? config('sekolah.layanan_digital.spmb_portal_url'),
            'cta' => 'Buka spmbjatim.net',
        ],
        [
            'title' => 'Pendaftaran & Pengambilan PIN',
            'desc' => 'Akses pengambilan PIN calon murid baru, verifikasi nilai rapor, dan pemilihan jalur sekolah tujuan.',
            'url' => $stats['spmb_daftar_url'] ?? '',
            'cta' => 'Buka pendaftaran',
        ],
        [
            'title' => 'Juknis & Ketentuan Resmi',
            'desc' => 'Pelajari petunjuk teknis, persyaratan dokumen, serta ketentuan tiap jalur SPMB Jawa Timur terbaru.',
            'url' => $stats['spmb_juknis_url'] ?? '',
            'cta' => 'Lihat ketentuan',
        ],
        [
            'title' => 'Dinas Pendidikan Prov. Jawa Timur',
            'desc' => 'Portal resmi Dinas Pendidikan Provinsi Jawa Timur selaku penyelenggara SPMB SMA/SMK Negeri.',
            'url' => $stats['spmb_dindik_url'] ?? '',
            'cta' => 'Kunjungi Dindik Jatim',
        ],
    ])->filter(fn ($item) => filled($item['url']))->values();
@endphp

@if($spmbLinks->isNotEmpty())
<section id="tautan-resmi" style="padding-top:0">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Tautan Resmi SPMB Jawa Timur</h2>
                <p class="lead">Akses langsung laman pendaftaran, juknis, dan informasi resmi dari penyelenggara SPMB Provinsi Jawa Timur.</p>
            </div>
        </div>
        <div class="grid-2" style="gap:16px">
            @foreach($spmbLinks as $link)
                <a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="surface-card" style="display:flex;flex-direction:column;gap:8px;text-decoration:none;color:inherit;background:var(--paper)">
                    <strong style="font-size:1.02rem;color:var(--heading)">{{ $link['title'] }}</strong>
                    <p style="font-size:14px;color:var(--muted);margin:0;line-height:1.55">{{ $link['desc'] }}</p>
                    <span style="margin-top:auto;padding-top:8px;font-size:13.5px;font-weight:700;color:var(--ink-2)">{{ $link['cta'] }} &nearr;</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section id="alur" style="background:var(--sky)">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Alur Pendaftaran SPMB Jawa Timur</h2>
                <p class="lead">Urutan tahapan mengacu SPMB 2026 dan akan disesuaikan dengan juknis {{ $spmb['tahun'] }}.</p>
            </div>
            <a href="{{ $stats['spmb_portal_url'] ?? config('sekolah.layanan_digital.spmb_portal_url') }}" target="_blank" rel="noopener" class="more-link">Portal spmbjatim.net<span class="sr-only"> (membuka tab baru)</span> &nearr;</a>
        </div>

        <ol class="grid-3 steps-grid">
            @foreach($spmb['alur'] as $step)
            <li class="surface-card" style="background:var(--paper)">
                <span class="medal m1" style="margin-bottom:12px" aria-hidden="true">{{ $loop->iteration }}</span>
                <h3>{{ $step['judul'] }}</h3>
                <p style="font-size:14px;color:var(--muted);margin-top:8px">{{ $step['isi'] }}</p>
            </li>
            @endforeach
        </ol>
    </div>
</section>
@endsection
