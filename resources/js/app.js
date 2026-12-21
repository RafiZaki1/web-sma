import { createApp } from 'vue';
import { initForms } from './forms';

// Komponen dimuat terpisah (code splitting): halaman hanya mengunduh island yang dipakainya.
const islands = {
    '#vue-portal-search': () => import('./components/PortalSearchModal.vue'),
    '#vue-news-explorer': () => import('./components/NewsExplorer.vue'),
    '#vue-achievement-board': () => import('./components/AchievementBoard.vue'),
    '#vue-gallery-lightbox': () => import('./components/GalleryLightbox.vue'),
    '#vue-spmb-simulator': () => import('./components/SpmbSimulator.vue'),
    '#vue-admin-demo': () => import('./components/AdminDemo.vue'),
    '#vue-cek-fakta': () => import('./components/factcheck/PublicPortal.vue'),
    '#vue-campus-map': () => import('./components/CampusMap2D.vue'),
    '#vue-graduation-checker': () => import('./components/GraduationChecker.vue'),
};

const mountIsland = async (selector, loader) => {
    const el = document.querySelector(selector);
    if (!el) return;
    const component = (await loader()).default;
    const props = {};
    for (const attr of el.attributes) {
        if (attr.name.startsWith('data-prop-')) {
            const propName = attr.name
                .replace('data-prop-', '')
                .replace(/-([a-z])/g, (_, c) => c.toUpperCase());
            try {
                props[propName] = JSON.parse(attr.value);
            } catch {
                props[propName] = attr.value;
            }
        }
    }
    createApp(component, props).mount(el);
};

/** Tombol terang/gelap di header. Mode awal sudah dipasang skrip di <head>. */
const initThemeToggle = () => {
    const button = document.getElementById('themeToggle');
    if (!button) return;
    const root = document.documentElement;
    const isDark = () => root.getAttribute('data-mode') === 'dark';
    const sync = () => button.setAttribute('aria-pressed', String(isDark()));
    let timer;
    button.addEventListener('click', () => {
        const mode = isDark() ? 'light' : 'dark';
        root.classList.add('theme-animating');
        clearTimeout(timer);
        timer = setTimeout(() => root.classList.remove('theme-animating'), 400);
        root.setAttribute('data-mode', mode);
        document.querySelector('meta[name="theme-color"]')?.setAttribute('content', mode === 'dark' ? '#0B111E' : '#1D4691');
        try { localStorage.setItem('smansa_theme_mode', mode); } catch {}
        sync();
    });
    sync();
};

const numberFormat = new Intl.NumberFormat('id-ID');

/** Angka statistik naik dari 0 saat terlihat (sama seperti StatCounter di JHIC). */
const countUp = (el, duration = 1600) => {
    const end = Number(el.dataset.count) || 0;
    const fmt = (v) => (el.hasAttribute('data-plain') ? String(v) : numberFormat.format(v));
    const start = performance.now();
    const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = fmt(Math.round(end * eased));
        if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
};

const initMotion = () => {
    const header = document.querySelector('header');
    if (header) {
        const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    const revealEls = document.querySelectorAll('[data-reveal]');
    const counters = document.querySelectorAll('[data-count]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Tanpa dukungan animasi: konten sudah tampil apa adanya (CSS tidak menyembunyikan apa pun).
    if (reduceMotion || !('IntersectionObserver' in window)) return;

    // Elemen yang sudah terlihat saat halaman dibuka langsung ditampilkan; sisanya muncul saat digulir.
    document.documentElement.classList.add('js-reveal');

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach((el) => revealObserver.observe(el));

    // Angka asli sudah ada di HTML; hitung naik hanya tambahan dan dimulai dari 0 tepat saat terlihat.
    const countObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            countUp(entry.target);
            countObserver.unobserve(entry.target);
        });
    }, { threshold: 0.4 });
    counters.forEach((el) => countObserver.observe(el));
};

