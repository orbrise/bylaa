<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

// Emirates/Locations list
const locations = [
    'Dubai',
    'Abu Dhabi',
    'Ajman',
    'Al Ain',
    'Sharjah',
    'Ras al Qhaimah',
    'Fujairah',
    'Umm al Quwain',
];
</script>

<template>
    <div class="bg-white border border-gray-200 rounded-[5px]">
        <!-- Header -->
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center space-x-2">
                <!-- Map Pin Icon -->
                <svg
                    class="w-5 h-5 text-gray-700"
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
                <h2 class="text-lg font-medium text-slate-600">Choose Location</h2>
            </div>
        </div>

        <!-- Location List -->
        <div class="divide-y divide-gray-200">
            <Link
                v-for="location in locations"
                :key="location"
                :href="`/categoryListing?location=${encodeURIComponent(location.toLowerCase().replace(/\s+/g, '-'))}`"
                class="block px-4 py-3 text-lg font-medium text-slate-600 hover:bg-gray-50 transition-colors"
            >
                {{ location }}
            </Link>
        </div>
    </div>
</template>
