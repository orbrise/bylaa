<script setup lang="ts">
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useMobileSearch } from '@/composables/useMobileSearch';
import { Link, usePage, router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import AdCard from './AdCard.vue';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';
import type { Ad, Pagination, FormattedAd } from '@/types';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { route } = useRoute();
const page = usePage();
const { fireCustom } = useSweetAlert();
const { isMobile } = useDeviceDetection(768);
const flashSuccess = computed(() => (page.props.flash as { success?: string } | undefined)?.success ?? '');
const flashError = computed(() => {
    const errors = (page.props as { errors?: Record<string, string | string[]> }).errors;
    const msg = errors?.message;
    const message = Array.isArray(msg) ? msg[0] : msg;
    return message ?? (page.props.flash as { error?: string } | undefined)?.error ?? '';
});

/** True when the error is the "plan limit" message (active ads limit) – show upgrade popup instead of banner */
function isPlanLimitError(message: string): boolean {
    if (!message) return false;
    return message.includes('active ad(s)') || message.includes('plan allows');
}

/** Error to show in the red banner (hide plan-limit error here; we show it in the popup instead) */
const displayError = computed(() => {
    const err = flashError.value;
    return err && !isPlanLimitError(err) ? err : '';
});

/** Same SweetAlert as Post Ad page when user tries to create another ad but is at limit */
function showUpgradePopup(upgradeUrl: string, postsLimit: number = 1) {
    const message = `You can post up to ${postsLimit} ad(s) on your current plan. Upgrade to Premium for unlimited ads.`;
    void fireCustom({
        title: 'Limit reached',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Upgrade plan',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#6b7280',
    }).then((result) => {
        if (result.isConfirmed && upgradeUrl) {
            router.visit(upgradeUrl);
        }
    });
}

const upgradeUrl = computed(() => route('my-account.upgrade') !== '#' ? route('my-account.upgrade') : '/my-account/upgrade');

/** Parse limit number from backend message e.g. "Your plan allows up to 1 active ad(s)..." */
function parsePostsLimitFromError(message: string): number {
    const match = message.match(/up to (\d+)/i);
    return match ? parseInt(match[1], 10) : 1;
}

watch(flashError, (newError) => {
    if (newError && isPlanLimitError(newError) && upgradeUrl.value) {
        const postsLimit = parsePostsLimitFromError(newError);
        showUpgradePopup(upgradeUrl.value, postsLimit);
    }
}, { immediate: true });

interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
}

interface Props {
    ads?: Ad[];
    pagination?: Pagination;
    simplePackages?: SimplePackage[];
    prerequisiteNonSpotlightPackageIds?: number[];
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
    simplePackages: () => [],
    prerequisiteNonSpotlightPackageIds: () => [],
});

const activeTab = ref('all');
const searchQuery = ref('');
const sortBy = ref('newest-first');
const showSortDropdown = ref(false);

