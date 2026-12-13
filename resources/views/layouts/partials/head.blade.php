@php
    // @section('x', $nilai) sudah di-escape Blade; decode sekali agar tidak ter-escape dua kali.
    $section = fn (string $name) => trim(html_entity_decode($__env->yieldContent($name), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $pageTitle = $section('title') ?: 'SMAN 1 Kota Mojokerto — Sekolah Adiwiyata Nasional';
    $pageDesc = $section('meta_description') ?: 'Website SMAN 1 Kota Mojokerto (Smansa): informasi SPMB, berita, prestasi, akademik, dan agenda sekolah.';
    $canonical = \App\Support\Seo::canonical();
    $ogImage = \App\Support\Seo::ogImage($section('og_image') ?: null);
    $breadcrumbLd = \App\Support\Seo::breadcrumbLd($section('crumb') ?: null);
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1D4691">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta name="robots" content="{{ $isPrototype ? 'noindex, nofollow' : ($section('meta_robots') ?: 'index, follow') }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:site_name" content="SMAN 1 Kota Mojokerto">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $pageTitle }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/favicon-32.png" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <script>
        (function () {
            var root = document.documentElement;
            root.classList.add('js');
            try {
                var mode = localStorage.getItem('smansa_theme_mode') === 'dark' ? 'dark' : 'light';
                root.setAttribute('data-mode', mode);
                if (mode === 'dark') document.querySelector('meta[name="theme-color"]').setAttribute('content', '#0B111E');
            } catch (e) {}
        })();
    </script>
    <link rel="preload" href="/fonts/plus-jakarta-sans.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/bricolage-grotesque.woff2" as="font" type="font/woff2" crossorigin>
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::schoolLd($site)) !!}</script>
    @if($breadcrumbLd)<script type="application/ld+json">{!! \App\Support\Seo::json($breadcrumbLd) !!}</script>@endif
    @stack('jsonld')
</head>
