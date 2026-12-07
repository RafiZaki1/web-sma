<template>
    <div class="space-y-4">
        <form class="flex flex-wrap items-end gap-2 rounded-xl border border-solid border-line bg-surface p-4" @submit.prevent="add">
            <div class="min-w-52 flex-1">
                <label :for="`${kind}-value`" :class="label">{{ config.valueLabel }}</label>
                <input :id="`${kind}-value`" v-model="form.value" type="text" :maxlength="config.max" :placeholder="config.placeholder" required :class="input">
            </div>
            <div>
                <label :for="`${kind}-type`" :class="label">Jenis</label>
                <select :id="`${kind}-type`" v-model="form.type" :class="inputAuto">
                    <option v-for="(name, value) in config.types" :key="value" :value="value">{{ name }}</option>
                </select>
            </div>
            <div v-if="kind === 'domains'" class="min-w-52 flex-1">
                <label for="domains-note" :class="label">Keterangan (opsional)</label>
                <input id="domains-note" v-model="form.note" type="text" maxlength="255" :class="input">
            </div>
            <button type="submit" :class="btnPrimary" :disabled="busy || !form.value.trim()">Tambah</button>
        </form>

        <p v-if="error" role="alert" class="rounded-lg border border-solid border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-800">{{ error }}</p>

        <div class="overflow-x-auto rounded-xl border border-solid border-line bg-surface">
            <table class="cf-stack w-full border-collapse sm:min-w-[34rem]">
                <thead class="bg-subtle">
                    <tr>
                        <th :class="th">{{ config.valueLabel }}</th>
                        <th :class="th">Jenis</th>
                        <th :class="th">{{ kind === 'words' ? 'Aktif' : 'Asal' }}</th>
                        <th :class="th"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in rows" :key="row.id">
                        <td :class="td">
                            <span class="font-mono wrap-anywhere">{{ row[config.field] }}</span>
                            <p v-if="row.note" class="mt-0.5 text-xs text-fg-muted">{{ row.note }}</p>
                        </td>
                        <td data-label="Jenis" :class="td">
                            <select :value="row.type" :class="inputAuto" :aria-label="`Jenis ${row[config.field]}`" :disabled="busy" @change="change(row, { type: $event.target.value })">
                                <option v-for="(name, value) in config.types" :key="value" :value="value">{{ name }}</option>
                            </select>
                        </td>
                        <td :data-label="kind === 'words' ? 'Status' : 'Asal'" :class="td">
                            <label v-if="kind === 'words'" class="inline-flex min-h-11 items-center gap-2">
                                <input type="checkbox" class="size-4" :checked="row.is_active" :disabled="busy" @change="change(row, { is_active: $event.target.checked })">
                                <span>{{ row.is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </label>
                            <Badge v-else :tone="row.source === 'MANUAL' ? tones.zinc : tones.orange">{{ row.source === 'MANUAL' ? 'Manual' : 'Safe Browsing' }}</Badge>
                        </td>
                        <td class="text-right" :class="td"><button type="button" :class="btnDanger" :disabled="busy" @click="remove(row)">Hapus</button></td>
                    </tr>
                    <tr v-if="!rows.length">
                        <td colspan="4" class="text-center text-fg-muted" :class="td">{{ loading ? 'Memuat data...' : config.empty }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pager :meta="meta" @change="load" />
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import Badge from './Badge.vue';
import Pager from './Pager.vue';
import { errorMessage } from './api';
import { btnDanger, btnPrimary, input, inputAuto, label, td, th, tones } from './ui';

const props = defineProps({
    kind: { type: String, required: true }, // 'words' | 'domains'
    api: { type: Function, required: true },
});

const config = props.kind === 'words'
    ? {
        url: '/api/admin/blocked-words', field: 'word', valueLabel: 'Kata', max: 100, placeholder: 'kata atau frasa',
        types: { PROFANITY: 'Kata kasar', HARASSMENT: 'Pelecehan', OTHER: 'Lainnya' },
        empty: 'Belum ada kata terlarang. Tambahkan lewat formulir di atas.',
    }
    : {
        url: '/api/admin/blocked-domains', field: 'domain', valueLabel: 'Domain', max: 2048, placeholder: 'situs-penipu.com',
        types: { GAMBLING: 'Judi', PHISHING: 'Penipuan', OTHER: 'Lainnya' },
        empty: 'Belum ada domain terblokir. Tambahkan lewat formulir di atas.',
    };

const form = reactive({ value: '', type: Object.keys(config.types)[0], note: '' });
const rows = ref([]);
const meta = ref(null);
const loading = ref(true);
const busy = ref(false);
const error = ref('');

const load = async (page = 1) => {
    loading.value = true;
    try {
        const response = await props.api('GET', `${config.url}?page=${page}`);
        rows.value = response.data;
        meta.value = response.meta;
    } catch (e) {
        error.value = errorMessage(e);
    } finally {
        loading.value = false;
    }
};

const run = async (task) => {
    busy.value = true;
    error.value = '';
    try {
        await task();
    } catch (e) {
        error.value = errorMessage(e);
    }
    await load(meta.value?.current_page || 1);
    busy.value = false;
};

const add = () => run(async () => {
    await props.api('POST', config.url, {
        [config.field]: form.value,
        type: form.type,
        ...(props.kind === 'domains' ? { note: form.note || null } : {}),
    });
    form.value = '';
    form.note = '';
});

const change = (row, data) => run(() => props.api('PUT', `${config.url}/${row.id}`, data));

const remove = (row) => {
    if (!window.confirm(`Hapus "${row[config.field]}" dari daftar?`)) return;
    run(() => props.api('DELETE', `${config.url}/${row.id}`));
};

onMounted(() => load());
</script>
