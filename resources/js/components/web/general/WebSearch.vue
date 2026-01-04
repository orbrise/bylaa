<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { asset } from '@/lib/utils'

const searchQuery = ref('')
const locationText = ref('+0 km')
const isLocationOpen = ref(false)

const handleSearch = () => {
    if (!searchQuery.value.trim()) return

    router.get('/search', {
        q: searchQuery.value,
        location: locationText.value,
    })
}
</script>

<template>
    <div class="w-full flex justify-center">
        <form
            @submit.prevent="handleSearch"
            class="flex items-center h-14 bg-white rounded-lg shadow-sm md:overflow-hidden md:w-full md:max-w-5xl"
        >
            <!-- Search Input -->
            <input
                v-model="searchQuery"
                type="text"
                placeholder="I am looking for..."
                class="flex-1  pl-2 px-1 lg:px-5 text-nsmall font-medium text-gray-400 focus:outline-none placeholder:text-gray-400"
            />

            <!-- Divider -->
            <div class="hidden md:block w-px h-8 bg-gray-300"></div>

            <!-- Location -->
            <button
                type="button"
                @click="isLocationOpen = !isLocationOpen"
                class="hidden md:flex items-center gap-2  md:px-3  lg:pr-25  lg:pl-5 text-gray-400 transition-colors"
            >
                <!-- Location Pin Icon -->
                <!-- <svg
                    class="h-5 w-5 text-gray-400"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                >
                    <path
                        fill-rule="evenodd"
                        d="M5.05 4.05a7 7 0 119.9 9.9L10 18l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                        clip-rule="evenodd"
                    />
                </svg> -->
                <img :src="asset('web/images/Location.png')">
                <span class="text-large font-medium text-gray-400">Location</span>
            </button>

            <!-- Divider -->
            <div class="hidden md:block w-px h-8 bg-gray-300"></div>

            <!-- Distance -->
            <div class="hidden md:flex items-center justify-center  px-6  md:px-3 text-large font-medium text-gray-400 min-w-[80px]">
                {{ locationText }}
            </div>

            <!-- Divider -->
            <div class="hidden md:block w-px h-8 mx-2 bg-gray-300"></div>

            <!-- Search Button -->
            <button
                type="submit"
                class="flex items-center justify-center gap-1 px-4 md:px-1 lg:px-8 py-4 md:py-3 lg:py-3 text-large font-medium bgc-search-btn hover:bgc-search-btn transition-colors rounded-lg"
            >
                <svg
                    class="h-6 w-6 md:h-8 md:w-8 text-white flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M21 21l-4.35-4.35M16 10a6 6 0 11-12 0 6 6 0 0112 0z"
                    />
                </svg>
                <span class="hidden md:inline text-lg text-white font-medium">Search</span>
            </button>
        </form>
    </div>
</template>