// Sort options
const sortOptions = [
    { value: 'oldest-first', label: 'Oldest First' },
    { value: 'newest-first', label: 'Newest First' },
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

// Use shared mobile search query from MobileHeader
const { mobileSearchQuery, setMobileSearchQuery } = useMobileSearch();

// Watch mobile search query and sync with local searchQuery
watch(() => mobileSearchQuery.value, (newQuery: string) => {
    if (searchQuery.value !== newQuery) {
        searchQuery.value = newQuery;
    }
}, { immediate: true });

// Watch local searchQuery and sync back to mobile (for desktop search bar)
watch(searchQuery, (newQuery: string) => {
    if (mobileSearchQuery.value !== newQuery) {
        setMobileSearchQuery(newQuery);
    }
});

const tabs = [
    { id: 'all', label: 'All ads' },
    { id: 'active', label: 'Active' },
    { id: 'expiring', label: 'Expiring' },
    { id: 'expired', label: 'Expired' },
    { id: 'inactive', label: 'Inactive' },
];

// Format ads for display
const formattedAds = computed((): FormattedAd[] => {
    return props.ads.map((ad): FormattedAd => {
        // Get primary image or first image
        const primaryImage = ad.images?.find(img => img.is_primary) || ad.images?.[0];
        let imageUrl = asset('assets/images/no-image-available.jpg');
        if (primaryImage) {
            if (primaryImage.image_url) {
                imageUrl = primaryImage.image_url;
            } else if (primaryImage.image_path) {
                imageUrl = `/storage/${primaryImage.image_path}`;
            }
        }

        return {
            id: ad.id,
            slug: ad.slug,
            title: ad.title,
            description: ad.description || '',
            category: ad.category?.name || 'Uncategorized',
            location: ad.city || ad.address || 'Location not specified',
            image: imageUrl,
            imageCount: ad.images?.length || 0,
            visibility: ad.featured ? 'High' : 'Normal',
            status: ad.status === 'active' ? 'Active' : ad.status === 'draft' ? 'Draft' : ad.status === 'deleted' ? 'Deleted' : 'Inactive',
            views: ad.views || 0,
            messages: 0, // TODO: Add messages count
            favorites: 0, // TODO: Add favorites count
            price: ad.price != null ? String(ad.price) : null,
            postedDate: ad.created_at || '', // Include created_at as postedDate
            simple_packages: ad.simple_packages || [], // Include simple packages
            purchased_simple_package_ids: ad.purchased_simple_package_ids || [],
            purchased_packages: ad.purchased_packages || [],
        };
    });
});

// Filter ads based on active tab
const filteredAds = computed(() => {
    let filtered = formattedAds.value;

    // Filter by tab
    if (activeTab.value === 'active') {
        filtered = filtered.filter(ad => ad.status === 'Active');
    } else if (activeTab.value === 'inactive') {
        filtered = filtered.filter(ad => ad.status !== 'Active');
    }
    // TODO: Add expiring and expired filters

    // Filter by search query
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        filtered = filtered.filter(ad =>
            ad.title.toLowerCase().includes(query) ||
            ad.description.toLowerCase().includes(query) ||
            ad.category.toLowerCase().includes(query)
        );
    }

    // Sort ads based on sortBy value (by posted date)
    if (sortBy.value === 'oldest-first') {
        filtered = [...filtered].sort((a, b) => {
            const dateA = new Date(a.postedDate || 0).getTime();
            const dateB = new Date(b.postedDate || 0).getTime();
            return dateA - dateB;
        });
    } else if (sortBy.value === 'newest-first') {
        filtered = [...filtered].sort((a, b) => {
            const dateA = new Date(a.postedDate || 0).getTime();
            const dateB = new Date(b.postedDate || 0).getTime();
            return dateB - dateA;
        });
    }

    return filtered;
});

const totalAds = computed(() => props.pagination?.total || formattedAds.value.length);

// Load more - mobile only: show 5 initially, then +5 per click
const ADS_PER_PAGE = 5;
const visibleCount = ref(ADS_PER_PAGE);

// For mobile: show first N ads. For desktop: show all.
const adsToShow = computed(() => {
    if (!isMobile.value) return filteredAds.value;
    return filteredAds.value.slice(0, visibleCount.value);
});

// Mobile only: whether there are more ads to load
const hasMore = computed(() =>
    isMobile.value && visibleCount.value < filteredAds.value.length
);

function loadMore() {
    visibleCount.value = Math.min(visibleCount.value + ADS_PER_PAGE, filteredAds.value.length);
}

// Reset visible count when filters change (tab, search, sort) or ads change
watch([activeTab, searchQuery, sortBy], () => {
    visibleCount.value = ADS_PER_PAGE;
});
watch(() => props.ads, () => {
    visibleCount.value = ADS_PER_PAGE;
}, { deep: true });

/** Count of ads in each tab (before search filter) */
const activeCount = computed(() => formattedAds.value.filter(ad => ad.status === 'Active').length);
const inactiveCount = computed(() => formattedAds.value.filter(ad => ad.status !== 'Active').length);

