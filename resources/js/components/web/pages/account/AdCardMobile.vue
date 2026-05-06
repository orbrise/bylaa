<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import PremiumFeatures from './PremiumFeatures.vue';
import WishlistHeartButton from '@/components/web/WishlistHeartButton.vue';
import WishlistStarButton from '@/components/web/WishlistStarButton.vue';
import WishlistSimpleStarButton from '@/components/web/WishlistSimpleStarButton.vue';
import { computed } from 'vue';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';

interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
}

interface Props {
    ad: FormattedAd & {
        simple_packages?: SimplePackage[];
    };
    showPackages?: boolean;
    packages?: SimplePackage[];
    /** Wishlist icon: 'star' (with bg), 'simpleStar' (no bg), or 'heart'. Default: 'heart' */
    wishlistIcon?: 'star' | 'simpleStar' | 'heart';
    /** When true, the card is the LCP / above-the-fold candidate; image is loaded eagerly with high fetch priority. */
    eagerImage?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    showPackages: true,
    packages: () => [],
    wishlistIcon: 'heart',
    eagerImage: false,
});

const { route } = useRoute();

const activePackage = computed(() => {
    return props.ad.simple_packages && props.ad.simple_packages.length > 0 ? props.ad.simple_packages[0] : null;
});

const thumbImage = computed(() => {
    const images = props.ad.images;
    if (Array.isArray(images) && images.length > 0) {
        const primary = images.find((img) => img.is_primary) || images[0];
        if (primary?.mobile_thumb_image_url) return primary.mobile_thumb_image_url;
        if (primary?.thumb_image_url) return primary.thumb_image_url;
        if (primary?.image_url) return primary.image_url;
    }

    return props.ad.image || asset('assets/images/no-image-available.jpg');
});

// Check if packages are available to show
const canShowPremiumFeatures = computed(() => {
    return props.showPackages &&
        props.packages &&
        Array.isArray(props.packages) &&
        props.packages.length > 0 &&
        !activePackage.value;
});

// Show first 3 words of title, then line-clamp for overflow
const titleFirstThreeWords = computed(() => {
    const t = props.ad.title?.trim() || '';
    const words = t.split(/\s+/).filter(Boolean);
    return words.slice(0, 3).join(' ') || t;
});

// Format location for mobile: show only city (backend uses "address, city" format - city is last part)
const getMobileLocation = (ad: { location?: string; city?: string }): string => {
    if (ad.city) return ad.city;
    if (!ad.location) return '';
    const parts = ad.location.split(/[,|]/).map(p => p.trim()).filter(p => p);
    return parts[parts.length - 1] || parts[0] || '';
};
</script>

<template>
    <!-- Mobile Ad Card - Horizontal Layout -->
    <div class="bg-white rounded-xl border border-gray-darker mb-4 overflow-hidden">
        <Link :href="route('ad.details', { slug: ad.slug || String(ad.id) })"
            class="flex h-[125px] cursor-pointer  transition-colors">
            <!-- Image Section (Left - Fixed Width) -->
            <div class="relative w-[140px] h-full flex-shrink-0 p-1.5 ">
                <img
                    :src="thumbImage"
                    :alt="ad.title"
                    width="140"
                    height="125"
                    sizes="140px"
                    :loading="props.eagerImage ? 'eager' : 'lazy'"
                    :fetchpriority="props.eagerImage ? 'high' : 'auto'"
                    decoding="async"
                    class="w-full h-full rounded-xl object-cover"
                    @error="(e) => { const t = e.target as HTMLImageElement; if (t) t.src = asset('assets/images/no-image-available.jpg'); }"
                />
            </div>
            <!-- Content Section (Right - Flex Grow) -->
            <div class="flex-1 min-w-0 pt-4 pl-1.5 relative">

                <!-- Package Badge (Top Right) -->
                <div v-if="activePackage" class="absolute top-0 right-1.5">
                    <span
                        class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-[10px] font-medium"
                        :style="{
                            backgroundColor: (activePackage.ribbon_color || '#FFF4E5') + '40',
                            color: activePackage.ribbon_color || '#FF8C00'
                        }">
                        {{ activePackage.title }}
                    </span>
                </div>

                <div class="pr-16 min-w-0"> <!-- Padding right to avoid overlap with badge -->
                    <!-- Title -->
                    <div class="text-normal text-black-dark leading-tight mb-1 line-clamp-1 min-w-0">
                        {{ titleFirstThreeWords }}
                    </div>

                    <!-- Price -->
                    <div v-if="ad.price" class="text-nsmall font-medium text-blue mb-0.5">
                        {{ ad.price }}
                    </div>
                </div>

                <!-- Category & Location (Flows below Price) -->
                <div class="">
                    <!-- Category Tag -->
                    <span
                        class="inline-flex items-center py-1 px-2 mb-1.5 rounded-full text-xsmall  bg-blue-50 text-blue">
                        {{ ad.category }}
                    </span>

                    <!-- Location -->
                    <div class="flex items-center gap-1 text-xsmall text-pcity">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <!-- Mobile: Show city only -->
                        <span class="md:hidden truncate min-w-0">{{ getMobileLocation(ad) }}</span>
                        <!-- Desktop/Tablet: Show full location -->
                        <span class="hidden md:inline truncate max-w-[110px]">{{ ad.location }}</span>
                    </div>
                </div>

                <!-- Favorite / Wishlist (Bottom Right) -->
                <div class="absolute bottom-2 right-2" @click.stop>
                    <WishlistStarButton v-if="wishlistIcon === 'star'" :ad-id="ad.id" :is-wishlisted="ad.is_wishlisted || false" size="sm" />
                    <WishlistSimpleStarButton v-else-if="wishlistIcon === 'simpleStar'" :ad-id="ad.id" :is-wishlisted="ad.is_wishlisted || false" size="sm" />
                    <WishlistHeartButton v-else :ad-id="ad.id" :is-wishlisted="ad.is_wishlisted || false" />
                </div>

            </div>
        </Link>

        <!-- Premium Features Banner
        <PremiumFeatures v-if="canShowPremiumFeatures" :packages="packages" :ad-id="ad.id" /> -->
    </div>
</template>
