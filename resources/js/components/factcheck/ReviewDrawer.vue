<template>
    <BaseDialog :open="open" variant="drawer" :title="id ? 'Tinjau laporan' : 'Klarifikasi baru'" @close="close">
        <div ref="body">
            <p v-if="loading" class="text-sm text-fg-muted">Memuat data...</p>
            <p v-if="error" role="alert" class="mb-4 rounded-lg border border-solid border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-800">{{ error }}</p>
            <p v-if="notice" role="status" class="mb-4 rounded-lg border border-solid border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-800">{{ notice }}</p>

            <div v-if="record" class="mb-6 space-y-4 rounded-lg border border-solid border-line bg-subtle p-4">
                <p class="flex flex-wrap items-center gap-2">
                    <Badge :tone="record.published_at ? tones.emerald : tones.amber">{{ record.published_at ? 'Tayang' : 'Belum tayang' }}</Badge>
                    <Badge :tone="tones.zinc">{{ record.report_count }} pelapor</Badge>
                    <Badge v-if="!record.source_url && !record.link_risk_note" :tone="tones.zinc">Tanpa link</Badge>
                    <Badge v-else :tone="risks[record.link_risk].tone">{{ risks[record.link_risk].label }}</Badge>
                </p>
                <p v-if="record.link_risk_note" class="text-sm text-fg-muted">{{ record.link_risk_note }}</p>
                <div v-if="record.source === 'REPORT'">
                    <h3 class="text-xs font-semibold text-fg-muted">Catatan pelapor (tidak tampil publik)</h3>
                    <p class="mt-1 whitespace-pre-line text-sm wrap-anywhere">{{ record.reporter_note || 'Pelapor tidak menulis catatan.' }}</p>
                </div>
                <div v-if="record.source_url">
                    <h3 class="text-xs font-semibold text-fg-muted">Link yang dilaporkan</h3>
                    <p class="mt-1 rounded-md border border-solid border-line bg-surface px-3 py-2 font-mono text-xs break-all select-all">{{ record.source_url }}</p>
                    <button type="button" class="mt-2" :class="btn" @click="copyLink">{{ copied ? 'Link tersalin' : 'Salin Link' }}</button>
                    <p class="mt-1 text-xs text-fg-muted">Buka hanya di perangkat atau layanan pemeriksa yang aman.</p>
                </div>
            </div>

            <form v-if="!loading && (record || !id)" class="space-y-4" novalidate @submit.prevent>
                <div>
                    <label for="rv-title" :class="label">Judul</label>
                    <input id="rv-title" v-model="form.title" type="text" maxlength="200" :class="input">
                    <p v-for="m in errors.title" :key="m" class="mt-1 text-sm text-rose-700">{{ m }}</p>
                </div>
                <div>
                    <label for="rv-claim" :class="label">Klaim (tampil publik)</label>
                    <textarea id="rv-claim" v-model="form.claim" rows="4" maxlength="100000" :class="input"></textarea>
                    <p v-if="claimIsRawNote" class="mt-1 text-xs text-amber-800">Isinya masih salinan catatan pelapor. Sunting dulu sebelum diterbitkan.</p>
                    <p v-for="m in errors.claim" :key="m" class="mt-1 text-sm text-rose-700">{{ m }}</p>
                </div>
                <div>
                    <label for="rv-status" :class="label">Status</label>
                    <select id="rv-status" v-model="form.status" :class="input">
                        <option v-for="(s, value) in statuses" :key="value" :value="value">{{ s.label }}</option>
                    </select>
                </div>
                <div>
                    <label for="rv-verdict" :class="label">Penjelasan hasil pemeriksaan</label>
                    <textarea id="rv-verdict" v-model="form.verdict_explanation" rows="6" maxlength="10000" :class="input"></textarea>
                    <p v-for="m in errors.verdict_explanation" :key="m" class="mt-1 text-sm text-rose-700">{{ m }}</p>
                </div>
                <template v-if="!id">
                    <div>
                        <label for="rv-url" :class="label">Link sumber (opsional)</label>
                        <input id="rv-url" v-model="form.source_url" type="url" maxlength="2048" placeholder="https://..." :class="input">
                        <p v-for="m in errors.source_url" :key="m" class="mt-1 text-sm text-rose-700">{{ m }}</p>
                    </div>
                    <div>
                        <label for="rv-cat" :class="label">Kategori (opsional)</label>
                        <select id="rv-cat" v-model="form.kategori" :class="input">
                            <option value="">Tanpa kategori</option>
                            <option v-for="(name, value) in categories" :key="value" :value="value">{{ name }}</option>
                        </select>
                    </div>
                </template>
            </form>
        </div>

        <template #footer>
            <template v-if="!id">
                <button type="button" :class="btn" @click="close">Batal</button>
                <button type="button" :class="btnPrimary" :disabled="busy || !hasVerdict" @click="create">Terbitkan klarifikasi</button>
            </template>
            <template v-else-if="record">
                <button type="button" class="mr-auto" :class="btnDanger" :disabled="busy" @click="remove">Hapus</button>
                <button v-if="record.published_at" type="button" :class="btn" :disabled="busy" @click="unpublish">Unpublish</button>
                <button type="button" :class="btn" :disabled="busy" @click="save">{{ record.published_at ? 'Simpan perubahan' : 'Simpan Draft' }}</button>
                <button v-if="!record.published_at" type="button" :class="btnPrimary" :disabled="busy || !hasVerdict" :title="hasVerdict ? '' : 'Isi penjelasan terlebih dahulu'" @click="publish">Publish</button>
            </template>
        </template>
    </BaseDialog>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue';
