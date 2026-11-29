<template>
  <div>
    <!-- Tombol gerigi melayang -->
    <button
      ref="fabEl"
      type="button"
      class="theme-fab"
      :aria-expanded="isOpen ? 'true' : 'false'"
      aria-controls="theme-drawer"
      aria-label="Buka gaya tampilan"
      title="Gaya tampilan"
      @click="open"
    >
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
        <circle cx="12" cy="12" r="3" />
      </svg>
      <span v-if="!hasVisited" class="theme-fab-dot" aria-hidden="true"></span>
    </button>

    <Transition name="theme-fade">
      <div v-if="isOpen" class="theme-overlay" @click="cancel"></div>
    </Transition>

    <Transition name="theme-slide">
      <aside
        v-if="isOpen"
        id="theme-drawer"
        class="theme-drawer"
        role="dialog"
        aria-modal="true"
        aria-labelledby="theme-drawer-title"
        @keydown="trapFocus"
        ref="drawerEl"
      >
        <header class="td-head">
          <button ref="backEl" type="button" class="td-back" aria-label="Tutup gaya tampilan" @click="cancel">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
          </button>
          <div>
            <h2 id="theme-drawer-title">Gaya Tampilan</h2>
            <p>Pilih nuansa Smansa versimu</p>
          </div>
        </header>

        <div class="td-body">
          <!-- Mode tampilan -->
          <section aria-labelledby="td-mode-title">
            <div class="td-label">
              <h3 id="td-mode-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="13.5" cy="6.5" r="1.3" /><circle cx="17.5" cy="10.5" r="1.3" /><circle cx="8.5" cy="7.5" r="1.3" /><circle cx="6.5" cy="12.5" r="1.3" /><path d="M12 2a10 10 0 0 0 0 20c1.1 0 2-.9 2-2 0-.5-.2-1-.5-1.3-.3-.4-.5-.8-.5-1.3 0-1.1.9-2 2-2h2.4A5.6 5.6 0 0 0 22 9.8C22 5.5 17.5 2 12 2Z" /></svg>
                Suasana Layar
              </h3>
              <small>{{ modeHint }}</small>
            </div>
            <div class="td-modes" role="radiogroup" aria-labelledby="td-mode-title">
              <span class="td-mode-pill" :style="{ transform: `translateX(calc(${modeIndex} * (100% + 4px)))` }" aria-hidden="true"></span>
              <button
                v-for="m in modes"
                :key="m.id"
                type="button"
                role="radio"
                :aria-checked="draftMode === m.id ? 'true' : 'false'"
                class="td-mode"
                :class="{ active: draftMode === m.id }"
                @click="pickMode(m.id)"
              >
                <svg v-if="m.id === 'light'" class="ic-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" /></svg>
                <svg v-else class="ic-moon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" /></svg>
                {{ m.label }}
              </button>
            </div>
          </section>

          <!-- Warna tema -->
          <section aria-labelledby="td-color-title">
            <div class="td-label">
              <h3 id="td-color-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5S5 13 5 15a7 7 0 0 0 7 7Z" /></svg>
                Palet Warna
              </h3>
              <small>{{ currentTheme.name }}</small>
            </div>
            <div class="td-colors" role="radiogroup" aria-labelledby="td-color-title">
              <button
                v-for="t in themes"
                :key="t.id"
                type="button"
                role="radio"
                :aria-checked="draftColor === t.id ? 'true' : 'false'"
                :aria-label="t.name"
                class="td-color"
                :class="{ active: draftColor === t.id }"
                :style="{ '--c': t.swatch }"
                @click="pickColor(t.id)"
              >
                <span class="td-swatch"><span></span></span>
                {{ t.short }}
                <span v-if="draftColor === t.id" class="td-check" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7" /></svg>
                </span>
              </button>
            </div>
          </section>

          <!-- Pratinjau -->
          <section aria-labelledby="td-preview-title">
            <div class="td-label">
              <h3 id="td-preview-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" /><circle cx="12" cy="12" r="3" /></svg>
                Contoh Tampilan
              </h3>
              <small>Berubah seketika</small>
            </div>
            <div class="td-preview" aria-hidden="true">
              <div>
                <div class="td-pv-bar"><i></i><i></i></div>
                <h4>Smansa<br /><em>Pasti Bisa.</em></h4>
                <p>Begini kira-kira wajah website dengan pilihanmu.</p>
                <span class="td-pv-btn">Daftar SPMB</span>
              </div>
              <div class="td-pv-win">
                <div class="td-pv-dots"><i></i><i></i><i></i></div>
                <div class="td-pv-row"><span class="td-pv-sq"></span><span class="td-pv-line ink" style="flex:1"></span></div>
                <span class="td-pv-line"></span>
                <span class="td-pv-line" style="width:70%"></span>
                <span class="td-pv-cta"></span>
              </div>
            </div>
          </section>

          <button v-if="draftColor !== DEFAULT_COLOR || draftMode !== DEFAULT_MODE" type="button" class="td-reset" @click="resetDraft">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8" /><path d="M3 3v5h5" /></svg>
            Kembali ke warna asli Smansa
          </button>
        </div>

        <footer class="td-foot">
          <button type="button" class="td-btn td-btn-ghost" @click="cancel">Urungkan</button>
          <button type="button" class="td-btn td-btn-primary" :disabled="!isDirty" @click="save">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5L20 7" /></svg>
            Pakai Tema
          </button>
        </footer>
      </aside>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, nextTick, onMounted, onUnmounted } from 'vue';

