<script setup lang="ts">
import AdImageGalleryMobile from '@/components/web/pages/ad/AdImageGalleryMobile.vue';
import AdInfoMobile from '@/components/web/pages/ad/AdInfoMobile.vue';
import AdSellerCardMobile from '@/components/web/pages/ad/AdSellerCardMobile.vue';
import SimilarAdsMobile from '@/components/web/pages/ad/SimilarAdsMobile.vue';
import LastViewedAds from '@/components/web/pages/ad/LastViewedAds.vue';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';
import AdNavigation from '@/components/web/pages/ad/AdNavigation.vue';
import CategoryMobileHeader from '@/components/web/general/CategoryMobileHeader.vue';
import type { AdDetails, FormattedAd } from '@/types';
import { computed } from 'vue';
interface Props {
    ad?: AdDetails;
    similarAds?: FormattedAd[];
    lastViewedAds?: FormattedAd[];
    navigationAds?: {
        previous?: { id: number; slug: string } | null;
        next?: { id: number; slug: string } | null;
    };
    categoryPathTitle: string;
    categoryBackHref?: string;
    siteName: string;
}

const props = defineProps<Props>();

const emits = defineEmits<{
    'show-premium': [];
}>();

const mainImages = computed(() => {
    const images = props.ad?.images || [];

    return images
        .map((img: unknown) => {
            if (typeof img === 'string') return img;
            if (img && typeof img === 'object') {
                const imageObj = img as { main_image_url?: string; image_url?: string };
                return imageObj.main_image_url || imageObj.image_url || '';
            }
            return '';
        })
        .filter((url): url is string => typeof url === 'string' && url.trim() !== '');
});
</script>

<template>
    <div>
        <!-- Mobile Category Header -->
        <CategoryMobileHeader
            :category-name="props.categoryPathTitle"
            :back-href="props.categoryBackHref"
        />


        <!-- Main Content -->
        <div class="container mx-auto pt-2 pb-16">
            <div class="flex-1">
                <!-- Navigation Buttons -->
                <!-- <AdNavigation
                    :previous-ad="navigationAds?.previous || null"
                    :next-ad="navigationAds?.next || null"
                /> -->

                <!-- Main Ad Card -->
                <div v-if="props.ad" class="bg-white rounded-lg overflow-hidden">
                    <!-- Image Gallery - Mobile -->
                    <AdImageGalleryMobile
                        :images="mainImages"
                        :ad-id="props.ad.id"
                        :is-wishlisted="props.ad.is_wishlisted || false"
                    />

                    <!-- Details Section - Mobile -->
                    <AdInfoMobile
                        :ad="props.ad"
                        :price-insight="props.ad?.price_insight"
                        @show-premium="emits('show-premium')"
                    />

                    <!-- Mobile Seller Card -->
                    <div class="mt-4  pb-4">
                        <AdSellerCardMobile
                            :seller="props.ad.seller"
                            :ad-id="props.ad.id"
                            :phone-number="props.ad.phoneNumber"
                            @show-premium="emits('show-premium')"
                        />
                    </div>
                </div>

                <!-- Similar Ads - Mobile -->
                <SimilarAdsMobile
                    v-if="props.similarAds && props.similarAds.length > 0"
                    :ads="props.similarAds"
                    title="Similar Ads"
                />

                <!-- Last Viewed Items Section
                <LastViewedAds
                    v-if="lastViewedAds && lastViewedAds.length > 0"
                    :ads="lastViewedAds"
                    title="Last Viewed Items"
                    :limit="4"
                /> -->
            </div>
        </div>

        <!-- More info about this ad -->
        <!-- <div class="bg-white py-10 rounded-md">
            <h3 class="text-black-light font-semibold text-normal mb-2">
                More info about this ad
            </h3>
            <p v-if="ad" class="text-black-light my-3">
                <span class="text-small font-medium">
                    {{ ad.title }}
                </span>
                has been posted in the
                <span class="font-medium text-small">
                    {{ ad.category }}
                </span>
                category on
                <span class="font-medium text-small">
                    {{ siteName }}
                </span>
            </p>
            <p v-if="ad" class="text-black-light text-xsmall leading-relaxed">
                {{ ad.description }}
            </p>
        </div> -->

        <!-- Floating Action Buttons -->
        <!-- <FloatingActionButtons /> -->
    </div>
</template>
