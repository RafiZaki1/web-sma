<template>
    <div class="cf">
        <Teleport to="#cf-cta">
            <a href="#daftar-klarifikasi" class="no-underline lg:hidden" :class="btn">Lihat klarifikasi</a>
        </Teleport>

        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-[minmax(0,1fr)_24rem] lg:gap-8">
            <ReportPanel :categories="categories" :demo="demo" :api="api" />

            <div id="daftar-klarifikasi" role="region" class="min-w-0 scroll-mt-24" aria-labelledby="cf-list-title">
                <h2 id="cf-list-title" class="mb-3 text-xl font-bold leading-snug text-fg">Klarifikasi terbit</h2>
                <div class="flex flex-col gap-3">
                    <div>
                        <label for="cf-search" class="sr-only">Cari klarifikasi</label>
                        <input id="cf-search" v-model="search" type="search" maxlength="100" placeholder="Cari judul atau isi klaim" :class="inputLarge">
                    </div>
                    <div class="grid grid-cols-2 gap-1 rounded-lg border border-solid border-line bg-subtle p-1 sm:flex sm:self-start lg:grid lg:self-stretch" role="group" aria-label="Saring menurut status">
                        <button
                            v-for="option in filters" :key="option.value" type="button"
                            class="min-h-11 rounded-md px-3 text-sm font-semibold"
                            :class="status === option.value ? 'bg-surface text-fg ring-1 ring-line' : 'text-fg-muted'"
                            :aria-pressed="status === option.value"
                            @click="status = option.value"
                        >{{ option.label }}</button>
                    </div>
                </div>

                <p class="sr-only" aria-live="polite">{{ loading ? 'Memuat klarifikasi' : `${meta?.total ?? 0} klarifikasi ditemukan` }}</p>

                <div v-if="error" role="alert" class="mt-6 rounded-xl border border-solid border-rose-200 bg-rose-50 p-5 text-sm text-rose-800">
                    <p>{{ error }}</p>
                    <button type="button" class="mt-3" :class="btn" @click="load(page)">Coba lagi</button>
                </div>
                <p v-else-if="loading && !rows.length" class="mt-8 text-sm text-fg-muted">Memuat klarifikasi...</p>
                <div v-else-if="!rows.length" class="mt-6 rounded-xl border border-dashed border-line bg-subtle p-8 text-center">
                    <p class="font-semibold">{{ search || status ? 'Tidak ada klarifikasi yang cocok' : 'Belum ada klarifikasi yang terbit' }}</p>
                    <p class="mt-1 text-sm text-fg-muted">{{ search || status ? 'Ubah kata pencarian atau pilih status "Semua".' : 'Menemukan kabar yang meragukan? Laporkan lewat formulir di halaman ini.' }}</p>
                </div>

                <ul v-else class="mt-6 divide-y divide-line overflow-hidden rounded-xl border border-solid border-line bg-surface" :aria-busy="loading">
                    <li v-for="item in rows" :id="`klarifikasi-${item.id}`" :key="item.id" class="scroll-mt-24">
                        <button type="button" class="block w-full px-5 py-4 text-left hover:bg-subtle" :aria-expanded="openId === item.id" :aria-controls="`isi-${item.id}`" @click="toggle(item)">
                            <span class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-fg-muted">
                                <Badge :tone="statuses[item.status].tone">{{ statuses[item.status].label }}</Badge>
                                <span v-if="item.kategori">{{ categories[item.kategori] }}</span>
                                <time :datetime="item.published_at">{{ formatDate(item.published_at) }}</time>
                            </span>
                            <span class="mt-2 block text-base font-bold leading-snug wrap-anywhere">{{ item.title }}</span>
                            <span v-if="openId !== item.id" class="mt-1 line-clamp-2 text-sm text-fg-muted wrap-anywhere">{{ item.claim }}</span>
                        </button>
                        <div v-if="openId === item.id" :id="`isi-${item.id}`" class="space-y-5 px-5 pb-5">
                            <div>
                                <h3 class="text-sm font-semibold text-fg-muted">Klaim yang beredar</h3>
                                <p class="mt-1 whitespace-pre-line text-base wrap-anywhere">{{ item.claim }}</p>
                            </div>
                            <div class="rounded-lg border border-solid border-line bg-subtle p-4">
                                <h3 class="text-sm font-semibold text-fg-muted">Hasil pemeriksaan</h3>
                                <p class="mt-1 whitespace-pre-line text-base wrap-anywhere">{{ item.verdict_explanation }}</p>
                            </div>
                            <div v-if="item.source_url">
                                <!-- Link dari laporan bisa berbahaya, jadi tidak pernah dibuat bisa diklik. -->
                                <template v-if="item.source === 'ADMIN'">
                                    <h3 class="text-sm font-semibold text-fg-muted">Sumber rujukan</h3>
                                    <a :href="item.source_url" target="_blank" rel="noopener noreferrer nofollow" class="mt-1 block text-sm underline wrap-anywhere">{{ item.source_url }}</a>
                                </template>
                                <template v-else>
                                    <h3 class="text-sm font-semibold text-fg-muted">Tautan yang diperiksa</h3>
                                    <p class="mt-1 font-mono text-sm wrap-anywhere">{{ item.source_url }}</p>
                                    <p class="mt-1 text-xs text-fg-muted">Sengaja tidak bisa diklik. Jangan buka atau sebarkan bila belum yakin aman.</p>
                                </template>
                            </div>
                        </div>
                    </li>
                </ul>

                <div class="mt-4"><Pager :meta="meta" @change="turnPage" /></div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import Badge from './Badge.vue';
