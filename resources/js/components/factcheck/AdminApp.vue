<template>
    <div class="cf space-y-5">
        <header>
            <h1 class="text-2xl font-extrabold">Cek Fakta &amp; Moderasi</h1>
            <p class="mt-1 text-sm text-fg-muted">Tinjau laporan publik, terbitkan klarifikasi, dan atur penyaring kiriman.</p>
        </header>

        <div class="grid grid-cols-2 gap-1 border-0 border-b border-solid border-line sm:flex" role="tablist" aria-label="Bagian moderasi">
            <button
                v-for="(item, index) in tabs" :id="`tab-${item.key}`" :key="item.key" ref="buttons" type="button" role="tab"
                class="-mb-px min-h-11 border-0 border-b-2 border-solid px-2 text-sm font-semibold sm:whitespace-nowrap sm:px-3"
                :class="tab === item.key ? 'border-accent text-fg' : 'border-transparent text-fg-muted'"
                :aria-selected="tab === item.key" :aria-controls="`panel-${item.key}`" :tabindex="tab === item.key ? 0 : -1"
                @click="tab = item.key" @keydown="onKey($event, index)"
            >
                {{ item.label }}
                <span v-if="item.key === 'queue' && pending > 0" class="ml-1.5 rounded-md border border-solid border-amber-200 bg-amber-50 px-1.5 text-xs text-amber-800">{{ pending }}<span class="sr-only"> menunggu</span></span>
            </button>
        </div>

        <div :id="`panel-${tab}`" role="tabpanel" :aria-labelledby="`tab-${tab}`">
            <AdminQueue v-if="tab === 'queue'" :categories="categories" :api="api" @pending="pending = $event" />
            <AdminBlocklist v-else-if="tab === 'words'" key="words" kind="words" :api="api" />
            <AdminBlocklist v-else-if="tab === 'domains'" key="domains" kind="domains" :api="api" />
            <AdminLogs v-else :api="api" />
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import AdminBlocklist from './AdminBlocklist.vue';
import AdminLogs from './AdminLogs.vue';
import AdminQueue from './AdminQueue.vue';
import { createApi } from './api';

const props = defineProps({
    csrf: { type: String, required: true },
    categories: { type: Object, required: true },
});

const api = createApi(props.csrf);
const tabs = [
    { key: 'queue', label: 'Antrean & Klarifikasi' },
    { key: 'words', label: 'Kata Terlarang' },
    { key: 'domains', label: 'Domain Terblokir' },
    { key: 'logs', label: 'Log Moderasi' },
];
const tab = ref('queue');
const pending = ref(0);
const buttons = ref([]);

const onKey = (event, index) => {
    const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
    if (!step) return;
    event.preventDefault();
    const next = (index + step + tabs.length) % tabs.length;
    tab.value = tabs[next].key;
    buttons.value[next].focus();
};
</script>
