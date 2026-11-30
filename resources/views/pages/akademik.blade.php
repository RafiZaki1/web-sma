@extends('layouts.app')

@section('title', 'Akademik, Layanan Digital & Kalender — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Portal e-learning, ujian CBT, kalender akademik, dan pusat unduhan dokumen akademik SMAN 1 Kota Mojokerto.')

@php
    $elearning = \App\Support\Sekolah::value('layanan_digital.elearning_url');
    $cbt = \App\Support\Sekolah::value('layanan_digital.cbt_url');
    $isPrototype = \App\Support\Sekolah::isPrototype();
    $officialUrl = \App\Support\Sekolah::officialSiteUrl();
@endphp

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Akademik</span>
        </nav>
        <h1>Akademik &amp; Layanan Digital</h1>
        <p>Pembelajaran Kurikulum Merdeka, portal ujian berbasis komputer (CBT), kalender akademik, dan dokumen unduhan.</p>
    </div>
</div>

<section id="layanan">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Portal Pembelajaran &amp; Asesmen</h2>
                <p class="lead">Akses untuk siswa dan guru SMAN 1 Kota Mojokerto.</p>
            </div>
        </div>

        <div class="grid-3">
            <div class="surface-card">
                <span class="src">LMS Smansa</span>
                <h3 style="margin-top:12px">E-Learning &amp; Modul Digital</h3>
                <p style="color:var(--muted);margin-top:8px;font-size:15px">
                    Materi ajar, pengumpulan tugas, dan diskusi mata pelajaran kelas X, XI, dan XII.
                </p>
                @include('partials.service-button', ['url' => $elearning, 'label' => 'Masuk E-Learning', 'class' => 'btn-ink'])
            </div>

            <div class="surface-card" id="cbt">
                <span class="src">Asesmen Digital</span>
                <h3 style="margin-top:12px">Ruang Ujian CBT</h3>
                <p style="color:var(--muted);margin-top:8px;font-size:15px">
                    Portal ujian berbasis komputer untuk asesmen sumatif dan simulasi ujian.
                </p>
                @include('partials.service-button', ['url' => $cbt, 'label' => 'Buka Portal CBT', 'class' => 'btn-sun'])
            </div>

            <div class="surface-card">
                <span class="pill-leaf">Bimbingan Konseling</span>
                <h3 style="margin-top:12px">Konseling Studi &amp; Karier</h3>
                <p style="color:var(--muted);margin-top:8px;font-size:15px">
                    Pemetaan minat bakat dan pendampingan pemilihan program studi SNBP/SNBT bersama guru BK.
                </p>
                @if($isPrototype)
                <a href="{{ $officialUrl }}" target="_blank" rel="noopener" class="btn btn-outline" style="margin-top:18px;width:100%">Info layanan di situs resmi &nearr;</a>
                <small class="soon-note">Tombol konsultasi WhatsApp dinonaktifkan pada mode prototipe.</small>
                @else
                <a href="https://wa.me/{{ $stats['whatsapp_number'] }}?text={{ rawurlencode('Halo, saya ingin menjadwalkan konsultasi BK di SMAN 1 Kota Mojokerto.') }}" target="_blank" rel="noopener" class="btn btn-outline" style="margin-top:18px;width:100%">Jadwalkan via WhatsApp</a>
                @endif
            </div>
        </div>
    </div>
</section>

<section id="kalender" style="background:var(--sky)">
    <div class="wrap two">
        <div>
            <div class="head">
                <div>
                    <h2>Agenda &amp; Kalender Akademik</h2>
                    <p class="lead">Jadwal kegiatan sekolah, diurutkan dari yang terdekat.</p>
                </div>
            </div>
            @include('partials.agenda-list', ['agendas' => $agendas, 'withDescription' => true])
        </div>

        <div id="unduhan">
            <div class="head">
                <div>
                    <h2>Pusat Unduhan</h2>
                    <p class="lead">Dokumen akademik dan panduan siswa.</p>
                </div>
            </div>
            @include('partials.document-list', ['documents' => $documents, 'emptyLabel' => 'Belum tersedia'])
        </div>
    </div>
</section>
@endsection
