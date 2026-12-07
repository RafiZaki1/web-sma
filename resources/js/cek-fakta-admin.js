import { createApp } from 'vue';
import AdminApp from './components/factcheck/AdminApp.vue';

const el = document.getElementById('vue-cek-fakta-admin');
if (el) {
    createApp(AdminApp, {
        csrf: el.dataset.csrf,
        categories: JSON.parse(el.dataset.categories),
    }).mount(el);
}
