<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1D4691">
    <meta name="csrf-token" content="{{ csrf_token() }}">
@php
    $site = \App\Models\Setting::values();
    $isPrototype = \App\Support\Sekolah::isPrototype();
    $officialUrl = \App\Support\Sekolah::officialSiteUrl();
    // @section('x', $nilai) sudah di-escape Blade; decode sekali agar tidak ter-escape dua kali.
    $section = fn (string $name) => trim(html_entity_decode($__env->yieldContent($name), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    // Judul seragam "<Halaman> — SMAN 1 Kota Mojokerto". Status prototipe cukup di strip atas,
    // satu baris footer, dan meta robots noindex; tidak diulang di judul tab.
    $pageTitle = $section('title') ?: 'SMAN 1 Kota Mojokerto — Sekolah Adiwiyata Nasional';
    $pageDesc = $section('meta_description') ?: 'Website SMAN 1 Kota Mojokerto (Smansa): informasi SPMB, berita, prestasi, akademik, dan agenda sekolah.';
    $canonical = \App\Support\Seo::canonical();
    $ogImage = \App\Support\Seo::ogImage($section('og_image') ?: null);
    $breadcrumbLd = \App\Support\Seo::breadcrumbLd($section('crumb') ?: null);
@endphp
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
<body>

<a href="#main" class="skip">Langsung ke konten utama</a>

@if($isPrototype)
<div class="proto-strip" role="note" aria-label="Status website">
    <div class="wrap">
        <span>Rancangan website untuk SMAN 1 Kota Mojokerto — bukan situs resmi</span>
        <a href="{{ route('proposal') }}">Tentang proposal</a>
    </div>
</div>
@endif

@php($tickerNews = rescue(fn () => \App\Models\News::published()->orderByDesc('published_at')->orderByDesc('id')->take(8)->get(['title', 'slug', 'category', 'published_at']), collect(), false))
@if($tickerNews->isNotEmpty())
<div class="ticker" role="region" aria-label="Berita terbaru" data-marquee>
    <a href="{{ route('berita.index') }}" class="ticker-label">
        <span class="ticker-dot" aria-hidden="true"></span>Berita terbaru
    </a>
    <div class="ticker-viewport">
        <div class="ticker-track" style="--ticker-duration: {{ max(30, $tickerNews->count() * 9) }}s">
            @foreach([false, true] as $isCopy)
                <ul class="ticker-list" @if($isCopy) aria-hidden="true" @endif>
                    @foreach($tickerNews as $item)
                        <li>
                            <a href="{{ route('berita.show', $item->slug) }}" @if($isCopy) tabindex="-1" @endif>
                                <span class="ticker-cat">{{ $item->category }}</span>
                                {{ $item->title }}
                                <time datetime="{{ $item->published_at->toDateString() }}">{{ $item->published_at->translatedFormat('d M Y') }}</time>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>
    {{-- Tanpa tombol jeda: animasi berhenti saat disorot mouse/difokus keyboard (CSS) dan mati bila pengguna memilih reduced motion. --}}
</div>
@endif

<header>
    <div class="wrap nav">
        <a href="{{ route('home') }}" class="brand">
            <img src="/images/logo-smansa-sm.webp" alt="Logo SMAN 1 Kota Mojokerto" width="54" height="47">
            <div>
                <strong>SMAN 1 Kota Mojokerto</strong>
                <span>Sekolah Adiwiyata Nasional</span>
            </div>
        </a>

        <nav class="menu" aria-label="Menu utama">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <div class="menu-item has-sub">
                <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil', 'guru', 'sarpras') ? 'active' : '' }}" @if(request()->routeIs('profil')) aria-current="page" @endif>Profil</a>
                <button type="button" class="sub-toggle" aria-expanded="false" aria-controls="sub-profil">
                    <span class="sr-only">Buka submenu Profil</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <ul class="submenu" id="sub-profil">
                    <li><a href="{{ route('profil') }}#sejarah">Sejarah</a></li>
                    <li><a href="{{ route('profil') }}#visi-misi">Visi &amp; Misi</a></li>
                    <li><a href="{{ route('profil') }}#struktur">Struktur Organisasi</a></li>
                    <li><a href="{{ route('sarpras') }}">Sarana Prasarana</a></li>
                    <li><a href="{{ route('guru') }}">Data Pendidik</a></li>
                </ul>
            </div>
            <a href="{{ route('akademik') }}" class="{{ request()->routeIs('akademik') ? 'active' : '' }}">Akademik</a>
            <a href="{{ route('kesiswaan') }}" class="{{ request()->routeIs('kesiswaan') ? 'active' : '' }}">Kesiswaan</a>
            <div class="menu-item has-sub">
                <a href="{{ route('berita.index') }}" class="{{ request()->routeIs('berita.*', 'cek-fakta') ? 'active' : '' }}" @if(request()->routeIs('berita.index')) aria-current="page" @endif>Berita</a>
                <button type="button" class="sub-toggle" aria-expanded="false" aria-controls="sub-berita">
                    <span class="sr-only">Buka submenu Berita</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <ul class="submenu" id="sub-berita">
                    <li><a href="{{ route('berita.index') }}">Berita Sekolah</a></li>
                    <li><a href="{{ route('cek-fakta') }}" @if(request()->routeIs('cek-fakta')) aria-current="page" @endif>Cek Fakta &amp; Lapor Hoaks</a></li>
                </ul>
            </div>
            <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
        </nav>

        <div class="nav-actions">
            <!-- Vue 3 Interactive Global Search Modal -->
            <div id="vue-portal-search"></div>

            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Mode gelap" aria-pressed="false" title="Ganti mode terang/gelap">
                <svg class="ic-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/></svg>
                <svg class="ic-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
            </button>

            <a href="{{ route('spmb') }}" class="btn btn-sun">Info SPMB</a>

            <button class="burger" id="burgerBtn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileNav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <nav class="mobile-nav" id="mobileNav" aria-label="Menu seluler">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('profil') }}">Profil Sekolah</a>
        <div class="mobile-sub">
            <a href="{{ route('profil') }}#sejarah">Sejarah</a>
            <a href="{{ route('profil') }}#visi-misi">Visi &amp; Misi</a>
            <a href="{{ route('profil') }}#struktur">Struktur Organisasi</a>
            <a href="{{ route('sarpras') }}">Sarana Prasarana</a>
            <a href="{{ route('guru') }}">Data Pendidik</a>
        </div>
        <a href="{{ route('akademik') }}">Akademik &amp; Layanan</a>
        <a href="{{ route('kesiswaan') }}">Kesiswaan &amp; Prestasi</a>
        <a href="{{ route('berita.index') }}">Berita Terbaru</a>
        <div class="mobile-sub">
            <a href="{{ route('cek-fakta') }}">Cek Fakta &amp; Lapor Hoaks</a>
        </div>
        <a href="{{ route('kontak') }}">Kontak &amp; Lokasi</a>
        <div class="mobile-sub">
            <a href="{{ route('ppid') }}">PPID &amp; Informasi Publik</a>
            <a href="{{ route('pengaduan') }}">Pengaduan &amp; Aspirasi</a>
            <a href="{{ route('alumni') }}">Layanan Alumni</a>
        </div>
        <a href="{{ route('spmb') }}" class="btn btn-sun">Info SPMB 2027</a>
    </nav>
</header>

<main id="main">
    @yield('content')
</main>

<footer>
    <div class="wrap">
        <div class="foot">
            <div>
                <h2 class="foot-title">SMAN 1 Kota Mojokerto</h2>
                <p>{{ $site['address'] }}</p>
                <ul class="foot-contact">
                    <li><a href="tel:{{ config('sekolah.kontak.telepon_link') }}">Telepon TU: {{ $site['phone_display'] }}</a></li>
                    <li><a href="{{ \App\Support\Sekolah::waUrl() }}" target="_blank" rel="noopener">WhatsApp: {{ $site['whatsapp_display'] }}<span class="sr-only"> (membuka WhatsApp)</span></a></li>
                    <li><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li>
                    <li>{{ $site['office_hours'] }}</li>
                </ul>
                <p class="meta-school">NPSN: {{ $site['npsn'] }} &bull; Terakreditasi {{ $site['accreditation'] }}</p>
                @include('partials.social-links')
            </div>
            <div>
                <h2 class="foot-title">Sekolah</h2>
                <ul>
                    <li><a href="{{ route('profil') }}">Profil &amp; Sejarah</a></li>
                    <li><a href="{{ route('profil') }}#pimpinan">Sambutan Kepala Sekolah</a></li>
                    <li><a href="{{ route('profil') }}#struktur">Struktur Organisasi</a></li>
                    <li><a href="{{ route('sarpras') }}">Sarana Prasarana</a></li>
                    <li><a href="{{ route('guru') }}">Data Pendidik</a></li>
                    <li><a href="{{ route('kesiswaan') }}#ekskul">Ekstrakurikuler</a></li>
                    <li><a href="{{ route('kesiswaan') }}#prestasi">Prestasi Siswa</a></li>
                </ul>
            </div>
            <div>
                <h2 class="foot-title">Layanan</h2>
                <ul>
                    <li><a href="{{ route('spmb') }}">Informasi SPMB {{ config('sekolah.spmb.tahun') }}</a></li>
                    <li><a href="{{ route('akademik') }}#layanan">E-Learning &amp; CBT</a></li>
                    <li><a href="{{ route('akademik') }}#kalender">Kalender Akademik</a></li>
                    <li><a href="{{ route('ppid') }}">PPID &amp; Informasi Publik</a></li>
                    <li><a href="{{ route('pengaduan') }}">Pengaduan &amp; Aspirasi</a></li>
                    <li><a href="{{ route('cek-fakta') }}">Cek Fakta &amp; Lapor Hoaks</a></li>
                    <li><a href="{{ route('alumni') }}">Layanan Alumni</a></li>
                    <li><a href="{{ route('alumni') }}#tracer">Tracer Study</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak &amp; Lokasi</a></li>
                </ul>
            </div>
            <div>
                <h2 class="foot-title">Lokasi Sekolah</h2>
                <div class="map">
                    <iframe title="Peta lokasi SMAN 1 Kota Mojokerto" src="https://www.google.com/maps?q={{ config('sekolah.alamat.lat') }},{{ config('sekolah.alamat.lng') }}&z=16&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
        <div class="copy">
            <span>&copy; {{ date('Y') }} SMAN 1 Kota Mojokerto. Hak cipta dilindungi.</span>
        </div>
    </div>
</footer>

<!-- Navigasi bawah untuk layar HP (ala aplikasi) -->
<nav class="bottom-nav" aria-label="Navigasi cepat">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
        <span>Beranda</span>
    </a>
    <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil', 'guru') ? 'is-active' : '' }}" @if(request()->routeIs('profil')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21V9l8-6 8 6v12"/><path d="M9 21v-6h6v6M9 10h.01M15 10h.01"/></svg>
        <span>Profil</span>
    </a>
    <a href="{{ route('spmb') }}" class="bottom-nav-cta {{ request()->routeIs('spmb') ? 'is-active' : '' }}" @if(request()->routeIs('spmb')) aria-current="page" @endif>
        <span class="bottom-nav-bubble">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 9 12 4 2 9l10 5 10-5Z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg>
        </span>
        <span>Daftar</span>
    </a>
    <a href="{{ route('kesiswaan') }}#ekskul" class="{{ request()->routeIs('kesiswaan') ? 'is-active' : '' }}" @if(request()->routeIs('kesiswaan')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></svg>
        <span>Ekskul</span>
    </a>
    <a href="{{ route('berita.index') }}" class="{{ request()->routeIs('berita.*', 'cek-fakta') ? 'is-active' : '' }}" @if(request()->routeIs('berita.*')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/></svg>
        <span>Berita</span>
    </a>
</nav>

</body>
</html>
