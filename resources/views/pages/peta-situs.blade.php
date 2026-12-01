@extends('layouts.app')

@section('title', 'Peta Situs — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Daftar seluruh halaman website SMAN 1 Kota Mojokerto: profil, akademik, kesiswaan, SPMB, layanan, dan berita.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Peta Situs</span>
        </nav>
        <h1>Peta Situs</h1>
        <p>Semua halaman website dalam satu daftar. Untuk mesin pencari tersedia juga <a href="{{ route('sitemap') }}">sitemap.xml</a>.</p>
    </div>
</div>

<section>
    <div class="wrap">
        <div class="sitemap-grid">
            @foreach($groups as $group => $pages)
            <div class="sitemap-col">
                <h2>{{ $group }}</h2>
                <ul>
                    @foreach($pages as $page)
                    <li class="{{ $page['is_section'] ? 'is-sub' : '' }}">
                        <a href="{{ $page['url'] }}">{{ $page['title'] }}</a>
                        <span>{{ $page['description'] }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endforeach
            <div class="sitemap-col">
                <h2>Berita terbaru</h2>
                <ul>
                    @forelse($latestNews as $n)
                    <li><a href="{{ route('berita.show', $n->slug) }}">{{ $n->title }}</a><span>{{ $n->published_at->translatedFormat('d F Y') }}</span></li>
                    @empty
                    <li><span>Belum ada berita.</span></li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
