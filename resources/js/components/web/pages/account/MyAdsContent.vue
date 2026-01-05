<script setup lang="ts">
import { ref, computed } from 'vue';
import AdCard from './AdCard.vue';
import PremiumFeatures from './PremiumFeatures.vue';
import type { Ad, Pagination, FormattedAd } from '@/types';

interface Props {
    ads?: Ad[];
    pagination?: Pagination;
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
});

const activeTab = ref('all');
const searchQuery = ref('');
const sortBy = ref('default');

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
        let imageUrl = 'https://via.placeholder.com/200x200?text=No+Image';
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
            status: ad.status === 'active' ? 'Active' : ad.status === 'draft' ? 'Draft' : 'Inactive',
            views: ad.views || 0,
            messages: 0, // TODO: Add messages count
            favorites: 0, // TODO: Add favorites count
            price: ad.price ? `₹${ad.price.toLocaleString()}` : null,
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

    return filtered;
});

const totalAds = computed(() => props.pagination?.total || formattedAds.value.length);
</script>

<template>
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="bg-gray-100 rounded-lg p-6 text-white">
            <div class="flex items-center space-x-3 mb-2">
                <svg
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"
                    />
                </svg>
                <h1 class="text-large font-semibold text-bgc-light">My Ads</h1>
            </div>
            <p class="text-bgc-light text-normal font-medium">
                Manage all of your ads in one place, renew expiring or expired
                ads or add Premium Features.
            </p>
        </div>

        <!-- Navigation Tabs -->
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8">
                <button
                    v-for="tab in tabs"
                    :key="tab.id"
                    @click="activeTab = tab.id"
                    class="px-4 py-3 font-medium text-sm border-b-2 transition-colors"
                    :class="
                        activeTab === tab.id
                            ? 'border-blue-600 text-blue-600'
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                    "
                >
                    {{ tab.label }}
                </button>
            </nav>
        </div>

        <!-- Search and Sort Bar -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="text-gray-700 font-medium">
                {{ totalAds }} Total ads
            </div>
            <div class="flex items-center space-x-3 w-full sm:w-auto">
                <!-- Search Bar -->
                <div class="relative flex-1 sm:flex-initial">
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search"
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full sm:w-64"
                    />
                    <svg
                        class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                        />
                    </svg>
                </div>

                <!-- Sort By -->
                <button
                    class="flex items-center space-x-2 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                >
                    <svg
                        class="w-5 h-5 text-gray-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"
                        />
                    </svg>
                    <span class="text-sm text-gray-700">
                        Sort by default (oldest first)
                    </span>
                </button>
            </div>
        </div>

        <!-- Ad Listing -->
        <div v-if="filteredAds.length > 0" class="space-y-4">
            <AdCard
                v-for="ad in filteredAds"
                :key="ad.id"
                :ad="ad"
            />
        </div>
        <div v-else class="text-center py-12">
            <p class="text-gray-500 text-lg">No ads found.</p>
        </div>

        <!-- Premium Features Section -->
        <PremiumFeatures />
    </div>
</template>

