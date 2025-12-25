<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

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
    <div class="w-full  ">
        <form
            @submit.prevent="handleSearch"
           class="flex items-center h-12  bg-white rounded-md shadow-sm overflow-hidden
       w-full
        md:max-w-3xl lg:max-w-full"

        >
            <!-- Search Input -->
            <input
                v-model="searchQuery"
                type="text"
                placeholder="I am looking for..."
                class=" flex-1 px-4 lg:text-lg text-md text-gray-700 focus:outline-none"
            />

            <!-- Divider -->
                <hr class=" sm:block w-px h-full bg-gray-300 " />
            <!-- Location -->
            <button
                type="button"
                @click="isLocationOpen = !isLocationOpen"
                class="hidden md:flex items-center gap-2 w-40  px-4 text-gray-600 hover:bg-gray-50"
            >
                <svg
                    class=" h-6 lg:h-7 text-gray-400"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                >
                    <path
                        fill-rule="evenodd"
                        d="M5.05 3.05a7 7 0 119.9 9.9L10 17.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                        clip-rule="evenodd"
                    />
                </svg>

                <span class="lg:text-lg text-md text-gray-500">Location</span>
            </button>

            <!-- Divider -->
            <hr class="hidden md:block w-px h-10 bg-gray-300 border-0 " />

            <!-- Distance -->
            <div class="hidden md:flex items-center justify-start px-4 w-25  lg:text-lg text-md text-gray-500">
                {{ locationText }}
            </div>

            <!-- Divider -->
            <hr class="hidden md:block w-px h-full bg-gray-300 border-0" />

            <!-- Search Button -->
            <button
                type="submit"
                class="flex items-center justify-center w-13  hover:bg-gray-100"
            >
                <svg
                    class="  h-7 lg:h-8  text-teal-600"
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
            </button>
        </form>
    </div>
</template>
