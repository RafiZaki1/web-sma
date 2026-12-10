@extends('layouts.app')

@section('title', 'Berita & Kabar Sekolah — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Ringkasan berita kegiatan, prestasi siswa, Adiwiyata, dan liputan media tentang SMAN 1 Kota Mojokerto, dengan tautan ke sumber aslinya.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span>Berita Sekolah</span>
        </div>
        <h1>Kabar dari Smansa</h1>
        <p>Arsip berita kegiatan akademik, prestasi siswa, gerakan Adiwiyata, serta liputan media tentang SMAN 1 Kota Mojokerto.</p>
    </div>
</div>

<section>
    <div class="wrap">
        <!-- Vue 3 Interactive News Explorer (Search, Category Filter, Source Filter) -->
        <div
            id="vue-news-explorer"
            data-prop-initial-news='@json($allNews)'
            data-prop-initial-query="{{ $query }}"
            data-prop-initial-category="{{ $category }}"
        >@include('partials.news-grid', ['news' => $category === '' ? $allNews : $allNews->where('category', $category)])</div>
    </div>
</section>

<!-- Galeri Kegiatan (dipindahkan ke halaman Berita) -->
<section id="galeri" style="padding-top:0">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <h2>Galeri kegiatan</h2>
                <p class="lead">Klik foto untuk memperbesar dan melihat cerita di balik setiap kegiatan Smansa.</p>
            </div>
            <a href="{{ route('ekskul') }}" class="more-link">Kegiatan siswa &rarr;</a>
        </div>

        <div
            id="vue-gallery-lightbox" data-reveal
            data-prop-initial-galleries='@json($galleries)'
        ><div class="gallery">@foreach($galleries as $g)<figure class="{{ $g->grid_class }}"><img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy" width="800" height="600"><figcaption>{{ $g->title }}</figcaption></figure>@endforeach</div></div>
    </div>
</section>
@endsection
