@extends('layouts.app')

@section('title', 'SMAN 1 Kota Mojokerto — Smansa Pasti Bisa | Sekolah Adiwiyata Nasional')

@push('head')
<link rel="preload" as="image" href="/images/hero/smansa-hero-1280.webp" imagesrcset="/images/hero/smansa-hero-960.webp 960w, /images/hero/smansa-hero-1280.webp 1280w, /images/hero/smansa-hero-1920.webp 1920w" imagesizes="100vw" fetchpriority="high">
@endpush

@section('content')
<!-- Hero Section -->
@php
    $slides = ($heroSlides ?? collect())->values();
    $hasCarousel = $slides->count() > 1;
@endphp
<section class="hero{{ $hasCarousel ? ' hero--carousel' : '' }}" @if($hasCarousel) data-hero-carousel @endif>
    @if($slides->isNotEmpty())
        <div class="hero-slides" aria-hidden="true">
            <div class="hero-slides-track" data-hero-track>
                @foreach($slides as $idx => $slide)
                    <div class="hero-slide">
                        <img
                            src="{{ $slide->image_url }}"
                            alt="{{ $slide->title }}"
                            width="1920"
                            height="1080"
                            @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif
                            decoding="async"
                            draggable="false"
                        >
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <img src="/images/hero/smansa-hero-1920.webp" srcset="/images/hero/smansa-hero-960.webp 960w, /images/hero/smansa-hero-1280.webp 1280w, /images/hero/smansa-hero-1920.webp 1920w" sizes="100vw" width="1920" height="1080" alt="Kepala sekolah dan wakil kepala sekolah SMAN 1 Kota Mojokerto di depan gedung sekolah" fetchpriority="high" decoding="async">
    @endif

    @if(($stats['hero_stamp_show'] ?? '1') !== '0')
    @php
        $stampTop = trim((string) ($stats['hero_stamp_top'] ?? '')) ?: 'Pendaftaran';
        $stampMain = trim((string) ($stats['hero_stamp_main'] ?? '')) ?: ('SPMB '.\App\Support\Sekolah::spmbConfig()['tahun']);
        $stampBottom = trim((string) ($stats['hero_stamp_bottom'] ?? '')) ?: 'segera dibuka';
    @endphp
    <a href="{{ route('spmb') }}" class="stamp" aria-label="{{ trim($stampTop.' '.$stampMain.' '.$stampBottom) }}">
        <small>{{ $stampTop }}</small>
        <strong>{!! nl2br(e(preg_replace('/\s+/', "\n", $stampMain, 1))) !!}</strong>
        <em>{{ $stampBottom }}</em>
    </a>
    @endif

    <div class="wrap">
        <div class="hero-badges">
            <span class="badge">Akreditasi {{ $stats['accreditation'] }}</span>
            <span class="badge">NPSN {{ $stats['npsn'] }}</span>
            <span class="badge">Berdiri Sejak {{ $stats['founded_year'] }}</span>
        </div>
        <h1>{{ $stats['hero_title'] ?: 'Smansa pasti bisa.' }}</h1>
        <p>{{ $stats['hero_subtitle'] ?: 'Sekolah menengah atas negeri di tengah Kota Mojokerto yang menyiapkan siswanya menembus perguruan tinggi, unggul berprestasi, dan peduli lingkungan.' }}</p>
        <div class="cta">
            <a href="{{ route('spmb') }}" class="btn btn-sun">Lihat jalur pendaftaran</a>
            <a href="{{ route('profil') }}" class="btn btn-ghost">Kenali sekolah kami</a>
        </div>

        @if($hasCarousel)
            <div class="hero-carousel-controls" aria-label="Navigasi latar beranda">
                <button type="button" class="hero-nav-btn" data-hero-prev aria-label="Foto sebelumnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <div class="hero-dots" role="tablist" aria-label="Pilih foto latar">
                    @foreach($slides as $idx => $slide)
                        <button
                            type="button"
                            class="hero-dot{{ $idx === 0 ? ' is-active' : '' }}"
                            data-hero-dot="{{ $idx }}"
                            aria-label="Foto {{ $idx + 1 }}: {{ $slide->title }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            role="tab"
                        ></button>
                    @endforeach
                </div>
                <button type="button" class="hero-nav-btn" data-hero-next aria-label="Foto berikutnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        @endif
    </div>
