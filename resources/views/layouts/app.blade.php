<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMAN 1 Kota Mojokerto — Sekolah Adiwiyata Nasional')</title>
    <meta name="description" content="@yield('meta_description', 'Website resmi SMAN 1 Kota Mojokerto (Smansa): informasi SPMB, berita, prestasi, akademik, dan agenda sekolah.')">
    <meta property="og:title" content="@yield('title', 'SMAN 1 Kota Mojokerto — Smansa Pasti Bisa')">
    <meta property="og:description" content="@yield('meta_description', 'Informasi SPMB, berita, prestasi, dan agenda SMAN 1 Kota Mojokerto.')">
    <meta property="og:image" content="https://sman1mojokerto.sch.id/wp-content/uploads/2026/05/2.-Kepala-sekolah-dan-Wakil-Kepala-Sekolah-scaled.jpg">
    <meta property="og:type" content="website">
    <link rel="icon" href="https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/cropped-images.jpeg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php($site = \App\Models\Setting::values())

<a href="#main" class="skip">Langsung ke konten utama</a>

@php($tickerNews = \App\Models\News::published()->orderByDesc('published_at')->orderByDesc('id')->take(8)->get(['title', 'slug', 'category', 'published_at']))
@if($tickerNews->isNotEmpty())
<div class="ticker" role="region" aria-label="Berita terbaru">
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
</div>
@endif

<header>
    <div class="wrap nav">
        <a href="{{ route('home') }}" class="brand">
            <img src="https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/cropped-images.jpeg" alt="Logo SMAN 1 Kota Mojokerto" width="44" height="44">
            <div>
                <strong>SMAN 1 Kota Mojokerto</strong>
                <span>Sekolah Adiwiyata Nasional</span>
            </div>
        </a>

        <nav class="menu" aria-label="Menu utama">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil', 'guru') ? 'active' : '' }}">Profil</a>            <a href="{{ route('akademik') }}" class="{{ request()->routeIs('akademik') ? 'active' : '' }}">Akademik</a>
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
        <a href="{{ route('guru') }}">Data Pendidik</a>
        <a href="{{ route('akademik') }}">Akademik &amp; Layanan</a>
        <a href="{{ route('kesiswaan') }}">Kesiswaan &amp; Prestasi</a>
        <a href="{{ route('berita.index') }}">Berita Terbaru</a>
        <a href="{{ route('kontak') }}">Kontak &amp; Lokasi</a>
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
                <h4>SMAN 1 Kota Mojokerto</h4>
                <p>{{ $site['address'] }}</p>
                <p style="margin-top:8px">
                    <a href="https://wa.me/{{ $site['whatsapp_number'] }}">WhatsApp: {{ $site['whatsapp_display'] }}</a><br>
                    {{ $site['office_hours'] }}
                </p>
                <p class="meta-school">NPSN: {{ $site['npsn'] }} &bull; Terakreditasi {{ $site['accreditation'] }}</p>
                <div class="social">
                    @if($site['instagram_url'])
                    <a href="{{ $site['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram SMAN 1 Kota Mojokerto">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/></svg>
                    </a>
                    @endif
                    @if($site['youtube_url'])
                    <a href="{{ $site['youtube_url'] }}" target="_blank" rel="noopener" aria-label="YouTube SMAN 1 Kota Mojokerto">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="m10 9 5 3-5 3V9Z"/></svg>
                    </a>
                    @endif
                    @if($site['tiktok_url'])
                    <a href="{{ $site['tiktok_url'] }}" target="_blank" rel="noopener" aria-label="TikTok SMAN 1 Kota Mojokerto">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round"><path d="M14 4v10.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 4c.5 2.5 2.5 4 5 4"/></svg>
                    </a>
                    @endif
                </div>
            </div>
            <div>
                <h4>Sekolah</h4>
                <ul>
                    <li><a href="{{ route('profil') }}">Profil &amp; Sejarah</a></li>
                    <li><a href="{{ route('profil') }}#pimpinan">Sambutan Kepala Sekolah</a></li>
                    <li><a href="{{ route('guru') }}">Data Pendidik</a></li>
                    <li><a href="{{ route('kesiswaan') }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ route('kesiswaan') }}#prestasi">Prestasi Siswa</a></li>
                </ul>
            </div>
            <div>
                <h4>Layanan</h4>
                <ul>
                    <li><a href="{{ route('spmb') }}">Informasi SPMB 2027</a></li>
                    <li><a href="{{ route('akademik') }}">E-Learning &amp; CBT</a></li>
                    <li><a href="{{ route('akademik') }}#kalender">Kalender Akademik</a></li>
                    <li><a href="{{ route('kontak') }}">PPID &amp; Pengaduan</a></li>
                </ul>
            </div>
            <div>
                <h4>Lokasi Sekolah</h4>
                <div class="map">
                    <iframe title="Peta Lokasi SMAN 1 Kota Mojokerto" src="https://www.google.com/maps?q=SMAN+1+Kota+Mojokerto&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
        <div class="copy">
            <span>&copy; {{ date('Y') }} SMAN 1 Kota Mojokerto. Hak cipta dilindungi.</span>
            <span>Arsitektur Laravel + Blade + Vue 3 &bull; Konsep desain oleh Jibreel Benjamin</span>
        </div>
    </div>
</footer>

</body>
</html>