import Pager from './Pager.vue';
import ReportPanel from './ReportPanel.vue';
import { createApi, errorMessage, query } from './api';
import { btn, formatDate, inputLarge, statuses } from './ui';

defineProps({
    categories: { type: Object, required: true },
    demo: { type: Boolean, default: false },
});

const api = createApi(document.querySelector('meta[name="csrf-token"]')?.content || '');
const filters = [{ value: '', label: 'Semua' }, ...Object.entries(statuses).map(([value, s]) => ({ value, label: s.label }))];

const search = ref('');
const status = ref('');
const page = ref(1);
const items = ref([]);
const meta = ref(null);
const loading = ref(true);
const error = ref('');
const openId = ref(null);
const linked = ref(null);

// Klarifikasi dari tautan bisa berada di luar halaman daftar ini, jadi ditaruh paling atas.
const rows = computed(() => (linked.value && !items.value.some((item) => item.id === linked.value.id)
    ? [linked.value, ...items.value]
    : items.value));

let sequence = 0;
const load = async (target = 1) => {
    const current = ++sequence;
    page.value = target;
    loading.value = true;
    error.value = '';
    try {
        const response = await api('GET', `/api/fact-checks${query({ search: search.value.trim(), status: status.value, page: target })}`);
        if (current !== sequence) return; // jawaban lama diabaikan
        items.value = response.data;
        meta.value = response.meta;
    } catch (e) {
        if (current === sequence) error.value = errorMessage(e);
    } finally {
        if (current === sequence) loading.value = false;
    }
};

let timer = null;
watch(search, () => {
    clearTimeout(timer);
    timer = setTimeout(() => turnPage(1), 350);
});
watch(status, () => turnPage(1));

const turnPage = (target) => {
    linked.value = null;
    load(target);
};

// #klarifikasi-<id> membuat satu klarifikasi bisa dibagikan.
const toggle = (item) => {
    openId.value = openId.value === item.id ? null : item.id;
    history.replaceState(null, '', openId.value ? `#klarifikasi-${item.id}` : window.location.pathname);
};

onMounted(async () => {
    const id = window.location.hash.match(/^#klarifikasi-([0-9a-f-]{36})$/i)?.[1];
    const listed = load();
    if (!id) return;
    try {
        const { data } = await api('GET', `/api/fact-checks/${id}`);
        await listed;
        linked.value = data;
        openId.value = data.id;
        await nextTick();
        document.getElementById(`klarifikasi-${data.id}`)?.scrollIntoView();
    } catch (e) {
        error.value = errorMessage(e);
    }
});
</script>
