<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
});
</script>

<template>
    <button
        :type="type"
        class="inline-flex h-9 items-center rounded-md border border-slate-300 bg-white px-4 text-xs font-semibold uppercase text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:ring-offset-2 disabled:opacity-25"
    >
        <slot />
    </button>
</template>
