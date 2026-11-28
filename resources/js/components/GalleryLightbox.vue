<template>
  <div>
    <div class="filter-bar">
      <button
        v-for="cat in categories"
        :key="cat"
        type="button"
        class="pill-btn"
        :class="{ active: activeCat === cat }"
        @click="activeCat = cat"
      >
        {{ cat }}
      </button>
    </div>

    <div class="gallery">
      <figure
        v-for="(item, idx) in filteredGalleries"
        :key="item.id"
        :class="activeCat === 'Semua' ? item.grid_class : ''"
        @click="openLightbox(idx)"
      >
        <img :src="item.image_url" :alt="item.title" loading="lazy" />
        <figcaption>{{ item.title }}</figcaption>
      </figure>
    </div>

    <!-- Lightbox Modal -->
    <div v-if="activeIndex !== null" class="modal-backdrop" @click.self="closeLightbox">
      <div class="modal-card" style="max-width:860px;padding:20px;background:var(--ink-dark);color:#fff">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <span class="badge">{{ currentItem.category }}</span>
          <button type="button" class="pill-btn" @click="closeLightbox">Tutup &times;</button>
        </div>
        <div style="border-radius:14px;overflow:hidden;max-height:62vh;background:#000;display:grid;place-items:center">
          <img :src="currentItem.image_url" :alt="currentItem.title" style="max-height:62vh;width:auto;object-fit:contain" />
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;margin-top:16px">
          <div>
            <h3 style="color:#fff">{{ currentItem.title }}</h3>
            <p style="font-size:14px;color:rgba(255,255,255,.78);margin-top:4px">{{ currentItem.caption }}</p>
          </div>
          <div style="display:flex;gap:8px;flex:none">
            <button type="button" class="pill-btn" @click="prevImage">&larr; Sebelumnya</button>
            <button type="button" class="pill-btn" @click="nextImage">Berikutnya &rarr;</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  initialGalleries: {
    type: Array,
    default: () => [],
  },
});

const activeCat = ref('Semua');
const activeIndex = ref(null);

const categories = computed(() => {
  const set = new Set(['Semua']);
  props.initialGalleries.forEach((g) => set.add(g.category));
  return Array.from(set);
});

const filteredGalleries = computed(() => {
  if (activeCat.value === 'Semua') return props.initialGalleries;
  return props.initialGalleries.filter((g) => g.category === activeCat.value);
});

const currentItem = computed(() => {
  if (activeIndex.value === null) return {};
  return filteredGalleries.value[activeIndex.value] || {};
});

const openLightbox = (idx) => {
  activeIndex.value = idx;
};
const closeLightbox = () => {
  activeIndex.value = null;
};
const nextImage = () => {
  activeIndex.value = (activeIndex.value + 1) % filteredGalleries.value.length;
};
const prevImage = () => {
  activeIndex.value = (activeIndex.value - 1 + filteredGalleries.value.length) % filteredGalleries.value.length;
};
</script>
