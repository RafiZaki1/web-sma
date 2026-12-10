<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';

const props = defineProps({
    config: {
        type: Object,
        required: true,
    },
});

const fromSlug = ref(props.config.initialFrom || 'pos-penjagaan');
const toSlug = ref(props.config.initialTo || 'ruang-guru');
const routeData = ref(props.config.initialRoute || null);
const loading = ref(false);
const errorMsg = ref('');
const activeStepIndex = ref(null);
const zoom = ref(1);
const showAllPins = ref(true);
const selectedPin = ref(null);
const searchRoom = ref('');

// Animasi simulasi berjalan di sepanjang jalur
const isWalking = ref(false);
const walkerPoint = ref(null);
let walkRaf = null;

const quickRoutes = [
    { label: 'Pos → Ruang Guru', from: 'pos-penjagaan', to: 'ruang-guru' },
    { label: 'Pos → Tata Usaha (RTU)', from: 'pos-penjagaan', to: 'rtu-a' },
    { label: 'Pos → Kepala Sekolah', from: 'pos-penjagaan', to: 'ks-a' },
    { label: 'Pos → Masjid', from: 'pos-penjagaan', to: 'masjid' },
    { label: 'Pos → Lab Fisika', from: 'pos-penjagaan', to: 'lab-fisika' },
    { label: 'Pos → Perpus 2', from: 'pos-penjagaan', to: 'perpus-2' },
    { label: 'Pos → Lap. Upacara', from: 'pos-penjagaan', to: 'lapangan-upacara' },
    { label: 'Pos → Kantin', from: 'pos-penjagaan', to: 'kantin-sekolah' },
];

const groupedRooms = computed(() => {
    const groups = {};
    const cats = props.config.categories || {};
    const q = searchRoom.value.trim().toLowerCase();

    for (const room of props.config.rooms || []) {
        if (q && !room.name.toLowerCase().includes(q) && !room.block.toLowerCase().includes(q)) {
            continue;
        }
        const key = room.category;
        if (!groups[key]) {
            groups[key] = {
                key,
                label: cats[key]?.label || key,
                color: cats[key]?.color || '#1D4691',
                items: [],
            };
        }
        groups[key].items.push(room);
    }

    return Object.values(groups);
});

const svgPathPoints = computed(() => {
    const pts = routeData.value?.path || [];
    return pts.map((p) => `${p.x},${p.y}`).join(' ');
});

const activeStepPoint = computed(() => {
    if (activeStepIndex.value === null || !routeData.value?.steps) return null;
    const found = routeData.value.steps.find((s) => s.index === activeStepIndex.value);
    return found?.point || null;
});

async function fetchRoute() {
    stopWalking();
    activeStepIndex.value = null;
    errorMsg.value = '';

    if (!fromSlug.value || !toSlug.value) {
        errorMsg.value = 'Pilih lokasi asal dan tujuan terlebih dahulu.';
        return;
    }

    if (fromSlug.value === toSlug.value) {
        errorMsg.value = 'Lokasi asal dan tujuan tidak boleh sama.';
        return;
    }

    loading.value = true;
    try {
        const url = `${props.config.routeEndpoint}?from=${encodeURIComponent(fromSlug.value)}&to=${encodeURIComponent(toSlug.value)}`;
        const res = await fetch(url, { headers: { Accept: 'application/json' } });
        const json = await res.json();
        if (!res.ok) {
            errorMsg.value = json.message || 'Gagal menghitung rute.';
            return;
        }
        routeData.value = json.data;
    } catch {
        errorMsg.value = 'Tidak dapat terhubung ke layanan pencari rute.';
    } finally {
        loading.value = false;
    }
}

function swapEndpoints() {
    const tmp = fromSlug.value;
    fromSlug.value = toSlug.value;
    toSlug.value = tmp;
    fetchRoute();
}

function applyQuickRoute(preset) {
    fromSlug.value = preset.from;
    toSlug.value = preset.to;
    selectedPin.value = null;
    fetchRoute();
}

function selectPin(room) {
    selectedPin.value = selectedPin.value?.slug === room.slug ? null : room;
}

