<script setup>
import { computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({ shift: { type: Object, default: null } });
const isEditing = computed(() => props.shift !== null);
const form = useForm({
    name: props.shift?.name ?? '',
    start_time: props.shift?.start_time?.slice(0, 5) ?? '',
    end_time: props.shift?.end_time?.slice(0, 5) ?? '',
});

function submit() {
    if (isEditing.value) {
        form.put(route('admin.shifts.update', props.shift.id));
        return;
    }

    form.post(route('admin.shifts.store'));
}
</script>

<template>
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <form class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2" @submit.prevent="submit">
            <div class="md:col-span-2">
                <InputLabel for="name" value="Nama Shift" />
                <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" required maxlength="255" placeholder="Contoh: Shift Pagi" />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>
            <div>
                <InputLabel for="start_time" value="Jam Mulai" />
                <TextInput id="start_time" v-model="form.start_time" type="time" class="mt-1 block w-full" required />
                <InputError class="mt-2" :message="form.errors.start_time" />
            </div>
            <div>
                <InputLabel for="end_time" value="Jam Selesai" />
                <TextInput id="end_time" v-model="form.end_time" type="time" class="mt-1 block w-full" required />
                <InputError class="mt-2" :message="form.errors.end_time" />
            </div>
            <div class="flex items-center justify-end gap-3 md:col-span-2">
                <Link :href="route('admin.shifts.index')"><SecondaryButton type="button">Batal</SecondaryButton></Link>
                <PrimaryButton :disabled="form.processing">{{ form.processing ? 'Menyimpan...' : (isEditing ? 'Perbarui Shift' : 'Simpan Shift') }}</PrimaryButton>
            </div>
        </form>
    </section>
</template>
