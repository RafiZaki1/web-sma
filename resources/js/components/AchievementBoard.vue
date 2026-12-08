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
      <li v-for="item in displayedAchievements" :key="item.id">
        <span class="ach-media">
          <img class="ach-photo" :class="{ 'is-placeholder': !item.image_url }" :src="item.image_url || '/images/logo-smansa.webp'" :alt="item.image_url ? 'Dokumentasi ' + item.title : ''" loading="lazy" width="72" height="72" />
          <span class="medal" :class="'m' + Math.min(item.rank, 4)" aria-hidden="true">{{ item.rank <= 3 ? item.rank : '★' }}</span>
        </span>
        <div>
          <b>{{ item.medal_label }} · {{ item.title }}</b>
          <span>{{ [item.student_name, item.student_class, item.category].filter(Boolean).join(' • ') }}</span>
          <span class="ach-when"><time>{{ item.when }}</time><template v-if="item.source_url"> · <a :href="item.source_url" target="_blank" rel="noopener">sumber</a></template></span>
        </div>
        <span v-if="item.level" class="level" :class="item.level">{{ item.level }}</span>
      </li>
    </ul>
    <p v-if="!displayedAchievements.length" class="empty-note">Belum ada prestasi di tingkat ini.</p>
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
