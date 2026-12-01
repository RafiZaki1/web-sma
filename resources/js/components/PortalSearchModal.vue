<template>
  <div class="search-root">
    <button ref="trigger" type="button" class="btn-search-trigger" aria-haspopup="dialog" aria-label="Cari berita, guru, unduhan, dan halaman" @click="openModal">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
        <circle cx="11" cy="11" r="7" />
        <path d="m20 20-3.5-3.5" />
      </svg>
      <span class="search-trigger-text" aria-hidden="true">Cari info...</span>
      <kbd aria-hidden="true">Ctrl K</kbd>
    </button>

    <div v-if="isOpen" class="modal-backdrop" @click.self="closeModal">
      <div class="modal-card search-card" role="dialog" aria-modal="true" aria-labelledby="search-title" @keydown="onDialogKeydown">
        <h2 id="search-title" class="sr-only">Pencarian website</h2>
        <div class="search-bar">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
          </svg>
          <label for="portal-search-input" class="sr-only">Kata kunci</label>
          <input
            id="portal-search-input"
            ref="searchInput"
            v-model="query"
            type="search"
            autocomplete="off"
            maxlength="80"
            placeholder="Cari berita, guru, unduhan, jadwal, atau halaman…"
            aria-describedby="search-status"
            @input="onInput"
          />
          <button type="button" class="pill-btn" @click="closeModal">Tutup <span aria-hidden="true">(Esc)</span></button>
        </div>

        <p id="search-status" class="sr-only" aria-live="polite">{{ statusText }}</p>

        <div ref="resultsEl" class="search-results">
          <div v-if="loading" class="search-state" aria-hidden="true">
            <span class="spinner spinner-dark"></span> Mencari…
          </div>

          <div v-else-if="error" class="search-state is-error" role="alert">
            <p><b>Pencarian gagal dimuat.</b> Periksa koneksi internet Anda.</p>
            <button type="button" class="btn btn-outline" @click="fetchResults">Coba lagi</button>
          </div>

          <template v-else-if="groups.length">
            <p v-if="!hasQuery" class="search-hint">Mulai mengetik minimal 2 huruf. Berikut yang sering dicari:</p>
            <section v-for="group in groups" :key="group.key" class="search-group" :aria-label="group.label">
              <h3>{{ group.label }}</h3>
              <ul>
                <li v-for="(item, i) in group.items" :key="group.key + i">
                  <a :href="item.url" :download="item.download ? '' : null" class="search-item" @click="closeModal">
                    <span class="search-item-icon" aria-hidden="true">{{ icons[group.key] || '•' }}</span>
                    <span class="search-item-text">
                      <b v-html="highlight(item.title)"></b>
                      <small>{{ item.meta }}</small>
                    </span>
                    <span v-if="item.download" class="search-item-tag">Unduh</span>
                  </a>
                </li>
              </ul>
            </section>
          </template>

          <div v-else class="search-state">
            <p>Tidak ada hasil untuk “<b>{{ query }}</b>”.</p>
            <p class="muted">Coba kata lain, misalnya <button type="button" class="link-btn" @click="useExample('SPMB')">SPMB</button>, <button type="button" class="link-btn" @click="useExample('matematika')">matematika</button>, atau <button type="button" class="link-btn" @click="useExample('kalender')">kalender</button>.</p>
          </div>
        </div>
        <p class="search-foot" aria-hidden="true"><kbd>↑</kbd><kbd>↓</kbd> pilih · <kbd>Enter</kbd> buka · <kbd>Esc</kbd> tutup</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';

const isOpen = ref(false);
const query = ref('');
const loading = ref(false);
const error = ref(false);
const groups = ref([]);
const searchInput = ref(null);
const resultsEl = ref(null);
const trigger = ref(null);
let timer = null;
let controller = null;

const icons = { pages: '◧', news: '✎', teachers: '☺', documents: '⤓', agendas: '◷', achievements: '★', extracurriculars: '◎' };
const hasQuery = computed(() => query.value.trim().length >= 2);
const total = computed(() => groups.value.reduce((n, g) => n + g.items.length, 0));
const statusText = computed(() => {
  if (loading.value) return 'Mencari…';
  if (error.value) return 'Pencarian gagal dimuat.';
  if (!hasQuery.value) return '';
  return total.value ? `${total.value} hasil ditemukan.` : 'Tidak ada hasil.';
});

const escapeHtml = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const highlight = (text) => {
  const safe = escapeHtml(text);
  const q = query.value.trim();
  if (q.length < 2) return safe;
  const re = new RegExp(`(${escapeHtml(q).replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'ig');
  return safe.replace(re, '<mark>$1</mark>');
};

const fetchResults = async () => {
  controller?.abort();
  controller = new AbortController();
  loading.value = true;
  error.value = false;
  try {
    const res = await fetch(`/api/portal/search?q=${encodeURIComponent(query.value.trim())}`, {
      headers: { Accept: 'application/json' },
      signal: controller.signal,
    });
    if (!res.ok) throw new Error(String(res.status));
    const data = await res.json();
    groups.value = data.groups || [];
  } catch (e) {
    if (e.name === 'AbortError') return;
    error.value = true;
  }
  loading.value = false;
};

const onInput = () => {
  clearTimeout(timer);
  timer = setTimeout(fetchResults, 220);
};

const useExample = (word) => {
  query.value = word;
  fetchResults();
  searchInput.value?.focus();
};

const openModal = async () => {
  isOpen.value = true;
  document.documentElement.classList.add('modal-open');
  await nextTick();
  searchInput.value?.focus();
  if (!groups.value.length && !error.value) fetchResults();
};

const closeModal = () => {
  if (!isOpen.value) return;
  isOpen.value = false;
  document.documentElement.classList.remove('modal-open');
  nextTick(() => trigger.value?.focus());
};

// Panah atas/bawah berpindah antar hasil; Tab dibatasi di dalam dialog.
const onDialogKeydown = (e) => {
  const links = [...(resultsEl.value?.querySelectorAll('a.search-item') || [])];
  const idx = links.indexOf(document.activeElement);
  if (e.key === 'ArrowDown' && links.length) {
    e.preventDefault();
    links[Math.min(idx + 1, links.length - 1)].focus();
  } else if (e.key === 'ArrowUp' && links.length) {
    e.preventDefault();
    if (idx <= 0) searchInput.value?.focus();
    else links[idx - 1].focus();
  } else if (e.key === 'Tab') {
    const focusables = [...e.currentTarget.querySelectorAll('input, button, a[href]')].filter((el) => !el.disabled && el.offsetParent !== null);
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  }
};

const onKeydown = (e) => {
  if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
    e.preventDefault();
    isOpen.value ? closeModal() : openModal();
  } else if (e.key === 'Escape' && isOpen.value) {
    closeModal();
  }
};

onMounted(() => window.addEventListener('keydown', onKeydown));
onUnmounted(() => window.removeEventListener('keydown', onKeydown));
</script>