/** Gambar yang gagal dimuat (tautan luar mati, file terhapus) diganti logo sekolah. */
const useFallbackImage = (img) => {
    if (img.dataset.fallback) return;
    img.dataset.fallback = '1';
    img.removeAttribute('srcset');
    img.classList.add('is-placeholder');
    img.src = '/images/logo-smansa.webp';
};
document.addEventListener('error', (event) => {
    if (event.target instanceof HTMLImageElement) useFallbackImage(event.target);
}, true);

document.addEventListener('DOMContentLoaded', () => {
    // Gambar yang sudah gagal sebelum skrip ini jalan tidak memicu event lagi.
    document.querySelectorAll('img[src]').forEach((img) => {
        if (img.complete && img.naturalWidth === 0) useFallbackImage(img);
    });
    // Pastikan halaman selalu dimuat dari paling atas tanpa auto-scroll ke tengah halaman.
    Promise.all(Object.entries(islands).map(([selector, loader]) => mountIsland(selector, loader)));

    initMotion();
    initThemeToggle();

    // Filter kategori (dipakai di grid ekstrakurikuler)
    document.querySelectorAll('[data-filter-for]').forEach((bar) => {
        const grid = document.getElementById(bar.dataset.filterFor);
        if (!grid) return;
        bar.addEventListener('click', (event) => {
            const btn = event.target.closest('[data-filter]');
            if (!btn) return;
            const value = btn.dataset.filter;
            bar.querySelectorAll('[data-filter]').forEach((b) => {
                const on = b === btn;
                b.classList.toggle('active', on);
                b.setAttribute('aria-pressed', String(on));
            });
            grid.querySelectorAll('[data-category]').forEach((card) => {
                const show = value === '*' || card.dataset.category === value;
                card.hidden = !show;
                if (show) card.classList.add('is-visible');
            });
        });
    });

    // Tab PPID: tanpa JS semua panel tampil berurutan; dengan JS jadi tab yang bisa dipakai keyboard.
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const list = root.querySelector('[role="tablist"]');
        const tabs = [...root.querySelectorAll('[role="tab"]')];
        const panels = tabs.map((t) => document.getElementById(t.getAttribute('aria-controls')));
        if (!list || !tabs.length) return;
        const select = (i, focus = false) => {
            tabs.forEach((t, j) => {
                t.setAttribute('aria-selected', String(i === j));
                t.tabIndex = i === j ? 0 : -1;
                panels[j].hidden = i !== j;
            });
            if (focus) tabs[i].focus();
        };
        list.hidden = false;
        root.classList.add('is-enhanced');
        tabs.forEach((t, i) => {
            t.addEventListener('click', () => {
                select(i);
                // Simpan tab aktif di URL agar bisa dibagikan, tanpa melompat ke panel.
                history.replaceState(null, '', `#${panels[i].id}`);
            });
            t.addEventListener('keydown', (e) => {
                const keys = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 };
                if (!(e.key in keys)) return;
                e.preventDefault();
                select((keys[e.key] + tabs.length) % tabs.length, true);
            });
        });
        const fromQuery = () => {
            const k = new URLSearchParams(window.location.search).get('kelompok');
            return k ? panels.findIndex((p) => p && p.id === k) : -1;
        };
        const fromHash = () => panels.findIndex((p) => p && `#${p.id}` === window.location.hash);
        const initialTab = fromQuery();
        select(initialTab >= 0 ? initialTab : Math.max(0, fromHash()));
        window.addEventListener('hashchange', () => {
            const i = fromHash();
            if (i >= 0) select(i);
        });
    });

    initForms();

    // Dialog demo (E-Learning, CBT): <dialog> native menangani fokus dan tombol Esc.
    document.querySelectorAll('[data-open-dialog]').forEach((btn) => {
        const dialog = document.getElementById(btn.dataset.openDialog);
        if (!dialog || typeof dialog.showModal !== 'function') return;
        btn.addEventListener('click', () => dialog.showModal());
        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) dialog.close();
        });
        dialog.addEventListener('close', () => btn.focus());
    });

    // Submenu header: klik menu induk yang punya submenu selalu membuka/tutup dropdown (tidak langsung redirect)
    const subItems = [...document.querySelectorAll('.has-sub')];
    const closeAllSubs = (except = null) => {
        subItems.forEach((other) => {
            if (other === except) return;
            other.classList.remove('is-open');
            other.querySelector('.sub-toggle')?.setAttribute('aria-expanded', 'false');
        });
    };

    subItems.forEach((item) => {
        const trigger = item.querySelector(':scope > a');
        const btn = item.querySelector('.sub-toggle');
        if (!btn) return;

        const toggle = (e) => {
            if (e) e.preventDefault();
            const willOpen = !item.classList.contains('is-open');
            closeAllSubs(item);
            item.classList.toggle('is-open', willOpen);
            btn.setAttribute('aria-expanded', String(willOpen));
        };

        trigger?.addEventListener('click', toggle);
        btn.addEventListener('click', toggle);

        item.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                item.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
                (trigger || btn).focus();
            }
        });
        document.addEventListener('click', (e) => {
            if (!item.contains(e.target)) {
                item.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    });

    // Checkbox anonim: sembunyikan kolom identitas
    document.querySelectorAll('[data-toggle-target]').forEach((box) => {
        const target = document.querySelector(box.dataset.toggleTarget);
        if (!target) return;
        const sync = () => { target.hidden = box.checked; };
        box.addEventListener('change', sync);
        sync();
    });

    // Pesan error formulir: pindahkan fokus agar pengguna pembaca layar langsung tahu
    const alertBox = document.querySelector('[data-autofocus]');
    if (alertBox) alertBox.focus();

    // Tombol jeda untuk teks berjalan (WCAG 2.2.2)
    document.querySelectorAll('[data-marquee] .marquee-pause').forEach((btn) => {
        const box = btn.closest('[data-marquee]');
        btn.addEventListener('click', () => {
            const paused = box.classList.toggle('is-paused');
            btn.setAttribute('aria-pressed', String(paused));
            btn.setAttribute('aria-label', (paused ? 'Lanjutkan' : 'Jeda') + btn.getAttribute('aria-label').replace(/^(Jeda|Lanjutkan)/, ''));
        });
    });

    // Mobile drawer menu toggle + dropdown accordion
    const burgerBtn = document.getElementById('burgerBtn');
    const mobileNav = document.getElementById('mobileNav');
    if (burgerBtn && mobileNav) {
        const mobileGroups = [...mobileNav.querySelectorAll('.mobile-group')];
        const closeMobileGroups = (except = null) => {
            mobileGroups.forEach((group) => {
                if (group === except) return;
                group.classList.remove('is-open');
                group.querySelector('.mobile-drop-toggle')?.setAttribute('aria-expanded', 'false');
                const sub = group.querySelector('.mobile-sub');
                if (sub) sub.hidden = true;
            });
        };

        burgerBtn.addEventListener('click', () => {
            const isOpen = mobileNav.classList.toggle('open');
            burgerBtn.setAttribute('aria-expanded', String(isOpen));
            if (!isOpen) closeMobileGroups();
        });

        mobileGroups.forEach((group) => {
            const toggleBtn = group.querySelector('.mobile-drop-toggle');
            const sub = group.querySelector('.mobile-sub');
            if (!toggleBtn || !sub) return;
            toggleBtn.addEventListener('click', () => {
                const willOpen = sub.hidden;
                closeMobileGroups(group);
                group.classList.toggle('is-open', willOpen);
                toggleBtn.setAttribute('aria-expanded', String(willOpen));
                sub.hidden = !willOpen;
            });
        });

        mobileNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileNav.classList.remove('open');
                burgerBtn.setAttribute('aria-expanded', 'false');
                closeMobileGroups();
            });
        });
    }
});
