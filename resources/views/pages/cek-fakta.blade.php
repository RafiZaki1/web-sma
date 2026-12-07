@extends('layouts.app')

@section('title', 'Cek Fakta — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Klarifikasi kabar yang beredar tentang SMAN 1 Kota Mojokerto, guru, dan siswa. Laporkan link yang meragukan.')

@push('head')
    @vite('resources/css/cek-fakta.css')
@endpush

@section('content')
<div class="cf">
    <div class="border-0 border-b border-solid border-line bg-subtle">
        <div class="wrap">
            <div class="flex flex-col gap-4 py-8 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <nav class="breadcrumb text-sm text-fg-muted" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">Beranda</a> &rsaquo; <a href="{{ route('berita.index') }}">Berita</a> &rsaquo; <span aria-current="page">Cek Fakta</span>
                    </nav>
                    <h1 class="mt-2 text-3xl font-extrabold text-fg">Cek Fakta</h1>
                    <p class="mt-2 text-base text-fg-muted">Klarifikasi kabar yang beredar tentang sekolah, guru, dan siswa. Periksa dulu sebelum meneruskan.</p>
                </div>
                <div id="cf-cta" class="shrink-0"></div>
            </div>
        </div>
    </div>
</div>

<div class="wrap">
    <div class="py-8">
        <div id="vue-cek-fakta"
             data-prop-categories="{{ json_encode(\App\Models\FactCheck::CATEGORIES) }}"
             data-prop-demo="{{ \App\Support\Sekolah::demoForms() ? 'true' : 'false' }}"></div>
        <noscript><p>Halaman ini memerlukan JavaScript untuk menampilkan klarifikasi. Anda juga dapat menghubungi sekolah lewat halaman <a href="{{ route('kontak') }}">Kontak</a>.</p></noscript>
    </div>
</div>
@endsection
