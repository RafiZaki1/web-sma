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

document.addEventListener('DOMContentLoaded', () => {
    mountIsland('#vue-portal-search', PortalSearchModal);
    mountIsland('#vue-news-explorer', NewsExplorer);
    mountIsland('#vue-achievement-board', AchievementBoard);
    mountIsland('#vue-gallery-lightbox', GalleryLightbox);
    mountIsland('#vue-spmb-simulator', SpmbSimulator);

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