</section>
@if($hasCarousel)
<script>
(() => {
    const hero = document.querySelector('[data-hero-carousel]');
    if (!hero) return;
    const track = hero.querySelector('[data-hero-track]');
    const dots = [...hero.querySelectorAll('[data-hero-dot]')];
    const total = dots.length;
    if (!track || total < 2) return;

    let current = 0;
    let timer = null;
    let pointerStartX = null;
    let pointerDeltaX = 0;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const go = (nextIndex) => {
        current = ((nextIndex % total) + total) % total;
        track.style.transition = '';
        track.style.transform = `translate3d(-${current * 100}%, 0, 0)`;
        dots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === current);
            dot.setAttribute('aria-selected', String(i === current));
        });
    };

    const stopAuto = () => {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    };

    const startAuto = () => {
        if (reducedMotion) return;
        stopAuto();
        timer = setInterval(() => go(current + 1), 6000);
    };

    hero.querySelector('[data-hero-prev]')?.addEventListener('click', () => { go(current - 1); startAuto(); });
    hero.querySelector('[data-hero-next]')?.addEventListener('click', () => { go(current + 1); startAuto(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { go(i); startAuto(); }));

    hero.addEventListener('mouseenter', stopAuto);
    hero.addEventListener('mouseleave', startAuto);
    hero.addEventListener('focusin', stopAuto);
    hero.addEventListener('focusout', startAuto);

    hero.addEventListener('pointerdown', (e) => {
        if (e.target.closest('a, button')) return;
        pointerStartX = e.clientX;
        pointerDeltaX = 0;
        stopAuto();
        track.style.transition = 'none';
    });

    hero.addEventListener('pointermove', (e) => {
        if (pointerStartX === null) return;
        pointerDeltaX = e.clientX - pointerStartX;
        const pct = (pointerDeltaX / Math.max(1, hero.clientWidth)) * 100;
        track.style.transform = `translate3d(calc(-${current * 100}% + ${pct}%), 0, 0)`;
    });

    const finishDrag = () => {
        if (pointerStartX === null) return;
        const threshold = Math.min(80, hero.clientWidth * 0.14);
        if (pointerDeltaX <= -threshold) go(current + 1);
        else if (pointerDeltaX >= threshold) go(current - 1);
        else go(current);
        pointerStartX = null;
        pointerDeltaX = 0;
        startAuto();
    };

    hero.addEventListener('pointerup', finishDrag);
    hero.addEventListener('pointercancel', finishDrag);
    document.addEventListener('visibilitychange', () => document.hidden ? stopAuto() : startAuto());
    startAuto();
})();
</script>
@endif

<!-- Quick Access Bar -->
@php
    $services = \App\Models\Setting::services();
    $showKalender = \App\Models\Setting::get('show_kalender') !== '0';
    $showUnduhan = \App\Models\Setting::get('show_unduhan') !== '0';
    $quickCount = count(array_filter([$services['elearning'], $services['cbt'], $showKalender, $showUnduhan]));
