<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    paginator: {
        type: Object,
        default: null,
    },
    routeName: {
        type: String,
        required: true,
    },
    routeParams: {
        type: Object,
        default: () => ({}),
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    localPage: { type: Number, default: null },
    localPageCount: { type: Number, default: null },
    localTotal: { type: Number, default: null },
    localPageSize: { type: Number, default: 10 },
});

const emit = defineEmits(['page-change']);
const isLocal = computed(() => props.localPage !== null && props.localPageCount !== null);
const localLinks = computed(() => [
    { label: '&laquo; Previous', page: (props.localPage ?? 1) - 1, disabled: props.localPage === 1 },
    ...Array.from({ length: props.localPageCount ?? 0 }, (_, index) => ({
        label: String(index + 1),
        page: index + 1,
        active: index + 1 === props.localPage,
    })),
    { label: 'Next &raquo;', page: (props.localPage ?? 1) + 1, disabled: props.localPage === props.localPageCount },
]);

const pageSizes = [10, 25, 50, 100];

function paginationLabel(label) {
    return label
        .replace(/&laquo;|&#171;|&#xAB;/gi, '«')
        .replace(/&raquo;|&#187;|&#xBB;/gi, '»')
        .replace(/&amp;/gi, '&');
}

function changePageSize(event) {
    router.get(
        route(props.routeName, props.routeParams),
        {
            ...props.filters,
            per_page: Number(event.target.value),
            page: 1,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
}
</script>

<template>
    <div
        v-if="isLocal ? localTotal > 0 : paginator?.total > 0"
        class="mt-5 flex flex-col gap-4 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between"
    >
        <div v-if="isLocal" class="text-xs text-slate-500">
            Menampilkan
            <span class="font-semibold text-slate-700">{{ (localPage - 1) * localPageSize + 1 }}</span>
            sampai
            <span class="font-semibold text-slate-700">{{ Math.min(localPage * localPageSize, localTotal) }}</span>
            dari <span class="font-semibold text-slate-700">{{ localTotal }}</span> data
        </div>
        <div v-else class="flex flex-col gap-3 text-xs text-slate-500 sm:flex-row sm:items-center sm:gap-5">
            <p>
                Menampilkan
                <span class="font-semibold text-slate-700">{{ paginator.from }}</span>
                sampai
                <span class="font-semibold text-slate-700">{{ paginator.to }}</span>
                dari
                <span class="font-semibold text-slate-700">{{ paginator.total }}</span>
                data
            </p>

            <label class="flex items-center gap-2">
                <span>Tampilkan</span>
                <select
                    :value="paginator.per_page"
                    class="h-9 rounded-md border-slate-300 bg-white py-1 pl-2 pr-8 text-xs font-semibold text-slate-700 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                    @change="changePageSize"
                >
                    <option v-for="size in pageSizes" :key="size" :value="size">
                        {{ size }}
                    </option>
                </select>
                <span>per halaman</span>
            </label>
        </div>

        <nav v-if="isLocal" class="flex flex-wrap items-center justify-start gap-1 sm:justify-end" aria-label="Pagination produk">
            <template
                v-for="link in localLinks"
                :key="link.label"
            >
                <button
                    v-if="!link.disabled"
                    type="button"
                    class="inline-flex min-h-9 items-center justify-center rounded-md border px-3 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:ring-offset-1"
                    :class="link.active
                        ? 'border-blue-600 bg-blue-600 text-white'
                        : 'border-slate-200 bg-white text-slate-600 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700'"
                    :aria-current="link.active ? 'page' : undefined"
                    @click="emit('page-change', link.page)"
                >{{ paginationLabel(link.label) }}</button>
                <span
                    v-else
                    class="inline-flex min-h-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-100 bg-slate-50 px-3 text-xs font-medium text-slate-300"
                >{{ paginationLabel(link.label) }}</span>
            </template>
        </nav>
        <nav v-else class="flex flex-wrap items-center justify-start gap-1 sm:justify-end" aria-label="Pagination">
            <template v-for="link in paginator.links" :key="`${link.label}-${link.url ?? 'disabled'}`">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    class="inline-flex min-h-9 items-center justify-center rounded-md border px-3 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:ring-offset-1"
                    :class="link.active
                        ? 'border-blue-600 bg-blue-600 text-white'
                        : 'border-slate-200 bg-white text-slate-600 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700'"
                    :aria-current="link.active ? 'page' : undefined"
                >{{ paginationLabel(link.label) }}</Link>
                <span
                    v-else
                    class="inline-flex min-h-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-100 bg-slate-50 px-3 text-xs font-medium text-slate-300"
                >{{ paginationLabel(link.label) }}</span>
            </template>
        </nav>
    </div>
</template>
