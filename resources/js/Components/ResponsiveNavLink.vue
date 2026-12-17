<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    active: {
        type: Boolean,
    },
});

const classes = computed(() =>
    props.active
        ? 'block w-full border-l-4 border-slate-900 bg-slate-100 py-2 ps-3 pe-4 text-start text-base font-medium text-slate-900 focus:outline-none transition-colors'
        : 'block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-medium text-slate-600 hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800 focus:outline-none transition-colors',
);
</script>

<template>
    <Link :href="href" :class="classes">
        <slot />
    </Link>
</template>