@endphp
@if($quickCount)
<nav class="quick" aria-label="Akses cepat layanan digital">
    <div class="wrap" style="--quick-count: {{ $quickCount }}">
        @if($services['elearning'])
        <a href="{{ route('akademik') }}#layanan">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 9 12 4 2 9l10 5 10-5Z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg>
            <div><b>E-Learning</b><span>Materi dan tugas kelas</span></div>
        </a>
        @endif
        @if($services['cbt'])
        <a href="{{ route('akademik') }}#cbt">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="m8 12 2.5 2.5L16 9"/></svg>
            <div><b>Ujian CBT</b><span>Masuk ke ruang ujian</span></div>
        </a>
        @endif
        @if($showKalender)
        <a href="{{ route('pengumuman') }}#kalender">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
            <div><b>Kalender akademik</b><span>Jadwal semester ini</span></div>
        </a>
        @endif
        @if($showUnduhan)
        <a href="{{ route('akademik') }}#unduhan">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11m0 0-4-4m4 4 4-4"/><path d="M4 17v2a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-2"/></svg>
            <div><b>Unduhan</b><span>SK, jadwal, brosur</span></div>
        </a>
        @endif
    </div>
</nav>
@endif

<!-- Smansa dalam angka: angka asli dirender di HTML; animasi hitung naik hanya tambahan dari JS -->
@php
    $icons = [
        'jumlah_siswa' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
        'jumlah_guru' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>',
        'jumlah_tendik' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>',
        'lolos_ptn' => '<path d="M22 9 12 4 2 9l10 5 10-5Z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/>',
        'guru_serdik' => '<rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4M7 9h6M7 12h4"/>',
        'lulusan' => '<circle cx="12" cy="8" r="6"/><path d="M15.5 13 17 22l-5-3-5 3 1.5-9"/>',
        'tahun_berdiri' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
    ];
    $figures = collect(\App\Support\Sekolah::homeStats())
        ->filter(fn ($f) => \App\Support\Sekolah::filled($f['nilai']))
        ->map(fn ($f, $key) => $f + ['icon' => $icons[$key] ?? $icons['lulusan']]);
@endphp
<section class="figures" aria-labelledby="figures-title">
    <div class="wrap">
        <div class="figures-head" data-reveal>
            <span class="eyebrow">Smansa dalam angka</span>
            <h2 id="figures-title">Sekolah yang tumbuh dari tahun ke tahun</h2>
        </div>
        <ul class="stat-row" style="--stat-cols: {{ min(5, max(1, $figures->count())) }}">
            @foreach($figures as $fig)
            @php preg_match('/^(\D*?)([\d.,]+)(.*)$/u', trim($fig['nilai']), $m); @endphp
            <li data-reveal style="--d: {{ $loop->index * 90 }}ms">
                <p class="stat-num">
                    @if($m)
                    {{ $m[1] }}<span data-count="{{ (int) str_replace(['.', ','], '', $m[2]) }}" @if(!empty($fig['plain'])) data-plain @endif>{{ $m[2] }}</span>@if($m[3] !== '')<span class="stat-suffix">{{ $m[3] }}</span>@endif
                    @else
                    {{ $fig['nilai'] }}
                    @endif
                </p>
                <p class="stat-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $fig['icon'] !!}</svg>
                    {{ $fig['label'] }}
                </p>
                <p class="stat-source">@if(!empty($fig['tahun']))<span class="stat-year">{{ $fig['tahun'] }}</span>@endif{{ $fig['sumber'] }}</p>
            </li>
            @endforeach
        </ul>
    </div>
</section>

<!-- Pengenalan singkat untuk calon siswa -->
<section class="intro-teaser">
    <div class="wrap">
        <div class="intro-card" data-reveal>
            <div>
                <span class="eyebrow">Sejak 1981 di Jl. Irian Jaya</span>
                <h2>Dari 4 ruang kelas menjadi sekolah Adiwiyata Nasional</h2>
                <p>Kenali sejarah Smansa, makna lambangnya, visi misi, dan enam alasan memilih belajar di sini.</p>
                <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center">
                    <a href="{{ route('profil') }}#kenapa" class="btn btn-sun">Kenapa memilih Smansa? &rarr;</a>
                    <a href="{{ route('kontak') }}#denah" class="btn btn-ghost">Kontak &amp; Denah 2D &rarr;</a>
                </div>
            </div>
            <ul class="intro-points">
                <li><b>88 siswa</b><span>lolos PTN 2025 lewat SNBP &amp; SNBT</span></li>
                <li><b>Juara 1 Jatim</b><span>Wirausaha Lingkungan Hidup Pramuka 2025</span></li>
            </ul>
        </div>
    </div>
