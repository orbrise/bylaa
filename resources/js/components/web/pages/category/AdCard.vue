<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import WishlistButton from '@/components/web/WishlistButton.vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface Props {
    ad: FormattedAd;
    isWishlisted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isWishlisted: false,
});
</script>

<template>
    <Link
        :href="route('ad.details', { slug: ad.slug || String(ad.id) })"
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
                <WishlistButton :ad-id="ad.id" :is-wishlisted="isWishlisted" size="md" />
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