const KEY_COLOR = 'smansa_theme_color';
const KEY_MODE = 'smansa_theme_mode';
const KEY_VISITED = 'smansa_theme_visited';
const DEFAULT_COLOR = 'smansa';
const DEFAULT_MODE = 'light';

const modes = [
  { id: 'light', label: 'Terang' },
  { id: 'dark', label: 'Gelap' },
];

// Urutan grid 3x3. primary = warna meta mode terang, dark = warna meta mode gelap.
const themes = [
  { id: 'smansa', short: 'Smansa', name: 'Biru Smansa', swatch: '#1D4691', primary: '#1D4691', dark: '#0B111E' },
  { id: 'royal', short: 'Ungu', name: 'Ungu Cendekia', swatch: '#5F37A3', primary: '#4A2882', dark: '#100C1A' },
  { id: 'majapahit', short: 'Majapahit', name: 'Merah Majapahit', swatch: '#AD3036', primary: '#8E2429', dark: '#160C0E' },
  { id: 'mawar', short: 'Mawar', name: 'Merah Mawar', swatch: '#C2306A', primary: '#A3214F', dark: '#150A10' },
  { id: 'langit', short: 'Langit', name: 'Biru Langit', swatch: '#1484C9', primary: '#0B6AA8', dark: '#07121B' },
  { id: 'jingga', short: 'Senja', name: 'Jingga Senja', swatch: '#D2591A', primary: '#B4460F', dark: '#150D08' },
  { id: 'sawo', short: 'Sawo', name: 'Coklat Sawo', swatch: '#966039', primary: '#7A4B2A', dark: '#120E0B' },
  { id: 'adiwiyata', short: 'Adiwiyata', name: 'Hijau Adiwiyata', swatch: '#1E7A50', primary: '#15603E', dark: '#091410' },
  { id: 'samudra', short: 'Samudra', name: 'Toska Samudra', swatch: '#14798E', primary: '#0E5E6F', dark: '#081317' },
];

const isOpen = ref(false);
const hasVisited = ref(true);
const fabEl = ref(null);
const backEl = ref(null);
const drawerEl = ref(null);

const savedColor = ref(DEFAULT_COLOR);
const savedMode = ref(DEFAULT_MODE);
const draftColor = ref(DEFAULT_COLOR);
const draftMode = ref(DEFAULT_MODE);
const systemDark = ref(false);
let mq = null;
let animTimer = null;