</section>

<!-- Featured News Highlight + Side News -->
<section id="berita">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <h2>Kabar dari Smansa</h2>
                <p class="lead">Ringkasan kabar sekolah dan liputan media. Artikel lengkap dapat dibaca di sumber aslinya.</p>
            </div>
            <a href="{{ route('berita.index') }}" class="more-link">Semua berita &rarr;</a>
        </div>

        @if($featuredNews)
        <div class="news">
            <a href="{{ route('berita.show', $featuredNews->slug) }}" class="card big" data-reveal>
                <div class="ph">
                    <img src="{{ $featuredNews->image_url }}" alt="{{ $featuredNews->title }}" loading="lazy" width="1200" height="750">
                </div>
                <div style="display:flex;gap:8px;align-items:center">
                    <span class="src {{ $featuredNews->source !== 'instagram' ? 'manual' : '' }}">
                        @if($featuredNews->source === 'instagram')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                        Dari Instagram
                        @elseif($featuredNews->source === 'media')
                        Liputan {{ $featuredNews->author }}
                        @else
                        Berita Sekolah
                        @endif
                    </span>
                    <span class="level">{{ $featuredNews->category }}</span>
                </div>
                <h3>{{ $featuredNews->title }}</h3>
                <p style="color:var(--muted);font-size:15px">{{ $featuredNews->excerpt }}</p>
                <time class="date" datetime="{{ $featuredNews->published_at->format('Y-m-d') }}">
                    {{ $featuredNews->published_at->translatedFormat('d F Y') }}
                </time>
            </a>

            <div class="news-side">
                @foreach($sideNews as $item)
                <a href="{{ route('berita.show', $item->slug) }}" class="card" data-reveal style="--d: {{ ($loop->index + 1) * 100 }}ms">
                    <div class="ph">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" width="640" height="400">
                    </div>
                    <div style="display:grid;gap:8px">
                        <span class="src {{ $item->source !== 'instagram' ? 'manual' : '' }}" style="justify-self:start">
                            @if($item->source === 'instagram')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                            Dari Instagram
                            @elseif($item->source === 'media')
                            Liputan {{ $item->author }}
                            @else
                            Berita Sekolah
                            @endif
                        </span>
                        <h3>{{ $item->title }}</h3>
                        <time class="date" datetime="{{ $item->published_at->format('Y-m-d') }}">
                            {{ $item->published_at->translatedFormat('d F Y') }}
                        </time>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<!-- Video Profil Sekolah (Dinamis dari Admin -> Beranda & Statistik) -->
@if(($stats['home_video_enabled'] ?? '1') !== '0')
@php
    $videoBadge = trim((string) ($stats['home_video_badge'] ?? '')) ?: 'Video Profil Sekolah';
    $videoTitle = trim((string) ($stats['home_video_title'] ?? '')) ?: 'Mengenal Lebih Dekat Profil SMAN 1 Kota Mojokerto';
    $videoDesc = trim((string) ($stats['home_video_description'] ?? '')) ?: 'Tonton video profil SMA Negeri 1 Kota Mojokerto untuk melihat secara langsung suasana belajar, fasilitas unggulan, prestasi siswa, serta budaya Sekolah Adiwiyata Nasional yang inspiratif.';
    $videoUrl = trim((string) ($stats['home_video_url'] ?? ''));
    $videoEmbed = \App\Support\Sekolah::youtubeEmbedUrl($videoUrl);
    $videoChannel = trim((string) ($stats['home_video_channel'] ?? '')) ?: 'Official YouTube SMAN 1 Kota Mojokerto';
    $videoCaption = trim((string) ($stats['home_video_caption'] ?? '')) ?: 'Tonton di YouTube · Resolusi HD';
    $channelUrl = trim((string) ($stats['youtube_url'] ?? ''));
    $videoChannelUrl = ($channelUrl !== '' && ! str_starts_with($channelUrl, '[[')) ? $channelUrl : ($videoUrl !== '' ? $videoUrl : route('profil'));
    $videoTargetUrl = $videoUrl !== '' ? $videoUrl : $videoChannelUrl;
    $videoChannelExternal = str_starts_with($videoChannelUrl, 'http://') || str_starts_with($videoChannelUrl, 'https://');
    $videoIsExternal = str_starts_with($videoTargetUrl, 'http://') || str_starts_with($videoTargetUrl, 'https://');
