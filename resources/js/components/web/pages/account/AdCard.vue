<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Ad {
    id: number;
    title: string;
    description: string;
    category: string;
    location: string;
    image: string;
    imageCount: number;
    visibility: string;
    status: string;
    views: number;
    messages: number;
    favorites: number;
}

interface Props {
    ad: Ad;
}

defineProps<Props>();

const showDetails = ref(false);
</script>

<template>
    <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Image Section -->
            <div class="relative shrink-0">
                <div class="w-full lg:w-48 h-48 bg-gray-100 rounded-lg overflow-hidden">
                    <img
                        :src="ad.image"
                        :alt="ad.title"
                        class="w-full h-full object-cover"
                        onerror="this.src='https://via.placeholder.com/200'"
                    />
                </div>
                <!-- Image Count Badge -->
                <div
                    class="absolute bottom-2 right-2 bg-gray-800 bg-opacity-75 text-white text-xs px-2 py-1 rounded-full flex items-center space-x-1"
                >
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
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                        />
                    </svg>
                    <span>{{ ad.imageCount }}</span>
                </div>
            </div>

            <!-- Content Section -->
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between mb-2">
                    <Link
                        :href="`/ad/${ad.slug || ad.id}`"
                        class="text-xl font-bold text-gray-900 hover:text-blue-600 transition-colors"
                    >
                        {{ ad.title }}
                    </Link>
                    <button
                        @click="showDetails = !showDetails"
                        class="text-blue-600 hover:text-blue-700 font-medium flex items-center space-x-1 shrink-0 ml-4"
                    >
                        <span>Details</span>
                        <svg
                            class="w-4 h-4 transition-transform"
                            :class="{ 'rotate-180': showDetails }"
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
                </div>

                <p class="text-gray-600 mb-3 line-clamp-2">
                    {{ ad.description }}
                </p>

                <div class="space-y-2 mb-4">
                    <div class="text-sm text-gray-600">
                        Category: {{ ad.category }}
                    </div>
                    <div class="flex items-center space-x-1 text-sm text-gray-600">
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

                <div class="flex flex-wrap items-center gap-4 mb-4">
                    <span
                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium"
                    >
                        Visibility: {{ ad.visibility }}
                    </span>
                    <span
                        class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium"
                    >
                        Status: {{ ad.status }}
                    </span>
                </div>

                <!-- Statistics -->
                <div class="flex items-center space-x-6 pt-4 border-t border-gray-200">
                    <div class="flex items-center space-x-2 text-gray-600">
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
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                            />
                        </svg>
                        <span class="text-sm">{{ ad.views }}</span>
                    </div>
                    <div class="flex items-center space-x-2 text-gray-600">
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
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                            />
                        </svg>
                        <span class="text-sm">{{ ad.messages }}</span>
                    </div>
                    <div class="flex items-center space-x-2 text-gray-600">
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
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                            />
                        </svg>
                        <span class="text-sm">{{ ad.favorites }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

