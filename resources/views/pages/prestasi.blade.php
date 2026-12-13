@extends('layouts.app')

@section('title', 'Prestasi Siswa — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Prestasi akademik dan non akademik siswa SMAN 1 Kota Mojokerto, lengkap dengan tingkat dan waktu lomba.')

@php
    $bidang = $activeBidang ?? '';
    $pageHeading = match ($bidang) {
        'akademik' => 'Prestasi Akademik',
        'non-akademik' => 'Prestasi Non Akademik',
        default => 'Prestasi Siswa Smansa',
    };
    $pageIntro = match ($bidang) {
        'akademik' => 'Olimpiade, karya ilmiah, dan lomba bidang pelajaran dari yang terbaru.',
        'non-akademik' => 'Olahraga, seni, media, keagamaan, dan kegiatan non akademik dari yang terbaru.',
        default => 'Capaian lomba bidang akademik dan non akademik, dari yang terbaru.',
    };
@endphp

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo;
            @if($bidang !== '')
                <a href="{{ route('prestasi') }}">Prestasi</a> &rsaquo; <span aria-current="page">{{ $bidang === 'akademik' ? 'Akademik' : 'Non Akademik' }}</span>
            @else
                <span aria-current="page">Prestasi</span>
            @endif
        </nav>
        <h1>{{ $pageHeading }}</h1>
        <p>{{ $pageIntro }}</p>
        <nav class="profile-jump" aria-label="Pilih bidang prestasi">
            <a href="{{ route('prestasi') }}" @if($bidang === '') aria-current="page" style="background:var(--sun);color:var(--sun-ink);border-color:var(--sun)" @endif>Semua Prestasi ({{ $academic->count() + $nonAcademic->count() }})</a>
            <a href="{{ route('prestasi', ['bidang' => 'akademik']) }}" @if($bidang === 'akademik') aria-current="page" style="background:var(--sun);color:var(--sun-ink);border-color:var(--sun)" @endif>Akademik ({{ $academic->count() }})</a>
            <a href="{{ route('prestasi', ['bidang' => 'non-akademik']) }}" @if($bidang === 'non-akademik') aria-current="page" style="background:var(--sun);color:var(--sun-ink);border-color:var(--sun)" @endif>Non Akademik ({{ $nonAcademic->count() }})</a>
        </nav>
    </div>
</div>

@php
    $visibleSet = match ($bidang) {
        'akademik' => $academic,
        'non-akademik' => $nonAcademic,
        default => $academic->concat($nonAcademic),
    };
    $levels = $visibleSet->pluck('level')->filter()->unique();
@endphp
@if($levels->isNotEmpty())
<div class="wrap" style="padding-top:32px">
    <div class="chip-scroll" role="group" aria-label="Saring prestasi menurut tingkat" data-filter-for="prestasi-list">
        <button type="button" class="pill-btn active" data-filter="*" aria-pressed="true">Semua Tingkat</button>
        @foreach($levels as $level)
            <button type="button" class="pill-btn" data-filter="{{ $level }}" aria-pressed="false">Tingkat {{ $level }}</button>
        @endforeach
    </div>
</div>
@endif
<div id="prestasi-list">
@if($bidang === '' || $bidang === 'akademik')
<section id="akademik">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Prestasi Akademik</h2>
                <p class="lead">Olimpiade, karya ilmiah, dan lomba bidang pelajaran.</p>
            </div>
        </div>
        @if($academic->isEmpty())
            <p class="empty-note">Belum ada prestasi akademik yang dicatat.</p>
        @else
            @include('partials.achievement-list', ['achievements' => $academic, 'withPhoto' => true])
        @endif
    </div>
</section>
@endif

@if($bidang === '' || $bidang === 'non-akademik')
<section id="non-akademik" @if($bidang === '') style="background:var(--sky)" @endif>
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Prestasi Non Akademik</h2>
                <p class="lead">Olahraga, seni, media, keagamaan, dan kegiatan lain.</p>
            </div>
        </div>
        @if($nonAcademic->isEmpty())
            <p class="empty-note">Belum ada prestasi non akademik yang dicatat.</p>
        @else
            @include('partials.achievement-list', ['achievements' => $nonAcademic, 'withPhoto' => true])
        @endif
    </div>
</section>
@endif
</div>

<!-- Dialog Detail Prestasi -->
<dialog id="ach-detail-dialog" class="ach-dialog" aria-labelledby="ach-dlg-title">
    <div class="ach-dialog-card">
        <div class="ach-dialog-head">
            <div class="ach-dialog-badges" data-ach-badges></div>
            <button type="button" class="ach-dialog-close" data-ach-close aria-label="Tutup detail prestasi">&times;</button>
        </div>

        <div class="ach-dialog-hero">
            <img src="/images/logo-smansa.webp" alt="" class="ach-dialog-img" data-ach-img>
            <div class="ach-dialog-heading">
                <p class="ach-dialog-medal" data-ach-medal></p>
                <h2 id="ach-dlg-title" class="ach-dialog-title" data-ach-title></h2>
            </div>
        </div>

        <dl class="ach-dialog-meta" data-ach-meta></dl>

        <div class="ach-dialog-section" data-ach-summary-wrap hidden>
            <h3>Ringkasan Singkat</h3>
            <p data-ach-summary></p>
        </div>

        <div class="ach-dialog-section" data-ach-details-wrap hidden>
            <h3>Detail Lengkap</h3>
            <div class="ach-dialog-details" data-ach-details></div>
        </div>

        <div class="ach-dialog-foot">
            <a href="#" target="_blank" rel="noopener" class="btn btn-ink" data-ach-source hidden>Baca selengkapnya di sumber &nearr;</a>
            <button type="button" class="btn btn-line" data-ach-close>Tutup</button>
        </div>
    </div>
</dialog>

@include('pages.prestasi.detail-script')
@endsection
