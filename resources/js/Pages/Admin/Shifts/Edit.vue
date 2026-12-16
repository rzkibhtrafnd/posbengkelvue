<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import ShiftForm from '@/Pages/Admin/Shifts/ShiftForm.vue';

defineProps({ shift: { type: Object, required: true } });
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Edit Shift" />
        <template #header>
            <h2 class="text-xl font-extrabold tracking-tight text-slate-950 sm:text-2xl">Edit Shift</h2>
        </template>
        <Breadcrumb :items="[{ label: 'Kelola Shift', url: route('admin.shifts.index') }, { label: 'Edit Shift' }]" />
        <ShiftForm :shift="shift" />
    </AuthenticatedLayout>
</template>
