<template>
  <div>
    <div class="filter-bar">
      <button
        v-for="lvl in levels"
        :key="lvl"
        type="button"
        class="pill-btn"
        :class="{ active: activeLevel === lvl }"
        @click="activeLevel = lvl"
      >
        {{ lvl === 'Semua' ? 'Semua Tingkat' : 'Tingkat ' + lvl }}
      </button>
    </div>

    <ul class="list">
      <li v-for="item in displayedAchievements" :key="item.id">
        <span class="medal" :class="'m' + item.rank" :title="item.medal_label">
          {{ item.rank }}
        </span>
        <div>
          <b>{{ item.title }}</b>
          <span>{{ item.student_name }} ({{ item.student_class || item.year }}) &bull; {{ item.category }}</span>
        </div>
        <span class="level" :class="item.level">{{ item.level }}</span>
      </li>
    </ul>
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
const levels = ['Semua', 'Nasional', 'Provinsi', 'Kota'];

const displayedAchievements = computed(() => {
  const filtered = props.initialAchievements.filter((a) => {
    return activeLevel.value === 'Semua' || a.level === activeLevel.value;
  });
  return props.limit > 0 ? filtered.slice(0, props.limit) : filtered;
});
</script>
