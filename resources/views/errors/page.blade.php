{{-- Isi bersama halaman error. Variabel: $code, $heading, $message --}}
@extends('layouts.app')

@section('title', $heading.' — SMAN 1 Kota Mojokerto')
@section('meta_robots', 'noindex, follow')

@section('content')
<section class="error-page">
    <div class="wrap">
        <div class="error-card">
            <img src="/images/logo-smansa.webp" alt="" width="96" height="84">
            <p class="error-code">Kode {{ $code }}</p>
            <h1>{{ $heading }}</h1>
            <p class="error-lead">{{ $message }}</p>

            <form action="{{ route('berita.index') }}" method="get" class="error-search" role="search">
                <label for="error-q" class="sr-only">Cari berita atau informasi</label>
                <input id="error-q" type="search" name="q" class="form-input" placeholder="Cari berita, prestasi, atau info sekolah…" autocomplete="off">
                <button type="submit" class="btn btn-ink">Cari</button>
            </form>

            <nav class="error-links" aria-label="Halaman utama">
                <a href="{{ route('home') }}" class="btn btn-sun">Beranda</a>
                <a href="{{ route('berita.index') }}" class="btn btn-outline">Berita</a>
                <a href="{{ route('spmb') }}" class="btn btn-outline">Info SPMB</a>
                <a href="{{ route('kontak') }}" class="btn btn-outline">Kontak</a>
            </nav>
        </div>
    </div>
</section>
@endsection
