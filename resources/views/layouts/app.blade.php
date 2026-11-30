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
    $rawTitle = $section('title') ?: 'SMAN 1 Kota Mojokerto — Sekolah Adiwiyata Nasional';
    $pageTitle = $isPrototype ? '[Prototipe] '.$rawTitle : $rawTitle;
    $rawDesc = $section('meta_description') ?: 'Konsep portal SMAN 1 Kota Mojokerto (Smansa): informasi SPMB, berita, prestasi, akademik, dan agenda sekolah.';
    $pageDesc = $isPrototype
        ? 'Prototipe presentasi (bukan situs resmi SMAN 1 Kota Mojokerto). '.preg_replace('/\b(website|portal)\s+resmi\b/iu', 'prototipe portal', $rawDesc)
        : $rawDesc;
    $canonical = \App\Support\Seo::canonical();
    $ogImage = \App\Support\Seo::ogImage($section('og_image') ?: null);
    $breadcrumbLd = \App\Support\Seo::breadcrumbLd($section('crumb') ?: null);
@endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta name="robots" content="{{ $isPrototype ? 'noindex, nofollow' : ($section('meta_robots') ?: 'index, follow') }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:site_name" content="{{ $isPrototype ? 'Prototipe — SMAN 1 Kota Mojokerto' : 'SMAN 1 Kota Mojokerto' }}">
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
    <link rel="icon" href="/images/logo-smansa.png" type="image/png">
    <script>
        (function () {
            var root = document.documentElement;
            root.classList.add('js');
            try {
                var color = localStorage.getItem('smansa_theme_color') || 'smansa';
                var mode = localStorage.getItem('smansa_theme_mode') || 'light';
                var resolved = mode === 'dark' ? 'dark' : 'light';
                root.setAttribute('data-color', color);
                root.setAttribute('data-mode', resolved);
                var palette = {
                    smansa: ['#1D4691', '#0B111E'],
                    adiwiyata: ['#15603E', '#091410'],
                    majapahit: ['#8E2429', '#160C0E'],
                    royal: ['#4A2882', '#100C1A'],
                    samudra: ['#0E5E6F', '#081317'],
                    langit: ['#0B6AA8', '#07121B'],
                    mawar: ['#A3214F', '#150A10'],
                    jingga: ['#B4460F', '#150D08'],
                    sawo: ['#7A4B2A', '#120E0B']
                };
                if (!palette[color]) { color = 'smansa'; root.setAttribute('data-color', color); }
                var pair = palette[color] || palette.smansa;
                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', resolved === 'dark' ? pair[1] : pair[0]);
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
<div class="proto-banner" role="region" aria-label="Pemberitahuan prototipe">
    <div class="wrap">
        <div class="proto-banner-main">
            <span class="proto-badge">Prototipe</span>
            <span>Prototipe untuk presentasi. Bukan situs resmi SMAN 1 Kota Mojokerto.</span>
        </div>
        <a href="{{ $officialUrl }}" target="_blank" rel="noopener">Kunjungi situs resmi sekolah &nearr;</a>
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
    <button type="button" class="marquee-pause" aria-pressed="false" aria-label="Jeda animasi berita berjalan">
        <svg class="icon-pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
        <svg class="icon-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5v14l12-7z"/></svg>
    </button>
</div>
@endif

<header>
    <div class="wrap nav">
        <a href="{{ route('home') }}" class="brand">
            <img src="/images/logo-smansa.png" alt="Logo SMAN 1 Kota Mojokerto" width="54" height="47">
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
            <a href="{{ route('berita.index') }}" class="{{ request()->routeIs('berita.*') ? 'active' : '' }}">Berita</a>
            <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
        </nav>

        <div class="nav-actions">
            <!-- Vue 3 Interactive Global Search Modal -->
            <div id="vue-portal-search"></div>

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
                    @unless($isPrototype)
                    <li><a href="https://wa.me/{{ $site['whatsapp_number'] }}" target="_blank" rel="noopener">WhatsApp: {{ $site['whatsapp_display'] }}</a></li>
                    @else
                    <li>Layanan daring: <a href="{{ $officialUrl }}" target="_blank" rel="noopener">sman1mojokerto.sch.id &nearr;</a></li>
                    @endunless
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
            @if($isPrototype)
            <span>Prototipe untuk presentasi &bull; Bukan situs resmi SMAN 1 Kota Mojokerto (<a href="{{ $officialUrl }}" target="_blank" rel="noopener">sman1mojokerto.sch.id</a>).</span>
            @else
            <span>&copy; {{ date('Y') }} SMAN 1 Kota Mojokerto. Hak cipta dilindungi.</span>
            @endif
            <span>Arsitektur Laravel + Blade + Vue 3 &bull; Konsep desain oleh Jibreel Benjamin</span>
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
    <a href="{{ route('berita.index') }}" class="{{ request()->routeIs('berita.*') ? 'is-active' : '' }}" @if(request()->routeIs('berita.*')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/></svg>
        <span>Berita</span>
    </a>
</nav>

<!-- Vue 3: tombol gerigi + panel Pengaturan Tema -->
<div id="vue-theme-switcher"></div>

</body>
</html>
