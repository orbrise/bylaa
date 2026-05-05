<script setup lang="ts">
import { ref, computed, watch, watchEffect, onMounted, onUnmounted, nextTick } from 'vue';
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
import PageLoader from '@/components/web/general/PageLoader.vue';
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
    /** When true, append pages via /listing/page JSON + intersection observer (AdsList / LocationAdsList). */
    infiniteScroll?: boolean;
    /** When true, desktop "with-image" cards use a shorter layout (e.g. favourites). */
    compactCards?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
    viewType: 'with-image',
    showPostAdCta: true,
    isMobile: undefined,
    infiniteScroll: false,
    compactCards: false,
});

// Use parent's isMobile when provided; otherwise detect from viewport (768px breakpoint)
const { isMobile: isMobileFromDetection } = useDeviceDetection(768);
const isMobileView = computed(() =>
    props.isMobile !== undefined ? props.isMobile : isMobileFromDetection.value
);

const accumulatedAds = ref<Ad[]>([]);
const localPagination = ref<Pagination | undefined>(undefined);
const loadingMore = ref(false);
const scrollSentinel = ref<HTMLElement | null>(null);
let scrollObserver: IntersectionObserver | null = null;

watch(
    () => ({ ads: props.ads, pagination: props.pagination, inf: props.infiniteScroll }),
    () => {
        if (!props.infiniteScroll) return;
        accumulatedAds.value = [...(props.ads ?? [])];
        localPagination.value = props.pagination ? { ...props.pagination } : undefined;
    },
    { deep: true, immediate: true },
);

const rawAdsForDisplay = computed(() =>
    props.infiniteScroll ? accumulatedAds.value : props.ads,
);

const effectivePagination = computed(() =>
    props.infiniteScroll ? localPagination.value : props.pagination,
);

const { route } = useRoute();

function buildListingPageFetchUrl(nextPage: number): string {
    const path = route('listing.page.json');
    const u = path.startsWith('http') ? new URL(path) : new URL(path, window.location.origin);
    const fromLocation = new URLSearchParams(window.location.search);
    fromLocation.forEach((value, key) => {
        u.searchParams.set(key, value);
    });
    u.searchParams.set('page', String(nextPage));
    u.searchParams.delete('slug');
    u.searchParams.delete('category_slug_for_url');
    u.searchParams.delete('location_slug_for_url');
    if (props.categorySlugForUrl && props.locationSlugForUrl) {
        u.searchParams.set('category_slug_for_url', props.categorySlugForUrl);
        u.searchParams.set('location_slug_for_url', props.locationSlugForUrl);
    } else if (props.categorySlug) {
        u.searchParams.set('slug', props.categorySlug);
    } else if (props.locationSlug) {
        u.searchParams.set('slug', props.locationSlug);
    }
    return u.toString();
}

