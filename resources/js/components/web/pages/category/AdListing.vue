<script setup lang="ts">
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import AdCard from './AdCard.vue';
import AdCardImg from './AdCardImg.vue';
import AdCardDetails from './AdCardDetails.vue';
import AdCardMobileSimple from './AdCardMobileSimple.vue';
import AdCardMobileNoImage from './AdCardMobileNoImage.vue';
import AdCardMobileWithImage from './AdCardMobileWithImage.vue';
import PostAdCtaSection from './PostAdCtaSection.vue';
import type { Ad, Pagination, FormattedAd } from '@/types';
import type { ViewType } from './CategoryFilters.vue';
import { useRoute } from '@/composables/useRoute';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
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
    isMobile: undefined,
});

// Use parent's isMobile when provided; otherwise detect from viewport (768px breakpoint)
const { isMobile: isMobileFromDetection } = useDeviceDetection(768);
const isMobileView = computed(() =>
    props.isMobile !== undefined ? props.isMobile : isMobileFromDetection.value
);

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
            categoryData: ad.category || null, // Include full category object with icon and color
            postedDate: formatDate(ad.created_at),
            price: ad.price != null ? (typeof ad.price === 'number' ? ad.price.toLocaleString() : String(ad.price)) : null,
            simple_packages: ad.simple_packages || [],
            attributes: ad.attributes || {},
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

// Sorting functionality
const sortBy = ref('default');
const showSortDropdown = ref(false);

// Sort options
const sortOptions = [
    { value: 'default', label: 'Newest First' },
    { value: 'oldest', label: 'Oldest First' },
    { value: 'low-to-high', label: 'Price: Low to High' },
    { value: 'high-to-low', label: 'Price: High to Low' },
    { value: 'a-to-z', label: 'Sort A to Z' },
    { value: 'z-to-a', label: 'Sort Z to A' },
];

// Get current sort label
const currentSortLabel = computed(() => {
    const option = sortOptions.find(opt => opt.value === sortBy.value);
    return option ? option.label : 'Newest First';
});

// Toggle sort dropdown
const toggleSortDropdown = () => {
    showSortDropdown.value = !showSortDropdown.value;
};

// Handle sort selection
const selectSort = (value: string) => {
    sortBy.value = value;
    showSortDropdown.value = false;
};

// Close dropdown when clicking outside
const handleClickOutside = (event: MouseEvent) => {
    const target = event.target as HTMLElement;
    const sortButton = target.closest('[data-sort-button]');
    if (!sortButton && showSortDropdown.value) {
        showSortDropdown.value = false;
    }
};

// Add click outside listener
onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

// Load more - mobile only: show 5 initially, then +5 per click
const ADS_PER_PAGE = 5;
const visibleCount = ref(ADS_PER_PAGE);

// Apply sorting to formatted ads
const sortedAds = computed(() => {
    let sorted = [...formattedAds.value];

    // Sort ads based on sortBy value
    if (sortBy.value === 'oldest') {
        sorted = sorted.sort((a, b) => {
            const dateA = new Date(a.postedDate || '').getTime();
            const dateB = new Date(b.postedDate || '').getTime();
            return dateA - dateB;
        });
    } else if (sortBy.value === 'low-to-high') {
        sorted = sorted.sort((a, b) => {
            const priceA = a.price ? parseFloat(a.price.replace(/[^\d.]/g, '')) : 0;
            const priceB = b.price ? parseFloat(b.price.replace(/[^\d.]/g, '')) : 0;
            return priceA - priceB;
        });
    } else if (sortBy.value === 'high-to-low') {
        sorted = sorted.sort((a, b) => {
            const priceA = a.price ? parseFloat(a.price.replace(/[^\d.]/g, '')) : 0;
            const priceB = b.price ? parseFloat(b.price.replace(/[^\d.]/g, '')) : 0;
            return priceB - priceA;
        });
    } else if (sortBy.value === 'a-to-z') {
        sorted = sorted.sort((a, b) => {
            const titleA = a.title.toLowerCase();
            const titleB = b.title.toLowerCase();
            if (titleA < titleB) return -1;
            if (titleA > titleB) return 1;
            return 0;
        });
    } else if (sortBy.value === 'z-to-a') {
        sorted = sorted.sort((a, b) => {
            const titleA = a.title.toLowerCase();
            const titleB = b.title.toLowerCase();
            if (titleA > titleB) return -1;
            if (titleA < titleB) return 1;
            return 0;
        });
    }
    // 'default' keeps original order (newest first - already sorted by backend)

    return sorted;
});

