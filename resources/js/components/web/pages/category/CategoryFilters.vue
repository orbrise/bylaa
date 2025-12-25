<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';

const showImages = ref(true);
const showFiltersModal = ref(false);
const hasNewAlert = ref(true);
const isViewDropdownOpen = ref(false);
const selectedView = ref<'simple' | 'detailed'>('simple');
const dropdownRef = ref<HTMLElement | null>(null);

const toggleImages = () => {
    showImages.value = !showImages.value;
};

const openFilters = () => {
    showFiltersModal.value = true;
};

const toggleViewDropdown = () => {
    isViewDropdownOpen.value = !isViewDropdownOpen.value;
};

const selectView = (view: 'simple' | 'detailed') => {
    selectedView.value = view;
    isViewDropdownOpen.value = false;
};

const handleClickOutside = (event: MouseEvent) => {
    if (
        dropdownRef.value &&
        !dropdownRef.value.contains(event.target as Node)
    ) {
        isViewDropdownOpen.value = false;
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
            class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors relative"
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

        <!-- No Images Dropdown -->
        <div class="relative" ref="dropdownRef">
            <button
                @click.stop="toggleViewDropdown"
                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-blue-300 rounded-lg hover:bg-gray-50 transition-colors"
            >
                <!-- No Images Icon -->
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
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M18 6L6 18"
                    />
                </svg>
                <span>No images</span>
                <svg
                    class="w-4 h-4 transition-transform"
                    :class="{ 'rotate-180': isViewDropdownOpen }"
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
                v-if="isViewDropdownOpen"
                class="absolute top-full left-0 mt-1 w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-50"
            >
                <button
                    @click.stop="selectView('simple')"
                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-blue-600 hover:bg-gray-50 transition-colors first:rounded-t-lg"
                >
                    <!-- Simple Icon (Hamburger Menu) -->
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
                            d="M4 6h16M4 12h16M4 18h16"
                        />
                    </svg>
                    <span>Simple</span>
                </button>
                <button
                    @click.stop="selectView('detailed')"
                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-blue-600 hover:bg-gray-50 transition-colors last:rounded-b-lg"
                >
                    <!-- Detailed Icon (Grid with lines) -->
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
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 6v12M6 12h12"
                        />
                    </svg>
                    <span>Detailed</span>
                </button>
            </div>
        </div>
    </div>
</template>

