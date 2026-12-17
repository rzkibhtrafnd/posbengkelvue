<script setup>
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import CurrencyInput from '@/Components/CurrencyInput.vue';

const props = defineProps({
    shifts: { type: Array, default: () => [] },
    session: { type: Object, default: null },
});

const isClosing = computed(() => props.session !== null);
const form = useForm(isClosing.value ? {
    ending_cash_actual: '',
    notes: props.session.notes ?? '',
} : {
    shift_id: '',
    starting_cash: '',
    notes: '',
});

const money = (value) => new Intl.NumberFormat('id-ID').format(Number(value) || 0);

function submit() {
    if (isClosing.value) {
        form.put(route('kasir.cashier-sessions.update', props.session.id));
        return;
    }

    form.post(route('kasir.cashier-sessions.store'));
}
</script>

<template>
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <header class="flex items-start gap-4 border-b border-slate-100 px-6 py-5">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <i :class="isClosing ? 'fa-solid fa-cash-register' : 'fa-solid fa-door-open'" class="text-lg"></i>
            </span>
            <div>
                <h3 class="text-base font-bold tracking-tight text-slate-900 sm:text-lg">
                    {{ isClosing ? 'Tutup Sesi Kasir' : 'Buka Sesi Kasir' }}
                </h3>
                <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                    {{ isClosing ? 'Hitung kas fisik dan cocokkan dengan saldo sistem.' : 'Pilih shift dan catat modal kas sebelum mulai bertransaksi.' }}
                </p>
            </div>
        </header>
        <form class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2" @submit.prevent="submit">
            <template v-if="!isClosing">
                <div>
                    <InputLabel for="shift_id" value="Shift" />
                    <select id="shift_id" v-model="form.shift_id" required class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-slate-900 focus:ring-slate-900/10">
                        <option value="" disabled>Pilih shift</option>
                        <option v-for="shift in shifts" :key="shift.id" :value="shift.id">
                            {{ shift.name }} ({{ shift.start_time.slice(0, 5) }}–{{ shift.end_time.slice(0, 5) }})
                        </option>
                    </select>
                    <InputError class="mt-2" :message="form.errors.shift_id" />
                    <p v-if="shifts.length === 0" class="mt-2 text-xs text-amber-700">Tambahkan shift terlebih dahulu.</p>
                </div>
                <div>
                    <InputLabel for="starting_cash" value="Modal Kas Awal" />
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-slate-400">Rp</span>
                        <CurrencyInput
                            id="starting_cash"
                            v-model="form.starting_cash"
                            min="0"
                            required
                            placeholder="0"
                            class="block w-full pl-11"
                        />
                    </div>
                    <InputError class="mt-2" :message="form.errors.starting_cash" />
                    <p class="mt-1 text-xs text-slate-400">Nilai akan diformat otomatis dengan pemisah ribuan.</p>
                </div>
                <div class="rounded-xl border border-blue-100 bg-blue-50/70 p-4 text-sm text-blue-800 md:col-span-2">
                    <i class="fa-solid fa-circle-info mr-2 text-blue-500"></i>
                    Waktu mulai sesi dicatat otomatis saat sesi dibuka.
                </div>
                <div class="md:col-span-2">
                    <InputLabel for="notes" value="Catatan" />
                    <textarea id="notes" v-model="form.notes" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-slate-900 focus:ring-slate-900/10" placeholder="Catatan pembukaan (opsional)"></textarea>
                    <InputError class="mt-2" :message="form.errors.notes" />
                </div>
            </template>

            <template v-else>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 md:col-span-2">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ session.shift?.name }}</p>
                            <p class="mt-1 text-xs text-slate-500">
                                Jadwal {{ session.shift?.start_time?.slice(0, 5) }}–{{ session.shift?.end_time?.slice(0, 5) }}
                                · Mulai {{ new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(session.opened_at)) }}
                            </p>
                        </div>
                        <span class="rounded-xl border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700">
                            Sesi berlangsung
                        </span>
                    </div>
                    <div class="mt-4 flex flex-wrap items-end justify-between gap-3 border-t border-slate-200 pt-4">
                        <p class="text-sm text-slate-600">Saldo kas sistem</p>
                        <p class="font-mono text-lg font-extrabold text-slate-900">Rp {{ money(session.ending_cash_system) }}</p>
                    </div>
                    <p class="mt-3 rounded-lg bg-white px-3 py-2 text-xs text-slate-500">
                        <i class="fa-solid fa-circle-info mr-1 text-blue-500"></i>
                        Sesi boleh ditutup kapan saja; tidak perlu menunggu jam shift selesai.
                    </p>
                </div>
                <div class="md:col-span-2">
                    <InputLabel for="ending_cash_actual" value="Kas Aktual saat Penutupan" />
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-slate-400">Rp</span>
                        <CurrencyInput
                            id="ending_cash_actual"
                            v-model="form.ending_cash_actual"
                            min="0"
                            required
                            autofocus
                            placeholder="0"
                            class="block w-full pl-11"
                        />
                    </div>
                    <InputError class="mt-2" :message="form.errors.ending_cash_actual" />
                    <p class="mt-1 text-xs text-slate-400">Masukkan jumlah uang fisik yang dihitung di laci kas.</p>
                </div>
                <div class="md:col-span-2">
                    <InputLabel for="notes" value="Catatan Penutupan" />
                    <textarea id="notes" v-model="form.notes" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-slate-900 focus:ring-slate-900/10" placeholder="Contoh: selisih kas atau catatan lainnya"></textarea>
                    <InputError class="mt-2" :message="form.errors.notes" />
                </div>
            </template>

            <div class="flex items-center justify-end gap-3 md:col-span-2">
                <Link :href="route('kasir.cashier-sessions.index')"><SecondaryButton type="button">Batal</SecondaryButton></Link>
                <PrimaryButton :disabled="form.processing || (!isClosing && !shifts.length)">
                    {{ form.processing ? 'Menyimpan...' : (isClosing ? 'Tutup Sesi' : 'Buka Sesi') }}
                </PrimaryButton>
            </div>
        </form>
    </section>
</template>
