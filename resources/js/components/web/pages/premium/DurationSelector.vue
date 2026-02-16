<script setup lang="ts">
import { computed } from 'vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
const { isMobile } = useDeviceDetection(768);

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
    <!-- Mobile Layout -->
    <div v-if="isMobile" class="mb-5">
        <!-- Title -->
        <h3 class=" text-left text-normal  text-black-dark mt-4 mb-1 ">Choose Duration</h3>

        <!-- Duration Options Container -->
        <div class="flex gap-2  items-center justify-between px-6 bg-gray-100  py-1.5 rounded-lg">
            <!-- 1 Month -->
            <button
                type="button"
                @click="updateDuration('1')"
                :class="[
                    ' py-2 rounded-lg text-normal text-center transition-all flex flex-col items-center  ',
                    selectedDuration === '1'
                        ? 'bg-white px-2 py-4 shadow-md text-black-light'
                        : ' px-2 py-4  bg-transparent text-black-light'
                ]">
                <span class="text-normal">{{ durationPrices['1'].label }}</span>
            </button>

            <!-- 3 Months (with discount badge) -->
            <button
                type="button"
                @click="updateDuration('3')"
                :class="[
                    ' py-2 rounded-lg text-normal text-center transition-all flex flex-col items-center  ',
                    selectedDuration === '3'
                        ? 'bg-white px-2 py-4 shadow-md text-black-light'
                        : ' px-2 py-4  bg-transparent text-black-light'
                ]">
                <span class="text-normal ">{{ durationPrices['3'].label }}</span>

            </button>

            <!-- 6 Months -->
            <button
                type="button"
                @click="updateDuration('6')"
                :class="[
                    ' py-2 rounded-lg text-normal text-center transition-all flex flex-col items-center  ',
                    selectedDuration === '6'
                        ? 'bg-white px-2 py-4 shadow-md text-black-light'
                        : ' px-2 py-4  bg-transparent text-black-light'
                ]">
                <span class="text-normal">{{ durationPrices['6'].label }}</span>
            </button>
        </div>
    </div>

    <!-- Desktop/Tablet Layout (unchanged) -->
    <div v-else class="flex gap-3 mb-5 text-center justify-center">
        <div class="border rounded-full border-gray-dark px-1 py-1 gap-20">
            <button
                v-for="(duration, key) in durationPrices"
                :key="key"
                type="button"
                @click="updateDuration(key as '1' | '3' | '6')"
                :class="[
                    'px-2 md:px-5 py-1 rounded-full  text-normal text-center transition-colors',
                    selectedDuration === key
                        ? 'bgc-active-btn text-white'
                        : ' text-black-light',
                ]">
                {{ duration.label }}
            </button>
        </div>
    </div>
</template>
