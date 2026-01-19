<script setup lang="ts">
import { ref, computed } from 'vue';
import AdCard from './AdCard.vue';
import PremiumFeatures from './PremiumFeatures.vue';
import type { Ad, Pagination, FormattedAd } from '@/types';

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
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
    simplePackages: () => [],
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
        <div
            class="mb-6 flex flex-col md:flex-row bg-slate-50 py-4 px-4 rounded-md items-center md:items-start space-y-4 md:space-y-0 md:space-x-2">
            <div class="bgc-blue p-2 rounded-full shrink-0">
                <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M9.50596 14.2664L4.2524 17L5.25596 11.2101L1 7.11004L6.87322 6.26763L9.5 1L12.1268 6.26763L18 7.11004L13.744 11.2101L14.7476 17L9.50596 14.2664Z"
                        stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

            </div>
            <div class="text-center md:text-left">
                <h1 class="text-large font-medium text-black-light">Favourite Ads</h1>
                <p class="  text-gray-normal">
                    Favourite Ads lets you save interesting ads so that you can access them again later.
                </p>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="border-b border-gray-200 overflow-x-auto">
            <nav class="flex space-x-8 min-w-max">
                <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id"
                    class="px-4 py-3  text-small border-b-2 transition-colors" :class="activeTab === tab.id
                        ? 'border-orange text-orange'
                        : 'border-transparent text-gray-light'
                        ">
                    {{ tab.label }}
                </button>
            </nav>
        </div>

        <!-- Search and Sort Bar -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="text-black-dark">
                {{ totalAds }} Total ads
            </div>
            <div class="flex items-center space-x-3 w-full sm:w-auto">
                <!-- Search Bar -->
                <div class="relative flex-1 sm:flex-initial">
                    <input v-model="searchQuery" type="text" placeholder="Search"
                        class="pl-10 pr-4 py-2 border border-gray-lightest rounded-lg w-full sm:w-64" />
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <!-- Sort By -->
                <button
                    class="flex items-center space-x-2 px-4 md:px-10 py-2.5 border border-gray-lightest rounded-lg transition-colors">
                    <svg class="w-5 h-5 md:w-10 md:h-10 text-black-light" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12" />
                    </svg>
                    <span class="text-sm text-black-light">
                        Sort by default (oldest first)
                    </span>
                </button>
            </div>
        </div>

        <!-- Ad Listing -->
        <div v-if="filteredAds.length > 0" class="space-y-4">
            <AdCard v-for="ad in filteredAds" :key="ad.id" :ad="ad" :show-packages="true" :packages="simplePackages" />
        </div>
        <div v-else class="text-center py-12">
            <p class="text-gray-500 text-lg">No ads found.</p>
        </div>

        <!-- Premium Features Section -->
        <PremiumFeatures />
    </div>
</template>
