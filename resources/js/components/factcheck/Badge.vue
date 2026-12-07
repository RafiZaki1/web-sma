<template>
    <span class="inline-flex items-center whitespace-nowrap rounded-md border border-solid px-2 py-0.5 text-xs font-semibold" :class="tone">
        <slot />
    </span>
</template>

<script setup>
defineProps({ tone: { type: String, required: true } });
</script>
