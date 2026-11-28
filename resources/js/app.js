import './bootstrap';
import { createApp } from 'vue';
import PortalSearchModal from './components/PortalSearchModal.vue';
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

    if (reduceMotion || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach((el) => revealObserver.observe(el));

    const countObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            countUp(entry.target);
            countObserver.unobserve(entry.target);
        });
    }, { threshold: 0.4 });
    counters.forEach((el) => {
        el.textContent = '0';
        countObserver.observe(el);
    });
};

document.addEventListener('DOMContentLoaded', () => {
    mountIsland('#vue-portal-search', PortalSearchModal);
    mountIsland('#vue-news-explorer', NewsExplorer);
    mountIsland('#vue-achievement-board', AchievementBoard);
    mountIsland('#vue-gallery-lightbox', GalleryLightbox);
    mountIsland('#vue-spmb-simulator', SpmbSimulator);

    initMotion();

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
