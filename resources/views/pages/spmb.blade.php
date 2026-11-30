@extends('layouts.app')

@php
    $spmb = config('sekolah.spmb');
    $isPrototype = \App\Support\Sekolah::isPrototype();
    $officialUrl = \App\Support\Sekolah::officialSiteUrl();
    $formsDisabled = \App\Support\Sekolah::formsDisabled();
@endphp

@section('title', 'Informasi & Simulasi SPMB '.$spmb['tahun'].' — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Panduan SPMB SMAN 1 Kota Mojokerto: jalur, kuota, persyaratan, gambaran jadwal tahun lalu, simulasi jalur, dan helpdesk panitia.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">SPMB {{ $spmb['tahun'] }}</span>
        </nav>
        <div style="display:flex;flex-wrap:wrap;gap:8px 10px;align-items:center;margin-bottom:12px">
            <span class="badge" style="background:var(--sun);color:var(--ink);border:0">Tahun Ajaran {{ $spmb['tahun_ajaran'] }}</span>
            <span class="badge">Daya tampung {{ $spmb['daya_tampung_tahun'] }}: {{ $spmb['daya_tampung'] }} siswa ({{ $spmb['rombel'] }} rombel)</span>
        </div>
        <h1>Pusat Informasi &amp; Simulasi SPMB</h1>
        <p>Panduan Sistem Penerimaan Murid Baru (SPMB) SMAN 1 Kota Mojokerto: jalur dan kuota, checklist persyaratan, simulasi jalur, dan helpdesk panitia.</p>
        <p class="status-banner" role="status">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            {{ $spmb['status_jadwal'] }}
        </p>
    </div>
</div>

<section style="padding-bottom:0">
    <div class="wrap">
        <details class="accordion">
            <summary>Gambaran jadwal SPMB 2026 (tahun lalu)</summary>
            <div class="accordion-body">
                <p class="muted-note">Sebagai gambaran saja. Jadwal SPMB {{ $spmb['tahun'] }} mengikuti juknis resmi yang belum terbit.</p>
                <table class="schedule-table">
                    <caption class="sr-only">Jadwal SPMB Jawa Timur 2026</caption>
                    <thead><tr><th scope="col">Tahapan</th><th scope="col">Tanggal</th></tr></thead>
                    <tbody>
                        @foreach($spmb['jadwal_tahun_lalu'] as $row)
                        <tr><td>{{ $row['tahap'] }}</td><td>{{ $row['tanggal'] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    </div>
</section>

<section style="background:var(--sky)">
    <div class="wrap">
        <p class="muted-note" style="margin-bottom:16px">{{ $spmb['catatan_kuota'] }}</p>
        <!-- Vue 3: penjelajah jalur, simulasi, dan helpdesk. Isi di dalamnya tampil bila JavaScript tidak aktif. -->
        <div
            id="vue-spmb-simulator"
            data-prop-tracks='@json($spmbTracks)'
            data-prop-whatsapp-number="{{ $isPrototype ? '' : $stats['whatsapp_number'] }}"
            data-prop-read-only="{{ $formsDisabled ? 'true' : 'false' }}"
            data-prop-is-prototype="{{ $isPrototype ? 'true' : 'false' }}"
            data-prop-official-url="{{ $officialUrl }}"
        >
            <div class="grid-2">
                @foreach($spmbTracks as $track)
                <div class="surface-card" style="background:var(--paper)">
                    <span class="pill-leaf">Kuota {{ $track->quota_percent }}% ({{ $track->quota_seats }} kursi)</span>
                    <h3 style="margin-top:10px">{{ $track->name }}</h3>
                    <p style="color:var(--muted);margin-top:6px">{{ $track->description }}</p>
                    <p style="font-size:14px;margin-top:8px"><b>Jadwal:</b> {{ $track->schedule }}</p>
                    <ul style="margin-top:10px;padding-left:18px;font-size:14px;display:grid;gap:4px">
                        @foreach($track->requirements as $req)<li>{{ $req }}</li>@endforeach
                    </ul>
                </div>
                @endforeach
            </div>
            @if($isPrototype)
            <p style="margin-top:18px">Layanan tanya panitia &amp; WhatsApp nonaktif pada mode prototipe. Informasi resmi tersedia di <a href="{{ $officialUrl }}" target="_blank" rel="noopener">sman1mojokerto.sch.id &nearr;</a>.</p>
            @else
            <p style="margin-top:18px">Pertanyaan? <a href="https://wa.me/{{ $stats['whatsapp_number'] }}" target="_blank" rel="noopener">Hubungi panitia lewat WhatsApp {{ $stats['whatsapp_display'] }}</a>.</p>
            @endif
        </div>
    </div>
</section>

<section>
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Alur Pendaftaran SPMB Jawa Timur</h2>
                <p class="lead">Urutan tahapan mengacu SPMB 2026. Tahapan {{ $spmb['tahun'] }} mengikuti juknis Dinas Pendidikan Provinsi Jawa Timur.</p>
            </div>
            <a href="{{ config('sekolah.layanan_digital.spmb_portal_url') }}" target="_blank" rel="noopener" class="more-link">Portal spmbjatim.net &nearr;</a>
        </div>

        <ol class="grid-3 steps-grid">
            @foreach($spmb['alur'] as $step)
            <li class="surface-card">
                <span class="medal m1" style="margin-bottom:12px" aria-hidden="true">{{ $loop->iteration }}</span>
                <h3>{{ $step['judul'] }}</h3>
                <p style="font-size:14px;color:var(--muted);margin-top:8px">{{ $step['isi'] }}</p>
            </li>
            @endforeach
        </ol>
    </div>
</section>
@endsection
