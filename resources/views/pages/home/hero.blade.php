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
        $stampLink = \App\Support\Sekolah::activeHeroStampLink();
        $stampUrl = $stampLink['url'] ?? null;
        $stampExternal = $stampUrl && preg_match('#^https?://#i', $stampUrl);
    @endphp
    @if($stampUrl)
    <a href="{{ $stampUrl }}" @if($stampExternal) target="_blank" rel="noopener" @endif class="stamp" aria-label="{{ trim($stampTop.' '.$stampMain.' '.$stampBottom) }}">
        <small>{{ $stampTop }}</small>
        <strong>{!! nl2br(e(preg_replace('/\s+/', "\n", $stampMain, 1))) !!}</strong>
        <em>{{ $stampBottom }}</em>
    </a>
    @else
    <div class="stamp" role="note" aria-label="{{ trim($stampTop.' '.$stampMain.' '.$stampBottom) }}" style="cursor:default">
        <small>{{ $stampTop }}</small>
        <strong>{!! nl2br(e(preg_replace('/\s+/', "\n", $stampMain, 1))) !!}</strong>
        <em>{{ $stampBottom }}</em>
    </div>
    @endif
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
            <div class="hero-carousel-row">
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

    let current = 0, timer = null, pointerStartX = null, pointerDeltaX = 0;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const go = (nextIndex) => {
        current = ((nextIndex % total) + total) % total;
        track.style.transition = '';
        track.style.transform = `translate3d(-${current * 100}%, 0, 0)`;
        dots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === current);
            dot.setAttribute('aria-selected', String(i === current));
        });
        const dotsWrap = hero.querySelector('.hero-dots');
        const activeDot = dots[current];
        if (dotsWrap && activeDot) {
            dotsWrap.scrollLeft = Math.max(0, activeDot.offsetLeft - (dotsWrap.clientWidth - activeDot.offsetWidth) / 2);
        }
    };

    const stopAuto = () => { if (timer) { clearInterval(timer); timer = null; } };
    const startAuto = () => { if (!reducedMotion) { stopAuto(); timer = setInterval(() => go(current + 1), 6000); } };

    hero.querySelector('[data-hero-prev]')?.addEventListener('click', () => { go(current - 1); startAuto(); });
    hero.querySelector('[data-hero-next]')?.addEventListener('click', () => { go(current + 1); startAuto(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { go(i); startAuto(); }));

    ['mouseenter', 'focusin'].forEach((ev) => hero.addEventListener(ev, stopAuto));
    ['mouseleave', 'focusout'].forEach((ev) => hero.addEventListener(ev, startAuto));

    hero.addEventListener('pointerdown', (e) => {
        if (e.target.closest('a, button')) return;
        pointerStartX = e.clientX; pointerDeltaX = 0; stopAuto(); track.style.transition = 'none';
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
        pointerStartX = null; pointerDeltaX = 0; startAuto();
    };
    hero.addEventListener('pointerup', finishDrag);
    hero.addEventListener('pointercancel', finishDrag);
    document.addEventListener('visibilitychange', () => document.hidden ? stopAuto() : startAuto());
    startAuto();
})();
</script>
@endif
