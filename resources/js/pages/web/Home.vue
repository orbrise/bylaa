<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import WebLayout from '@/layouts/WebLayout.vue';
import BlogSection from '@/components/web/pages/home/BlogSection.vue';
import RecentAdsSection from '@/components/web/pages/home/RecentAdsSection.vue';

const showAllLocations = ref(false);
const activeAlphabet = ref<'A' | 'B' | 'C' | 'D' | 'E' | 'F' | 'G' | 'H' | 'I' | 'J' | 'K' | 'L' | 'M' | 'N' | 'O' | 'P' | 'Q' | 'R' | 'S' | 'T' | 'U' | 'V' | 'W' | 'X' | 'Y' | 'Z'>('A');

const topLocations = [
    'Ahmedabad',
    'Bangalore',
    'Chennai',
    'Coimbatore',
    'Delhi',
    'Gurgaon',
    'Hyderabad',
    'Jaipur',
    'Kolkata',
    'Mumbai',
    'New Delhi',
    'Noida',
    'Pune',
];

const alphabetLocations: Record<string, string[]> = {
    A: [
        'Abdullapuram',
        'Adambakkam',
        'Adoni',
        'Adugodi',
        'Aduturai',

     
    ],
    B: ['Bangalore', 'Baroda', 'Bhopal', 'Bhubaneswar', 'Bikaner'],
    Z: ['Zirakpur', 'Zunheboto'],
};

</script>

<template>
    <WebLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Left Panel - Top Locations -->
                <div class="lg:col-span-8">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <!-- Top Locations Heading -->
                        <div class="flex items-center space-x-2 mb-4">
                            <svg
                                class="w-5 h-5 text-blue-600"
                                fill="currentColor"
                                viewBox="0 0 20 20"
                            >
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                />
                            </svg>
                            <h2 class="text-lg font-bold text-gray-900">Top Locations</h2>
                        </div>

                        <!-- Top Locations List -->
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <Link
                                v-for="location in topLocations"
                                :key="location"
                                :href="`/location/${location.toLowerCase().replace(/\s+/g, '-')}`"
                                class="block text-gray-700 hover:text-blue-600 transition-colors text-sm"
                            >
                                {{ location }}
                            </Link>
                        </div>

                        <!-- Show fewer locations button -->
                        <button
                            @click="showAllLocations = !showAllLocations"
                            class="flex items-center space-x-1 text-blue-500 hover:text-blue-600 text-sm font-medium mb-4"
                        >
                            <span>{{ showAllLocations ? 'Show fewer' : 'Show more' }} locations</span>
                            <svg
                                class="w-4 h-4 transition-transform"
                                :class="{ 'rotate-180': showAllLocations }"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 15l7-7 7 7"
                                />
                            </svg>
                        </button>

                        <!-- Alphabet Filter -->
                        <div class="flex items-center space-x-2 mb-4 pb-4 border-b border-gray-200">
                            <button
                                v-for="letter in (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'] as const)"
                                :key="letter"
                                @click="activeAlphabet = letter"
                                class="text-sm font-medium transition-colors"
                                :class="
                                    activeAlphabet === letter
                                        ? 'text-blue-600'
                                        : 'text-gray-500 hover:text-gray-700'
                                "
                            >
                                {{ letter }}
                            </button>
                        </div>

                        <!-- Alphabet Section -->
                        <div v-if="alphabetLocations[activeAlphabet]">
                            <h3 class="text-lg font-bold text-gray-900 mb-3">
                                {{ activeAlphabet }}
                            </h3>
                            <div class="space-y-2">
                                <Link
                                    v-for="location in alphabetLocations[activeAlphabet]"
                                    :key="location"
                                    :href="`/location/${location.toLowerCase().replace(/\s+/g, '-')}`"
                                    class="block text-gray-700 hover:text-blue-600 transition-colors"
                                >
                                    {{ location }}
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Panel - Blog and Recent Ads -->
                <div class="lg:col-span-4">
                    <div class="space-y-6">
                        <BlogSection />
                        <RecentAdsSection />
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
