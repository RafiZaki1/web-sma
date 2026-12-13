@extends('layouts.app')

@section('title', 'SMAN 1 Kota Mojokerto — Smansa Pasti Bisa | Sekolah Adiwiyata Nasional')

@push('head')
<link rel="preload" as="image" href="/images/hero/smansa-hero-1280.webp" imagesrcset="/images/hero/smansa-hero-960.webp 960w, /images/hero/smansa-hero-1280.webp 1280w, /images/hero/smansa-hero-1920.webp 1920w" imagesizes="100vw" fetchpriority="high">
@endpush

@section('content')
@include('pages.home.hero')
@include('pages.home.quick-and-stats')
@include('pages.home.news-and-video')
@include('pages.home.welcome-and-highlights')
@endsection
