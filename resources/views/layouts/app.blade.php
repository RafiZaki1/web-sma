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

@php $tickerNews = rescue(fn () => \App\Models\News::published()->orderByDesc('published_at')->orderByDesc('id')->take(8)->get(['title', 'slug', 'category', 'published_at']), collect(), false); @endphp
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

@php $headerMenu = \App\Models\MenuItem::tree(); @endphp
<header>
    <div class="wrap nav">
        <a href="{{ route('home') }}" class="brand">
            <img src="/images/logo-smansa-sm.webp" alt="Logo SMAN 1 Kota Mojokerto" width="54" height="47">
            <div>
                <strong>{{ $site['header_title'] }}</strong>
                <span>{{ $site['header_subtitle'] }}</span>
            </div>
        </a>

        <nav class="menu" aria-label="Menu utama">
            @foreach($headerMenu as $menu)
                @php $subs = $menu->children->where('visibility', 'semua'); @endphp
                @continue($menu->visibility !== 'semua')
                @if($subs->isEmpty())
                    <a href="{{ $menu->href() }}" class="{{ $menu->is_active ? 'active' : '' }}" @if($menu->isCurrent()) aria-current="page" @endif>{{ $menu->label }}</a>
                @else
                    <div class="menu-item has-sub">
                        <a href="{{ $menu->href() }}" class="{{ $menu->is_active ? 'active' : '' }}" @if($menu->isCurrent()) aria-current="page" @endif>{{ $menu->label }}</a>
                        <button type="button" class="sub-toggle" aria-expanded="false" aria-controls="sub-{{ $menu->id }}">
                            <span class="sr-only">Buka submenu {{ $menu->label }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <ul class="submenu" id="sub-{{ $menu->id }}">
                            @foreach($subs as $sub)
                                <li><a href="{{ $sub->href() }}" @if($sub->isCurrent()) aria-current="page" @endif>{{ $sub->label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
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
        @foreach($headerMenu as $menu)
            <a href="{{ $menu->href() }}">{{ $menu->label }}</a>
            @if($menu->children->isNotEmpty())
                <div class="mobile-sub">
                    @foreach($menu->children as $sub)
                        <a href="{{ $sub->href() }}">{{ $sub->label }}</a>
                    @endforeach
                </div>
            @endif
        @endforeach
        <a href="{{ route('spmb') }}" class="btn btn-sun">Info SPMB 2027</a>
    </nav>
</header>

<main id="main">
    @yield('content')
</main>

<footer class="site-footer">
    @php
        $services = \App\Models\Setting::services();
        $spmbYear = \App\Support\Sekolah::spmbConfig()['tahun'] ?? config('sekolah.spmb.tahun');
    @endphp
    <div class="wrap">
        <!-- Baris 1: Brand + 4 Kolom Menu -->
        <div class="foot foot-top-grid">
            <div class="foot-brand">
                <a href="{{ route('home') }}" class="foot-brand-head">
                    <img src="/images/logo-smansa.png" alt="Logo SMAN 1 Kota Mojokerto" width="44" height="44" loading="lazy">
                    <div>
                        <strong class="foot-brand-name">{{ $site['header_title'] }}</strong>
                        <span class="foot-brand-sub">{{ $site['header_subtitle'] }}</span>
                    </div>
                </a>
                <p class="foot-brand-desc">Sekolah menengah atas negeri berakreditasi {{ $site['accreditation'] }} di Kota Mojokerto sejak {{ $site['founded_year'] }}. NPSN {{ $site['npsn'] }}.</p>
                @include('partials.social-links')
            </div>

            <div class="foot-col">
                <h2 class="foot-title">Menu Utama</h2>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('profil') }}">Profil &amp; Sejarah</a></li>
                    <li><a href="{{ route('sarpras') }}">Sarana Prasarana</a></li>
                    <li><a href="{{ route('guru') }}">Data Pendidik</a></li>
                    <li><a href="{{ route('prestasi') }}">Prestasi Siswa</a></li>
                    <li><a href="{{ route('berita.index') }}">Berita Sekolah</a></li>
                    <li><a href="{{ route('ekskul') }}">Ekstrakurikuler</a></li>
                </ul>
            </div>

            <div class="foot-col">
                <h2 class="foot-title">Aplikasi Siswa</h2>
                <ul>
                    @if($services['elearning'])
                        <li><a href="{{ route('akademik') }}#layanan">E-Learning <span class="foot-ext" aria-hidden="true">&#8599;</span></a></li>
                    @endif
                    @if($services['cbt'])
                        <li><a href="{{ route('akademik') }}#cbt">Ujian CBT <span class="foot-ext" aria-hidden="true">&#8599;</span></a></li>
                    @endif
                    <li><a href="{{ route('akademik') }}#unduhan">Pusat Unduhan</a></li>
                    <li><a href="{{ route('pengumuman') }}#kalender">Kalender Akademik</a></li>
                    <li><a href="{{ route('spmb') }}">Informasi SPMB {{ $spmbYear }}</a></li>
                </ul>
            </div>

            <div class="foot-col">
                <h2 class="foot-title">Informasi</h2>
                <ul>
                    <li><a href="{{ route('faq') }}">FAQ (Tanya Jawab)</a></li>
                    <li><a href="{{ route('kotak-pertanyaan') }}">Kotak Pertanyaan</a></li>
                    <li><a href="{{ route('pengumuman') }}">Pengumuman &amp; Kelulusan</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak &amp; Denah 2D</a></li>
                    <li><a href="{{ route('alumni') }}">Layanan Alumni</a></li>
                </ul>
            </div>

            <div class="foot-col">
                <h2 class="foot-title">Layanan Publik</h2>
                <ul>
                    <li><a href="{{ route('ppid') }}">PPID &amp; Informasi Publik</a></li>
                    <li><a href="{{ route('pengaduan') }}">Pengaduan &amp; Aspirasi</a></li>
                    <li><a href="{{ route('cek-fakta') }}">Cek Fakta &amp; Lapor Hoaks</a></li>
                    <li><a href="{{ route('alumni') }}#tracer">Tracer Study</a></li>
                </ul>
            </div>
        </div>

        <!-- Baris 2: Informasi Kontak (Kiri) + Lokasi Sekolah / Peta (Kanan) -->
        <div class="foot-bottom-split">
            <div class="foot-info-block">
                <h2 class="foot-title">Informasi Kontak</h2>
                <ul class="foot-info-list">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>{{ $site['address'] }}</span>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                        <a href="tel:{{ config('sekolah.kontak.telepon_link') }}">{{ $site['phone_display'] }}</a>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/></svg>
                        <a href="{{ \App\Support\Sekolah::waUrl() }}" target="_blank" rel="noopener">WhatsApp: {{ $site['whatsapp_display'] }}<span class="sr-only"> (membuka WhatsApp)</span></a>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        <span>{{ $site['office_hours'] }}</span>
                    </li>
                </ul>
            </div>

            <div class="foot-map-block">
                <div class="foot-map-head">
                    <h2 class="foot-title">Lokasi Sekolah</h2>
                    <a href="{{ route('kontak') }}#denah" class="foot-map-link">Buka Denah 2D &rarr;</a>
                </div>
                <div class="map foot-map-wide">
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
    <a href="{{ route('ekskul') }}" class="{{ request()->routeIs('ekskul') ? 'is-active' : '' }}" @if(request()->routeIs('ekskul')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></svg>
        <span>Ekskul</span>
    </a>
    <a href="{{ route('berita.index') }}" class="{{ request()->routeIs('berita.*', 'cek-fakta') ? 'is-active' : '' }}" @if(request()->routeIs('berita.*')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/></svg>
        <span>Berita</span>
    </a>
</nav>

<script>
(() => {
    const key = 'smansa_scroll_' + location.pathname;
    const lastPathKey = 'smansa_last_path';

    // Pulihkan posisi scroll bila kembali/refresh di halaman yang sama (dan tidak menuju #anchor tertentu).
    try {
        const navEntry = performance.getEntriesByType?.('navigation')?.[0];
        const navType = navEntry ? navEntry.type : '';
        const samePath = sessionStorage.getItem(lastPathKey) === location.pathname;
        const savedY = sessionStorage.getItem(key);
        if (!location.hash && savedY !== null && (samePath || navType === 'reload' || navType === 'back_forward')) {
            const y = parseInt(savedY, 10) || 0;
            if (y > 0) {
                requestAnimationFrame(() => window.scrollTo(0, y));
            }
        }
        sessionStorage.setItem(lastPathKey, location.pathname);
    } catch {}

    const saveScroll = () => {
        try {
            sessionStorage.setItem(key, String(window.scrollY || 0));
            sessionStorage.setItem(lastPathKey, location.pathname);
        } catch {}
    };

    window.addEventListener('pagehide', saveScroll);
    document.addEventListener('submit', saveScroll, true);

    // Efek mengetik halus sekali jalan saat terlihat (muncul lagi jika halaman di-reload).
    const reduced = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches;
    if (!reduced) {
        document.querySelectorAll('[data-typewriter]').forEach((el) => {
            const full = el.getAttribute('data-typewriter') || '';
            const out = el.querySelector('.type-text');
            const cursor = el.querySelector('.type-cursor');
            if (!full || !out) return;
            const speed = parseInt(el.getAttribute('data-typewriter-speed') || '60', 10) || 60;
            const delay = el.getAttribute('data-typewriter-once') === '1' ? 500 : 180;
            let idx = 0;
            let started = false;
            const tick = () => {
                idx += 1;
                out.textContent = full.slice(0, idx);
                if (idx >= full.length) {
                    if (cursor) setTimeout(() => { cursor.style.display = 'none'; }, 900);
                    return;
                }
                setTimeout(tick, speed);
            };
            const start = () => {
                if (started) return;
                started = true;
                out.textContent = '';
                setTimeout(tick, delay);
            };
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    if (entries.some((e) => e.isIntersecting)) {
                        io.disconnect();
                        start();
                    }
                }, { threshold: 0.2 });
                io.observe(el);
            } else {
                start();
            }
        });
    }
})();
</script>
</body>
</html>