/** Display text: count + label based on active tab */
const adsCountLabel = computed(() => {
    const tab = activeTab.value;
    let count: number;
    let label: string;
    if (tab === 'all') {
        count = totalAds.value;
        label = 'Total ads';
    } else if (tab === 'active') {
        count = activeCount.value;
        label = 'Active ads';
    } else if (tab === 'inactive') {
        count = inactiveCount.value;
        label = 'Inactive ads';
    } else if (tab === 'expiring') {
        count = filteredAds.value.length; // expiring filter not yet implemented
        label = 'Expiring ads';
    } else if (tab === 'expired') {
        count = filteredAds.value.length; // expired filter not yet implemented
        label = 'Expired ads';
    } else {
        count = totalAds.value;
        label = 'Total ads';
    }
    return { count, label };
});

// Ensure simplePackages is always an array
const availablePackages = computed(() => {
    if (!props.simplePackages) {
        return [];
    }
    if (Array.isArray(props.simplePackages)) {
        return props.simplePackages;
    }
    return [];
});

const walletActions = [
    {
        id: 'upgrade-ads',
        title: 'Upgrade your ads',
        description: 'Get up to 10x more views',
        icon: 'upgrade-ads',
        buttonText: 'Upgrade your ad',
        href: route('home'), // TODO: Update when ad upgrade route is available
    },
];
</script>