@endphp
<section class="video-profile" id="video-profil" aria-labelledby="video-profil-title">
    <div class="wrap">
        <div class="vp-grid">
            <div class="vp-copy" data-reveal>
                <span class="vp-badge">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.53.85l10.8-6.86a1 1 0 0 0 0-1.7L9.53 4.29A1 1 0 0 0 8 5.14Z"/></svg>
                    {{ $videoBadge }}
                </span>
                <h2 id="video-profil-title">{{ $videoTitle }}</h2>
                <p class="vp-desc">{{ $videoDesc }}</p>

                <a href="{{ $videoChannelUrl }}" class="vp-channel" @if($videoChannelExternal) target="_blank" rel="noopener" @endif>
                    <span class="vp-channel-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 0 0 1.53.85l10.8-6.86a1 1 0 0 0 0-1.7L9.53 4.29A1 1 0 0 0 8 5.14Z"/></svg>
                    </span>
                    <span class="vp-channel-meta">
                        <strong>{{ $videoChannel }}</strong>
                        <small>{{ $videoCaption }}</small>
                    </span>
                </a>
            </div>

            <div class="vp-media" data-reveal style="--d: 120ms">
                @if($videoEmbed)
                    <div class="vp-frame">
                        <iframe
                            src="{{ $videoEmbed }}"
                            title="{{ $videoTitle }}"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen
                        ></iframe>
                    </div>
                @else
                    <a href="{{ $videoTargetUrl }}" class="vp-placeholder" @if($videoIsExternal) target="_blank" rel="noopener" @endif aria-label="Buka {{ $videoTitle }}">
                        <img src="/images/hero/smansa-hero-1280.webp" alt="{{ $videoTitle }}" loading="lazy" width="1280" height="720">
                        <span class="vp-placeholder-overlay">
                            <span class="vp-play-btn" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 0 0 1.53.85l10.8-6.86a1 1 0 0 0 0-1.7L9.53 4.29A1 1 0 0 0 8 5.14Z"/></svg>
                            </span>
                            <span class="vp-placeholder-chip">
                                {{ $videoIsExternal ? 'Tonton di YouTube' : 'Lihat Profil Sekolah' }}
                            </span>
                        </span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
@endif

<!-- Sambutan Kepala Sekolah -->
@php
    $principalPhoto = trim((string) ($stats['principal_photo'] ?? '')) ?: '/images/kepala-sekolah.webp';
    $principalQuote = trim((string) ($stats['principal_quote'] ?? '')) ?: config('sekolah.kepala_sekolah.draf_kutipan');
    $principalName = trim((string) ($stats['principal_name'] ?? '')) ?: config('sekolah.kepala_sekolah.nama');
    $principalRole = trim((string) ($stats['principal_role'] ?? '')) ?: config('sekolah.kepala_sekolah.jabatan');
