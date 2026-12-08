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
@endsection
