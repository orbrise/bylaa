<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import ResponsiveAdCard from '@/components/web/pages/account/ResponsiveAdCard.vue';
import type { FormattedAd } from '@/types';

interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
}

interface Props {
    ads?: FormattedAd[];
    packages?: SimplePackage[];
    title?: string;
    subtitle?: string;
    showSeeAll?: boolean;
    seeAllLink?: string;
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    packages: () => [],
    title: 'Featured Ads',
    subtitle: 'Handpicked Listings For You',
    showSeeAll: true,
    seeAllLink: '/ads',
});

// Limit to 3 featured ads for display
const featuredAds = computed(() => {
    // Debug: Log received ads
    if (import.meta.env.DEV) {
        console.log('FeaturedAdsSection - Received ads:', props.ads);
        console.log('FeaturedAdsSection - Ads count:', props.ads?.length || 0);
    }
    return props.ads ? props.ads.slice(0, 3) : [];
});
</script>

<template>
    <section class="md:hidden bg-white  ">
        <!-- Header -->
        <div class="flex items-center justify-between px-1 mb-3">
            <div class="flex items-start gap-2">
                <!-- Icon -->
                <svg width="20" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                    class=" mt-1">
                    <path d="M23 6L13.5 15.5L8.5 10.5L1 18" stroke="#237CCA" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M17 6H23V12" stroke="#237CCA" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <div>
                    <h2 class="text-normal text-black-dark leading-tight">{{ title }}</h2>
                    <p class="text-xsmall text-gray-500">{{ subtitle }}</p>
                </div>
            </div>
            <Link v-if="showSeeAll" href="/my-ads" class="text-small text-blue transition-colors">
                See all
            </Link>
        </div>

        <!-- Featured Ads List -->
        <div v-if="featuredAds.length > 0" class="space-y-4">
            <ResponsiveAdCard v-for="ad in featuredAds" :key="ad.id" :ad="ad" :show-packages="true"
                :packages="packages" />
        </div>
        <!-- Empty State (for testing) -->
        <div v-else class="text-center py-8 text-gray-500 text-sm">
            No featured ads available
        </div>
    </section>
</template>
