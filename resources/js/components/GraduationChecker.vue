<script setup>
import { ref } from 'vue';

const props = defineProps({
    config: {
        type: Object,
        required: true,
    },
});

const name = ref('');
const nis = ref('');
const loading = ref(false);
const errorMsg = ref('');
const result = ref(null);

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

async function submitCheck() {
    errorMsg.value = '';
    const trimmedName = name.value.trim();
    const trimmedNis = nis.value.trim();

    if (!trimmedName || !trimmedNis) {
        errorMsg.value = 'Mohon isi Nama Lengkap dan NIS terlebih dahulu.';
        return;
    }

    loading.value = true;
    try {
        const res = await fetch(props.config.endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: JSON.stringify({
                name: trimmedName,
                nis: trimmedNis,
            }),
        });

        const json = await res.json().catch(() => ({}));
        if (!res.ok) {
            result.value = null;
            errorMsg.value = json.message || 'Data kelulusan tidak ditemukan.';
            return;
        }

        result.value = json.data;
    } catch {
        result.value = null;
        errorMsg.value = 'Tidak dapat terhubung ke server. Coba beberapa saat lagi.';
    } finally {
        loading.value = false;
    }
}

function resetSearch() {
    result.value = null;
    errorMsg.value = '';
    name.value = '';
    nis.value = '';
}

function printCard() {
    window.print();
}
</script>

