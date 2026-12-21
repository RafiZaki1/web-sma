<template>
  <div>
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:14px;margin-bottom:28px">
      <div class="filter-bar" style="margin-bottom:0" role="group" aria-label="Saring kategori berita">
        <button
          v-for="cat in categories"
          :key="cat"
          type="button"
          class="pill-btn"
          :class="{ active: selectedCategory === cat }"
          :aria-pressed="selectedCategory === cat"
          @click="selectedCategory = cat"
        >
          {{ cat }}
        </button>
      </div>

      <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
        <label for="news-source" class="sr-only">Saring sumber berita</label>
        <select id="news-source" v-model="selectedSource" class="form-input" style="width:auto;padding:8px 14px;font-size:14px">
          <option value="Semua">Semua Sumber</option>
          <option value="instagram">Dari Instagram</option>
          <option value="manual">Berita Sekolah</option>
          <option value="media">Liputan Media</option>
        </select>
        <label for="news-q" class="sr-only">Cari judul berita</label>
        <input
          id="news-q"
          v-model="search"
          type="search"
          class="form-input"
          placeholder="Cari judul berita..."
          style="width:min(240px,100%);padding:8px 14px;font-size:14px"
        />
      </div>
    </div>

    <p class="sr-only" aria-live="polite">{{ filteredNews.length }} berita ditampilkan</p>
    <div v-if="paginatedNews.length" class="news-grid">
      <a
        v-for="item in paginatedNews"
        :key="item.id"
        :href="'/berita/' + item.slug"
        class="card"
        style="border:1px solid var(--line);border-radius:20px;padding:16px;background:var(--paper)"
      >
        <div class="ph">
          <img :src="item.image_url" alt="" loading="lazy" decoding="async" width="640" height="400" />
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
          <span v-if="!isLegacySite(item)" class="src" :class="{ manual: item.source !== 'instagram' }">
            <svg v-if="item.source === 'instagram'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="18" height="18" rx="5" />
              <circle cx="12" cy="12" r="4" />
              <circle cx="17.5" cy="6.5" r="1" fill="currentColor" />
            </svg>
            {{ item.source === 'instagram' ? 'Dari Instagram' : (item.source === 'media' ? 'Liputan ' + item.author : 'Berita Sekolah') }}
          </span>
          <span class="level">{{ item.category }}</span>
        </div>
        <h3>{{ item.title }}</h3>
        <p style="font-size:14px;color:var(--muted);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
          {{ item.excerpt }}
        </p>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:4px">
          <time class="date">{{ formatDate(item.published_at) }}</time>
          <span style="font-size:12px;font-weight:600;color:var(--ink-2)">Baca berita &rarr;</span>
        </div>
      </a>
    </div>

    <nav v-if="isPaginated" ref="paginationNav" class="news-pagination" aria-label="Halaman berita">
      <div class="news-pagination-btns">
        <button type="button" class="news-page-btn" :disabled="currentPage <= 1" @click="goPage(currentPage - 1)">
          &larr; Sebelumnya
        </button>
        <template v-for="(p, idx) in pageButtons" :key="idx">
          <span v-if="p === '...'" class="news-page-dots" aria-hidden="true">…</span>
          <button
            v-else
            type="button"
            class="news-page-btn"
            :class="{ 'is-active': p === currentPage }"
            :aria-current="p === currentPage ? 'page' : undefined"
            @click="goPage(p)"
          >
            {{ p }}
          </button>
        </template>
        <button type="button" class="news-page-btn" :disabled="currentPage >= totalPages" @click="goPage(currentPage + 1)">
          Berikutnya &rarr;
        </button>
      </div>
    </nav>

    <div v-if="!filteredNews.length" class="surface-card" style="text-align:center;padding:48px 24px">
      <h3>Tidak ada berita yang cocok</h3>
      <p style="color:var(--muted);margin-top:6px">Coba ubah filter kategori atau kata kunci pencarian Anda.</p>
      <button type="button" class="btn btn-ink" style="margin-top:16px" @click="resetFilter">Reset Filter</button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, nextTick } from 'vue';

const PER_PAGE = 20;

const props = defineProps({
  initialNews: { type: Array, default: () => [] },
  initialQuery: { type: String, default: '' },
  initialCategory: { type: String, default: '' },
});

const selectedCategory = ref(String(props.initialCategory || 'Semua'));
const selectedSource = ref('Semua');
const search = ref(String(props.initialQuery || ''));
const initialPage = Math.max(1, parseInt(new URLSearchParams(window.location.search).get('halaman') || '1', 10) || 1);
const currentPage = ref(initialPage);
const paginationNav = ref(null);

const categories = computed(() => {
  const set = new Set(['Semua']);
  props.initialNews.forEach((n) => set.add(n.category));
  if (props.initialCategory) set.add(String(props.initialCategory));
  return Array.from(set);
});

const filteredNews = computed(() => {
  return props.initialNews.filter((item) => {
    const matchCat = selectedCategory.value === 'Semua' || item.category === selectedCategory.value;
    const matchSrc = selectedSource.value === 'Semua' || item.source === selectedSource.value;
    const q = search.value.trim().toLowerCase();
    const matchQ = !q || item.title.toLowerCase().includes(q) || (item.excerpt && item.excerpt.toLowerCase().includes(q));
    return matchCat && matchSrc && matchQ;
  });
});

const syncPageUrl = (page) => {
  try {
    const url = new URL(window.location.href);
    if (page > 1) url.searchParams.set('halaman', String(page));
    else url.searchParams.delete('halaman');
    history.replaceState(history.state, '', url.pathname + url.search + url.hash);
  } catch {}
};

watch([selectedCategory, selectedSource, search], () => {
  currentPage.value = 1;
  syncPageUrl(1);
});

const isPaginated = computed(() => filteredNews.value.length > PER_PAGE);
const totalPages = computed(() => (isPaginated.value ? Math.ceil(filteredNews.value.length / PER_PAGE) : 1));
const paginatedNews = computed(() => {
  if (!isPaginated.value) return filteredNews.value;
  const safePage = Math.min(currentPage.value, totalPages.value);
  const start = (safePage - 1) * PER_PAGE;
  return filteredNews.value.slice(start, start + PER_PAGE);
});

const pageButtons = computed(() => {
  const total = totalPages.value;
  const cur = currentPage.value;
  if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
  const pages = [1];
  if (cur > 3) pages.push('...');
  for (let p = Math.max(2, cur - 1); p <= Math.min(total - 1, cur + 1); p++) pages.push(p);
  if (cur < total - 2) pages.push('...');
  pages.push(total);
  return pages;
});

const goPage = async (page) => {
  if (page >= 1 && page <= totalPages.value && page !== currentPage.value) {
    const beforeTop = paginationNav.value?.getBoundingClientRect().top ?? null;
    currentPage.value = page;
    syncPageUrl(page);
    await nextTick();
    if (beforeTop !== null && paginationNav.value) {
      const afterTop = paginationNav.value.getBoundingClientRect().top;
      const diff = afterTop - beforeTop;
      if (Math.abs(diff) > 1) {
        window.scrollTo({ top: Math.max(0, window.scrollY + diff), left: window.scrollX, behavior: 'auto' });
      }
    }
  }
};

const resetFilter = () => {
  selectedCategory.value = 'Semua';
  selectedSource.value = 'Semua';
  search.value = '';
  currentPage.value = 1;
  syncPageUrl(1);
};

const isLegacySite = (item) => String(item?.source_url || '').includes('sman1mojokerto.sch.id');

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  return new Date(dateStr).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  });
};
</script>
