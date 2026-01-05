<script setup lang="ts">
import { computed } from 'vue';

export interface DurationPrice {
    '1': { price: number; label: string };
    '3': { price: number; label: string };
    '6': { price: number; label: string };
}

interface Props {
    durationPrices: DurationPrice;
    modelValue?: '1' | '3' | '6';
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: '3',
});

const emits = defineEmits<{
    'update:modelValue': [value: '1' | '3' | '6'];
}>();

const selectedDuration = computed({
    get: () => props.modelValue,
    set: (value) => emits('update:modelValue', value),
});

const updateDuration = (key: '1' | '3' | '6') => {
    selectedDuration.value = key;
};
</script>

<template>
    <div class="flex gap-3 mb-6 text-center justify-center py-1">
        <div class="border rounded-full border-gray-200 py-2">
            <button
                v-for="(duration, key) in durationPrices"
                :key="key"
                @click="updateDuration(key as '1' | '3' | '6')"
                :class="[
                    'px-6 py-2 rounded-full font-semibold text-2xlarge text-center transition-colors',
                    selectedDuration === key
                        ? 'bgc-active-btn text-white'
                        : ' text-slate-600',
                ]">
                {{ duration.label }}
            </button>
        </div>
    </div>
</template>

