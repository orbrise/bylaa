<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AdCard from './AdCard.vue';
import AdCardMobile from './AdCardMobile.vue';
import AdCardImg from './AdCardImg.vue';
import AdCardDetails from './AdCardDetails.vue';
import PostAdCtaSection from './PostAdCtaSection.vue';
import type { Ad, Pagination, FormattedAd } from '@/types';
import type { ViewType } from './CategoryFilters.vue';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';

interface Props {
    categorySlug?: string;
    categoryName?: string;
    /** When set, pagination links use listing route with this slug (location or category) */
    locationSlug?: string;
    /** When both set, pagination uses category+location URL */
    categorySlugForUrl?: string;
    locationSlugForUrl?: string;
    ads?: Ad[];
    pagination?: Pagination;
    viewType?: ViewType;
    showPostAdCta?: boolean;
    isMobile?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
    viewType: 'with-image',
    showPostAdCta: true,
    isMobile: false,
});

// Format ads for display
const formattedAds = computed((): FormattedAd[] => {
    return props.ads.map((ad): FormattedAd => {
        // Get primary image or first image
        const primaryImage = ad.images?.find(img => img.is_primary) || ad.images?.[0];
        // Use image_url if available, otherwise generate from image_path, or use placeholder
        let imageUrl = asset('assets/images/no-image-available.jpg');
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

const { route } = useRoute();

const visiblePages = computed(() => {
    const p = props.pagination;
    if (!p || p.last_page <= 1) return [];
    const cur = p.current_page;
    const last = p.last_page;
    const pages: (number | 'ellipsis')[] = [];
    if (last <= 7) {
        for (let i = 1; i <= last; i++) pages.push(i);
    } else {
        const middle = new Set<number>();
        for (let i = Math.max(2, cur - 1); i <= Math.min(last - 1, cur + 1); i++) middle.add(i);
        pages.push(1);
        if (cur > 3) pages.push('ellipsis');
        [...middle].sort((a, b) => a - b).forEach(n => pages.push(n));
        if (cur < last - 2) pages.push('ellipsis');
        if (last > 1) pages.push(last);
    }
    return pages;
});

const pageUrl = (page: number): string => {
    let base: string;
    if (props.categorySlugForUrl && props.locationSlugForUrl) {
        base = route('listing.category-location', {
            categorySlug: props.categorySlugForUrl,
            locationSlug: props.locationSlugForUrl,
        });
    } else if (props.locationSlug) {
        base = route('listing', { slug: props.locationSlug });
    } else if (props.categorySlug) {
        base = route('listing', { slug: props.categorySlug });
    } else {
        base = route('categoryListing');
    }
    if (page <= 1) return base;
    const sep = base.includes('?') ? '&' : '?';
    return `${base}${sep}page=${page}`;
};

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
            <!-- Mobile View - Always use AdCardMobile for mobile -->
            <template v-if="isMobile">
                <AdCardMobile
                    v-for="ad in formattedAds.slice(0, 3)"
                    :key="ad.id"
                    :ad="ad"
                />
            </template>

            <!-- Desktop Views -->
            <template v-else>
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
            </template>
        </div>
        <div v-else class="text-center py-12">
            <p class="text-gray-500 text-lg">No ads found in this category.</p>
        </div>

        <!-- Pagination -->
        <div v-if="pagination && pagination.last_page > 1" class="mt-8 flex flex-col items-center gap-4">
            <!-- Total results -->
            <p class="text-sm text-gray-700">
                {{ pagination.total.toLocaleString() }} Results in {{ categoryName }} United Arab Emirates
            </p>
            <nav class="flex items-center gap-2">
                <Link
                    :href="pageUrl(pagination.current_page - 1)"
                    :class="[
                        'flex items-center gap-1 px-3 py-2 text-sm font-medium rounded-lg transition-colors',
                        pagination.current_page <= 1
                            ? 'text-gray-400 cursor-not-allowed pointer-events-none'
                            : 'text-gray-700 hover:text-gray-900'
                    ]"
                >
                    <span aria-hidden="true">←</span>
                    Previous
                </Link>
                <template v-for="(p, idx) in visiblePages" :key="idx">
                    <Link
                        v-if="typeof p === 'number'"
                        :href="pageUrl(p)"
                        :class="[
                            'min-w-9 px-3 py-2 text-sm font-medium rounded-lg text-center transition-colors',
                            p === pagination.current_page
                                ? 'text-white bg-[#FF4B4B]'
                                : 'text-gray-700 hover:text-gray-900'
                        ]"
                    >
                        {{ p }}
                    </Link>
                    <span v-else class="px-2 text-gray-500">…</span>
                </template>
                <Link
                    :href="pageUrl(pagination.current_page + 1)"
                    :class="[
                        'flex items-center gap-1 px-3 py-2 text-sm font-medium rounded-lg border transition-colors',
                        pagination.current_page >= pagination.last_page
                            ? 'text-gray-400 border-gray-200 cursor-not-allowed pointer-events-none bg-white'
                            : 'text-gray-700 border-gray-300 bg-white hover:border-gray-400 hover:bg-gray-50'
                    ]"
                >
                    Next
                    <span aria-hidden="true">→</span>
                </Link>
            </nav>
        </div>

        <!-- Post Ad CTA Section - after list of ads -->
        <PostAdCtaSection v-if="showPostAdCta && categoryName" :category-name="categoryName" />
    </div>
</template>
