<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface Ad {
    id: number;
    slug?: string;
    title: string;
    description: string;
    location: string;
    image: string;
    imageCount: number;
    category: string;
    price?: string | null;
    postedDate?: string;
}

interface Props {
    ad: Ad;
}

defineProps<Props>();
</script>

<template>
    <Link
        :href="`/ad/${ad.slug || ad.id}`"
        class="flex gap-4 bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors border border-gray-200"
    >
        <!-- Image Section -->
        <div class="relative shrink-0">
            <div class="w-32 h-32 bg-gray-200 rounded-lg overflow-hidden">
                <img
                    :src="ad.image"
                    :alt="ad.title"
                    class="w-full h-full object-cover"
                    @error="$event.target.src='https://via.placeholder.com/150x150?text=No+Image'"
                />
            </div>
            <!-- Image Count Badge -->
            <div
                v-if="ad.imageCount > 0"
                class="absolute bottom-2 right-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded flex items-center gap-1"
            >
                <svg
                    class="w-3 h-3"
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
            <!-- Title and Location -->
            <div class="mb-2">
                <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-1">
                    {{ ad.title }}
                </h3>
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
            <p class="text-sm text-gray-600 mb-3 line-clamp-3">
                {{ ad.description }}
            </p>

            <!-- Price and Category -->
            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-3">
                    <span v-if="ad.price" class="text-lg font-bold text-gray-900">
                        {{ ad.price }}
                    </span>
                    <span
                        class="inline-block px-2 py-1 text-xs font-medium text-gray-700 bg-gray-200 rounded"
                    >
                        {{ ad.category }}
                    </span>
                </div>
            </div>

            <!-- Category Tag and Favorite -->
            <div class="flex items-center justify-between">
                <span v-if="ad.postedDate" class="text-xs text-gray-500">
                    {{ ad.postedDate }}
                </span>
                <span v-else class="text-xs text-gray-500">
                    {{ ad.location }}
                </span>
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
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

