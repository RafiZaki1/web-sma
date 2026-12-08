@extends('layouts.app')

@php
    $services = \App\Models\Setting::services();
    $hasPortal = $services['elearning'] || $services['cbt'];
    $hasServices = $hasPortal || $services['konseling'];
    $heading = $hasPortal ? 'Kurikulum & Layanan Digital' : 'Kurikulum';
    $summary = collect(['pembelajaran Kurikulum Merdeka'])
        ->when($services['elearning'], fn ($c) => $c->push('E-Learning'))
        ->when($services['cbt'], fn ($c) => $c->push('ujian berbasis komputer (CBT)'))
        ->when($services['konseling'], fn ($c) => $c->push('konseling studi'))
        ->push('dokumen unduhan');
    $summary = $summary->join(', ', $summary->count() > 2 ? ', dan ' : ' dan ');
    $elearning = \App\Support\Sekolah::value('layanan_digital.elearning_url');
    $cbt = \App\Support\Sekolah::value('layanan_digital.cbt_url');
@endphp

@section('title', $heading.' — SMAN 1 Kota Mojokerto')
@section('meta_description', ucfirst($summary).' SMAN 1 Kota Mojokerto.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Kurikulum</span>
        </nav>
        <h1>{{ $heading }}</h1>
        <p>{{ ucfirst($summary) }}.</p>
    </div>
</div>

@if($hasServices)
<section id="layanan">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>{{ $hasPortal ? 'Portal Pembelajaran & Asesmen' : 'Layanan Siswa' }}</h2>
                <p class="lead">Akses untuk siswa dan guru SMAN 1 Kota Mojokerto.</p>
            </div>
        </div>

        <div class="service-grid">
            @if($services['elearning'])
            <div class="surface-card service-card">
                <span class="src">LMS Smansa</span>
                <h3>E-Learning &amp; Modul Digital</h3>
                <p>Materi ajar, pengumpulan tugas, dan diskusi mata pelajaran kelas X, XI, dan XII.</p>
                @include('partials.service-button', ['url' => $elearning, 'label' => 'Masuk E-Learning', 'class' => 'btn-ink', 'demo' => 'demo-elearning'])
            </div>
            @endif

            @if($services['cbt'])
            <div class="surface-card service-card" id="cbt">
                <span class="src">Asesmen Digital</span>
                <h3>Ruang Ujian CBT</h3>
                <p>Portal ujian berbasis komputer untuk asesmen sumatif dan simulasi ujian.</p>
                @include('partials.service-button', ['url' => $cbt, 'label' => 'Buka Portal CBT', 'class' => 'btn-sun', 'demo' => 'demo-cbt'])
            </div>
            @endif

            @if($services['konseling'])
            <div class="surface-card service-card">
                <span class="pill-leaf">Bimbingan Konseling</span>
                <h3>Konseling Studi &amp; Karier</h3>
                <p>Pemetaan minat bakat dan pendampingan pemilihan program studi SNBP/SNBT bersama guru BK.</p>
                <a href="{{ \App\Support\Sekolah::waUrl('bk') }}" target="_blank" rel="noopener" class="btn btn-outline btn-block">Jadwalkan via WhatsApp<span class="sr-only"> (membuka WhatsApp)</span></a>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

@include('partials.unit-content', ['unitName' => 'Akademik', 'documents' => collect(), 'tint' => $hasServices])

<section id="unduhan">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Pusat Unduhan</h2>
                <p class="lead">Dokumen akademik, panduan siswa, dan formulir dalam format PDF.</p>
            </div>
        </div>
        @include('partials.document-list', ['documents' => $unduhan])
    </div>
</section>

@include('partials.demo-dialogs')
@endsection
