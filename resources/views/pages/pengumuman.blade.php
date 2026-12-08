@extends('layouts.app')

@section('title', 'Pengumuman & Kalender Akademik — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Pengumuman resmi, agenda, dan kalender akademik SMAN 1 Kota Mojokerto.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Pengumuman</span>
        </nav>
        <h1>Pengumuman</h1>
        <p>Pengumuman sekolah, agenda kegiatan, dan kalender akademik dalam satu halaman.</p>
    </div>
</div>

<section>
    <div class="wrap">
        <div class="chip-scroll" role="group" aria-label="Saring isi pengumuman" data-filter-for="pengumuman-list">
            <button type="button" class="pill-btn active" data-filter="*" aria-pressed="true">Semua <small>{{ $announcements->count() + $agendas->count() }}</small></button>
            <button type="button" class="pill-btn" data-filter="info" aria-pressed="false">Pengumuman <small>{{ $announcements->count() }}</small></button>
            <button type="button" class="pill-btn" data-filter="kalender" aria-pressed="false">Kalender Akademik <small>{{ $agendas->count() }}</small></button>
        </div>

        <div id="pengumuman-list" class="announce-list">
            <div id="info" data-category="info">
                <div class="head">
                    <div>
                        <h2>Pengumuman Sekolah</h2>
                        <p class="lead">Informasi resmi untuk siswa dan orang tua, dari yang terbaru.</p>
                    </div>
                </div>
                @if($announcements->isEmpty())
                    <p class="empty-note">Belum ada pengumuman.</p>
                @else
                    @include('partials.news-grid', ['news' => $announcements])
                @endif
            </div>

            <div id="kalender" data-category="kalender">
                <div class="head">
                    <div>
                        <h2>Agenda &amp; Kalender Akademik</h2>
                        <p class="lead">Kegiatan sekolah dari yang terdekat, lengkap dengan waktu dan lokasi.</p>
                    </div>
                    <a href="{{ route('akademik') }}#unduhan" class="more-link">Unduh kalender pendidikan &rarr;</a>
                </div>
                @include('partials.agenda-list', ['agendas' => $agendas, 'withDescription' => true])
            </div>
        </div>
    </div>
</section>
@endsection
