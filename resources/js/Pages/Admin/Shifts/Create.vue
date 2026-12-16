<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import ShiftForm from '@/Pages/Admin/Shifts/ShiftForm.vue';
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Tambah Shift" />
        <template #header>
            <h2 class="text-xl font-extrabold tracking-tight text-slate-950 sm:text-2xl">Tambah Shift</h2>
        </template>
        <Breadcrumb :items="[{ label: 'Kelola Shift', url: route('admin.shifts.index') }, { label: 'Tambah Shift' }]" />
        <ShiftForm />
    </AuthenticatedLayout>
</template>
