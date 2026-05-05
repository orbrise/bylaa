<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import { computed, ref } from 'vue';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';

type CarouselSlot = { type: 'ad'; ad: FormattedAd } | { type: 'load-more' };

interface RecentAdsMobileProps {
    ads: FormattedAd[];
    title?: string;
    limit?: number;
}

const props = withDefaults(defineProps<RecentAdsMobileProps>(), {
    title: 'Recent Ads',
    limit: 10,
});

const { route } = useRoute();

const INITIAL_VISIBLE = 5;
const LOAD_MORE_STEP = 5;

// All ads
const allAds = computed(() => props.ads || []);

// How many ads to show (starts small; +LOAD_MORE_STEP per tap — avoids one click revealing everything)
const visibleCount = ref(INITIAL_VISIBLE);

// Ads to display (first N ads)
const visibleAds = computed(() => allAds.value.slice(0, visibleCount.value));

// Whether there are more ads still hidden (load-more slot only at end of row when true)
const hasMore = computed(() => visibleCount.value < allAds.value.length);

// All visible ad cards first, then load-more only if more exist to the right (no "All ads" placeholder)
const carouselSlots = computed<CarouselSlot[]>(() => {
    const slots: CarouselSlot[] = visibleAds.value.map((ad) => ({ type: 'ad' as const, ad }));
    if (hasMore.value) {
        slots.push({ type: 'load-more' });
    }
    return slots;
});

function loadMore() {
    visibleCount.value = Math.min(visibleCount.value + LOAD_MORE_STEP, allAds.value.length);
}


// Format time ago from ISO date, or show backend human string as-is (e.g. "2 days ago")
const formatPostedDate = (ad: { postedDate?: string; created_at?: string }): string => {
    const iso = ad.created_at || ad.postedDate;
    if (!iso) return '';

    const date = new Date(iso);
    if (Number.isNaN(date.getTime())) {
        // Not a valid date (e.g. backend sent "2 days ago") – use as-is
        return ad.postedDate || '';
    }

    const now = new Date();
    const diffMs = now.getTime() - date.getTime();
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);

    if (diffMins < 1) return 'Just now';
    if (diffMins < 60) return `${diffMins} min ago`;
    if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
    return date.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
};

// Get location city name
const getLocationCity = (location?: string): string => {
    if (!location) return '';
    const parts = location.split(',');
    return parts[parts.length - 1].trim();
};

// Handle image error
const handleImageError = (e: Event) => {
    const target = e.target;
    if (target && target instanceof HTMLImageElement) {
        target.src = asset('assets/images/no-image-available.jpg');
    }
};

const getMobileThumbImage = (ad: FormattedAd): string => {
    if (Array.isArray(ad.images) && ad.images.length > 0) {
        const primary = ad.images.find((img) => img.is_primary) || ad.images[0];
        if (primary?.mobile_thumb_image_url) return primary.mobile_thumb_image_url;
        if (primary?.thumb_image_url) return primary.thumb_image_url;
        if (primary?.image_url) return primary.image_url;
    }

    return ad.image || asset('assets/images/no-image-available.jpg');
};
</script>

