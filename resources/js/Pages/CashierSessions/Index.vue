<script setup>
import { computed } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import PaginationControls from '@/Components/PaginationControls.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    sessions: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    isAdmin: { type: Boolean, default: false },
    hasOpenSession: { type: Boolean, default: false },
});

const routePrefix = computed(() => props.isAdmin ? 'admin' : 'kasir');
const indexRoute = computed(() => `${routePrefix.value}.cashier-sessions.index`);
const form = useForm({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
});
const paginationFilters = computed(() => ({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
}));
const hasFilters = computed(() => Boolean(form.search || form.status));

function applyFilters() {
    router.get(route(indexRoute.value), {
        search: form.search,
        status: form.status,
        per_page: props.filters.per_page,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

function resetFilters() {
    form.search = '';
    form.status = '';
    router.get(route(indexRoute.value), { per_page: props.sessions.per_page }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function formatCurrency(value) {
    return new Intl.NumberFormat('id-ID').format(Number(value) || 0);
}

function formatDate(value) {
    return value
        ? new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(value))
        : '—';
}

function statusValue(value) {
    return value?.value ?? value;
}

function rowNumber(index) {
    return (props.sessions.current_page - 1) * props.sessions.per_page + index + 1;
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Sesi Kasir" />
        <template #header>
            <h2 class="text-xl font-extrabold tracking-tight text-slate-950 sm:text-2xl">Sesi Kasir</h2>
        </template>

        <Breadcrumb :items="[{ label: 'Sesi Kasir' }]" />
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <header class="flex flex-col gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold tracking-tight text-slate-900 sm:text-lg">Riwayat Sesi Kasir</h3>
                    <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                        {{ isAdmin ? 'Riwayat sesi kerja seluruh kasir.' : 'Kelola sesi kerja dan lihat riwayat sesi Anda.' }}
                    </p>
                </div>
                <Link v-if="!isAdmin && !hasOpenSession" :href="route('kasir.cashier-sessions.create')" class="shrink-0">
                    <PrimaryButton type="button">
                        <i class="fa-solid fa-plus mr-2"></i>
                        Buka Sesi
                    </PrimaryButton>
                </Link>
            </header>

            <form
                class="mt-4 flex flex-wrap items-center gap-3 rounded-xl border border-slate-200/60 bg-slate-50/70 px-4 py-3"
                @submit.prevent="applyFilters"
            >
                <label class="flex min-w-[220px] flex-1 items-center gap-2">
                    <span class="whitespace-nowrap text-xs font-bold uppercase tracking-wider text-slate-400">Cari</span>
                    <input
                        v-model="form.search"
                        type="search"
                        name="search"
                        placeholder="Nama kasir atau shift..."
                        class="w-full rounded-xl border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold shadow-sm placeholder:text-slate-300 focus:border-slate-900 focus:ring-slate-900/10"
                    />
                </label>
                <label class="flex min-w-[180px] items-center gap-2">
                    <span class="whitespace-nowrap text-xs font-bold uppercase tracking-wider text-slate-400">Status</span>
                    <select
                        v-model="form.status"
                        class="w-full rounded-xl border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm focus:border-slate-900 focus:ring-slate-900/10"
                    >
                        <option value="">Semua status</option>
                        <option value="open">Berlangsung</option>
                        <option value="closed">Selesai</option>
                    </select>
                </label>
                <div class="ml-auto flex shrink-0 items-center gap-2">
                    <PrimaryButton type="submit">
                        <i class="fa-solid fa-magnifying-glass mr-2 text-[10px]"></i>
                        Cari
                    </PrimaryButton>
                    <SecondaryButton v-if="hasFilters" type="button" @click="resetFilters">
                        <i class="fa-solid fa-rotate-left mr-2 text-slate-400"></i>
                        Reset
                    </SecondaryButton>
                </div>
            </form>

            <div class="mt-5 max-h-[calc(100vh-22rem)] overflow-auto overscroll-contain">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="sticky top-0 z-10 bg-slate-50">
                        <tr class="text-left text-sm font-medium text-slate-600">
                            <th class="px-3 py-2">No.</th>
                            <th class="px-3 py-2">Kasir / Shift</th>
                            <th class="px-3 py-2">Mulai</th>
                            <th class="px-3 py-2">Selesai</th>
                            <th class="px-3 py-2">Saldo Awal</th>
                            <th class="px-3 py-2">Kas Sistem</th>
                            <th class="px-3 py-2">Kas Aktual</th>
                            <th class="px-3 py-2">Selisih</th>
                            <th class="px-3 py-2">Status</th>
                            <th class="px-3 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        <tr v-for="(session, index) in sessions.data" :key="session.id" class="transition-colors hover:bg-slate-50/60">
                            <td class="px-3 py-3 font-mono text-slate-400">{{ rowNumber(index) }}</td>
                            <td class="px-3 py-3">
                                <p class="font-semibold text-slate-900">{{ session.user?.name || '—' }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ session.shift?.name || '—' }}</p>
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ formatDate(session.opened_at) }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ formatDate(session.closed_at) }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">Rp {{ formatCurrency(session.starting_cash) }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                {{ statusValue(session.status) === 'closed' ? `Rp ${formatCurrency(session.ending_cash_system)}` : '—' }}
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                {{ statusValue(session.status) === 'closed' ? `Rp ${formatCurrency(session.ending_cash_actual)}` : '—' }}
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <span v-if="statusValue(session.status) === 'closed'">
                                    {{ Number(session.difference) > 0 ? '+' : '' }}Rp {{ formatCurrency(session.difference) }}
                                </span>
                                <span v-else class="text-slate-400">—</span>
                            </td>
                            <td class="px-3 py-3">
                                <span
                                    class="inline-block rounded-xl border px-2.5 py-0.5 text-xs font-bold"
                                    :class="statusValue(session.status) === 'open'
                                        ? 'border-amber-200 bg-amber-50 text-amber-700'
                                        : 'border-emerald-200 bg-emerald-50 text-emerald-700'"
                                >
                                    {{ statusValue(session.status) === 'open' ? 'Berlangsung' : 'Selesai' }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <Link
                                    v-if="isAdmin"
                                    :href="route('admin.cashier-sessions.show', session.id)"
                                    class="inline-flex items-center rounded border border-slate-200 bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 transition-colors hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-900/10"
                                    title="Detail sesi"
                                >
                                    <i class="fa-solid fa-eye mr-1"></i>
                                    Detail
                                </Link>
                                <Link
                                    v-else-if="statusValue(session.status) === 'open'"
                                    :href="route('kasir.cashier-sessions.edit', session.id)"
                                    class="inline-flex items-center rounded border border-blue-100 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600 transition-colors hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-slate-900/10"
                                >
                                    <i class="fa-solid fa-door-closed mr-1"></i>
                                    Tutup Sesi
                                </Link>
                                <span v-else-if="!isAdmin" class="text-xs text-slate-400">Terkunci</span>
                            </td>
                        </tr>
                        <tr v-if="sessions.data.length === 0">
                            <td colspan="10" class="px-3 py-8 text-center text-slate-400">Belum ada sesi kasir.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <PaginationControls :paginator="sessions" :route-name="indexRoute" :filters="paginationFilters" />
        </section>
    </AuthenticatedLayout>
</template>
