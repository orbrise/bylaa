<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const searchQuery = ref('');
const locationText = ref('+0 km');
const isLocationOpen = ref(false);

const handleSearch = () => {
    if (searchQuery.value.trim()) {
        router.get('/search', {
            q: searchQuery.value,
            location: locationText.value,
        });
    }
};
</script>

<template>
    <div class="w-full">
        <form @submit.prevent="handleSearch" class="flex bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Search Input -->
            <div class="flex-1 relative">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="I am looking for..."
                    class="w-full px-4 py-3 focus:outline-none text-gray-700"
                />
            </div>

            <!-- Location Selector -->
            <div class="relative border-l border-gray-200">
                <button
                    type="button"
                    @click="isLocationOpen = !isLocationOpen"
                    class="flex items-center space-x-2 px-4 py-3 hover:bg-gray-50 transition-colors"
                >
                    <svg
                        class="w-5 h-5 text-gray-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                    </svg>
                    <span class="text-gray-700 font-medium">Location</span>
                    <span class="text-gray-500">{{ locationText }}</span>
                    <svg
                        class="w-4 h-4 text-gray-500"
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
                <!-- Location Dropdown (can be implemented later) -->
            </div>

            <!-- Search Button -->
            <button
                type="submit"
                class=" text-black px-6 py-3 cursor-pointer hover:bg-gray-200 transition-colors flex items-center justify-center"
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
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                    />
                </svg>
            </button>
        </form>
    </div>
</template>
