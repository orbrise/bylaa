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
    <div class="flex gap-3 mb-5 text-center justify-center">
        <div class="border rounded-full border-gray-dark px-1 py-1 gap-20">
            <button v-for="(duration, key) in durationPrices" :key="key" @click="updateDuration(key as '1' | '3' | '6')"
                :class="[
                    'px-2 md:px-5 py-1 rounded-full  text-normal md:text-xlarge text-center transition-colors',
                    selectedDuration === key
                        ? 'bgc-active-btn text-white'
                        : ' text-black-light',
                ]">
                {{ duration.label }}
            </button>
        </div>
    </div>
</template>
