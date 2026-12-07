<template>
    <div id="lapor" ref="panel" role="region" class="relative min-w-0 scroll-mt-24 overflow-hidden rounded-xl border border-solid border-line bg-surface" aria-labelledby="cf-report-title">
        <h2 id="cf-report-title" class="border-0 border-b border-solid border-line px-5 py-4 text-xl font-bold leading-snug text-fg sm:px-8 sm:py-5 sm:text-2xl">Laporkan hoaks atau link</h2>
        <div class="px-5 py-5 sm:px-8 sm:py-7">
        <div v-if="view === 'success'" role="status" class="space-y-3">
            <p class="text-base font-bold">{{ demo ? 'Contoh pengiriman berhasil' : 'Laporan masuk antrean verifikasi' }}</p>
            <p class="text-sm text-fg-muted">
                {{ demo
                    ? 'Mode prototipe: laporan tidak dikirim dan tidak disimpan.'
                    : 'Laporan diterima dan menunggu verifikasi admin. Hasilnya tampil di halaman ini setelah diperiksa.' }}
            </p>
        </div>

        <div v-else-if="view === 'paused'" role="alert" class="space-y-3 rounded-lg border border-solid border-amber-200 bg-amber-50 p-4 text-amber-900">
            <p class="text-base font-bold">Coba lagi sekitar {{ waitText }} lagi</p>
            <p class="text-sm">{{ pausedMessage }}</p>
            <p class="text-sm">Isian Anda masih tersimpan di formulir ini.</p>
        </div>

        <form v-else id="cf-report-form" class="space-y-5" novalidate @submit.prevent="submit">
            <p v-if="demo" class="rounded-lg border border-solid border-line bg-subtle px-3 py-2 text-sm text-fg-muted">
                Mode prototipe: isian tetap diperiksa, tetapi laporan tidak disimpan.
            </p>
            <p v-if="formError" role="alert" class="rounded-lg border border-solid border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-800">{{ formError }}</p>

            <div>
                <label for="cf-link" :class="label">Link yang dilaporkan <span class="font-normal text-fg-muted">(opsional)</span></label>
                <input id="cf-link" v-model="form.link" :class="inputLarge" type="url" inputmode="url" maxlength="2048" autocomplete="off" placeholder="https://..." :aria-invalid="messages('link').length > 0" aria-describedby="cf-link-msg">
                <div id="cf-link-msg" aria-live="polite">
                    <p v-for="message in messages('link')" :key="message" class="mt-1.5 text-sm text-rose-700">{{ message }}</p>
                </div>
            </div>

            <div>
                <label for="cf-kategori" :class="label">Kategori <span class="font-normal text-fg-muted">(wajib)</span></label>
                <select id="cf-kategori" v-model="form.kategori" :class="inputLarge" required>
                    <option value="" disabled>Pilih kategori</option>
                    <option v-for="(name, value) in categories" :key="value" :value="value">{{ name }}</option>
                </select>
                <p v-for="message in messages('kategori')" :key="message" class="mt-1.5 text-sm text-rose-700">{{ message }}</p>
            </div>

            <div>
                <label for="cf-catatan" :class="label">Catatan <span class="font-normal text-fg-muted">{{ form.link.trim() ? '(opsional)' : '(wajib bila tanpa link)' }}</span></label>
                <textarea id="cf-catatan" v-model="form.catatan" class="resize-y" :class="inputLarge" rows="6" :aria-invalid="messages('catatan').length > 0" aria-describedby="cf-catatan-hint cf-catatan-msg"></textarea>
                <p id="cf-catatan-hint" class="mt-1.5 text-xs text-fg-muted">Jangan tulis nomor HP atau NIK siapa pun.</p>
                <div id="cf-catatan-msg" aria-live="polite">
                    <p v-for="message in messages('catatan')" :key="message" class="mt-1.5 text-sm text-rose-700">{{ message }}</p>
                </div>
            </div>

            <!-- Honeypot: hanya bot yang mengisinya. -->
            <input v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="absolute -left-[999rem] size-px">
        </form>

        </div>

        <div class="flex flex-col gap-2 border-0 border-t border-solid border-line bg-subtle px-5 py-4 sm:flex-row sm:items-center sm:justify-end sm:px-8">
            <template v-if="view === 'form'">
                <span class="text-sm sm:mr-auto text-fg-muted" aria-live="polite">{{ hint }}</span>
                <button type="submit" form="cf-report-form" :class="btnPrimary" :disabled="!canSend">{{ sending ? 'Mengirim...' : 'Kirim laporan' }}</button>
            </template>
            <button v-else type="button" :class="btn" @click="view = 'form'">{{ view === 'success' ? 'Kirim laporan lain' : 'Kembali ke formulir' }}</button>
        </div>
    </div>