@endphp
<section class="welcome welcome-principal">
    <div class="wrap">
        <figure data-reveal>
            <img src="{{ $principalPhoto }}" alt="Foto {{ $principalName }}, {{ $principalRole }}" loading="lazy" width="800" height="1427">
        </figure>
        <div data-reveal style="--d: 120ms">
            <span class="eyebrow eyebrow-type" data-typewriter="Sambutan Kepala Sekolah" aria-label="Sambutan Kepala Sekolah">
                <span class="type-text">Sambutan Kepala Sekolah</span><span class="type-cursor" aria-hidden="true"></span>
            </span>
            <blockquote class="quote-type" data-typewriter="“{{ $principalQuote }}”" data-typewriter-speed="34" data-typewriter-once="1" aria-label="“{{ $principalQuote }}”">
                <span class="type-text">“{{ $principalQuote }}”</span><span class="type-cursor" aria-hidden="true"></span>
            </blockquote>
            <cite>{{ $principalName }}<span>{{ $principalRole }}</span></cite>
            <a href="{{ route('profil') }}#pimpinan" class="btn btn-ink" style="margin-top:24px">Baca profil &amp; sambutan lengkap</a>
        </div>
    </div>
</section>

<!-- Prestasi (Vue Filterable Component) + Agenda -->
<section id="prestasi">
    <div class="wrap two">
        <div>
            <div class="head" data-reveal>
                <h2>Prestasi terbaru</h2>
                <a href="{{ route('prestasi') }}" class="more-link">Semua prestasi &rarr;</a>
            </div>
            <!-- Vue 3 Interactive Achievement Filter Island -->
            <div
                id="vue-achievement-board" data-reveal
                data-prop-initial-achievements='@json($achievements)'
                data-prop-limit="5"
            >@include('partials.achievement-list', ['achievements' => $achievements->take(5)])</div>
        </div>

        <div id="agenda">
            <div class="head" data-reveal>
                <h2>Agenda</h2>
                <a href="{{ route('pengumuman') }}#kalender" class="more-link">Kalender &rarr;</a>
            </div>
            <div data-reveal style="--d: 120ms">
                @include('partials.agenda-list', ['agendas' => $agendas, 'compact' => true])
            </div>
        </div>
    </div>
</section>

<!-- Galeri Kegiatan (Vue 3 Filterable Lightbox Component) -->
<section id="galeri" style="padding-top:0">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <h2>Galeri kegiatan</h2>
                <p class="lead">Klik foto untuk memperbesar dan melihat cerita di balik setiap kegiatan Smansa.</p>
            </div>
            <a href="{{ route('ekskul') }}" class="more-link">Kegiatan siswa &rarr;</a>
        </div>

        <div
            id="vue-gallery-lightbox" data-reveal
            data-prop-initial-galleries='@json($galleries)'
        ><div class="gallery">@foreach($galleries as $g)<figure class="{{ $g->grid_class }}"><img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy" width="800" height="600"><figcaption>{{ $g->title }}</figcaption></figure>@endforeach</div></div>
    </div>
</section>

<!-- SPMB CTA Band -->
<section class="spmb" id="spmb">
    <div class="wrap">
        <div data-reveal>
            <h2>Mau jadi bagian dari Smansa?</h2>
            <p>Semua informasi SPMB ada di satu tempat: jalur, kuota, simulasi rekomendasi jalur, dan persyaratan. Ada pertanyaan? Panitia siap membantu lewat WhatsApp.</p>
            <div class="spmb-actions">
                <a href="{{ route('spmb') }}" class="btn btn-ink">Buka panduan &amp; simulasi SPMB</a>
                <a href="{{ \App\Support\Sekolah::waUrl('spmb') }}" target="_blank" rel="noopener" class="btn btn-wa">Tanya via WhatsApp<span class="sr-only"> (membuka WhatsApp)</span></a>
            </div>
        </div>
        <ol class="steps" data-reveal style="--d: 150ms">
            <li>Pilih jalur: domisili, afirmasi, prestasi, atau mutasi</li>
            <li>Siapkan dokumen dan daftar di spmbjatim.net</li>
            <li>Pantau pengumuman dan lakukan daftar ulang</li>
        </ol>
    </div>
</section>
@endsection