import Badge from './Badge.vue';
import BaseDialog from './BaseDialog.vue';
import { errorMessage } from './api';
import { btn, btnDanger, btnPrimary, copyText, input, label, risks, statuses, tones } from './ui';

const props = defineProps({
    open: { type: Boolean, required: true },
    id: { type: String, default: null },
    categories: { type: Object, required: true },
    api: { type: Function, required: true },
});
const emit = defineEmits(['close', 'changed']);

const blank = () => ({ title: '', claim: '', status: 'UNCONFIRMED', verdict_explanation: '', source_url: '', kategori: '' });
const form = reactive(blank());
const record = ref(null);
const loading = ref(false);
const busy = ref(false);
const error = ref('');
const notice = ref('');
const errors = ref({});
const copied = ref(false);
const body = ref(null);
const snapshot = ref('');

const base = '/api/admin/fact-checks';
const hasVerdict = computed(() => form.verdict_explanation.trim() !== '');
const claimIsRawNote = computed(() => record.value?.source === 'REPORT' && !!record.value.reporter_note && form.claim === record.value.reporter_note);

const fill = (data) => {
    record.value = data;
    Object.assign(form, {
        title: data.title,
        claim: data.claim,
        status: data.status,
        verdict_explanation: data.verdict_explanation || '',
    });
    snapshot.value = JSON.stringify(form);
};

watch(() => [props.open, props.id], async ([open, id]) => {
    if (!open) return;
    Object.assign(form, blank());
    record.value = null;
    errors.value = {};
    error.value = '';
    notice.value = '';
    copied.value = false;
    snapshot.value = JSON.stringify(form);
    if (!id) return;
    loading.value = true;
    try {
        const { data } = await props.api('GET', `${base}/${id}`);
        if (props.id === id) fill(data);
    } catch (e) {
        error.value = errorMessage(e);
    } finally {
        loading.value = false;
    }
});

const run = async (task) => {
    busy.value = true;
    error.value = '';
    notice.value = '';
    errors.value = {};
    try {
        await task();
        emit('changed');
    } catch (e) {
        errors.value = e.errors || {};
        error.value = errorMessage(e);
    } finally {
        busy.value = false;
    }
};

const payload = () => ({
    title: form.title,
    claim: form.claim,
    status: form.status,
    verdict_explanation: form.verdict_explanation.trim() || null,
});

const update = () => props.api('PUT', `${base}/${props.id}`, payload());

const save = () => run(async () => {
    const response = await update();
    fill(response.data);
    notice.value = response.message;
});

const publish = () => run(async () => {
    await update(); // yang diterbitkan adalah isi formulir yang terlihat
    const response = await props.api('POST', `${base}/${props.id}/publish`);
    fill(response.data);
    notice.value = response.message;
});

const unpublish = () => run(async () => {
    const response = await props.api('POST', `${base}/${props.id}/unpublish`);
    record.value = response.data; // isian yang belum disimpan dibiarkan
    notice.value = response.message;
});

const create = () => run(async () => {
    await props.api('POST', base, { ...payload(), source_url: form.source_url.trim() || null, kategori: form.kategori || null });
    snapshot.value = JSON.stringify(form);
    emit('close');
});

const remove = () => {
    if (!window.confirm('Hapus data ini? Klarifikasi tidak akan tampil lagi.')) return;
    run(async () => {
        await props.api('DELETE', `${base}/${props.id}`);
        snapshot.value = JSON.stringify(form);
        emit('close');
    });
};

const close = () => {
    const dirty = JSON.stringify(form) !== snapshot.value;
    if (dirty && !window.confirm('Perubahan belum disimpan. Tutup saja?')) return;
    emit('close');
};

const copyLink = async () => {
    copied.value = await copyText(record.value.source_url, body.value).catch(() => false);
    if (!copied.value) error.value = 'Link tidak bisa disalin otomatis. Blok teksnya lalu salin manual.';
};
</script>
