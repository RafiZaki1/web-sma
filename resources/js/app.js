import './bootstrap';
import { createApp } from 'vue';
import PortalSearchModal from './components/PortalSearchModal.vue';
import ThemeSwitcher from './components/ThemeSwitcher.vue';
import NewsExplorer from './components/NewsExplorer.vue';
import AchievementBoard from './components/AchievementBoard.vue';
import GalleryLightbox from './components/GalleryLightbox.vue';
import SpmbSimulator from './components/SpmbSimulator.vue';

const mountIsland = (selector, component) => {
    const el = document.querySelector(selector);
    if (!el) return;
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

document.addEventListener('DOMContentLoaded', () => {
    mountIsland('#vue-portal-search', PortalSearchModal);
    mountIsland('#vue-theme-switcher', ThemeSwitcher);
    mountIsland('#vue-news-explorer', NewsExplorer);
    mountIsland('#vue-achievement-board', AchievementBoard);
    mountIsland('#vue-gallery-lightbox', GalleryLightbox);
    mountIsland('#vue-spmb-simulator', SpmbSimulator);

    initMotion();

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
            t.addEventListener('click', () => select(i));
            t.addEventListener('keydown', (e) => {
                const keys = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 };
                if (!(e.key in keys)) return;
                e.preventDefault();
                select((keys[e.key] + tabs.length) % tabs.length, true);
            });
        });
        select(0);
    });

    // Submenu header (hover/fokus sudah lewat CSS; tombol untuk layar sentuh & keyboard)
    document.querySelectorAll('.has-sub').forEach((item) => {
        const btn = item.querySelector('.sub-toggle');
        if (!btn) return;
        btn.addEventListener('click', () => {
            const open = item.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', String(open));
        });
        item.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                item.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
                btn.focus();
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

    // Mobile drawer menu toggle
    const burgerBtn = document.getElementById('burgerBtn');
    const mobileNav = document.getElementById('mobileNav');
    if (burgerBtn && mobileNav) {
        burgerBtn.addEventListener('click', () => {
            const isOpen = mobileNav.classList.toggle('open');
            burgerBtn.setAttribute('aria-expanded', String(isOpen));
        });
    }
});
