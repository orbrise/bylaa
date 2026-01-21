<script setup lang="ts">
import { ref } from 'vue';

interface Props {
    modelValue?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: boolean];
}>();

const adsWithPicture = ref(false);
const selectedCondition = ref('all');
const selectedTransmission = ref('all');

const conditionOptions = [
    { id: 'all', label: 'All' },
    { id: 'used', label: 'Used' },
    { id: 'new', label: 'New' },
];

const transmissionOptions = [
    { id: 'all', label: 'All' },
    { id: 'automatic', label: 'Automatic' },
    { id: 'manual', label: 'Manual' },
];

const filterItems = [
    { id: 'make', label: 'Make', hasChevron: true },
    { id: 'body-type', label: 'Body type', hasChevron: true },
    { id: 'year', label: 'Year', hasChevron: true },
    { id: 'price', label: 'Price (AED)', hasChevron: true },
    { id: 'fuel', label: 'Fuel', hasChevron: true },
    { id: 'mileage', label: 'Mileage', hasChevron: true },
    { id: 'engine-power', label: 'Engine power (kw)', hasChevron: true },
    { id: 'color', label: 'Color', hasChevron: true },
];

const handleReset = () => {
    adsWithPicture.value = false;
    selectedCondition.value = 'all';
    selectedTransmission.value = 'all';
};

const handleApplyFilters = () => {
    emit('update:modelValue', false);
};
</script>

<template>
    <div class="bg-white rounded-3xl shadow-lg p-6 w-full max-w-sm">
        <!-- Header -->
        <h2 class="text-normal font-medium text-black-dark mb-6 border-b pb-3 border-gray-200">Adjust your search
        </h2>

        <!-- Ads with picture toggle -->
        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200">
            <span class="text-nsmall text-black-light">Ads with picture</span>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" v-model="adsWithPicture" class="sr-only peer">
                <div class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors duration-200 shadow-inner"
                    :class="adsWithPicture ? 'bgc-green' : 'bg-gray-400'">
                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition duration-200"
                        :class="adsWithPicture ? 'translate-x-4.5' : 'translate-x-0.5'" />
                </div>
            </label>
        </div>

        <!-- Make filter -->
        <button
            class="w-full flex items-center justify-between py-3 text-left text-normal text-gray-700 hover:bg-gray-50 transition-colors">
            <span>Make</span>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Condition filter with tabs -->
        <div class="py-3 border-t border-gray-100">
            <div class="text-normal text-gray-700 mb-3">Condition</div>
            <div class="flex gap-2">
                <button v-for="option in conditionOptions" :key="option.id" @click="selectedCondition = option.id"
                    class="flex-1 py-1.5 text-small rounded-md transition-colors"
                    :class="selectedCondition === option.id ? 'bgc-green text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'">
                    {{ option.label }}
                </button>
            </div>
        </div>

        <!-- Other filter items -->
        <button v-for="item in filterItems" :key="item.id"
            class="w-full flex items-center justify-between py-3 text-left text-normal text-gray-700 hover:bg-gray-50 transition-colors border-t border-gray-100">
            <span>{{ item.label }}</span>
            <svg v-if="item.hasChevron" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Transmission filter with tabs -->
        <div class="py-3 border-t border-gray-100">
            <div class="text-normal text-gray-700 mb-3">Transmission</div>
            <div class="flex gap-2">
                <button v-for="option in transmissionOptions" :key="option.id" @click="selectedTransmission = option.id"
                    class="flex-1 py-1.5 text-small rounded-md transition-colors"
                    :class="selectedTransmission === option.id ? 'bgc-green text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'">
                    {{ option.label }}
                </button>
            </div>
        </div>

        <!-- Action buttons -->
        <div class="flex gap-3 mt-6 pt-4 border-t border-gray-200">
            <button @click="handleReset"
                class="flex-1 py-2.5 text-normal font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                Reset
            </button>
            <button @click="handleApplyFilters"
                class="flex-1 py-2.5 text-normal font-medium text-white bg-blue rounded-lg hover:bg-blue-600 transition-colors">
                Filters
            </button>
        </div>
    </div>
</template>
