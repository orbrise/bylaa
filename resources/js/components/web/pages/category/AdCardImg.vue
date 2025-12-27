<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface AdCardImgProps {
    ad: {
        id: number;
        slug?: string;
        title: string;
        description: string;
        location: string;
        category: string;
        image?: string;
        logo?: string;
        headline?: string;
        subheadline?: string;
        batch?: string;
        features?: string[];
        phone?: string;
        website?: string;
    };
}

defineProps<AdCardImgProps>();
</script>

<template>
    <Link
        :href="`/ad/${ad.slug || ad.id}`"
        class="flex gap-0 bg-white rounded-lg overflow-hidden hover:shadow-lg transition-shadow border border-gray-200"
    >
        <!-- Left Section - Visual Advertisement -->
        <div
            class="relative w-80 shrink-0 bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 p-6 flex flex-col justify-between"
        >
            <!-- Logo -->
            <div v-if="ad.logo" class="mb-4">
                <div class="flex items-center gap-2 text-white font-bold text-lg">
                    <div class="w-8 h-8 bg-blue-500 rounded flex items-center justify-center">
                        <span class="text-white font-bold">A</span>
                    </div>
                    <span>{{ ad.logo }}</span>
                </div>
            </div>

            <!-- Headlines -->
            <div class="mb-4">
                <div class="text-white text-sm mb-2">{{ ad.headline || 'Admission Open' }}</div>
                <div class="text-yellow-400 text-3xl font-bold mb-1">
                    {{ ad.subheadline || 'PGDM Advantage' }}
                </div>
                <div class="text-white text-lg font-semibold">
                    {{ ad.batch || 'BATCH 2025' }}
                </div>
            </div>

            <!-- Call to Action Button -->
            <button
                @click.prevent
                class="inline-flex items-center gap-2 px-4 py-2 bg-white text-blue-900 rounded text-sm font-semibold hover:bg-gray-100 transition-colors mb-4 w-fit"
            >
                <span>APPLY NOW</span>
                <svg
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 5l7 7-7 7"
                    />
                </svg>
            </button>

            <!-- Features List -->
            <div v-if="ad.features && ad.features.length > 0" class="mb-4">
                <ul class="space-y-1 text-white text-xs">
                    <li v-for="(feature, index) in ad.features" :key="index">
                        • {{ feature }}
                    </li>
                </ul>
            </div>

            <!-- Contact Information -->
            <div v-if="ad.phone || ad.website" class="text-white text-xs">
                <div v-if="ad.phone" class="mb-1">{{ ad.phone }}</div>
                <div v-if="ad.website">{{ ad.website }}</div>
            </div>

            <!-- Decorative Image (Graduate) -->
            <div class="absolute bottom-0 right-0 w-32 h-40 opacity-20">
                <svg
                    class="w-full h-full"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                    />
                </svg>
            </div>
        </div>

        <!-- Right Section - Descriptive Text -->
        <div class="flex-1 min-w-0 p-6 flex flex-col justify-between">
            <!-- Title and Location -->
            <div class="mb-3">
                <div class="flex items-start justify-between gap-4 mb-2">
                    <h3 class="text-xl font-bold text-gray-900 flex-1">
                        {{ ad.title }}
                    </h3>
                    <button
                        @click.prevent
                        class="p-2 text-gray-400 hover:text-yellow-500 transition-colors shrink-0"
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
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                            />
                        </svg>
                    </button>
                </div>
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <svg
                        class="w-4 h-4"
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
                    <span>{{ ad.location }}</span>
                </div>
            </div>

            <!-- Description -->
            <p class="text-sm text-gray-600 mb-4 line-clamp-3 flex-1">
                {{ ad.description }}
            </p>

            <!-- Category Tag -->
            <div class="flex items-center justify-between">
                <span
                    class="inline-block px-3 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded"
                >
                    {{ ad.category }} {{ ad.location }}
                </span>
            </div>
        </div>
    </Link>
</template>

<style scoped>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

