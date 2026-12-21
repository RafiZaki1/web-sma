<template>
  <div>
    <div class="filter-bar" role="group" aria-label="Saring prestasi menurut tingkat">
      <button
        v-for="lvl in levels"
        :key="lvl"
        type="button"
        class="pill-btn"
        :class="{ active: activeLevel === lvl }"
        :aria-pressed="activeLevel === lvl"
        @click="activeLevel = lvl"
      >
        {{ lvl === 'Semua' ? 'Semua Tingkat' : 'Tingkat ' + lvl }}
      </button>
    </div>

    <ul class="list achievement-list">
      <li v-for="item in displayedAchievements" :key="item.id" class="is-clickable" @click="selected = item">
        <span class="ach-media">
          <img class="ach-photo" :class="{ 'is-placeholder': !item.image_url }" :src="item.image_url || '/images/logo-smansa.webp'" :alt="item.image_url ? 'Dokumentasi ' + item.title : ''" loading="lazy" width="72" height="72" />
          <span class="medal" :class="'m' + Math.min(item.rank, 4)" aria-hidden="true">{{ item.rank <= 3 ? item.rank : '★' }}</span>
        </span>
        <div>
          <b class="ach-title-link">{{ item.medal_label }} · {{ item.title }}</b>
          <span>{{ [item.student_name, item.student_class, item.category].filter(Boolean).join(' • ') }}</span>
          <p v-if="item.summary || item.details" class="ach-summary">{{ item.summary || item.details }}</p>
          <span class="ach-when">
            <time>{{ item.when }}</time>
            · <button type="button" class="ach-detail-btn" @click.stop="selected = item">Lihat detail</button>
            <template v-if="hasExternalSource(item)"> · <a :href="item.source_url" target="_blank" rel="noopener" @click.stop>sumber ↗</a></template>
          </span>
        </div>
        <span v-if="item.level" class="level" :class="item.level">{{ item.level }}</span>
      </li>
    </ul>
    <p v-if="!displayedAchievements.length" class="empty-note">Belum ada prestasi di tingkat ini.</p>

    <!-- Modal Detail Prestasi (untuk Beranda) -->
    <div v-if="selected" class="ach-vue-overlay" role="dialog" aria-modal="true" :aria-label="selected.title" @click.self="selected = null">
      <div class="ach-dialog-card">
        <div class="ach-dialog-head">
          <div class="ach-dialog-badges">
            <span v-if="selected.category" class="ach-dlg-badge">{{ selected.category }}</span>
            <span v-if="selected.level" class="ach-dlg-badge is-accent">Tingkat {{ selected.level }}</span>
          </div>
          <button type="button" class="ach-dialog-close" aria-label="Tutup detail prestasi" @click="selected = null">&times;</button>
        </div>

        <div class="ach-dialog-hero">
          <img
            :src="selected.image_url || '/images/logo-smansa.webp'"
            :alt="selected.image_url ? 'Dokumentasi ' + selected.title : ''"
            class="ach-dialog-img"
            :class="{ 'is-placeholder': !selected.image_url }"
          />
          <div class="ach-dialog-heading">
            <p class="ach-dialog-medal">{{ selected.medal_label }}</p>
            <h2 class="ach-dialog-title">{{ selected.title }}</h2>
          </div>
        </div>

        <dl class="ach-dialog-meta">
          <div v-if="selected.student_name"><dt>Peraih</dt><dd>{{ selected.student_name }}</dd></div>
          <div v-if="selected.student_class"><dt>Kelas / Tim</dt><dd>{{ selected.student_class }}</dd></div>
          <div v-if="selected.organizer"><dt>Penyelenggara</dt><dd>{{ selected.organizer }}</dd></div>
          <div v-if="selected.when"><dt>Waktu</dt><dd>{{ selected.when }}</dd></div>
        </dl>

        <div v-if="selected.summary" class="ach-dialog-section">
          <h3>Ringkasan Singkat</h3>
          <p>{{ selected.summary }}</p>
        </div>

        <div v-if="selected.details" class="ach-dialog-section">
          <h3>Detail Lengkap</h3>
          <div class="ach-dialog-details">{{ selected.details }}</div>
        </div>

        <div class="ach-dialog-foot">
          <a v-if="hasExternalSource(selected)" :href="selected.source_url" target="_blank" rel="noopener" class="btn btn-ink">Baca selengkapnya di sumber ↗</a>
          <button type="button" class="btn btn-line" @click="selected = null">Tutup</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  initialAchievements: {
    type: Array,
    default: () => [],
  },
  limit: {
    type: Number,
    default: 0,
  },
});

const activeLevel = ref('Semua');
const selected = ref(null);
const hasExternalSource = (item) => Boolean(item?.source_url && !String(item.source_url).includes('sman1mojokerto.sch.id'));
const order = ['Internasional', 'Nasional', 'Provinsi', 'Kota/Kab', 'Kota', 'Kabupaten', 'Terbuka'];
const levels = computed(() => {
  const present = new Set(props.initialAchievements.map((a) => a.level).filter(Boolean));
  return ['Semua', ...order.filter((l) => present.has(l)), ...[...present].filter((l) => !order.includes(l))];
});

const displayedAchievements = computed(() => {
  const filtered = props.initialAchievements.filter((a) => activeLevel.value === 'Semua' || a.level === activeLevel.value);
  return props.limit > 0 ? filtered.slice(0, props.limit) : filtered;
});
</script>