async function loadNextPage(): Promise<void> {
    if (!props.infiniteScroll || loadingMore.value) return;
    const p = localPagination.value;
    if (!p || p.current_page >= p.last_page) return;
    loadingMore.value = true;
    try {
        const res = await fetch(buildListingPageFetchUrl(p.current_page + 1), {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        if (!res.ok) return;
        const data = (await res.json()) as { ads?: Ad[]; pagination?: Pagination };
        const seen = new Set(accumulatedAds.value.map((a) => a.id));
        for (const ad of data.ads ?? []) {
            if (!seen.has(ad.id)) {
                seen.add(ad.id);
                accumulatedAds.value.push(ad);
            }
        }
        if (data.pagination) {
            localPagination.value = { ...data.pagination };
        }
    } finally {
        loadingMore.value = false;
    }
}

const canLoadMore = computed(() => {
    if (!props.infiniteScroll) return false;
    const p = localPagination.value;
    return !!(p && p.current_page < p.last_page);
});

watchEffect(() => {
    if (!props.infiniteScroll) {
        scrollObserver?.disconnect();
        scrollObserver = null;
        return;
    }
    const el = scrollSentinel.value;
    const p = localPagination.value;
    const hasMore = p !== undefined && p.current_page < p.last_page;
    void nextTick(() => {
        const el = scrollSentinel.value;
        scrollObserver?.disconnect();
        scrollObserver = null;
        if (!el || !hasMore) return;
        scrollObserver = new IntersectionObserver(
            (entries) => {
                if (entries[0]?.isIntersecting) void loadNextPage();
                
            },
            { root: null, rootMargin: '320px', threshold: 0 },
        );
        scrollObserver.observe(el);
    });
});

// Format ads for display
const formattedAds = computed((): FormattedAd[] => {
    return rawAdsForDisplay.value.map((ad): FormattedAd => {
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

const visiblePages = computed(() => {
    const p = effectivePagination.value;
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

function pageUrl(page: number): string {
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
}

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
    scrollObserver?.disconnect();
    scrollObserver = null;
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

// For mobile without infinite scroll: show first N ads (load more). Otherwise show full list.
const adsToShow = computed(() => {
    if (props.infiniteScroll || !isMobileView.value) return sortedAds.value;
    return sortedAds.value.slice(0, visibleCount.value);
});

const hasMore = computed(() => {
    if (props.infiniteScroll) return false;
    return isMobileView.value && visibleCount.value < sortedAds.value.length;
});

function loadMore() {
    visibleCount.value = Math.min(visibleCount.value + ADS_PER_PAGE, sortedAds.value.length);
}

watch(
    () => props.ads,
    () => {
        if (!props.infiniteScroll) visibleCount.value = ADS_PER_PAGE;
    },
    { deep: true },
);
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
                        v-for="(ad, idx) in adsToShow"
                        :key="ad.id"
                        :ad="ad"
                        :priority-lcp="idx === 0"
                    />
                </template>

                <!-- Simple View (Mobile-specific with images) -->
                <template v-else-if="viewType === 'details'">
                    <AdCardMobileSimple
                        v-for="(ad, idx) in adsToShow"
                        :key="ad.id"
                        :ad="ad"
                        :priority-lcp="idx === 0"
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
                        v-for="(ad, idx) in sortedAds"
                        :key="ad.id"
                        :ad="ad"
                        :priority-lcp="idx === 0"
                        :compact="compactCards"
                    />
                </template>

                <!-- Details View -->
                <template v-else-if="viewType === 'details'">
                    <AdCardDetails
                        v-for="(ad, idx) in sortedAds"
                        :key="ad.id"
                        :ad="ad"
                        :priority-lcp="idx === 0"
                    />
                </template>
            </template>

            <div
                v-if="infiniteScroll && canLoadMore"
                ref="scrollSentinel"
                class="h-3 w-full shrink-0"
                aria-hidden="true"
            />
        </div>
        <div v-else class="text-center py-12">
            <p class="text-gray-500 text-lg">No ads found in this category.</p>
        </div>

        <!-- Pagination / infinite scroll footer -->
        <div
            v-if="effectivePagination && effectivePagination.total > 0 && (infiniteScroll || effectivePagination.last_page > 1)"
            class="mt-8 flex flex-col items-center gap-4"
        >
            <p class="text-sm text-gray-700">
                <!-- {{ effectivePagination.total.toLocaleString() }} Results in {{ categoryName }} United Arab Emirates -->
            </p>
            <div v-if="infiniteScroll && loadingMore" class="flex flex-1 min-h-0 w-full items-center justify-center ">
                <PageLoader />
            </div>
            <nav v-if="!infiniteScroll && effectivePagination.last_page > 1" class="flex items-center gap-2">
                <Link
                    :href="pageUrl(effectivePagination.current_page - 1)"
                    :class="[
                        'flex items-center gap-2 px-3 py-2 text-nsmall rounded-lg transition-colors',
                        effectivePagination.current_page <= 1
                            ? 'text-black-light cursor-not-allowed pointer-events-none'
                            : 'text-gray-700 hover:text-gray-900'
                    ]"
                >
                    <span><svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7.71635 11.2298C7.82405 11.3234 7.91044 11.4362 7.97035 11.5616C8.03027 11.687 8.06248 11.8224 8.06508 11.9597C8.06768 12.0969 8.0406 12.2333 7.98547 12.3606C7.93033 12.4879 7.84827 12.6035 7.74418 12.7006C7.64008 12.7977 7.51609 12.8742 7.37959 12.9256C7.24309 12.977 7.09689 13.0023 6.9497 12.9998C6.80251 12.9974 6.65736 12.9674 6.52289 12.9115C6.38842 12.8556 6.2674 12.7751 6.16704 12.6746L0.32059 7.22242C0.115305 7.03074 -2.72282e-07 6.77091 -2.84124e-07 6.5C-2.95966e-07 6.22909 0.115305 5.96926 0.32059 5.77758L6.16704 0.325371C6.2674 0.224931 6.38842 0.144373 6.52289 0.0884988C6.65735 0.032624 6.80251 0.0025813 6.9497 0.00015896C7.09689 -0.00226243 7.24309 0.0229861 7.37959 0.0744025C7.51609 0.125818 7.64008 0.202346 7.74418 0.299422C7.84827 0.396496 7.93033 0.512129 7.98547 0.639423C8.0406 0.766716 8.06768 0.903059 8.06508 1.04032C8.06248 1.17759 8.03027 1.31296 7.97035 1.43836C7.91044 1.56376 7.82405 1.67662 7.71635 1.77021L3.74076 5.47771L17.9038 5.47771C18.1945 5.47771 18.4734 5.58542 18.6789 5.77713C18.8845 5.96885 19 6.22887 19 6.5C19 6.77113 18.8845 7.03115 18.6789 7.22287C18.4734 7.41458 18.1945 7.52229 17.9038 7.52229L3.74076 7.52229L7.71635 11.2298Z" fill="#445F77"/>
</svg>
</span>
                    Previous
                </Link>
                <template v-for="(p, idx) in visiblePages" :key="idx">
                    <Link
                        v-if="typeof p === 'number'"
                        :href="pageUrl(p)"
                        :class="[
                            'min-w-8  py-1 text-sm font-medium rounded-sm text-center transition-colors',
                            p === effectivePagination.current_page
                                ? 'text-white bgc-orange'
                                : 'text-gray-700 hover:text-gray-900'
                        ]"
                    >
                        {{ p }}
                    </Link>
                    <span v-else class="px-2 text-gray-500">…</span>
                </template>
                <Link
                    :href="pageUrl(effectivePagination.current_page + 1)"
                    :class="[
                        'flex items-center gap-2 px-3 py-1.5 text-nsmall  rounded-sm border transition-colors',
                        effectivePagination.current_page >= effectivePagination.last_page
                            ? 'text-black-light border-gray-normal cursor-not-allowed pointer-events-none bg-white'
                            : 'text-gray-700 border-gray-300 bg-white hover:border-gray-400 hover:bg-gray-50'
                    ]"
                >
                    Next
                    <span>
                        <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M11.2836 11.2298C11.1759 11.3234 11.0896 11.4362 11.0296 11.5616C10.9697 11.687 10.9375 11.8224 10.9349 11.9597C10.9323 12.0969 10.9594 12.2333 11.0145 12.3606C11.0697 12.4879 11.1517 12.6035 11.2558 12.7006C11.3599 12.7977 11.4839 12.8742 11.6204 12.9256C11.7569 12.977 11.9031 13.0023 12.0503 12.9998C12.1975 12.9974 12.3426 12.9674 12.4771 12.9115C12.6116 12.8556 12.7326 12.7751 12.833 12.6746L18.6794 7.22242C18.8847 7.03074 19 6.77091 19 6.5C19 6.22909 18.8847 5.96926 18.6794 5.77758L12.833 0.325371C12.7326 0.224931 12.6116 0.144373 12.4771 0.0884988C12.3426 0.032624 12.1975 0.0025813 12.0503 0.00015896C11.9031 -0.00226243 11.7569 0.0229861 11.6204 0.0744025C11.4839 0.125818 11.3599 0.202346 11.2558 0.299422C11.1517 0.396496 11.0697 0.512129 11.0145 0.639423C10.9594 0.766716 10.9323 0.903059 10.9349 1.04032C10.9375 1.17759 10.9697 1.31296 11.0296 1.43836C11.0896 1.56376 11.1759 1.67662 11.2837 1.77021L15.2592 5.47771L1.09621 5.47771C0.805476 5.47771 0.52665 5.58542 0.321072 5.77713C0.115492 5.96885 2.95975e-07 6.22887 2.84124e-07 6.5C2.72273e-07 6.77113 0.115492 7.03115 0.321072 7.22287C0.52665 7.41458 0.805475 7.52229 1.09621 7.52229L15.2592 7.52229L11.2836 11.2298Z" fill="#445F77"/>
</svg>

                                </span>
                </Link>
            </nav>
        </div>

        <!-- Post Ad CTA Section - after list of ads -->
        <PostAdCtaSection v-if="showPostAdCta && categoryName" :category-name="categoryName" />
    </div>
</template>