<template>
    <div class="grad-wrap">
        <div class="grad-panel">
            <form class="grad-form" @submit.prevent="submitCheck" novalidate>
                <div class="grad-field">
                    <label for="grad-name">Nama Lengkap Siswa</label>
                    <input
                        id="grad-name"
                        v-model="name"
                        type="text"
                        placeholder="Contoh: Alya Rahmawati"
                        autocomplete="name"
                        maxlength="120"
                        required
                    />
                </div>
                <div class="grad-field">
                    <label for="grad-nis">NIS / Nomor Induk</label>
                    <input
                        id="grad-nis"
                        v-model="nis"
                        type="text"
                        placeholder="Contoh: 2026001"
                        inputmode="numeric"
                        maxlength="60"
                        required
                    />
                </div>
                <div class="grad-submit-wrap">
                    <button type="submit" class="btn btn-ink grad-submit" :disabled="loading">
                        {{ loading ? 'Memeriksa…' : 'Cek Status Kelulusan' }}
                    </button>
                </div>
            </form>

            <p v-if="errorMsg" class="grad-alert" role="alert">{{ errorMsg }}</p>
        </div>

        <!-- Kartu Hasil Kelulusan (redesign dari kartu identitas guru .idcard untuk siswa) -->
        <div v-if="result" class="grad-result" aria-live="polite">
            <article class="grad-idcard" :class="'is-' + result.status_tone">
                <div class="grad-idcard-top">
                    <span class="grad-idcard-school">SMAN 1 KOTA MOJOKERTO</span>
                    <span class="grad-idcard-year">TAHUN AJARAN {{ result.year }}</span>
                </div>

                <div class="grad-idcard-body">
                    <div class="grad-idcard-avatar" aria-hidden="true">
                        <span>{{ result.initials }}</span>
                        <small>SISWA</small>
                    </div>

                    <div class="grad-idcard-info">
                        <h3 class="grad-idcard-name">{{ result.name }}</h3>
                        <p class="grad-idcard-nis">NIS {{ result.nis }}</p>

                        <dl class="grad-idcard-fields">
                            <div v-for="(item, idx) in result.fields" :key="idx" class="grad-idcard-field">
                                <dt>{{ item.label }}</dt>
                                <dd>{{ item.value }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <img
                    class="grad-idcard-seal"
                    src="/images/logo-smansa-sm.webp"
                    alt=""
                    width="54"
                    height="47"
                    loading="lazy"
                />

                <div class="grad-idcard-band">
                    <span class="grad-band-label">STATUS KELULUSAN</span>
                    <strong class="grad-band-status">{{ result.status }}</strong>
                </div>
            </article>

            <div class="grad-result-actions">
                <button type="button" class="btn btn-ink" @click="printCard">Cetak Kartu</button>
                <button type="button" class="btn btn-line" @click="resetSearch">Cek Siswa Lain</button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.grad-wrap {
    display: grid;
    gap: 24px;
}

.grad-panel {
    background: var(--surface, #ffffff);
    border: 1px solid var(--line, #e2e8f0);
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
}

.grad-form {
    display: grid;
    grid-template-columns: 1.3fr 1fr auto;
    gap: 14px;
    align-items: end;
}

@media (max-width: 820px) {
    .grad-form {
        grid-template-columns: 1fr;
    }
}

.grad-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.grad-field label {
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--heading, #0f172a);
}

.grad-field input {
    min-height: 44px;
    border-radius: 12px;
    border: 1px solid var(--line, #cbd5e1);
    background: var(--bg, #f8fafc);
    color: inherit;
    padding: 10px 14px;
    font-size: 0.94rem;
}

.grad-field input:focus {
    outline: 2px solid var(--ink, #1D4691);
    outline-offset: 1px;
}

.grad-submit {
    min-height: 44px;
    white-space: nowrap;
}

.grad-alert {
    margin: 14px 0 0;
    padding: 11px 14px;
    border-radius: 12px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    font-size: 0.88rem;
    font-weight: 600;
}

.grad-result {
    display: grid;
    gap: 14px;
    justify-items: start;
}

.grad-idcard {
    position: relative;
    width: 100%;
    max-width: 680px;
    border-radius: 16px;
    background: var(--surface, #ffffff);
    border: 1px solid var(--line, #dbe3ee);
    box-shadow: 0 14px 36px rgba(15, 23, 42, 0.1);
    overflow: hidden;
}

.grad-idcard-top {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    padding: 13px 20px;
    border-bottom: 1px solid var(--line, #e2e8f0);
    background: rgba(29, 70, 145, 0.04);
}

.grad-idcard-school {
    font-size: 0.74rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    color: var(--heading, #1D4691);
}

.grad-idcard-year {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    opacity: 0.72;
}

.grad-idcard-body {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: 108px 1fr;
    gap: 20px;
    padding: 22px 20px 24px;
    align-items: start;
}

@media (max-width: 560px) {
    .grad-idcard-body {
        grid-template-columns: 1fr;
        gap: 14px;
    }
}

.grad-idcard-avatar {
    width: 108px;
    height: 124px;
    border-radius: 12px;
    background: linear-gradient(155deg, #1D4691 0%, #122d61 100%);
    color: #ffffff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.16);
}

.grad-idcard-avatar span {
    font-size: 2rem;
    font-weight: 800;
    letter-spacing: 0.04em;
    line-height: 1;
}

.grad-idcard-avatar small {
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    color: var(--sun, #facc15);
}

.grad-idcard-name {
    margin: 0;
    font-size: clamp(1.25rem, 2.4vw, 1.65rem);
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.15;
    color: var(--heading, #0f172a);
    text-transform: uppercase;
}

.grad-idcard-nis {
    margin: 5px 0 14px;
    font-size: 0.84rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    opacity: 0.75;
}

.grad-idcard-fields {
    margin: 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 10px 16px;
}

.grad-idcard-field {
    padding-top: 8px;
    border-top: 1px dashed var(--line, #e2e8f0);
}

.grad-idcard-field dt {
    font-size: 0.68rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--heading, #1D4691);
    opacity: 0.76;
    margin-bottom: 2px;
}

.grad-idcard-field dd {
    margin: 0;
    font-size: 0.9rem;
    font-weight: 600;
    line-height: 1.35;
    word-break: break-word;
}

.grad-idcard-seal {
    position: absolute;
    right: 16px;
    bottom: 58px;
    opacity: 0.12;
    pointer-events: none;
    object-fit: contain;
}

.grad-idcard-band {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 13px 20px;
    color: #ffffff;
    background: #1D4691;
}

.grad-idcard.is-lulus .grad-idcard-band {
    background: #15803d;
}

.grad-idcard.is-tidak_lulus .grad-idcard-band {
    background: #b91c1c;
}

.grad-band-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    opacity: 0.9;
}

.grad-band-status {
    font-size: 1rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.grad-result-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

@media print {
    .grad-panel,
    .grad-result-actions {
        display: none !important;
    }
    .grad-idcard {
        box-shadow: none;
        max-width: 100%;
    }
}
</style>
