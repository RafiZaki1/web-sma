@extends('layouts.app')

@php
    $spmb = config('sekolah.spmb');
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

<section id="alur" style="background:var(--sky)">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Alur Pendaftaran SPMB Jawa Timur</h2>
                <p class="lead">Urutan tahapan mengacu SPMB 2026 dan akan disesuaikan dengan juknis {{ $spmb['tahun'] }}.</p>
            </div>
            <a href="{{ config('sekolah.layanan_digital.spmb_portal_url') }}" target="_blank" rel="noopener" class="more-link">Portal spmbjatim.net<span class="sr-only"> (membuka tab baru)</span> &nearr;</a>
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
