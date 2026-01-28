<script setup lang="ts">
import { ref, watch } from 'vue';

interface Props {
    modelValue: string;
}

interface Emits {
    (e: 'update:modelValue', value: string): void;
    (e: 'confirm'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

const code = ref(props.modelValue);

watch(() => props.modelValue, (newValue) => {
    code.value = newValue;
});

watch(code, (newValue) => {
    emit('update:modelValue', newValue);
});
</script>

<template>
    <div class="space-y-2">
        <label class="block text-small font-medium text-black-light">
            Enter verification code from your app
        </label>
        <input 
            v-model="code" 
            type="text" 
            maxlength="6"
            placeholder="000000"
            class="w-full px-4 py-2.5 border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent"
            @keyup.enter="$emit('confirm')" />
    </div>
</template>