<template>
    <section class="md:hidden bg-white  pt-4 pb-8 mb-4">
        <!-- Header -->
        <div class="flex items-center justify-between px-1 mb-6">
            <div class="flex items-center gap-1">
                <svg width="18" height="18" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M8.48608 2.82819V7.51276L11.1208 10.1534L11.2263 10.2589L11.1208 10.3653L10.365 11.1202L10.2595 11.2266L10.1531 11.1202L7.15796 8.12604L7.11401 8.08209V2.82819H8.48608Z"
                        fill="#237CCA" stroke="#237CCA" stroke-width="0.3" />
                    <path
                        d="M2.59302 0.149597V2.20819C3.24738 1.59521 4.00574 1.1022 4.83325 0.752136C5.77193 0.355076 6.78085 0.149742 7.80005 0.149597C9.31307 0.149598 10.792 0.599044 12.05 1.43964C13.308 2.28017 14.2884 3.47456 14.8674 4.87225C15.4464 6.27004 15.5981 7.80829 15.303 9.29218C15.0078 10.7761 14.2791 12.1393 13.2092 13.2092C12.1394 14.279 10.7762 15.0077 9.29224 15.3029C7.80835 15.598 6.2701 15.4464 4.87231 14.8674C3.47462 14.2884 2.28023 13.3079 1.4397 12.05C0.599105 10.792 0.149659 9.31301 0.149658 7.79999V7.6496H1.52173V7.79999C1.51842 9.26728 2.02908 10.6895 2.96509 11.8195C3.9012 12.9495 5.20338 13.7168 6.64575 13.9865C8.08812 14.2563 9.57938 14.0114 10.8606 13.2961C12.1417 12.5808 13.1322 11.4398 13.6594 10.0705C14.1866 8.7011 14.2171 7.18981 13.7463 5.79999C13.2756 4.41035 12.333 3.22917 11.0823 2.4621C9.83155 1.69511 8.35166 1.39037 6.89966 1.60077C5.56196 1.79467 4.32615 2.41535 3.37231 3.36444H5.80688V4.73553H1.22192V0.149597H2.59302Z"
                        fill="#237CCA" stroke="#237CCA" stroke-width="0.3" />
                </svg>
                <h2 class="text-normal text-black-dark">{{ title }}</h2>
            </div>
            <div class="flex items-center gap-3">
                <Link :href="route('categoryListing')" class="text-blue text-xsmall font-medium tracking-wide">
                    View all
                </Link>
            </div>
        </div>

        <!-- Horizontal scroll: all ad cards + load-more card in one row (native swipe/scroll) -->
        <div v-if="allAds.length > 0" class="relative w-full">
            <div
                class="recent-ads-scroll scrollbar-hide overscroll-x-contain scroll-smooth  pb-2 [-webkit-overflow-scrolling:touch]"
            >
                <template v-for="(slot, slotIdx) in carouselSlots" :key="slot.type === 'ad' ? slot.ad.id : 'load-more-slot'">
                    <Link
                        v-if="slot.type === 'ad'"
                        :href="route('ad.details', { slug: slot.ad.slug || String(slot.ad.id) })"
                        class="recent-ad-col recent-ad-card box-border flex min-w-0 flex-col overflow-hidden rounded-xl border border-gray-200/90 bg-white"
                    >
                <!-- Image Section -->
                <div class="relative w-full shrink-0 h-30 p-1.5 ">
                    <img
                        :src="getMobileThumbImage(slot.ad)"
                        :alt="slot.ad.title"
                        class="w-full h-full rounded-lg "
                        :loading="slotIdx === 0 ? 'eager' : 'lazy'"
                        :fetchpriority="slotIdx === 0 ? 'high' : 'low'"
                        width="320"
                        height="240"
                        @error="handleImageError"
                    />
                </div>

                <!-- Content Section -->
                <div class="flex min-h-0 flex-1 flex-col p-2">
                    <!-- Title -->
                    <h3 class="text-small  text-black-dark mb-1  line-clamp-1 leading-tight">
                        {{ slot.ad.title }}
                    </h3>

                    <!-- Price -->
                    <div v-if="slot.ad.price" class="text-small font-medium text-blue mb-1.5">
                        {{ slot.ad.price }}
                    </div>

                    <!-- Location & Time -->
                    <div class=" text-xsmall text-pcity">
                        <div class="flex items-center min-w-0 mb-1">
                            <svg width="9.5" height="9.5" viewBox="0 0 8 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M4.04956 1.3504V3.55353L5.27026 4.77716L5.34155 4.84747L5.27026 4.91779L4.91772 5.27032L4.84741 5.34161L4.7771 5.27032L3.35034 3.84357V1.3504H4.04956Z"
                                    fill="#737373" stroke="#737373" stroke-width="0.2" />
                                <path
                                    d="M1.29956 0.100403V1.02325C1.59587 0.755984 1.93495 0.539542 2.30347 0.383606C2.74521 0.196748 3.22031 0.100471 3.69995 0.100403C4.41196 0.100403 5.10793 0.311275 5.69995 0.706848C6.29191 1.10239 6.75364 1.66434 7.02612 2.32208C7.29857 2.97982 7.37004 3.70391 7.2312 4.40216C7.09229 5.10049 6.74932 5.74244 6.24585 6.24591C5.74238 6.74938 5.10043 7.09236 4.4021 7.23126C3.70385 7.3701 2.97976 7.29863 2.32202 7.02618C1.66428 6.7537 1.10233 6.29197 0.706787 5.70001C0.311214 5.108 0.100342 4.41202 0.100342 3.70001V3.6004H0.800537L0.799561 3.70001C0.798031 4.37765 1.03433 5.03457 1.46655 5.55646C1.89892 6.07837 2.50056 6.43283 3.16675 6.55743C3.83296 6.68203 4.52223 6.56947 5.11401 6.23907C5.70564 5.9087 6.1625 5.38119 6.40601 4.74884C6.64952 4.11633 6.66445 3.41813 6.44702 2.77618C6.22959 2.13435 5.79421 1.58851 5.21655 1.23419C4.63879 0.879858 3.95469 0.739507 3.28394 0.836731C2.69044 0.92276 2.14071 1.19091 1.70776 1.6004H2.79956V2.29962H0.600342V0.100403H1.29956Z"
                                    fill="#737373" stroke="#737373" stroke-width="0.2" />
                            </svg>
                            <span class="text-pcity ml-0.5">
                                {{ formatPostedDate(slot.ad) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-1 ">
                            <svg width="9" height="10" viewBox="0 0 7 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M3.50024 0.599792C4.2693 0.599844 5.00722 0.905592 5.55103 1.4494C6.09476 1.99324 6.39966 2.73115 6.39966 3.50018C6.39958 4.68391 5.6649 5.81255 4.87817 6.67303C4.49043 7.09707 4.10188 7.44341 3.80981 7.68378C3.68702 7.78483 3.58067 7.86612 3.50024 7.92694C3.41979 7.8661 3.3136 7.78493 3.19067 7.68378C2.89852 7.44335 2.50927 7.09731 2.12134 6.67303C1.33461 5.81255 0.599934 4.68391 0.599854 3.50018C0.599854 2.73106 0.905607 1.99326 1.44946 1.4494C1.99332 0.905546 2.73112 0.599792 3.50024 0.599792ZM3.50024 2.00018C3.10242 2.00018 2.721 2.15833 2.4397 2.43964C2.15839 2.72094 2.00024 3.10236 2.00024 3.50018C2.0003 3.89794 2.15844 4.27947 2.4397 4.56073C2.72098 4.84191 3.10251 5.00018 3.50024 5.00018C3.898 5.00013 4.27953 4.84199 4.56079 4.56073C4.84205 4.27947 5.00019 3.89794 5.00024 3.50018C5.00024 3.10245 4.84197 2.72092 4.56079 2.43964C4.27953 2.15838 3.898 2.00023 3.50024 2.00018Z"
                                    stroke="#737373" stroke-width="0.6" />
                                <path
                                    d="M6.70005 3.49999C6.70005 6.09999 3.50005 8.29999 3.50005 8.29999C3.50005 8.29999 0.300049 6.09999 0.300049 3.49999C0.300049 2.6513 0.637191 1.83736 1.23731 1.23725C1.83742 0.63713 2.65136 0.299988 3.50005 0.299988C4.34874 0.299988 5.16267 0.63713 5.76279 1.23725C6.36291 1.83736 6.70005 2.6513 6.70005 3.49999Z"
                                    stroke="#737373" stroke-width="0.6" />
                                <path
                                    d="M4.70005 3.49999C4.70005 3.81825 4.57362 4.12347 4.34858 4.34852C4.12353 4.57356 3.81831 4.69999 3.50005 4.69999C3.18179 4.69999 2.87656 4.57356 2.65152 4.34852C2.42648 4.12347 2.30005 3.81825 2.30005 3.49999C2.30005 3.18173 2.42648 2.8765 2.65152 2.65146C2.87656 2.42642 3.18179 2.29999 3.50005 2.29999C3.81831 2.29999 4.12353 2.42642 4.34858 2.65146C4.57362 2.8765 4.70005 3.18173 4.70005 3.49999Z"
                                    stroke="#737373" stroke-width="0.6" />
                            </svg>

                            <span class="truncate text-pcity ">{{ getLocationCity(slot.ad.location) || slot.ad.location || 'Location'
                            }}</span>
                        </div>
                    </div>
                </div>
                    </Link>
                    <div
                        v-else
                        dir="ltr"
                        class="recent-ad-col load-more-ad-card recent-ad-card box-border flex min-h-0 min-w-0 flex-col overflow-hidden rounded-xl border-0 bg-transparent shadow-none"
                    >
                        <div
                            class="load-more-body flex min-h-0 w-full flex-1 flex-col items-stretch justify-center px-1 py-4 rounded-xl border border-gray-normal   "
                        >
                            <button type="button" class="load-more-trigger" @click="loadMore">Load more</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
        <div v-else class="px-1 py-5 text-center text-gray-500 text-small">
            No recent ads available
        </div>
    </section>
</template>

<style scoped>
/*
 * Wider cards: 1/3 viewport made columns ~118px on small phones (broken layout).
 * clamp(min readable width, ~44vw, max) ≈ two cards visible + third peeks when scrolling.
 */
.recent-ads-scroll {
    box-sizing: border-box;
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: clamp(10.75rem, 44vw, 12.75rem);
    column-gap: 0.875rem;
    align-items: stretch;
    justify-items: stretch;
    width: 100%;
    overflow-x: auto;
}

.recent-ad-col {
    box-sizing: border-box;
    border: 1px solid #DBE6F0;
    display: flex;
    flex-direction: column;
    min-width: 0;
    width: 100%;
    height: 100%;
    min-height: 14rem;
}

.load-more-ad-card,
.load-more-body {
    writing-mode: horizontal-tb !important;
    text-orientation: mixed !important;
}

.load-more-trigger {
    box-sizing: border-box;
    display: inline-flex !important;
    width: 100% !important;
    max-width: 100%;
    min-width: 0;
    min-height: 2.875rem;
    align-items: center;
    justify-content: center;
    border-radius: 0.625rem;
    border: 0;
    background: transparent;
    padding: 0.625rem 0.875rem;
    text-align: center;
    font-size: 0.9375rem;
    font-weight: 600;
    line-height: 1.15;
    letter-spacing: 0.01em;
    color: #237cca;
    writing-mode: horizontal-tb !important;
    text-orientation: mixed !important;
    white-space: nowrap;
    cursor: pointer;
    transition:
        background-color 0.15s ease,
        color 0.15s ease,
        transform 0.12s ease;
}

.load-more-trigger:hover {
    background-color: rgba(35, 124, 202, 0.08);
    color: #1e6bab;
}

.load-more-trigger:active {
    transform: scale(0.98);
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Prevent text selection during drag */
.overflow-hidden {
    user-select: none;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
}

</style>
