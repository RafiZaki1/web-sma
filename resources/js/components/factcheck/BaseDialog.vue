<template>
    <!-- <dialog> native menangani fokus terkurung dan tombol Esc. -->
    <dialog
        ref="dialog"
        class="max-w-full border-0 border-solid border-line bg-surface p-0 text-fg backdrop:bg-zinc-950/50"
        :class="variant === 'drawer'
            ? 'my-0 mr-0 ml-auto h-dvh max-h-dvh w-full border-l sm:w-[36rem]'
            : 'm-auto max-h-[92dvh] w-[min(40rem,calc(100vw-1.5rem))] rounded-xl border'"
        :aria-labelledby="titleId"
        @cancel.prevent="$emit('close')"
        @click="onClick"
    >
        <div v-if="open" class="flex max-h-[inherit] flex-col" :class="{ 'h-full': variant === 'drawer' }">
            <div class="flex items-start justify-between gap-4 border-0 border-b border-solid border-line px-5 py-4">
                <h2 :id="titleId" class="text-lg font-bold leading-snug text-fg">{{ title }}</h2>
                <button type="button" class="inline-flex size-11 shrink-0 items-center justify-center rounded-lg text-xl text-fg-muted hover:bg-subtle" aria-label="Tutup" @click="$emit('close')">&times;</button>
            </div>
            <div class="min-h-0 flex-1 overflow-y-auto px-5 py-5"><slot /></div>
            <div v-if="$slots.footer" class="flex flex-wrap justify-end gap-2 border-0 border-t border-solid border-line bg-subtle px-5 py-4">
                <slot name="footer" />
            </div>
        </div>
    </dialog>
</template>

<script setup>
import { onMounted, ref, useId, watch } from 'vue';

const props = defineProps({
    open: { type: Boolean, required: true },
    title: { type: String, required: true },
    variant: { type: String, default: 'modal' },
});
const emit = defineEmits(['close']);

const dialog = ref(null);
const titleId = useId();

const sync = () => {
    const el = dialog.value;
    if (!el) return;
    if (props.open && !el.open) el.showModal();
    if (!props.open && el.open) el.close();
    document.body.style.overflow = document.querySelector('dialog[open]') ? 'hidden' : '';
};

// Klik pada latar (elemen dialog itu sendiri) menutup.
const onClick = (event) => {
    if (event.target === dialog.value) emit('close');
};

watch(() => props.open, sync, { flush: 'post' });
onMounted(sync);
</script>
