<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface AdCardDetailsProps {
    ad: {
        id: number;
        slug?: string;
        title?: string;
        description?: string;
        location?: string;
        category?: string;
        logo?: string;
        headline?: string;
        subheadline?: string;
        batch?: string;
        yearsOfExcellence?: string;
        applyButtonText?: string;
        features?: Array<{
            text: string;
            highlight?: string;
        }>;
        address?: string;
        phone?: string;
        website?: string;
        image?: string;
    };
}

defineProps<AdCardDetailsProps>();
</script>

<template>
    <Link
        :href="`/ad/${ad.slug || ad.id}`"
        class="block bg-white rounded-lg overflow-hidden hover:shadow-xl transition-shadow border border-gray-200"
    >
        <!-- Image Section (Top) -->
        <div class="relative w-full h-64 bg-gray-200 overflow-hidden">
            <img
                v-if="ad.image"
                :src="ad.image"
                :alt="ad.title || ad.subheadline || 'Ad Image'"
                class="w-full h-full object-cover"
            />
            <div
                v-else
                class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center"
            >
                <svg
                    class="w-24 h-24 text-gray-500"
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
            </div>
        </div>

        <!-- Content Section (Bottom) -->
        <div class="p-6">
            <!-- Title and Location -->
            <div class="mb-3">
                <h3 class="text-xl font-bold text-gray-900 mb-2">
                    {{ ad.title || ad.subheadline || 'Educational Institution' }}
                </h3>
                <div v-if="ad.location" class="flex items-center gap-2 text-sm text-gray-600">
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
            <p v-if="ad.description" class="text-sm text-gray-600 mb-4 line-clamp-3">
                {{ ad.description }}
            </p>

            <!-- Additional Info (Logo, Headlines, etc.) -->
            <div v-if="ad.logo || ad.headline || ad.subheadline" class="mb-4 space-y-2">
                <div v-if="ad.logo" class="text-sm font-semibold text-gray-800">
                    {{ ad.logo }}
                </div>
                <div v-if="ad.headline" class="text-sm text-gray-600 italic">
                    {{ ad.headline }}
                </div>
                <div v-if="ad.subheadline" class="text-lg font-bold text-blue-600">
                    {{ ad.subheadline }}
                </div>
                <div v-if="ad.batch" class="text-sm text-gray-700 font-medium">
                    {{ ad.batch }}
                </div>
            </div>

            <!-- Features List -->
            <div v-if="ad.features && ad.features.length > 0" class="mb-4">
                <div class="text-sm font-semibold text-gray-800 mb-2">
                    {{ ad.subheadline ? 'Accurate Edge:' : 'Features:' }}
                </div>
                <ul class="space-y-1">
                    <li
                        v-for="(feature, index) in ad.features"
                        :key="index"
                        class="flex items-start gap-2 text-sm text-gray-700"
                    >
                        <span class="text-yellow-500 mt-1">•</span>
                        <span>
                            <span v-if="feature.highlight" class="font-semibold">{{
                                feature.highlight
                            }}</span>
                            {{ feature.text }}
                        </span>
                    </li>
                </ul>
            </div>

            <!-- Address -->
            <div v-if="ad.address" class="mb-4">
                <div class="text-sm text-gray-600 flex items-start gap-2">
                    <svg
                        class="w-4 h-4 mt-0.5 shrink-0"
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
                    <span>{{ ad.address }}</span>
                </div>
            </div>

            <!-- Category Tag -->
            <div v-if="ad.category" class="mb-4">
                <span
                    class="inline-block px-3 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded"
                >
                    {{ ad.category }} {{ ad.location ? ad.location : '' }}
                </span>
            </div>

            <!-- Contact Information -->
            <div
                v-if="ad.phone || ad.website"
                class="pt-4 border-t border-gray-200 flex items-center justify-between"
            >
                <div class="flex items-center gap-4 text-sm">
                    <div v-if="ad.phone" class="flex items-center gap-2 text-gray-700">
                        <svg
                            class="w-4 h-4 text-green-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                            />
                        </svg>
                        <span>{{ ad.phone }}</span>
                    </div>
                    <div v-if="ad.website" class="flex items-center gap-2 text-gray-700">
                        <svg
                            class="w-4 h-4 text-blue-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"
                            />
                        </svg>
                        <span>{{ ad.website }}</span>
                    </div>
                </div>
                <button
                    @click.prevent
                    class="p-2 text-gray-400 hover:text-yellow-500 transition-colors"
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

