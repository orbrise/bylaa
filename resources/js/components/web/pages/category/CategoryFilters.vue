<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';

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
    <div class="flex items-center gap-3">
        <!-- Set Search Alert Button -->
        <button
            class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors relative  "
        >
            <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                />
            </svg>
            <span>Set search alert</span>
            <span
                v-if="hasNewAlert"
                class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full border-2 border-white"
            ></span>
        </button>

        <!-- Filters Button -->
        <button
            @click="openFilters"
            class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
        >
            <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"
                />
            </svg>
            <span>Filters</span>
        </button>

        <!-- View Type Dropdown -->
        <div ref="dropdownRef" class="relative">
            <button
                @click.stop="showDropdown = !showDropdown"
                class="flex items-center cursor-pointer gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
            >
                <svg
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                </svg>
                <span>{{ viewOptions.find(opt => opt.value === viewType)?.label || 'With images' }}</span>
                <svg
                    class="w-4 h-4 transition-transform"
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
                class="absolute right-0 mt-2 w-48 bg-white border border-gray-300 rounded-lg shadow-lg z-10"
                @click.stop
            >
                <div class="py-1">
                    <button
                        v-for="option in viewOptions"
                        :key="option.value"
                        @click="selectView(option.value as ViewType)"
                        class="cursor-pointer w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors flex items-center gap-2"
                        :class="{ 'bg-gray-100 font-medium': viewType === option.value }"
                    >
                        <svg
                            v-if="viewType === option.value"
                            class="w-4 h-4 text-blue-600"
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
                        <span :class="{ 'ml-6': viewType !== option.value }">{{ option.label }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

