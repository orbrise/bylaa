<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

const locations = [
    'Ahmedabad',
    'Bangalore',
    'Bhubaneswar',
    'Chandigarh',
    'Chennai',
    'Chhindwara',
    'Coimbatore',
    'Dehradun',
    'Delhi',
    'Gurgaon',
    'Hyderabad',
    'Indore',
    'Jaipur',
    'Kolkata',
    'Lucknow',
    'Mumbai',
    'Nagpur',
    'Pune',
    'Surat',
    'Thane',
];
</script>

<template>
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-4 bgc-dark">
            <div class="flex items-center space-x-2">
                <svg
                    class="w-5 h-5 text-white"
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
                <h2 class="text-lg font-bold text-white">Choose location</h2>
            </div>
        </div>
        <div class="">
            <Link
                v-for="(location, index) in locations"
                :key="location"
                :href="`/category?location=${location.toLowerCase().replace(/\s+/g, '-')}`"
                class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 transition-colors border-b border-gray-100 last:border-b-0"
                :class="index % 2 === 0 ? 'bg-white' : 'bg-gray-50'"
            >
                {{ location }}
            </Link>
        </div>
    </div>
</template>

