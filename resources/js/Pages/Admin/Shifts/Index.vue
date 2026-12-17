<script setup>
import { computed } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import PaginationControls from '@/Components/PaginationControls.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    shifts: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const filterForm = useForm({
    search: props.filters.search ?? '',
});
const paginationFilters = computed(() => ({ search: props.filters.search ?? '' }));
const hasFilters = computed(() => Boolean(filterForm.search));

function applyFilters() {
    router.get(route('admin.shifts.index'), {
        search: filterForm.search,
        per_page: props.shifts.per_page,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

function resetFilters() {
    filterForm.search = '';
    router.get(route('admin.shifts.index'), { per_page: props.shifts.per_page }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function removeShift(shift) {
    if (shift.cashier_sessions_count > 0) {
        window.alert('Shift ini sudah digunakan pada sesi kasir sehingga tidak dapat dihapus.');
        return;
    }

    if (window.confirm(`Hapus shift "${shift.name}"?`)) {
        router.delete(route('admin.shifts.destroy', shift.id), { preserveScroll: true });
    }
}

function formatTime(value) {
    return value?.slice(0, 5) ?? '—';
}
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Kelola Shift" />
        <template #header>
            <h2 class="text-xl font-extrabold tracking-tight text-slate-950 sm:text-2xl">Kelola Shift</h2>
        </template>

        <Breadcrumb :items="[{ label: 'Kelola Shift' }]" />
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <header class="flex flex-col gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold tracking-tight text-slate-900 sm:text-lg">Daftar Shift</h3>
                    <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">Atur jadwal kerja yang tersedia untuk sesi kasir.</p>
                </div>
                <Link :href="route('admin.shifts.create')" class="shrink-0">
                    <PrimaryButton type="button">
                        <i class="fa-solid fa-plus mr-2"></i>
                        Tambah Shift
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
                        v-model="filterForm.search"
                        type="search"
                        name="search"
                        placeholder="Nama shift..."
                        class="w-full rounded-xl border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold shadow-sm placeholder:text-slate-300 focus:border-slate-900 focus:ring-slate-900/10"
                    />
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
                            <th class="px-3 py-2">Nama Shift</th>
                            <th class="px-3 py-2">Jam Kerja</th>
                            <th class="px-3 py-2">Sesi Tercatat</th>
                            <th class="px-3 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        <tr v-for="(shift, index) in shifts.data" :key="shift.id" class="hover:bg-slate-50">
                            <td class="px-3 py-3 font-mono text-slate-400">{{ (shifts.current_page - 1) * shifts.per_page + index + 1 }}</td>
                            <td class="px-3 py-3 font-semibold text-slate-900">{{ shift.name }}</td>
                            <td class="px-3 py-3">{{ formatTime(shift.start_time) }}–{{ formatTime(shift.end_time) }}</td>
                            <td class="px-3 py-3">{{ shift.cashier_sessions_count }}</td>
                            <td class="px-3 py-3 text-center align-middle">
                                <div class="flex items-center justify-center gap-2">
                                    <Link
                                        :href="route('admin.shifts.edit', shift.id)"
                                        class="inline-flex items-center rounded border border-blue-100 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600 transition-colors hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-slate-900/10"
                                    >
                                        <i class="fa-solid fa-pen mr-1"></i>
                                        Edit
                                    </Link>
                                    <button
                                        type="button"
                                        class="inline-flex items-center rounded border border-red-100 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 transition-colors hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 disabled:cursor-not-allowed disabled:opacity-50"
                                        :disabled="shift.cashier_sessions_count > 0"
                                        :title="shift.cashier_sessions_count > 0 ? 'Shift sudah digunakan pada sesi kasir' : 'Hapus shift'"
                                        @click="removeShift(shift)"
                                    >
                                        <i class="fa-solid fa-trash mr-1"></i>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="shifts.data.length === 0">
                            <td colspan="5" class="px-3 py-6 text-center text-slate-400">
                                {{ hasFilters ? 'Shift tidak ditemukan berdasarkan filter.' : 'Belum ada shift.' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <PaginationControls :paginator="shifts" route-name="admin.shifts.index" :filters="paginationFilters" />
        </section>
    </AuthenticatedLayout>
</template>
