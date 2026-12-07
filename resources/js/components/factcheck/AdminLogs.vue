<template>
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <select v-model="reason" aria-label="Saring kode alasan" :class="inputAuto">
                <option value="">Semua alasan</option>
                <option v-for="code in codes" :key="code" :value="code">{{ code }}</option>
            </select>
            <p class="text-sm text-fg-muted">Hanya baca. Teks lengkap pengirim tidak disimpan.</p>
        </div>

        <p v-if="error" role="alert" class="rounded-lg border border-solid border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-800">{{ error }}</p>

        <div class="overflow-x-auto rounded-xl border border-solid border-line bg-surface">
            <table class="cf-stack w-full border-collapse sm:min-w-[40rem]">
                <thead class="bg-subtle">
                    <tr>
                        <th :class="th">Waktu</th>
                        <th :class="th">Kolom</th>
                        <th :class="th">Putusan</th>
                        <th :class="th">Kode alasan</th>
                        <th :class="th">Istilah cocok</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in rows" :key="row.id">
                        <td data-label="Waktu" class="whitespace-nowrap" :class="td">{{ formatTime(row.created_at) }}</td>
                        <td data-label="Kolom" :class="td">{{ row.field }}</td>
                        <td data-label="Putusan" :class="td"><Badge :tone="row.verdict === 'BLOCKED' ? tones.rose : tones.amber">{{ row.verdict === 'BLOCKED' ? 'Ditolak' : 'Ditandai' }}</Badge></td>
                        <td data-label="Kode alasan" class="font-mono" :class="td">{{ row.reason_code }}</td>
                        <td data-label="Istilah cocok" class="font-mono wrap-anywhere" :class="td">{{ row.matched_term || '-' }}</td>
                    </tr>
                    <tr v-if="!rows.length">
                        <td colspan="5" class="text-center text-fg-muted" :class="td">{{ loading ? 'Memuat data...' : 'Belum ada kiriman yang ditolak atau ditandai.' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pager :meta="meta" @change="load" />
    </div>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue';
import Badge from './Badge.vue';
import Pager from './Pager.vue';
import { errorMessage, query } from './api';
import { formatTime, inputAuto, td, th, tones } from './ui';

const props = defineProps({ api: { type: Function, required: true } });

const reason = ref('');
const codes = ref([]);
const rows = ref([]);
const meta = ref(null);
const loading = ref(true);
const error = ref('');

const load = async (page = 1) => {
    loading.value = true;
    error.value = '';
    try {
        const response = await props.api('GET', `/api/admin/moderation-logs${query({ reason_code: reason.value, page })}`);
        rows.value = response.data;
        meta.value = response.meta;
        codes.value = response.meta.reason_codes;
    } catch (e) {
        error.value = errorMessage(e);
    } finally {
        loading.value = false;
    }
};

watch(reason, () => load(1));
onMounted(() => load());
</script>
