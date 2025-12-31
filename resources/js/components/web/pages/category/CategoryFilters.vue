<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { asset } from '@/lib/utils';

interface Props {
    resultsCount?: number;
}

const props = withDefaults(defineProps<Props>(), {
    resultsCount: 0,
});

export type ViewType = 'no-image' | 'with-image' | 'details';

const showFiltersModal = ref(false);
const hasNewAlert = ref(true);
const showDropdown = ref(false);
const viewType = ref<ViewType>('no-image');
const dropdownRef = ref<HTMLElement | null>(null);

const viewOptions = [
    { value: 'no-image', label: 'No images' },
    { value: 'with-image', label: 'With images' },
    { value: 'details', label: 'Details' },
];

const emit = defineEmits<{
    'view-change': [viewType: ViewType];
}>();

const selectView = (type: ViewType) => {
    viewType.value = type;
    showDropdown.value = false;
    emit('view-change', type);
};

const openFilters = () => {
    showFiltersModal.value = true;
};

const handleClickOutside = (event: MouseEvent) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target as Node)) {
        showDropdown.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <div class="flex flex-col md:flex-row justify-evenly items-center">
        <!-- Left Side: Alert Button and Results -->
        <div class="flex flex-col md:flex-row  items-center w-full justify-start gap-3">
            <!-- Set Search Alert Button -->
            <button
                class="flex items-center gap-2 px-3 sm:px-4 py-2 text-base font-medium text-blue-500 bg-white border border-blue-500 rounded-lg hover:bg-gray-50 transition-colors relative w-full md:w-auto justify-center md:justify-start min-h-[44px]"
            >
                <img class="h-6" :src="asset('web/images/alert.png')" >
                <span class="hidden sm:inline lg:hidden xl:inline">Set search alert</span>
                <span class="sm:hidden lg:hidden xl:inline">Alert</span>
                <span
                    v-if="hasNewAlert"
                    class="absolute -top-2 -right-2 w-4 h-4 bg-red-400 rounded-full border-2 border-white"
                ></span>
            </button>

            <!-- Results Count -->
            <div class="text-gray-600 px-3 sm:px-4 py-2 w-full md:w-auto text-center md:text-left flex items-center justify-center md:justify-start min-h-[44px]">
                <span class="font-semibold">{{ props.resultsCount }}</span> Results
            </div>
        </div>

        <!-- Right Side: Filters and Detailed Buttons -->
        <div class="flex flex-col md:flex-row items-center md:items-center w-full justify-end gap-3 ">
            <!-- Filters Button -->
            <button
                @click="openFilters"
                class="flex items-center gap-2 px-3 sm:px-4 py-2 text-base font-medium text-blue-500 bg-white border border-blue-500 rounded-lg hover:bg-gray-50 transition-colors w-full md:w-auto justify-center md:justify-start min-h-[44px]"
            >
            <img class="h-6" :src="asset('web/images/filters.png')" >
                <span class="lg:hidden xl:inline">Filters</span>
            </button>

            <!-- View Type Dropdown -->
            <div ref="dropdownRef" class="relative w-full md:w-auto">
                <button
                    @click.stop="showDropdown = !showDropdown"
                    class="flex items-center cursor-pointer gap-2 px-3 sm:px-4 py-2 text-base font-medium text-blue-500 bg-white border border-blue-500 rounded-lg hover:bg-gray-50 transition-colors w-full md:w-auto justify-center md:justify-start min-h-[44px]"
                >
                    <img class="h-6" :src="asset('web/images/detail.png')" >
                    <span class="truncate lg:hidden xl:inline">{{ viewOptions.find(opt => opt.value === viewType)?.label || 'With images' }}</span>
                    <svg
                        class="w-3 sm:w-4 h-3 sm:h-4 transition-transform flex-shrink-0"
                        :class="{ 'rotate-180': showDropdown }"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 9l-7 7-7-7"
                        />
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div
                    v-if="showDropdown"
                    class="absolute right-0 sm:right-0 left-0 sm:left-auto mt-2 w-full sm:w-48 bg-white border border-gray-300 rounded-lg shadow-lg z-10"
                    @click.stop
                >
                    <div class="py-1">
                        <button
                            v-for="option in viewOptions"
                            :key="option.value"
                            @click="selectView(option.value as ViewType)"
                            class="cursor-pointer w-full text-left px-4 py-2 text-xs sm:text-sm text-gray-700 hover:bg-gray-100 transition-colors flex items-center gap-2"
                            :class="{ 'bg-gray-100 font-medium': viewType === option.value }"
                        >
                            <svg
                                v-if="viewType === option.value"
                                class="w-3 sm:w-4 h-3 sm:h-4 text-blue-600 flex-shrink-0"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                            <span :class="{ 'ml-6': viewType !== option.value }" class="truncate">{{ option.label }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

