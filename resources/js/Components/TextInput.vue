<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        class="h-10 rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
        v-model="model"
        ref="input"
    />
</template>