const currentTheme = computed(() => themes.find((t) => t.id === draftColor.value) || themes[0]);
const modeIndex = computed(() => Math.max(0, modes.findIndex((m) => m.id === draftMode.value)));
const isDirty = computed(() => draftColor.value !== savedColor.value || draftMode.value !== savedMode.value);
const modeHint = computed(() => {
  return draftMode.value === 'dark' ? 'Ramah mata saat malam' : 'Cocok untuk siang hari';
});

const resolve = (mode) => (mode === 'system' ? (systemDark.value ? 'dark' : 'light') : mode);

const apply = (color, mode, animate = true) => {
  const html = document.documentElement;
  if (animate) {
    html.classList.add('theme-animating');
    clearTimeout(animTimer);
    animTimer = setTimeout(() => html.classList.remove('theme-animating'), 400);
  }
  const resolved = resolve(mode);
  html.setAttribute('data-color', color);
  html.setAttribute('data-mode', resolved);
  const t = themes.find((x) => x.id === color) || themes[0];
  document.querySelector('meta[name="theme-color"]')?.setAttribute('content', resolved === 'dark' ? t.dark : t.primary);
};

const pickColor = (id) => { draftColor.value = id; apply(draftColor.value, draftMode.value); };
const pickMode = (id) => { draftMode.value = id; apply(draftColor.value, draftMode.value); };
const resetDraft = () => { draftColor.value = DEFAULT_COLOR; draftMode.value = DEFAULT_MODE; apply(DEFAULT_COLOR, DEFAULT_MODE); };

const lockScroll = (on) => { document.body.style.overflow = on ? 'hidden' : ''; };

const open = async () => {
  draftColor.value = savedColor.value;
  draftMode.value = savedMode.value;
  isOpen.value = true;
  lockScroll(true);
  if (!hasVisited.value) {
    hasVisited.value = true;
    try { localStorage.setItem(KEY_VISITED, '1'); } catch {}
  }
  await nextTick();
  backEl.value?.focus();
};

const close = async () => {
  isOpen.value = false;
  lockScroll(false);
  await nextTick();
  fabEl.value?.focus();
};

const cancel = () => {
  if (isDirty.value) apply(savedColor.value, savedMode.value);
  draftColor.value = savedColor.value;
  draftMode.value = savedMode.value;
  close();
};

const save = () => {
  savedColor.value = draftColor.value;
  savedMode.value = draftMode.value;
  try {
    localStorage.setItem(KEY_COLOR, savedColor.value);
    localStorage.setItem(KEY_MODE, savedMode.value);
  } catch {}
  close();
};

const trapFocus = (e) => {
  if (e.key === 'Escape') { e.preventDefault(); cancel(); return; }
  if (e.key !== 'Tab' || !drawerEl.value) return;
  const items = [...drawerEl.value.querySelectorAll('button:not([disabled])')];
  if (!items.length) return;
  const first = items[0];
  const last = items[items.length - 1];
  if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
  else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
};

const onSystemChange = (e) => {
  systemDark.value = e.matches;
  const mode = isOpen.value ? draftMode.value : savedMode.value;
  if (mode === 'system') apply(isOpen.value ? draftColor.value : savedColor.value, mode);
};

onMounted(() => {
  if (window.matchMedia) {
    mq = window.matchMedia('(prefers-color-scheme: dark)');
    systemDark.value = mq.matches;
    mq.addEventListener('change', onSystemChange);
  }
  try {
    const c = localStorage.getItem(KEY_COLOR);
    const m = localStorage.getItem(KEY_MODE);
    if (c && themes.some((t) => t.id === c)) savedColor.value = c;
    if (m && modes.some((x) => x.id === m)) savedMode.value = m;
    hasVisited.value = localStorage.getItem(KEY_VISITED) === '1';
  } catch {}
  draftColor.value = savedColor.value;
  draftMode.value = savedMode.value;
  apply(savedColor.value, savedMode.value, false);
});

onUnmounted(() => {
  mq?.removeEventListener('change', onSystemChange);
  clearTimeout(animTimer);
  lockScroll(false);
});
</script>
