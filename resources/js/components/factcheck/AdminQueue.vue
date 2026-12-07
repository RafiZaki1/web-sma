<template>
    <div class="space-y-4">
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
            <input v-model="filters.search" type="search" maxlength="100" placeholder="Cari judul atau klaim" aria-label="Cari judul atau klaim" class="col-span-2 sm:max-w-56" :class="input">
            <select v-model="filters.state" aria-label="Status tayang" :class="inputAuto">
                <option value="all">Semua</option>
                <option value="pending">Antrean</option>
                <option value="published">Tayang</option>
            </select>
            <select v-model="filters.status" aria-label="Hasil pemeriksaan" :class="inputAuto">
                <option value="">Semua hasil</option>
                <option v-for="(s, value) in statuses" :key="value" :value="value">{{ s.label }}</option>
            </select>
            <select v-model="filters.source" aria-label="Asal data" :class="inputAuto">
                <option value="">Semua asal</option>
                <option value="REPORT">Laporan publik</option>
                <option value="ADMIN">Dibuat admin</option>
            </select>
            <button type="button" class="sm:ml-auto" :class="btnPrimary" @click="openDrawer(null)">Tambah klarifikasi</button>
        </div>

        <p v-if="error" role="alert" class="rounded-lg border border-solid border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-800">{{ error }}</p>

        <div class="overflow-x-auto rounded-xl border border-solid border-line bg-surface">
            <table class="cf-stack w-full border-collapse sm:min-w-[46rem]" :aria-busy="loading">
                <thead class="bg-subtle">
                    <tr>
                        <th :class="th">Laporan</th>
                        <th :class="th">Jumlah Pelapor</th>
                        <th :class="th">Risiko Link</th>
                        <th :class="th">Hasil</th>
                        <th :class="th">Tayang</th>
                        <th :class="th">Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in rows" :key="row.id" class="hover:bg-subtle">
                        <td :class="td">
                            <button type="button" class="min-h-11 max-w-sm text-left font-semibold text-fg hover:underline wrap-anywhere" @click="openDrawer(row.id)">{{ row.title }}</button>
                            <p class="mt-0.5 text-xs text-fg-muted">{{ row.source === 'ADMIN' ? 'Dibuat admin' : categories[row.kategori] || 'Laporan publik' }}</p>
                        </td>
                        <td data-label="Jumlah pelapor" :class="td"><Badge :tone="row.report_count > 1 ? tones.rose : tones.zinc">{{ row.report_count }}</Badge></td>
                        <td data-label="Risiko link" :class="td">
                            <Badge v-if="!row.source_url && !row.link_risk_note" :tone="tones.zinc">Tanpa link</Badge>
                            <span v-else :title="row.link_risk_note || undefined" :tabindex="row.link_risk_note ? 0 : undefined" :aria-label="row.link_risk_note ? `${risks[row.link_risk].label}: ${row.link_risk_note}` : undefined">
                                <Badge :tone="risks[row.link_risk].tone">{{ risks[row.link_risk].label }}{{ row.link_risk_note ? ' (i)' : '' }}</Badge>
                            </span>
                        </td>
                        <td data-label="Hasil" :class="td"><Badge :tone="statuses[row.status].tone">{{ statuses[row.status].label }}</Badge></td>
                        <td data-label="Tayang" :class="td">{{ row.published_at ? 'Ya' : 'Belum' }}</td>
                        <td data-label="Masuk" class="whitespace-nowrap text-fg-muted" :class="td">{{ formatDate(row.created_at) }}</td>
                    </tr>
                    <tr v-if="!rows.length">
                        <td colspan="6" class="text-center text-fg-muted" :class="td">{{ loading ? 'Memuat data...' : 'Tidak ada data untuk saringan ini.' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pager :meta="meta" @change="load" />

        <ReviewDrawer :open="drawerOpen" :id="drawerId" :categories="categories" :api="api" @close="drawerOpen = false" @changed="load(meta?.current_page || 1)" />
    </div>
</template>

<script setup>
import { onMounted, reactive, ref, watch } from 'vue';
import Badge from './Badge.vue';
import Pager from './Pager.vue';
import ReviewDrawer from './ReviewDrawer.vue';
import { errorMessage, query } from './api';
import { btnPrimary, formatDate, input, inputAuto, risks, statuses, td, th, tones } from './ui';

const props = defineProps({
    categories: { type: Object, required: true },
    api: { type: Function, required: true },
});
const emit = defineEmits(['pending']);

const filters = reactive({ search: '', state: 'all', status: '', source: '' });
const rows = ref([]);
const meta = ref(null);
const loading = ref(true);
const error = ref('');
const drawerOpen = ref(false);
const drawerId = ref(null);

let sequence = 0;
const load = async (page = 1) => {
    const current = ++sequence;
    loading.value = true;
    error.value = '';
    try {
        const response = await props.api('GET', `/api/admin/fact-checks${query({ ...filters, page })}`);
        if (current !== sequence) return;
        // Halaman terakhir bisa kosong setelah menghapus: mundur satu halaman.
        if (!response.data.length && page > 1) {
            load(page - 1);
            return;
        }
        rows.value = response.data;
        meta.value = response.meta;
        emit('pending', response.meta.pending_count);
    } catch (e) {
        if (current === sequence) error.value = errorMessage(e);
    } finally {
        if (current === sequence) loading.value = false;
    }
};

const openDrawer = (id) => {
    drawerId.value = id;
    drawerOpen.value = true;
};

let timer = null;
watch(() => filters.search, () => {
    clearTimeout(timer);
    timer = setTimeout(() => load(1), 350);
});
watch(() => [filters.state, filters.status, filters.source], () => load(1));

onMounted(() => {
    load();
    // Tautan dari email notifikasi: /admin/cek-fakta?laporan=<id>
    const id = new URLSearchParams(window.location.search).get('laporan');
    if (id && /^[0-9a-f-]{36}$/i.test(id)) openDrawer(id);
});
</script>