function setPinAs(role) {
    if (!selectedPin.value) return;
    if (role === 'from') {
        fromSlug.value = selectedPin.value.slug;
    } else {
        toSlug.value = selectedPin.value.slug;
    }
    selectedPin.value = null;
    if (fromSlug.value !== toSlug.value) {
        fetchRoute();
    }
}

function zoomIn() {
    zoom.value = Math.min(2.2, Number((zoom.value + 0.25).toFixed(2)));
}

function zoomOut() {
    zoom.value = Math.max(1, Number((zoom.value - 0.25).toFixed(2)));
}

function resetZoom() {
    zoom.value = 1;
}

function toggleWalkSimulation() {
    if (isWalking.value) {
        stopWalking();
        return;
    }
    const pts = routeData.value?.path || [];
    if (pts.length < 2) return;

    // Hitung panjang kumulatif tiap segmen
    const segLengths = [];
    let totalLen = 0;
    for (let i = 1; i < pts.length; i++) {
        const dx = pts[i].x - pts[i - 1].x;
        const dy = pts[i].y - pts[i - 1].y;
        const len = Math.hypot(dx, dy);
        segLengths.push(len);
        totalLen += len;
    }
    if (totalLen <= 0) return;

    isWalking.value = true;
    const durationMs = Math.max(3000, Math.min(9000, totalLen * 90));
    const startTime = performance.now();

    const frame = (now) => {
        if (!isWalking.value) return;
        const progress = Math.min(1, (now - startTime) / durationMs);
        let targetDist = progress * totalLen;

        for (let i = 0; i < segLengths.length; i++) {
            if (targetDist <= segLengths[i] || i === segLengths.length - 1) {
                const ratio = segLengths[i] > 0 ? targetDist / segLengths[i] : 0;
                walkerPoint.value = {
                    x: pts[i].x + (pts[i + 1].x - pts[i].x) * ratio,
                    y: pts[i].y + (pts[i + 1].y - pts[i].y) * ratio,
                };
                break;
            }
            targetDist -= segLengths[i];
        }

        if (progress < 1) {
            walkRaf = requestAnimationFrame(frame);
        } else {
            isWalking.value = false;
        }
    };

    walkRaf = requestAnimationFrame(frame);
}

function stopWalking() {
    isWalking.value = false;
    walkerPoint.value = null;
    if (walkRaf) {
        cancelAnimationFrame(walkRaf);
        walkRaf = null;
    }
}

function stepSymbol(type) {
    switch (type) {
        case 'depart':
            return 'A';
        case 'arrive':
            return 'B';
        case 'turn-left':
            return '↰';
        case 'turn-right':
            return '↱';
        case 'slight-left':
            return '↖';
        case 'slight-right':
            return '↗';
        case 'u-turn':
            return '↺';
        default:
            return '↑';
    }
}

watch([fromSlug, toSlug], () => {
    if (fromSlug.value && toSlug.value && fromSlug.value !== toSlug.value) {
        fetchRoute();
    }
});

onBeforeUnmount(() => {
    stopWalking();
});
</script>