</template>

<script setup>
import { computed, nextTick, reactive, ref, watch } from 'vue';
import { errorMessage } from './api';
import { btn, btnPrimary, inputLarge, label } from './ui';

const props = defineProps({
    categories: { type: Object, required: true },
    demo: { type: Boolean, default: false },
    api: { type: Function, required: true },
});

const blank = () => ({ link: '', kategori: '', catatan: '', website: '' });
const form = reactive(blank());
const view = ref('form');
const issues = ref([]);
const serverErrors = ref({});
const formError = ref('');
const checking = ref(false);
const sending = ref(false);
const waitText = ref('');
const pausedMessage = ref('');

let timer = null;
let controller = null;

// The card shrinks after sending; on phones that would leave the result scrolled out of view.
const panel = ref(null);
watch(view, async () => {
    await nextTick();
    if (panel.value.getBoundingClientRect().top < 80) panel.value.scrollIntoView();
});

const messages = (field) => [...new Set([
    ...issues.value.filter((issue) => issue.field === field).map((issue) => issue.message),
    ...(serverErrors.value[field] || []),
])];

const canSend = computed(() => (form.link.trim() !== '' || form.catatan.trim() !== '') && form.kategori !== ''
    && issues.value.length === 0 && !checking.value && !sending.value);

const hint = computed(() => {
    if (checking.value) return 'Memeriksa isian...';
    if (issues.value.length) return 'Perbaiki isian yang ditandai.';
    return '';
});

// Precheck 600 ms setelah berhenti mengetik. Server tetap memeriksa ulang saat dikirim.
watch(() => [form.link, form.catatan], ([link, catatan], [oldLink]) => {
    serverErrors.value = {};
    formError.value = '';
    clearTimeout(timer);
    controller?.abort();

    if (link !== oldLink) issues.value = issues.value.filter((issue) => issue.field !== 'link');
    if (!link.trim() && !catatan.trim()) {
        issues.value = [];
        checking.value = false;
        return;
    }

    checking.value = true;
    timer = setTimeout(async () => {
        const current = new AbortController();
        controller = current;
        try {
            const { data } = await props.api('POST', '/api/fact-checks/precheck', { link: link.trim(), catatan }, { signal: current.signal });
            issues.value = data.issues;
        } catch (error) {
            if (error.name === 'AbortError') return;
            issues.value = []; // precheck gagal tidak boleh mengunci formulir
        }
        if (controller === current) checking.value = false;
    }, 600);
});

const submit = async () => {
    if (!canSend.value) return;
    if (props.demo) {
        // Nothing is sent in demo mode, so a failed typing check must not count as a pass.
        sending.value = true;
        formError.value = '';
        try {
            const { data } = await props.api('POST', '/api/fact-checks/precheck', { link: form.link.trim(), catatan: form.catatan });
            if (!data.ok) {
                issues.value = data.issues;
                return;
            }
        } catch (error) {
            formError.value = errorMessage(error);
            return;
        } finally {
            sending.value = false;
        }
        Object.assign(form, blank());
        view.value = 'success';
        return;
    }

    sending.value = true;
    formError.value = '';
    try {
        await props.api('POST', '/api/fact-checks/report', {
            link: form.link.trim() || null,
            kategori: form.kategori,
            catatan: form.catatan.trim() || null,
            website: form.website,
        });
        Object.assign(form, blank());
        view.value = 'success';
    } catch (error) {
        if (error.status === 429) {
            const seconds = error.retryAfter || 600;
            waitText.value = seconds >= 3600 ? `${Math.ceil(seconds / 3600)} jam` : `${Math.max(1, Math.ceil(seconds / 60))} menit`;
            pausedMessage.value = error.message;
            view.value = 'paused';
        } else if (error.status === 422) {
            serverErrors.value = error.errors;
            formError.value = error.errors.form?.[0] || error.errors.website?.[0] || '';
        } else {
            formError.value = errorMessage(error);
        }
    } finally {
        sending.value = false;
    }
};
</script>
