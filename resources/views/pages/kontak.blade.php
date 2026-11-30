@extends('layouts.app')

@section('title', 'Kontak & Lokasi — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Alamat, telepon, WhatsApp, email, jam layanan, dan peta lokasi SMAN 1 Kota Mojokerto.')

@php
    $lat = config('sekolah.alamat.lat');
    $lng = config('sekolah.alamat.lng');
    $phoneLink = config('sekolah.kontak.telepon_link');
    $isPrototype = \App\Support\Sekolah::isPrototype();
    $officialUrl = \App\Support\Sekolah::officialSiteUrl();
@endphp

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Kontak &amp; Lokasi</span>
        </nav>
        <h1>Hubungi SMAN 1 Kota Mojokerto</h1>
        <p>Layanan tata usaha, informasi publik, dan peta lokasi Smansa.</p>
    </div>
</div>

<section>
    <div class="wrap two">
        <div style="display:grid;gap:20px;align-content:start">
            <div class="surface-card">
                <span class="src">Kantor Tata Usaha &amp; Humas</span>
                <h2 style="margin-top:10px;font-size:24px">{{ $isPrototype ? 'Informasi kontak' : 'Kontak resmi' }}</h2>
                <ul class="list contact-list" style="margin-top:14px">
                    <li><span>Alamat</span><b>{{ $stats['address'] }}</b></li>
                    <li><span>Telepon TU</span><b><a href="tel:{{ $phoneLink }}">{{ $stats['phone_display'] }}</a></b></li>
                    @unless($isPrototype)
                    <li><span>WhatsApp layanan</span><b><a href="https://wa.me/{{ $stats['whatsapp_number'] }}" target="_blank" rel="noopener">{{ $stats['whatsapp_display'] }}</a></b></li>
                    @else
                    <li><span>Situs resmi sekolah</span><b><a href="{{ $officialUrl }}" target="_blank" rel="noopener">sman1mojokerto.sch.id &nearr;</a></b></li>
                    @endunless
                    <li><span>Email</span><b><a href="mailto:{{ $stats['email'] }}">{{ $stats['email'] }}</a></b></li>
                    <li><span>Jam layanan</span><b>{{ $stats['office_hours'] }}</b></li>
                    <li><span>NPSN</span><b>{{ $stats['npsn'] }}</b></li>
                </ul>
                <div style="margin-top:18px;display:flex;gap:12px;flex-wrap:wrap">
                    @if($isPrototype)
                    <a href="{{ $officialUrl }}" target="_blank" rel="noopener" class="btn btn-sun">Buka situs resmi sekolah &nearr;</a>
                    <button type="button" class="btn btn-soon" disabled title="Dinonaktifkan pada mode prototipe">WhatsApp (nonaktif di prototipe)</button>
                    @else
                    <a href="https://wa.me/{{ $stats['whatsapp_number'] }}" target="_blank" rel="noopener" class="btn btn-sun">Chat WhatsApp</a>
                    <a href="tel:{{ $phoneLink }}" class="btn btn-outline">Telepon TU</a>
                    <a href="mailto:{{ $stats['email'] }}" class="btn btn-outline">Kirim email</a>
                    @endif
                </div>
                @include('partials.social-links', ['class' => 'social-inline'])
            </div>

            <div class="surface-card" style="height:320px;padding:0;overflow:hidden">
                <iframe
                    title="Peta lokasi SMAN 1 Kota Mojokerto"
                    src="https://www.google.com/maps?q={{ $lat }},{{ $lng }}&z=17&output=embed"
                    style="width:100%;height:100%;border:0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
            <a class="more-link" href="https://www.google.com/maps/search/?api=1&query={{ $lat }},{{ $lng }}" target="_blank" rel="noopener">Buka di Google Maps &nearr;</a>
        </div>

        <div style="display:grid;gap:20px;align-content:start">
            @include('partials.contact-services')

            <div class="surface-card">
                <span class="pill-leaf">Maklumat layanan</span>
                <h3 style="margin-top:10px">Tanpa pungutan biaya</h3>
                <p style="color:var(--muted);margin-top:6px;font-size:15px">
                    Seluruh layanan informasi, pendaftaran SPMB, verifikasi berkas, dan daftar ulang di SMAN 1 Kota Mojokerto tidak dipungut biaya.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
