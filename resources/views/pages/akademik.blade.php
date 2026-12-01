@extends('layouts.app')

@section('title', 'Akademik, Layanan Digital & Kalender — SMAN 1 Kota Mojokerto')
@section('meta_description', 'E-learning, ujian CBT, kalender akademik, dan pusat unduhan dokumen akademik SMAN 1 Kota Mojokerto.')

@php
    $elearning = \App\Support\Sekolah::value('layanan_digital.elearning_url');
    $cbt = \App\Support\Sekolah::value('layanan_digital.cbt_url');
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
            <div class="surface-card service-card">
                <span class="src">LMS Smansa</span>
                <h3>E-Learning &amp; Modul Digital</h3>
                <p>Materi ajar, pengumpulan tugas, dan diskusi mata pelajaran kelas X, XI, dan XII.</p>
                @include('partials.service-button', ['url' => $elearning, 'label' => 'Masuk E-Learning', 'class' => 'btn-ink', 'demo' => 'demo-elearning'])
            </div>

            <div class="surface-card service-card" id="cbt">
                <span class="src">Asesmen Digital</span>
                <h3>Ruang Ujian CBT</h3>
                <p>Portal ujian berbasis komputer untuk asesmen sumatif dan simulasi ujian.</p>
                @include('partials.service-button', ['url' => $cbt, 'label' => 'Buka Portal CBT', 'class' => 'btn-sun', 'demo' => 'demo-cbt'])
            </div>

            <div class="surface-card service-card">
                <span class="pill-leaf">Bimbingan Konseling</span>
                <h3>Konseling Studi &amp; Karier</h3>
                <p>Pemetaan minat bakat dan pendampingan pemilihan program studi SNBP/SNBT bersama guru BK.</p>
                <a href="{{ \App\Support\Sekolah::waUrl('bk') }}" target="_blank" rel="noopener" class="btn btn-outline btn-block">Jadwalkan via WhatsApp<span class="sr-only"> (membuka WhatsApp)</span></a>
            </div>
        </div>
    </div>
</section>

<section id="kalender" style="background:var(--sky)">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Agenda &amp; Kalender Akademik</h2>
                <p class="lead">Kegiatan sekolah dari yang terdekat, lengkap dengan waktu dan lokasi.</p>
            </div>
            <a href="#unduhan" class="more-link">Unduh kalender pendidikan &darr;</a>
        </div>
        @include('partials.agenda-list', ['agendas' => $agendas, 'withDescription' => true])
    </div>
</section>

<section id="unduhan">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Pusat Unduhan</h2>
                <p class="lead">Dokumen akademik, panduan siswa, dan formulir dalam format PDF.</p>
            </div>
        </div>
        @include('partials.document-list', ['documents' => $documents])
    </div>
</section>

@include('partials.demo-dialogs')
@endsection
