<template>
    <nav v-if="meta && meta.last_page > 1" class="flex flex-wrap items-center justify-between gap-3 text-sm text-fg-muted" aria-label="Halaman">
        <span>Halaman {{ meta.current_page }} dari {{ meta.last_page }} ({{ meta.total }} data)</span>
        <span class="flex gap-2">
            <button type="button" :class="btn" :disabled="meta.current_page <= 1" @click="$emit('change', meta.current_page - 1)">Sebelumnya</button>
            <button type="button" :class="btn" :disabled="meta.current_page >= meta.last_page" @click="$emit('change', meta.current_page + 1)">Berikutnya</button>
        </span>
    </nav>
</template>

<script setup>
import { btn } from './ui';

defineProps({ meta: { type: Object, default: null } });
defineEmits(['change']);
</script>
