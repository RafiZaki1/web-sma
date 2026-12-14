@extends('layouts.app')

@php
    $labels = [
        'ppid' => ['Permohonan informasi terkirim', route('ppid').'?tiket='.urlencode($submission['reference']).'#status', 'Lacak status permohonan'],
        'pengaduan' => ['Aduan terkirim', route('pengaduan').'?tiket='.urlencode($submission['reference']).'#status', 'Cek status aduan'],
        'tracer' => ['Tracer study terkirim', route('alumni'), 'Kembali ke Layanan Alumni'],
    ];
    [$heading, $backUrl, $backLabel] = $labels[$submission['kind']] ?? ['Formulir terkirim', route('home'), 'Ke beranda'];
@endphp

@section('title', $heading.' — SMAN 1 Kota Mojokerto')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<section class="error-page">
    <div class="wrap">
        <div class="error-card" role="status">
            <span class="success-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
            </span>
            <h1>{{ $heading }}</h1>
            <p class="error-lead">{{ $submission['message'] }}</p>
            <p class="reference-box">Nomor referensi<br><b>{{ $submission['reference'] }}</b></p>
            <p class="muted-note">Catat atau tangkap layar nomor ini. Halaman ini tidak bisa dibuka lagi setelah ditutup.</p>
            <nav class="error-links" aria-label="Lanjutkan">
                <a href="{{ $backUrl }}" class="btn btn-ink">{{ $backLabel }}</a>
                <a href="{{ route('home') }}" class="btn btn-outline">Beranda</a>
            </nav>
        </div>
    </div>
</section>
@endsection
