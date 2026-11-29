<template>
  <div style="display:inline-flex;align-items:center">
    <button
      type="button"
      class="btn-search-trigger"
      @click="openModal"
      aria-label="Cari informasi sekolah"
    >
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
        <circle cx="11" cy="11" r="7" />
        <path d="m20 20-3.5-3.5" />
      </svg>
      <span>Cari info...</span>
      <kbd>Ctrl K</kbd>
    </button>

    <div v-if="isOpen" class="modal-backdrop" @click.self="closeModal">
      <div class="modal-card" role="dialog" aria-modal="true" aria-label="Pencarian cepat Smansa">
        <div style="display:flex;gap:12px;align-items:center;border-bottom:1.5px solid var(--line);padding-bottom:14px">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--heading)" stroke-width="2.2">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
          </svg>
          <input
            ref="searchInput"
            v-model="query"
            @input="onInput"
            type="search"
            placeholder="Ketik berita, prestasi, ekskul, atau jadwal SPMB..."
            style="flex:1;border:0;background:transparent;font-size:17px;font-family:var(--body);outline:none;color:var(--text)"
          />
          <button type="button" class="pill-btn" @click="closeModal">Tutup (Esc)</button>
        </div>

        <div v-if="loading" style="padding:24px 0;text-align:center;color:var(--muted)">
          Mencari data...
        </div>

        <div v-else style="display:grid;gap:20px;margin-top:18px">
          <!-- Berita -->
          <div v-if="results.news && results.news.length">
            <small style="font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em">Berita &amp; Artikel</small>
            <ul class="list" style="margin-top:8px">
              <li v-for="item in results.news" :key="'n-'+item.id" style="padding:12px 0;grid-template-columns:1fr auto">
                <a :href="'/berita/' + item.slug" style="font-weight:600;color:var(--heading)">
                  {{ item.title }}
                </a>
                <span class="level">{{ item.category }}</span>
              </li>
            </ul>
          </div>

          <!-- Prestasi -->
          <div v-if="results.achievements && results.achievements.length">
            <small style="font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em">Prestasi Siswa</small>
            <ul class="list" style="margin-top:8px">
              <li v-for="ach in results.achievements" :key="'a-'+ach.id" style="padding:12px 0;grid-template-columns:1fr auto">
                <div>
                  <b>{{ ach.title }}</b>
                  <span>{{ ach.student_name }} &bull; {{ ach.medal_label }}</span>
                </div>
                <span class="level" :class="ach.level">{{ ach.level }}</span>
              </li>
            </ul>
          </div>

          <!-- Agenda -->
          <div v-if="results.agendas && results.agendas.length">
            <small style="font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em">Agenda Akademik</small>
            <ul class="list" style="margin-top:8px">
              <li v-for="ag in results.agendas" :key="'g-'+ag.id" style="padding:12px 0;grid-template-columns:1fr auto">
                <div>
                  <b>{{ ag.title }}</b>
                  <span>{{ ag.location }}</span>
                </div>
                <span class="level">{{ formatDate(ag.event_date) }}</span>
              </li>
            </ul>
          </div>

          <div
            v-if="(!results.news || !results.news.length) && (!results.achievements || !results.achievements.length) && (!results.agendas || !results.agendas.length)"
            style="padding:28px;text-align:center;color:var(--muted)"
          >
            Tidak ditemukan hasil untuk "<b>{{ query }}</b>". Coba kata kunci seperti <i>SPMB</i>, <i>Korfball</i>, atau <i>Rapor</i>.
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue';

const isOpen = ref(false);
const query = ref('');
const loading = ref(false);
const searchInput = ref(null);
const results = ref({ news: [], achievements: [], agendas: [] });
let timer = null;

const fetchResults = async () => {
  loading.value = true;
  try {
    const res = await fetch(`/api/portal/search?q=${encodeURIComponent(query.value)}`);
    if (res.ok) {
      results.value = await res.json();
    }
  } finally {
    loading.value = false;
  }
};

const openModal = async () => {
  isOpen.value = true;
  await nextTick();
  searchInput.value?.focus();
  if (!results.value.news.length) {
    fetchResults();
  }
};

const closeModal = () => {
  isOpen.value = false;
};

const onInput = () => {
  clearTimeout(timer);
  timer = setTimeout(fetchResults, 220);
};

const onKeydown = (e) => {
  if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
    e.preventDefault();
    isOpen.value ? closeModal() : openModal();
  } else if (e.key === 'Escape' && isOpen.value) {
    closeModal();
  }
};

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  return new Date(dateStr).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
};

onMounted(() => window.addEventListener('keydown', onKeydown));
onUnmounted(() => window.removeEventListener('keydown', onKeydown));
</script>
