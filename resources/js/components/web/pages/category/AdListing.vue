<script setup lang="ts">
import { ref, computed } from 'vue';
import AdCard from './AdCard.vue';
import AdCardImg from './AdCardImg.vue';
import AdCardDetails from './AdCardDetails.vue';
import type { Ad, Pagination, FormattedAd } from '@/types';
import type { ViewType } from './CategoryFilters.vue';

interface Props {
    categorySlug?: string;
    ads?: Ad[];
    pagination?: Pagination;
    viewType?: ViewType;
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
    viewType: 'with-image',
});

// Format ads for display
const formattedAds = computed((): FormattedAd[] => {
    return props.ads.map((ad): FormattedAd => {
        // Get primary image or first image
        const primaryImage = ad.images?.find(img => img.is_primary) || ad.images?.[0];
        // Use image_url if available, otherwise generate from image_path, or use placeholder
        let imageUrl = 'https://via.placeholder.com/150x150?text=No+Image';
        if (primaryImage) {
            if (primaryImage.image_url) {
                imageUrl = primaryImage.image_url;
            } else if (primaryImage.image_path) {
                // If image_path exists but no URL, construct it
                imageUrl = `/storage/${primaryImage.image_path}`;
            }
        }

        return {
            id: ad.id,
            slug: ad.slug,
            title: ad.title,
            description: ad.description || '',
            location: ad.city || ad.address || 'Location not specified',
            image: imageUrl,
            imageCount: ad.images?.length || 0,
            images: ad.images || [],
            is_wishlisted: ad.is_wishlisted || false,
            category: ad.category?.name || 'Uncategorized',
            postedDate: formatDate(ad.created_at),
            price: ad.price ? `PKR ${ad.price.toLocaleString()}` : null,
        };
    });
});

const formatDate = (dateString: string): string => {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now.getTime() - date.getTime()) / 1000);

    if (diffInSeconds < 60) return 'just now';
    if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`;
    if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`;
    if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)} days ago`;
    return `${Math.floor(diffInSeconds / 604800)} weeks ago`;
};
</script>

<template>
    <div>
        <!-- Ads List -->
        <div v-if="formattedAds.length > 0" class="space-y-4">
            <!-- No Image View -->
            <template v-if="viewType === 'no-image'">
                <AdCard
                    v-for="ad in formattedAds"
                    :key="ad.id"
                    :ad="ad"
                />
            </template>

            <!-- With Image View -->
            <template v-else-if="viewType === 'with-image'">
                <AdCardImg
                    v-for="ad in formattedAds"
                    :key="ad.id"
                    :ad="ad"
                />
            </template>

            <!-- Details View -->
            <template v-else-if="viewType === 'details'">
                <AdCardDetails
                    v-for="ad in formattedAds"
                    :key="ad.id"
                    :ad="ad"
                />
            </template>
        </div>
        <div v-else class="text-center py-12">
            <p class="text-gray-500 text-lg">No ads found in this category.</p>
        </div>

        <!-- Pagination -->
        <div v-if="pagination && pagination.last_page > 1" class="mt-8 flex justify-center">
            <nav class="flex items-center space-x-2">
                <button
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled
                >
                    Previous
                </button>
                <button
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700"
                >
                    1
                </button>
                <button
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                >
                    2
                </button>
                <button
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                >
                    3
                </button>
                <button
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                >
                    Next
                </button>
            </nav>
        </div>
    </div>
</template>
