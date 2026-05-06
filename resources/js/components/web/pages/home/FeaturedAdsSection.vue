<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import ResponsiveAdCard from '@/components/web/pages/account/ResponsiveAdCard.vue';
import type { FormattedAd } from '@/types';
import { useRoute } from '@/composables/useRoute';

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
    seeAllLink: '',
});

const { route } = useRoute();

const resolvedSeeAllLink = computed(() => props.seeAllLink || route('my-account.my-ads'));

const ADS_PER_PAGE = 5;
const visibleCount = ref(ADS_PER_PAGE);

// All featured ads (ads with packages that are not expired)
const featuredAds = computed(() => (props.ads ?? []).map((ad) => {
    let thumbImage = ad.image;
    if (Array.isArray(ad.images) && ad.images.length > 0) {
        const primary = ad.images.find((img) => img.is_primary) || ad.images[0];
        thumbImage = primary?.mobile_thumb_image_url || primary?.thumb_image_url || primary?.image_url || ad.image;
    }

    return {
        ...ad,
        image: thumbImage,
    };
}));

// Ads to display (first N ads)
const visibleAds = computed(() => featuredAds.value.slice(0, visibleCount.value));

// Whether there are more ads to load
const hasMore = computed(() => visibleCount.value < featuredAds.value.length);

function loadMore() {
    visibleCount.value = Math.min(visibleCount.value + ADS_PER_PAGE, featuredAds.value.length);
}
</script>

<template>
    <section class="md:hidden bg-white ">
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
            <Link v-if="showSeeAll" :href="resolvedSeeAllLink" class="text-small text-blue transition-colors">
                See all
            </Link>
        </div>

        <!-- Featured Ads List -->
        <div v-if="featuredAds.length > 0" class="space-y-4">
            <ResponsiveAdCard
                v-for="(ad, index) in visibleAds"
                :key="ad.id"
                :ad="ad"
                :show-packages="true"
                :packages="packages"
                wishlist-icon="simpleStar"
                :eager-image="index === 0"
            />
            <button
                v-if="hasMore"
                type="button"
                class="w-full py-3 rounded-lg border border-gray-normal text-small font-medium text-black-dark transition-colors"
                @click="loadMore"
            >
                Load more
            </button>
        </div>
        <!-- Empty State (for testing) -->
        <div v-else class="text-center py-8 text-gray-500 text-sm">
            No featured ads available
        </div>
    </section>
</template>
