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
            if (y > 0) requestAnimationFrame(() => window.scrollTo(0, y));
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
