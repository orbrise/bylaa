<script setup lang="ts">
import { ref } from 'vue';
import { Dialog, DialogContent } from '@/components/ui/dialog';

interface Props {
    modelValue?: boolean;
}

withDefaults(defineProps<Props>(), {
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
    <Dialog :open="modelValue" @update:open="(val: boolean) => emit('update:modelValue', val)">
        <DialogContent class="w-sm p-0 border-none bg-white rounded-2xl max-h-[95vh] overflow-hidden flex flex-col">
            <div class="overflow-y-auto flex-1 p-6">
                <!-- Header -->
                <h2 class="text-normal font-medium text-black-dark mb-4 border-b pb-3 border-grey-dark">
                    Adjust your search
                </h2>

                <!-- Ads with picture toggle -->
                <div class="flex items-center justify-between  pb-3 border-b border-grey-dark">
                    <span class="text-nsmall text-black-light">Ads with picture</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" v-model="adsWithPicture" class="sr-only peer">
                        <div class="relative inline-flex h-4.5 w-8 items-center rounded-full transition-colors duration-200 shadow-inner"
                            :class="adsWithPicture ? 'bgc-green' : 'bg-gray-400'">
                            <span
                                class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition duration-200"
                                :class="adsWithPicture ? 'translate-x-4' : 'translate-x-0.5'" />
                        </div>
                    </label>
                </div>

                <!-- Make filter -->
                <button
                    class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors">
                    <span>Make</span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <!-- Condition filter with tabs -->
                <div class="py-3 border-t border-grey-dark">
                    <div class="flex items-center justify-between mb-2 ">
                        <p class="text-nsmall text-black-light ">Condition </p>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                    <div class="flex gap-2">
                        <button v-for="option in conditionOptions" :key="option.id"
                            @click="selectedCondition = option.id"
                            class="flex-1 py-1.5 text-small rounded-sm transition-colors"
                            :class="selectedCondition === option.id ? 'bgc-green text-white' : ' border  border-grey-dark text-black-light '">
                            {{ option.label }}
                        </button>
                    </div>
                </div>

                <!-- Other filter items -->
                <button v-for="item in filterItems" :key="item.id"
                    class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors border-t border-grey-dark">
                    <span>{{ item.label }}</span>
                    <svg v-if="item.hasChevron" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <!-- Transmission filter with tabs -->
                <div class="py-3 border-t border-grey-dark">
                    <div class="text-nsmall text-black-light mb-2">Transmission</div>
                    <div class="flex gap-2">
                        <button v-for="option in transmissionOptions" :key="option.id"
                            @click="selectedTransmission = option.id"
                            class="flex-1 py-1.5 text-small rounded-sm transition-colors"
                            :class="selectedTransmission === option.id ? 'bgc-green text-white' : ' border  border-grey-dark text-black-light '">
                            {{ option.label }}
                        </button>
                    </div>
                </div>

                <!-- Action buttons -->
                <div class="flex gap-3 mt-6 pt-5 pb-2 border-t border-grey-dark">
                    <button @click="handleReset"
                        class="flex-1 py-1.5 text-small  text-black-light bg-white border border-grey-dark rounded-sm hover:bg-gray-50 transition-colors">
                        Reset
                    </button>
                    <button @click="handleApplyFilters"
                        class="flex-1 py-1.5 text-small  text-white bgc-blue rounded-sm  transition-colors">
                        Filters
                    </button>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
