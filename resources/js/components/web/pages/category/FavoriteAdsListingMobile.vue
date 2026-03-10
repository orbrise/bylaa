<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import type { Ad, Pagination, FormattedAd } from '@/types';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';
import WishlistHeartButton from '@/components/web/WishlistHeartButton.vue';

interface Props {
    ads?: Ad[];
    pagination?: Pagination;
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
});

const { route } = useRoute();

// Load more: show 5 initially, then +5 per click
const ADS_PER_PAGE = 5;
const visibleCount = ref(ADS_PER_PAGE);

// Format ads for display (same logic as AdListing)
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
            city: ad.city,
            country: ad.country,
            image: imageUrl,
            imageCount: ad.images?.length || 0,
            images: ad.images || [],
            is_wishlisted: ad.is_wishlisted || false,
            category: ad.category?.name || 'Uncategorized',
            postedDate: formatDate(ad.created_at),
            price: ad.price != null ? (typeof ad.price === 'number' ? ad.price.toLocaleString() : String(ad.price)) : null,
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
    const base = route('my-account.favorites');
    if (page <= 1) return base;
    const sep = base.includes('?') ? '&' : '?';
    return `${base}${sep}page=${page}`;
};

const noImageUrl = asset('assets/images/no-image-available.jpg');

// Ads to display (first N ads)
const visibleAds = computed(() => formattedAds.value.slice(0, visibleCount.value));

// Whether there are more ads to load
const hasMore = computed(() => visibleCount.value < formattedAds.value.length);

function loadMore() {
    visibleCount.value = Math.min(visibleCount.value + ADS_PER_PAGE, formattedAds.value.length);
}

// Reset when ads change (e.g. new page)
watch(() => props.ads, () => {
    visibleCount.value = ADS_PER_PAGE;
}, { deep: true });

// Handle wishlist change - refresh page when ad is removed from wishlist
const handleWishlistChange = (adId: number, isWishlisted: boolean) => {
    // If ad was removed from wishlist, reload the page to show updated list
    if (!isWishlisted) {
        router.reload({ only: ['ads', 'pagination'] });
    }
};
</script>

<template>
    <div class="pb-13">
        <!-- Ads List -->
        <div v-if="formattedAds.length > 0" class="space-y-4">
            <div
                v-for="ad in visibleAds"
                :key="ad.id"
                class="bg-white rounded-lg overflow-hidden border border-gray-normal"
            >
                <Link
                    :href="route('ad.details', { slug: ad.slug || String(ad.id) })"
                    class="flex flex-row"
                >
                    <!-- Image Section - Left (40% width) -->
                    <div class="w-34 h-30 p-2 shrink-0  overflow-hidden">
                        <img
                            :src="ad.image || noImageUrl"
                            :alt="ad.title"
                            class="w-full h-full object-cover rounded-lg"
                            @error="(e) => { const target = e.target as HTMLImageElement; if (target) target.src = noImageUrl; }"
                        />
                    </div>

                    <!-- Text Section - Right (60% width) -->
                    <div class="w-[60%] flex flex-col justify-between px-1 py-5 relative">
                        <!-- Heart Icon - Top Right -->
                        <div class="absolute top-1.5 right-1 z-10" @click.stop>
                            <WishlistHeartButton
                                :ad-id="ad.id"
                                :is-wishlisted="ad.is_wishlisted || false"
                                @wishlist-changed="handleWishlistChange"
                            />
                        </div>

                        <!-- Title -->
                        <div class="">
                            <h3 class="text-small text-black-dark  line-clamp-1">
                                {{ ad.title }}
                            </h3>

                            <!-- Price - Bold Blue -->
                            <div v-if="ad.price" class="mb-1">
                                <div class="text-large font-medium text-blue">
                                    {{ ad.price }}
                                </div>
                            </div>
                            <!-- Description -->
                            <p class="text-xsmall text-black-light leading-relaxed line-clamp-2">
                                {{ ad.description }}
                            </p>
                        </div>
                    </div>
                </Link>
            </div>
            <button
                v-if="hasMore"
                type="button"
                class="w-full py-3 mt-4 rounded-lg border border-gray-normal text-small font-medium text-black-dark transition-colors"
                @click="loadMore"
            >
                Load more
            </button>
        </div>
        <div v-else class="text-center py-12">
            <p class="text-gray-500 text-normal">No favorite ads found.</p>
        </div>

        <!-- Pagination -->
        <div v-if="pagination && pagination.last_page > 1" class="mt-8 flex flex-col items-center gap-4">
            <!-- Total results -->
            <p class="text-sm text-gray-700">
                {{ pagination.total.toLocaleString() }} Results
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
    </div>
</template>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