// For mobile: show first N ads (load more). For desktop: show all.
const adsToShow = computed(() => {
    if (!isMobileView.value) return sortedAds.value;
    return sortedAds.value.slice(0, visibleCount.value);
});

// Mobile only: whether there are more ads to load
const hasMore = computed(() =>
    isMobileView.value && visibleCount.value < sortedAds.value.length
);

function loadMore() {
    visibleCount.value = Math.min(visibleCount.value + ADS_PER_PAGE, sortedAds.value.length);
}

// Reset visible count when ads change (e.g. new page, different category)
watch(() => props.ads, () => {
    visibleCount.value = ADS_PER_PAGE;
}, { deep: true });
</script>

<template>
    <div>
        <!-- Sorting Dropdown -->
        <div v-if="isMobileView" class="flex items-center justify-between mb-5  ">
            <span class="text-xsmall text-pcity">Sort by:</span>
            <div class="relative inline-block" data-sort-button>
                <button
                    @click.stop="toggleSortDropdown"
                    class=" w-40 flex items-center space-x-2 px-2 md:px-4 py-2 bg-white border border-gray-normal rounded-sm transition-colors hover:opacity-90">
                    <span class="text-xsmall text-pcity whitespace-nowrap flex-1 text-left">
                        {{ currentSortLabel }}
                    </span>
                    <svg width="10" height="6" viewBox="0 0 8 4" fill="none" xmlns="http://www.w3.org/2000/svg"
                        :class="{ 'rotate-180': showSortDropdown }"
                        class="transition-transform shrink-0">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.55562 3.84096L-3.3574e-08 0.768083L0.888749 -3.10843e-07L4 2.68883L7.11125 -3.88485e-08L8 0.768083L4.44437 3.84096C4.32651 3.94279 4.16667 4 4 4C3.83333 4 3.67349 3.94279 3.55562 3.84096Z" fill="#737373"/>
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div v-if="showSortDropdown"
                    class="absolute top-full right-0 mt-1 bg-white border border-gray-200 rounded-sm shadow-lg z-50 min-w-[160px]">
                    <div class="py-1">
                        <button
                            v-for="option in sortOptions"
                            :key="option.value"
                            @click="selectSort(option.value)"
                            :class="[
                                'w-full text-left px-4 py-2 text-small transition-colors',
                                sortBy === option.value
                                    ? ' text-blue font-medium'
                                    : 'text-pcity'
                            ]">
                            {{ option.label }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ads List -->
        <div v-if="sortedAds.length > 0" class="space-y-4">
            <!-- Mobile Views - Respect viewType for mobile dropdown functionality. Load more: show 5 initially, +5 per click -->
            <template v-if="isMobileView">
                <!-- No Images View - Mobile Only Component -->
                <template v-if="viewType === 'no-image'">
                    <AdCardMobileNoImage
                        v-for="ad in adsToShow"
                        :key="ad.id"
                        :ad="ad"
                    />
                </template>

                <!-- With Image View - Mobile: new card design with image at top -->
                <template v-else-if="viewType === 'with-image'">
                    <AdCardMobileWithImage
                        v-for="ad in adsToShow"
                        :key="ad.id"
                        :ad="ad"
                    />
                </template>

                <!-- Simple View (Mobile-specific with images) -->
                <template v-else-if="viewType === 'details'">
                    <AdCardMobileSimple
                        v-for="ad in adsToShow"
                        :key="ad.id"
                        :ad="ad"
                    />
                </template>

                <!-- Load more button - mobile only -->
                <button
                    v-if="hasMore"
                    type="button"
                    class="w-full py-3 mt-4 rounded-lg border border-gray-normal text-small font-medium text-black-dark transition-colors"
                    @click="loadMore"
                >
                    Load more
                </button>
            </template>

            <!-- Desktop Views -->
            <template v-if="!isMobileView">
                <!-- No Image View -->
                <template v-if="viewType === 'no-image'">
                    <AdCard
                        v-for="ad in sortedAds"
                        :key="ad.id"
                        :ad="ad"
                    />
                </template>

                <!-- With Image View -->
                <template v-else-if="viewType === 'with-image'">
                    <AdCardImg
                        v-for="ad in sortedAds"
                        :key="ad.id"
                        :ad="ad"
                    />
                </template>

                <!-- Details View -->
                <template v-else-if="viewType === 'details'">
                    <AdCardDetails
                        v-for="ad in sortedAds"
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
