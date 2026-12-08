@extends('layouts.app')

@section('title', 'Prestasi Siswa — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Prestasi akademik dan non akademik siswa SMAN 1 Kota Mojokerto, lengkap dengan tingkat dan waktu lomba.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Prestasi</span>
        </nav>
        <h1>Prestasi Siswa Smansa</h1>
        <p>Capaian lomba bidang akademik dan non akademik, dari yang terbaru.</p>
    </div>
</div>

@php($levels = $academic->concat($nonAcademic)->pluck('level')->filter()->unique())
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

<section id="non-akademik" style="background:var(--sky)">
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
</div>
@endsection