<template>
    <div class="cm-shell">
        <!-- Baris 1: Pencari Rute Horizontal (Rapi & Sejajar) -->
        <div class="cm-card cm-control-card">
            <div class="cm-control-grid">
                <div class="cm-field">
                    <label for="cm-from">
                        <span class="cm-dot cm-dot-start">A</span> Lokasi Asal
                    </label>
                    <select id="cm-from" v-model="fromSlug" class="cm-select">
                        <optgroup v-for="group in groupedRooms" :key="'f-' + group.key" :label="group.label">
                            <option v-for="room in group.items" :key="room.slug" :value="room.slug">
                                {{ room.name }}
                            </option>
                        </optgroup>
                    </select>
                </div>

                <div class="cm-swap-wrap">
                    <button
                        type="button"
                        class="cm-swap-btn"
                        title="Tukar lokasi asal dan tujuan"
                        aria-label="Tukar lokasi asal dan tujuan"
                        @click="swapEndpoints"
                    >
                        ⇄
                    </button>
                </div>

                <div class="cm-field">
                    <label for="cm-to">
                        <span class="cm-dot cm-dot-end">B</span> Lokasi Tujuan
                    </label>
                    <select id="cm-to" v-model="toSlug" class="cm-select">
                        <optgroup v-for="group in groupedRooms" :key="'t-' + group.key" :label="group.label">
                            <option v-for="room in group.items" :key="room.slug" :value="room.slug">
                                {{ room.name }}
                            </option>
                        </optgroup>
                    </select>
                </div>

                <div class="cm-field">
                    <label for="cm-search">Filter Ruangan</label>
                    <input
                        id="cm-search"
                        v-model="searchRoom"
                        type="search"
                        placeholder="Cari: Ruang Guru, TU, XII-1..."
                        class="cm-input"
                    />
                </div>
            </div>

            <p v-if="errorMsg" class="cm-error" role="alert">{{ errorMsg }}</p>

            <div class="cm-quick">
                <span class="cm-quick-label">Pintasan:</span>
                <div class="cm-quick-chips">
                    <button
                        v-for="preset in quickRoutes"
                        :key="preset.label"
                        type="button"
                        class="cm-chip"
                        :class="{ 'is-active': fromSlug === preset.from && toSlug === preset.to }"
                        @click="applyQuickRoute(preset)"
                    >
                        {{ preset.label }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Baris 2: Kanvas Peta 2D Penuh dengan Toolbar Terintegrasi -->
        <div class="cm-map-card">
            <div class="cm-toolbar">
                <div class="cm-toolbar-left">
                    <span v-if="loading" class="cm-badge-loading">Menghitung jalur…</span>
                    <span v-else-if="routeData" class="cm-route-banner">
                        <span class="cm-dot cm-dot-start cm-dot-xs">A</span>
                        <strong>{{ routeData.origin.short }}</strong>
                        <span class="cm-route-arrow" aria-hidden="true">→</span>
                        <span class="cm-dot cm-dot-end cm-dot-xs">B</span>
                        <strong>{{ routeData.destination.short }}</strong>
                    </span>
                </div>

                <div class="cm-toolbar-right">
                    <label class="cm-toggle">
                        <input v-model="showAllPins" type="checkbox" />
                        <span>Pin Ruangan</span>
                    </label>
                    <div class="cm-zoom-group" role="group" aria-label="Kontrol zoom peta">
                        <button type="button" @click="zoomOut" :disabled="zoom <= 1" aria-label="Perkecil peta">−</button>
                        <button type="button" @click="resetZoom">{{ Math.round(zoom * 100) }}%</button>
                        <button type="button" @click="zoomIn" :disabled="zoom >= 2.2" aria-label="Perbesar peta">+</button>
                    </div>
                </div>
            </div>

            <div class="cm-viewport" :class="{ 'is-zoomed': zoom > 1 }">
                <div
                    class="cm-canvas"
                    :style="{
                        width: zoom * 100 + '%',
                        aspectRatio: config.width + ' / ' + config.height,
                    }"
                >
                    <img
                        :src="config.imageUrl"
                        alt="Denah SMA Negeri 1 Mojokerto"
                        class="cm-image"
                        draggable="false"
                    />

                    <!-- SVG Jalur Rute Animasi -->
                    <svg
                        v-if="routeData && routeData.path && routeData.path.length > 1"
                        class="cm-svg"
                        viewBox="0 0 100 100"
                        preserveAspectRatio="none"
                        aria-hidden="true"
                    >
                        <polyline
                            :points="svgPathPoints"
                            fill="none"
                            stroke="#ffffff"
                            stroke-width="1.55"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-opacity="0.92"
                        />
                        <polyline
                            :points="svgPathPoints"
                            fill="none"
                            stroke="#1D4691"
                            stroke-width="0.9"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                        <polyline
                            :points="svgPathPoints"
                            fill="none"
                            stroke="#F59E0B"
                            stroke-width="0.55"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-dasharray="1.6 1.4"
                            class="cm-animated-dash"
                        />
                    </svg>

                    <!-- Semua Pin Ruangan (bisa diklik untuk pilih Asal / Tujuan) -->
                    <template v-if="showAllPins">
                        <button
                            v-for="room in config.rooms"
                            :key="room.slug"
                            type="button"
                            class="cm-room-dot"
                            :class="{
                                'is-origin': room.slug === fromSlug,
                                'is-dest': room.slug === toSlug,
                                'is-selected': selectedPin && selectedPin.slug === room.slug,
                            }"
                            :style="{ left: room.x + '%', top: room.y + '%' }"
                            :title="room.name"
                            :aria-label="'Pilih ' + room.name"
                            @click.stop="selectPin(room)"
                        ></button>
                    </template>

                    <!-- Marker Asal (A) -->
                    <div
                        v-if="routeData && routeData.origin"
                        class="cm-pin cm-pin-origin"
                        :style="{ left: routeData.origin.point.x + '%', top: routeData.origin.point.y + '%' }"
                    >
                        <span class="cm-pin-pulse"></span>
                        <span class="cm-pin-badge">A</span>
                        <span class="cm-pin-label">{{ routeData.origin.short }}</span>
                    </div>

                    <!-- Marker Tujuan (B) -->
                    <div
                        v-if="routeData && routeData.destination"
                        class="cm-pin cm-pin-dest"
                        :style="{ left: routeData.destination.point.x + '%', top: routeData.destination.point.y + '%' }"
                    >
                        <span class="cm-pin-pulse"></span>
                        <span class="cm-pin-badge">B</span>
                        <span class="cm-pin-label">{{ routeData.destination.short }}</span>
                    </div>

                    <!-- Sorotan Titik Langkah yang Diklik -->
                    <div
                        v-if="activeStepPoint"
                        class="cm-step-focus"
                        :style="{ left: activeStepPoint.x + '%', top: activeStepPoint.y + '%' }"
                    ></div>

                    <!-- Titik Simulasi Pejalan Kaki -->
                    <div
                        v-if="walkerPoint"
                        class="cm-walker"
                        :style="{ left: walkerPoint.x + '%', top: walkerPoint.y + '%' }"
                        aria-hidden="true"
                    ></div>

                    <!-- Popover saat Pin Ruangan diklik -->
                    <div
                        v-if="selectedPin"
                        class="cm-popover"
                        :style="{
                            left: Math.min(82, Math.max(18, selectedPin.x)) + '%',
                            top: Math.max(14, selectedPin.y - 3) + '%',
                        }"
                    >
                        <div class="cm-popover-head">
                            <strong>{{ selectedPin.name }}</strong>
                            <button type="button" class="cm-popover-close" @click="selectedPin = null" aria-label="Tutup">×</button>
                        </div>
                        <p class="cm-popover-meta">{{ selectedPin.block }}</p>
                        <div class="cm-popover-actions">
                            <button type="button" class="cm-pop-btn cm-pop-start" @click="setPinAs('from')">Jadikan Asal (A)</button>
                            <button type="button" class="cm-pop-btn cm-pop-end" @click="setPinAs('to')">Jadikan Tujuan (B)</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cm-map-foot">
                <p class="cm-hint">
                    Klik pin ruangan mana saja pada denah untuk menjadikannya titik <strong>Asal (A)</strong> atau <strong>Tujuan (B)</strong>, atau klik langkah di bawah untuk menyorot belokannya di peta.
                </p>
            </div>
        </div>

        <!-- Baris 3: Ringkasan & Petunjuk Arah (Persegi Panjang Penuh di Bawah Denah) -->
        <div v-if="routeData" class="cm-card cm-directions-card">
            <div class="cm-summary">
                <div class="cm-summary-metrics">
                    <div class="cm-metric">
                        <span class="cm-summary-label">Jarak tempuh</span>
                        <strong class="cm-summary-val">±{{ routeData.distance }} m</strong>
                    </div>
                    <div class="cm-metric">
                        <span class="cm-summary-label">Estimasi jalan</span>
                        <strong class="cm-summary-val">{{ routeData.estimated_minutes }} menit</strong>
                    </div>
                    <div v-if="routeData.via && routeData.via.length" class="cm-summary-via">
                        <span class="cm-summary-label">Melewati</span>
                        <strong class="cm-via-inline">{{ routeData.via.join(' → ') }}</strong>
                    </div>
                </div>
                <button
                    type="button"
                    class="cm-walk-btn"
                    :class="{ 'is-walking': isWalking }"
                    @click="toggleWalkSimulation"
                >
                    {{ isWalking ? '■ Hentikan' : '▶ Simulasi Jalan' }}
                </button>
            </div>

            <ol class="cm-steps">
                <li
                    v-for="step in routeData.steps"
                    :key="step.index"
                    class="cm-step"
                    :class="{
                        'is-active': activeStepIndex === step.index,
                        'is-depart': step.type === 'depart',
                        'is-arrive': step.type === 'arrive',
                    }"
                    @click="activeStepIndex = activeStepIndex === step.index ? null : step.index"
                >
                    <span class="cm-step-icon" aria-hidden="true">{{ stepSymbol(step.type) }}</span>
                    <div class="cm-step-body">
                        <div class="cm-step-title">
                            <strong>{{ step.title }}</strong>
                            <span v-if="step.distance > 0" class="cm-step-dist">±{{ step.distance }} m</span>
                        </div>
                        <p class="cm-step-desc">{{ step.description }}</p>
                    </div>
                </li>
            </ol>
        </div>
    </div>
