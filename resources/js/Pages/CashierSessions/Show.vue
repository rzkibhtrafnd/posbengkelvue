<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import PaginationControls from '@/Components/PaginationControls.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    session: { type: Object, required: true },
    transactions: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

function enumValue(value) {
    return value?.value ?? value;
}

function formatCurrency(value) {
    return new Intl.NumberFormat('id-ID').format(Number(value) || 0);
}

function formatDate(value) {
    if (!value) return '—';

    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(new Date(value));
}

function paymentLabel(method) {
    return ({ cash: 'Tunai', qris: 'QRIS', transfer: 'Transfer' })[enumValue(method)] ?? '—';
}

function statusLabel(status) {
    return enumValue(status) === 'open' ? 'Berlangsung' : 'Selesai';
}

const paginationRouteParams = { cashierSession: props.session.id };
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="`Detail Sesi Kasir #${session.id}`" />

        <template #header>
            <h2 class="text-xl font-extrabold leading-tight tracking-tight text-slate-950 sm:text-2xl">
                Detail Sesi Kasir
            </h2>
        </template>

        <Breadcrumb
            :items="[
                { label: 'Sesi Kasir', url: route('admin.cashier-sessions.index') },
                { label: `Sesi #${session.id}` },
            ]"
        />

        <div class="space-y-6">
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="flex flex-col gap-4 border-b border-slate-100 p-6 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-start gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <i class="fa-solid fa-cash-register text-lg"></i>
                        </span>
                        <div>
                            <h3 class="text-lg font-bold tracking-tight text-slate-900">
                                {{ session.user?.name || 'Kasir tidak tersedia' }}
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ session.shift?.name || 'Shift tidak tersedia' }}
                                <span v-if="session.shift">· {{ session.shift.start_time.slice(0, 5) }}–{{ session.shift.end_time.slice(0, 5) }}</span>
                            </p>
                            <p v-if="session.user?.email" class="mt-1 text-xs text-slate-400">{{ session.user.email }}</p>
                        </div>
                    </div>
                    <span
                        class="inline-flex items-center gap-2 self-start rounded-xl border px-3 py-1.5 text-xs font-bold"
                        :class="enumValue(session.status) === 'open'
                            ? 'border-amber-200 bg-amber-50 text-amber-700'
                            : 'border-emerald-200 bg-emerald-50 text-emerald-700'"
                    >
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{ statusLabel(session.status) }}
                    </span>
                </header>

                <div class="grid gap-4 p-6 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Modal Awal</p>
                        <p class="mt-2 font-mono text-lg font-extrabold text-slate-900">Rp {{ formatCurrency(session.starting_cash) }}</p>
                    </article>
                    <article class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Kas Sistem</p>
                        <p class="mt-2 font-mono text-lg font-extrabold text-slate-900">
                            {{ session.ending_cash_system === null ? '—' : `Rp ${formatCurrency(session.ending_cash_system)}` }}
                        </p>
                    </article>
                    <article class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Kas Aktual</p>
                        <p class="mt-2 font-mono text-lg font-extrabold text-slate-900">
                            {{ session.ending_cash_actual === null ? '—' : `Rp ${formatCurrency(session.ending_cash_actual)}` }}
                        </p>
                    </article>
                    <article class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Selisih</p>
                        <p
                            class="mt-2 font-mono text-lg font-extrabold"
                            :class="Number(session.difference) < 0 ? 'text-red-600' : Number(session.difference) > 0 ? 'text-emerald-700' : 'text-slate-900'"
                        >
                            {{ session.ending_cash_actual === null ? '—' : `${Number(session.difference) > 0 ? '+' : ''}Rp ${formatCurrency(session.difference)}` }}
                        </p>
                    </article>
                </div>

                <dl class="grid gap-x-8 gap-y-5 border-t border-slate-100 px-6 py-5 sm:grid-cols-2 xl:grid-cols-3">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">ID Sesi</dt>
                        <dd class="mt-1 font-mono text-sm font-semibold text-slate-800">#{{ session.id }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Waktu Dibuka</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">{{ formatDate(session.opened_at) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Waktu Ditutup</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">{{ formatDate(session.closed_at) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Dibuat</dt>
                        <dd class="mt-1 text-sm text-slate-700">{{ formatDate(session.created_at) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Terakhir Diperbarui</dt>
                        <dd class="mt-1 text-sm text-slate-700">{{ formatDate(session.updated_at) }}</dd>
                    </div>
                    <div class="sm:col-span-2 xl:col-span-3">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Catatan</dt>
                        <dd class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ session.notes || 'Tidak ada catatan.' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <header class="mb-5 flex flex-col gap-2 border-b border-slate-100 pb-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h3 class="text-base font-bold tracking-tight text-slate-900 sm:text-lg">Transaksi dalam Sesi</h3>
                        <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                            {{ transactions.total }} transaksi terhubung ke sesi ini.
                        </p>
                    </div>
                    <p class="text-xs font-semibold text-slate-500">
                        Hanya transaksi yang tercatat pada sesi ini yang ditampilkan.
                    </p>
                </header>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead>
                            <tr class="text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                                <th scope="col" class="px-3 py-2">Invoice / Waktu</th>
                                <th scope="col" class="px-3 py-2">Pelanggan / Kendaraan</th>
                                <th scope="col" class="px-3 py-2">Item</th>
                                <th scope="col" class="px-3 py-2">Pembayaran</th>
                                <th scope="col" class="px-3 py-2 text-right">Total</th>
                                <th scope="col" class="px-3 py-2 text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            <tr v-for="transaction in transactions.data" :key="transaction.id" class="transition-colors hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-3 py-3">
                                    <p class="font-mono text-xs font-bold text-blue-600">{{ transaction.invoice_number }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ formatDate(transaction.transaction_date) }}</p>
                                </td>
                                <td class="px-3 py-3">
                                    <p class="font-semibold text-slate-900">{{ transaction.customer_name }}</p>
                                    <p class="mt-1 font-mono text-xs text-slate-500">{{ transaction.vehicle_plate_number || 'Tanpa kendaraan' }}</p>
                                </td>
                                <td class="min-w-52 px-3 py-3">
                                    <ul v-if="transaction.items.length" class="space-y-1">
                                        <li v-for="item in transaction.items" :key="item.id" class="text-xs text-slate-700">
                                            {{ item.product_name }} <span class="font-mono text-slate-400">× {{ item.qty }}</span>
                                        </li>
                                    </ul>
                                    <span v-else class="text-xs text-slate-400">Tidak ada item</span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3">{{ paymentLabel(transaction.payment_method) }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-right font-mono font-bold text-slate-900">
                                    Rp {{ formatCurrency(transaction.grand_total) }}
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <Link
                                        :href="route('admin.transactions.show', transaction.id)"
                                        class="inline-flex items-center rounded border border-slate-200 bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 transition-colors hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        title="Lihat detail transaksi"
                                    >
                                        <i class="fa-solid fa-eye mr-1"></i>
                                        Detail
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="transactions.data.length === 0">
                                <td colspan="6" class="px-3 py-8 text-center text-slate-400">
                                    Belum ada transaksi yang tercatat pada sesi ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <PaginationControls
                    :paginator="transactions"
                    route-name="admin.cashier-sessions.show"
                    :route-params="paginationRouteParams"
                    :filters="filters"
                />
            </section>

            <div class="flex justify-end">
                <Link :href="route('admin.cashier-sessions.index')">
                    <SecondaryButton type="button">
                        <i class="fa-solid fa-arrow-left mr-2"></i>
                        Kembali ke Riwayat
                    </SecondaryButton>
                </Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
