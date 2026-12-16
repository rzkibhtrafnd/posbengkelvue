<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import CashierSessionForm from '@/Pages/CashierSessions/CashierSessionForm.vue';

defineProps({ session: { type: Object, required: true } });
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Tutup Sesi Kasir" />
        <template #header>
            <h2 class="text-xl font-extrabold tracking-tight text-slate-950 sm:text-2xl">Tutup Sesi Kasir</h2>
        </template>
        <Breadcrumb :items="[{ label: 'Sesi Kasir', url: route('kasir.cashier-sessions.index') }, { label: 'Tutup Sesi' }]" />
        <CashierSessionForm :session="session" />
    </AuthenticatedLayout>
</template>