</template>

<style scoped>
.cm-shell {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.cm-card {
    background: var(--surface, #ffffff);
    border: 1px solid var(--line, #e2e8f0);
    border-radius: 18px;
    padding: 20px 22px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
}

.cm-control-card {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.cm-control-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.25fr) auto minmax(0, 1.25fr) minmax(0, 1fr);
    gap: 12px;
    align-items: end;
}

@media (max-width: 960px) {
    .cm-control-grid {
        grid-template-columns: 1fr;
    }
}

.cm-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.cm-field label {
    font-size: 0.78rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--heading, #0f172a);
}

.cm-input,
.cm-select {
    width: 100%;
    min-height: 42px;
    border-radius: 11px;
    border: 1px solid var(--line, #cbd5e1);
    background: var(--bg, #f8fafc);
    color: inherit;
    padding: 8px 12px;
    font-size: 0.88rem;
}

.cm-input:focus,
.cm-select:focus {
    outline: 2px solid var(--ink, #1D4691);
    outline-offset: 1px;
}

.cm-swap-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
}

.cm-swap-btn {
    width: 42px;
    height: 42px;
    border: 1px solid var(--line, #cbd5e1);
    background: var(--bg, #f8fafc);
    color: var(--heading, #1D4691);
    border-radius: 11px;
    font-size: 1.05rem;
    font-weight: 800;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}

.cm-swap-btn:hover {
    background: #1D4691;
    border-color: #1D4691;
    color: #ffffff;
}

@media (max-width: 960px) {
    .cm-swap-wrap {
        justify-content: flex-end;
    }
    .cm-swap-btn {
        width: auto;
        height: 34px;
        padding: 0 14px;
        font-size: 0.85rem;
    }
}

.cm-dot {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 20px;
    height: 20px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 800;
    color: #fff;
}

.cm-dot-xs {
    width: 18px;
    height: 18px;
    font-size: 0.66rem;
}

.cm-dot-start {
    background: #16a34a;
}

.cm-dot-end {
    background: #dc2626;
}

.cm-error {
    margin: 0;
    padding: 8px 12px;
    border-radius: 10px;
    background: #fef2f2;
    color: #b91c1c;
    font-size: 0.82rem;
    font-weight: 600;
}

.cm-quick {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding-top: 12px;
    border-top: 1px solid var(--line, #e2e8f0);
}

.cm-quick-label {
    font-size: 0.76rem;
    font-weight: 700;
    opacity: 0.68;
    white-space: nowrap;
}

.cm-quick-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.cm-chip {
    border: 1px solid var(--line, #cbd5e1);
    background: var(--bg, #f8fafc);
    color: inherit;
    border-radius: 999px;
    padding: 5px 11px;
    font-size: 0.76rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
}

.cm-chip:hover,
.cm-chip.is-active {
    background: #1D4691;
    border-color: #1D4691;
    color: #ffffff;
}

.cm-directions-card {
    width: 100%;
}

.cm-summary {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--line, #e2e8f0);
}

.cm-summary-metrics {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 24px;
    flex: 1;
    min-width: 0;
}

.cm-metric {
    padding-right: 18px;
    border-right: 1px solid var(--line, #e2e8f0);
}

.cm-summary-via {
    flex: 1;
    min-width: 220px;
}

.cm-via-inline {
    display: block;
    font-size: 0.84rem;
    font-weight: 700;
    line-height: 1.35;
}

.cm-summary-label {
    display: block;
    font-size: 0.72rem;
    opacity: 0.7;
}

.cm-summary-val {
    font-size: 1.05rem;
    font-weight: 800;
}

.cm-walk-btn {
    border: none;
    border-radius: 999px;
    background: #1D4691;
    color: #ffffff;
    padding: 9px 16px;
    font-size: 0.82rem;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.cm-walk-btn.is-walking {
    background: #dc2626;
}

.cm-steps {
    list-style: none;
    margin: 14px 0 0;
    padding: 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 10px;
}

.cm-step {
    display: flex;
    gap: 10px;
    padding: 10px;
    border-radius: 12px;
    border: 1px solid var(--line, #e2e8f0);
    cursor: pointer;
    transition: border-color 0.15s ease, background 0.15s ease;
}

.cm-step:hover,
.cm-step.is-active {
    border-color: #1D4691;
    background: rgba(29, 70, 145, 0.06);
}

.cm-step-icon {
    flex-shrink: 0;
    width: 28px;
    height: 28px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    font-weight: 800;
    background: #e2e8f0;
    color: #0f172a;
}

.cm-step.is-depart .cm-step-icon {
    background: #16a34a;
    color: #fff;
}

.cm-step.is-arrive .cm-step-icon {
    background: #dc2626;
    color: #fff;
}

.cm-step-body {
    flex: 1;
    min-width: 0;
}

.cm-step-title {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    font-size: 0.85rem;
}

.cm-step-dist {
    flex-shrink: 0;
    font-size: 0.74rem;
    font-weight: 700;
    opacity: 0.7;
}

.cm-step-desc {
    margin: 3px 0 0;
    font-size: 0.8rem;
    line-height: 1.4;
    opacity: 0.82;
}

/* Kanvas Peta Terintegrasi */
.cm-map-card {
    background: var(--surface, #ffffff);
    border: 1px solid var(--line, #e2e8f0);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 32px rgba(15, 23, 42, 0.07);
}

.cm-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 18px;
    border-bottom: 1px solid var(--line, #e2e8f0);
    background: rgba(29, 70, 145, 0.03);
}

.cm-route-banner {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 0.9rem;
}

.cm-route-arrow {
    opacity: 0.55;
    font-weight: 700;
}

.cm-toolbar-right {
    display: flex;
    align-items: center;
    gap: 14px;
}

.cm-toggle {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
}

.cm-zoom-group {
    display: inline-flex;
    border: 1px solid var(--line, #cbd5e1);
    border-radius: 999px;
    background: var(--surface, #ffffff);
    overflow: hidden;
}

.cm-zoom-group button {
    border: none;
    background: transparent;
    color: inherit;
    padding: 5px 11px;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
}

.cm-zoom-group button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.cm-viewport {
    overflow: hidden;
    background: #ffffff;
}

.cm-viewport.is-zoomed {
    overflow: auto;
    max-height: 82vh;
}

.cm-map-foot {
    padding: 11px 18px;
    border-top: 1px solid var(--line, #e2e8f0);
    background: rgba(29, 70, 145, 0.02);
}

.cm-canvas {
    position: relative;
    min-width: 100%;
    transition: width 0.2s ease;
}

.cm-image {
    display: block;
    width: 100%;
    height: 100%;
    user-select: none;
}

.cm-svg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 10;
}

.cm-animated-dash {
    animation: cmDashFlow 1.1s linear infinite;
}

@keyframes cmDashFlow {
    from {
        stroke-dashoffset: 6;
    }
    to {
        stroke-dashoffset: 0;
    }
}

.cm-room-dot {
    position: absolute;
    z-index: 15;
    width: 11px;
    height: 11px;
    transform: translate(-50%, -50%);
    border-radius: 999px;
    border: 2px solid #ffffff;
    background: rgba(29, 70, 145, 0.72);
    cursor: pointer;
    padding: 0;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.35);
    transition: transform 0.15s ease, background 0.15s ease;
}

.cm-room-dot:hover,
.cm-room-dot.is-selected {
    transform: translate(-50%, -50%) scale(1.65);
    background: #f59e0b;
    z-index: 25;
}

.cm-room-dot.is-origin,
.cm-room-dot.is-dest {
    opacity: 0;
    pointer-events: none;
}

.cm-pin {
    position: absolute;
    z-index: 30;
    transform: translate(-50%, -50%);
    display: inline-flex;
    align-items: center;
    gap: 5px;
    pointer-events: none;
}

.cm-pin-badge {
    position: relative;
    z-index: 2;
    width: 26px;
    height: 26px;
    border-radius: 999px;
    border: 2.5px solid #ffffff;
    color: #ffffff;
    font-size: 0.78rem;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
}

.cm-pin-origin .cm-pin-badge {
    background: #16a34a;
}

.cm-pin-dest .cm-pin-badge {
    background: #dc2626;
}

.cm-pin-pulse {
    position: absolute;
    left: 13px;
    top: 13px;
    width: 26px;
    height: 26px;
    transform: translate(-50%, -50%);
    border-radius: 999px;
    animation: cmPulse 1.8s ease-out infinite;
}

.cm-pin-origin .cm-pin-pulse {
    background: rgba(22, 163, 74, 0.45);
}

.cm-pin-dest .cm-pin-pulse {
    background: rgba(220, 38, 38, 0.45);
}

@keyframes cmPulse {
    0% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0.9;
    }
    100% {
        transform: translate(-50%, -50%) scale(2.1);
        opacity: 0;
    }
}

.cm-pin-label {
    background: rgba(15, 23, 42, 0.9);
    color: #ffffff;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 999px;
    white-space: nowrap;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.28);
}

.cm-step-focus {
    position: absolute;
    z-index: 28;
    width: 18px;
    height: 18px;
    transform: translate(-50%, -50%);
    border-radius: 999px;
    border: 3px solid #f59e0b;
    background: #ffffff;
    box-shadow: 0 0 0 6px rgba(245, 158, 11, 0.35);
    pointer-events: none;
}

.cm-walker {
    position: absolute;
    z-index: 35;
    width: 16px;
    height: 16px;
    transform: translate(-50%, -50%);
    border-radius: 999px;
    background: #f59e0b;
    border: 3px solid #1D4691;
    box-shadow: 0 0 0 5px rgba(245, 158, 11, 0.4);
    pointer-events: none;
}

.cm-popover {
    position: absolute;
    z-index: 40;
    transform: translate(-50%, -100%);
    min-width: 210px;
    background: #0f172a;
    color: #ffffff;
    border-radius: 14px;
    padding: 12px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
}

.cm-popover-head {
    display: flex;
    justify-content: space-between;
    align-items: start;
    gap: 8px;
    font-size: 0.84rem;
}

.cm-popover-close {
    border: none;
    background: transparent;
    color: #94a3b8;
    font-size: 1.1rem;
    line-height: 1;
    cursor: pointer;
}

.cm-popover-meta {
    margin: 3px 0 10px;
    font-size: 0.74rem;
    color: #cbd5e1;
}

.cm-popover-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
}

.cm-pop-btn {
    border: none;
    border-radius: 8px;
    padding: 6px 8px;
    font-size: 0.72rem;
    font-weight: 700;
    color: #ffffff;
    cursor: pointer;
}

.cm-pop-start {
    background: #16a34a;
}

.cm-pop-end {
    background: #dc2626;
}

.cm-hint {
    margin: 0;
    font-size: 0.8rem;
    opacity: 0.78;
}
</style>