<template>
    <div class="space-y-6">
        <!-- Flash messages -->
        <div v-if="flashSuccess" class="p-3 text-sm text-green-700 bg-green-50 rounded-md">
            {{ flashSuccess }}
        </div>
        <div v-if="displayError" class="p-3 text-sm text-red-700 bg-red-50 rounded-md">
            {{ displayError }}
        </div>

        <!-- Header Section -->
        <div
            class="mb-2 flex gap-2 md:gap-0 bgc-lighter-gray py-4 px-2 items-center rounded-md  space-y-4 md:space-y-0 md:space-x-3">
            <div v-if="!isMobile" class="bgc-blue p-1.5 rounded-full shrink-0">
                <svg width="17" height="17" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M9.50596 14.2664L4.2524 17L5.25596 11.2101L1 7.11004L6.87322 6.26763L9.5 1L12.1268 6.26763L18 7.11004L13.744 11.2101L14.7476 17L9.50596 14.2664Z"
                        stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

            </div>

            <div v-if="isMobile"
                class="mb-0 flex items-center justify-center w-14 h-14 rounded-2xl bg-[#75C8FF]/15 p-4">
                <div class="shrink-0 w-9 h-9 bg-[#75C8FF] rounded-xl flex items-center justify-center">
                    <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.48625 5.0931C7.55276 5.0931 6.75364 5.42557 6.08888 6.0905C5.42413 6.75544 5.09175 7.55477 5.09175 8.48851C5.09175 9.12514 5.25101 9.71227 5.56952 10.2499C5.88804 10.7875 6.32989 11.2048 6.89507 11.5019C7.12137 11.6151 7.28063 11.7812 7.37285 12.0002C7.46507 12.2192 7.46139 12.4422 7.36182 12.6691C7.26281 12.8672 7.1143 13.0157 6.91629 13.1147C6.71828 13.2138 6.52027 13.2138 6.32225 13.1147C5.4312 12.6903 4.72062 12.0608 4.19051 11.226C3.6604 10.3913 3.39506 9.47883 3.3945 8.48851C3.3945 7.07375 3.88953 5.87122 4.87959 4.88089C5.86965 3.89057 7.07187 3.3954 8.48625 3.3954C9.49045 3.3954 10.4135 3.66081 11.2553 4.19162C12.0971 4.72244 12.7229 5.44736 13.1325 6.36638C13.2173 6.56444 13.2139 6.76251 13.1223 6.96057C13.0306 7.15864 12.8855 7.30011 12.6869 7.385C12.4606 7.48403 12.2343 7.48403 12.008 7.385C11.7817 7.28597 11.612 7.12327 11.4989 6.89691C11.2018 6.33101 10.7846 5.88904 10.2471 5.57101C9.70968 5.25297 9.12271 5.09367 8.48625 5.0931ZM8.48625 1.6977C6.59098 1.6977 4.98567 2.35556 3.6703 3.67128C2.35493 4.987 1.69725 6.59274 1.69725 8.48851C1.69725 10.2711 2.28421 11.799 3.45815 13.0723C4.63208 14.3456 6.10302 15.0671 7.87099 15.2369C8.11144 15.2652 8.31991 15.3713 8.49643 15.5552C8.67294 15.7391 8.75441 15.9513 8.74083 16.1918C8.72725 16.4323 8.63871 16.6304 8.47521 16.786C8.31171 16.9416 8.1103 17.0124 7.87099 16.9982C6.76778 16.9275 5.73868 16.6516 4.7837 16.1706C3.82871 15.6896 2.99423 15.0634 2.28025 14.2921C1.56628 13.5208 1.0076 12.6366 0.604222 11.6394C0.200842 10.6423 -0.000564561 9.59201 1.18855e-06 8.48851C1.18855e-06 7.31426 0.222907 6.21076 0.668717 5.17799C1.11453 4.14522 1.71903 3.24685 2.48223 2.48289C3.24542 1.71892 4.14355 1.11426 5.17661 0.668894C6.20967 0.223531 7.31288 0.0005659 8.48625 0C10.7068 0 12.6411 0.756892 14.2891 2.27068C15.9372 3.78446 16.8387 5.65193 16.9937 7.87309C17.022 8.09945 16.955 8.29412 16.7926 8.4571C16.6302 8.62008 16.4285 8.70836 16.1875 8.72194C15.9465 8.73552 15.731 8.65771 15.5409 8.48851C15.3508 8.3193 15.241 8.11416 15.2116 7.87309C14.9994 6.17539 14.2606 4.72187 12.995 3.51254C11.7294 2.30321 10.2265 1.69827 8.48625 1.6977ZM14.8934 16.5526L12.0929 13.7726L11.4564 15.7037C11.3857 15.9018 11.2513 15.9974 11.0533 15.9906C10.8553 15.9839 10.721 15.8811 10.6502 15.6825L8.71962 9.25247C8.66304 9.09685 8.6984 8.95537 8.82569 8.82805C8.95299 8.70072 9.09443 8.66535 9.25001 8.72194L15.6783 10.6531C15.8764 10.7238 15.979 10.8582 15.9864 11.0563C15.9937 11.2543 15.8981 11.3887 15.6996 11.4595L13.7689 12.0961L16.5694 14.8973C16.8098 15.1378 16.9301 15.4137 16.9301 15.725C16.9301 16.0362 16.8098 16.3121 16.5694 16.5526C16.3289 16.7931 16.0498 16.9133 15.7318 16.9133C15.4138 16.9133 15.1344 16.7931 14.8934 16.5526Z"
                            fill="white" />
                    </svg>

                </div>
            </div>

            <div class="text-left">
                <h1 class="text-normal xxl:text-large font-medium text-black-light">My Ads</h1>
                <p class=" text-xsmall md:text-small xxl:text-nsmall text-gray-normal">
                    Manage all of your ads in one place, renew expiring or expired ads or add Premium Features.
                </p>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="border-b border-graylightest overflow-x-auto">
            <nav class="flex gap-5 min-w-max">
                <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id"
                    class=" py-3   text-small xxl:text-normal border-b-2 transition-colors" :class="activeTab === tab.id
                        ? 'border-orange text-orange'
                        : 'border-transparent text-black-light'
                        ">
                    {{ tab.label }}
                </button>
            </nav>
        </div>

        <!-- Search and Sort Bar -->
        <div class="flex items-center justify-between  md:gap-4  ">
            <div class="text-black-dark text-small xxl:text-nsmall">
                {{ adsCountLabel.count }} {{ adsCountLabel.label }}
            </div>
            <div class="flex  items-center space-x-2 sm:w-full md:w-auto">
                <!-- Search Bar -->
                <div v-if="!isMobile" class="relative flex-1 sm:flex-initial">
                    <input v-model="searchQuery" type="text" placeholder="Search"
                        class="pl-10 pr-4 py-1 border border-gray-lightest rounded-sm  w-40 md:w-48" />
                    <svg class="w-5 h-5 text-gray-light absolute left-3 top-1/2 transform -translate-y-1/2" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <!-- Sort By Dropdown -->
                <div class="relative inline-block" data-sort-button>
                    <button
                        @click.stop="toggleSortDropdown"
                        class="flex items-center space-x-2 px-2  md:px-4 py-2 border border-gray-normal md:border-none bg-white md:bg-[#237CCA] rounded-sm transition-colors hover:opacity-90 w-full">
                        <span class="text-small text-gray-600 md:text-white whitespace-nowrap flex-1 text-left">
                            {{ currentSortLabel }}
                        </span>
                        <svg  width="15" height="15" viewBox="0 0 20 17" fill="none" xmlns="http://www.w3.org/2000/svg"
                            :class="{ 'rotate-180': showSortDropdown }"
                            class="transition-transform shrink-0 text-gray-600 md:text-white">
                            <path d="M17 0V12H20L16 17L12 12H15V0H17ZM9 14V16H0V14H9ZM11 7V9H0V7H11ZM11 0V2H0V0H11Z"
                                fill="currentColor" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div v-if="showSortDropdown"
                        class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-sm shadow-lg z-50">
                        <div class="py-1">
                            <button
                                v-for="option in sortOptions"
                                :key="option.value"
                                @click="selectSort(option.value)"
                                :class="[
                                    'w-full text-left px-2 py-2 text-small transition-colors',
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
        </div>

        <!-- Ad Listing -->
        <div v-if="filteredAds.length > 0" class="space-y-4">
            <AdCard
                v-for="ad in adsToShow"
                :key="ad.id"
                :ad="ad"
                :show-packages="true"
                :packages="availablePackages"
                :prerequisite-non-spotlight-package-ids="prerequisiteNonSpotlightPackageIds"
                :show-actions="true"
            />
            <!-- Load more button - mobile only -->
            <button
                v-if="hasMore"
                type="button"
                class="w-full py-3 mt-4 rounded-lg border border-gray-normal text-small font-medium text-black-dark transition-colors md:hidden"
                @click="loadMore"
            >
                Load more
            </button>
        </div>
        <div v-else class="text-center py-12">
            <p class="text-gray-500 text-lg">No ads found.</p>
        </div>

        <!-- Upgrade your ads section -->
        <div v-if="!isMobile" class="rounded-md px-6 py-8 bgc-gray-light mt-6">
            <div class="flex items-center space-x-2 mb-8">
                <div class="bgc-blue p-2 rounded-full flex-shrink-0">
                    <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.48625 5.0931C7.55276 5.0931 6.75364 5.42557 6.08888 6.0905C5.42413 6.75544 5.09175 7.55477 5.09175 8.48851C5.09175 9.12514 5.25101 9.71227 5.56952 10.2499C5.88804 10.7875 6.32989 11.2048 6.89507 11.5019C7.12137 11.6151 7.28063 11.7812 7.37285 12.0002C7.46507 12.2192 7.46139 12.4422 7.36182 12.6691C7.26281 12.8672 7.1143 13.0157 6.91629 13.1147C6.71828 13.2138 6.52027 13.2138 6.32225 13.1147C5.4312 12.6903 4.72062 12.0608 4.19051 11.226C3.6604 10.3913 3.39506 9.47883 3.3945 8.48851C3.3945 7.07375 3.88953 5.87122 4.87959 4.88089C5.86965 3.89057 7.07187 3.3954 8.48625 3.3954C9.49045 3.3954 10.4135 3.66081 11.2553 4.19162C12.0971 4.72244 12.7229 5.44736 13.1325 6.36638C13.2173 6.56444 13.2139 6.76251 13.1223 6.96057C13.0306 7.15864 12.8855 7.30011 12.6869 7.385C12.4606 7.48403 12.2343 7.48403 12.008 7.385C11.7817 7.28597 11.612 7.12327 11.4989 6.89691C11.2018 6.33101 10.7846 5.88904 10.2471 5.57101C9.70968 5.25297 9.12271 5.09367 8.48625 5.0931ZM8.48625 1.6977C6.59098 1.6977 4.98567 2.35556 3.6703 3.67128C2.35493 4.987 1.69725 6.59274 1.69725 8.48851C1.69725 10.2711 2.28421 11.799 3.45815 13.0723C4.63208 14.3456 6.10302 15.0671 7.87099 15.2369C8.11144 15.2652 8.31991 15.3713 8.49643 15.5552C8.67294 15.7391 8.75441 15.9513 8.74083 16.1918C8.72725 16.4323 8.63871 16.6304 8.47521 16.786C8.31171 16.9416 8.1103 17.0124 7.87099 16.9982C6.76778 16.9275 5.73868 16.6516 4.7837 16.1706C3.82871 15.6896 2.99423 15.0634 2.28025 14.2921C1.56628 13.5208 1.0076 12.6366 0.604222 11.6394C0.200842 10.6423 -0.000564561 9.59201 1.18855e-06 8.48851C1.18855e-06 7.31426 0.222907 6.21076 0.668717 5.17799C1.11453 4.14522 1.71903 3.24685 2.48223 2.48289C3.24542 1.71892 4.14355 1.11426 5.17661 0.668894C6.20967 0.223531 7.31288 0.0005659 8.48625 0C10.7068 0 12.6411 0.756892 14.2891 2.27068C15.9372 3.78446 16.8387 5.65193 16.9937 7.87309C17.022 8.09945 16.955 8.29412 16.7926 8.4571C16.6302 8.62008 16.4285 8.70836 16.1875 8.72194C15.9465 8.73552 15.731 8.65771 15.5409 8.48851C15.3508 8.3193 15.241 8.11416 15.2116 7.87309C14.9994 6.17539 14.2606 4.72187 12.995 3.51254C11.7294 2.30321 10.2265 1.69827 8.48625 1.6977ZM14.8934 16.5526L12.0929 13.7726L11.4564 15.7037C11.3857 15.9018 11.2513 15.9974 11.0533 15.9906C10.8553 15.9839 10.721 15.8811 10.6502 15.6825L8.71962 9.25247C8.66304 9.09685 8.6984 8.95537 8.82569 8.82805C8.95299 8.70072 9.09443 8.66535 9.25001 8.72194L15.6783 10.6531C15.8764 10.7238 15.979 10.8582 15.9864 11.0563C15.9937 11.2543 15.8981 11.3887 15.6996 11.4595L13.7689 12.0961L16.5694 14.8973C16.8098 15.1378 16.9301 15.4137 16.9301 15.725C16.9301 16.0362 16.8098 16.3121 16.5694 16.5526C16.3289 16.7931 16.0498 16.9133 15.7318 16.9133C15.4138 16.9133 15.1344 16.7931 14.8934 16.5526Z"
                            fill="white" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-large font-medium text-gray-light">Upgrade your ads</h3>
                    <p class="text-small xxl:text-nsmall text-gray-light">Get up to 10x more views</p>
                </div>
            </div>
            <div class="flex justify-center">
                <Link :href="walletActions[0].href"
                    class="py-2.5 px-8 bg-white border border-gray-darker text-blue rounded-sm transition-colors">
                    {{ walletActions[0].buttonText }}
                </Link>
            </div>
        </div>
    </div>
</template>
