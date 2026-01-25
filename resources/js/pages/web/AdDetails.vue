<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AdImageGallery from '@/components/web/pages/ad/AdImageGallery.vue';
import AdInfo from '@/components/web/pages/ad/AdInfo.vue';
import AdSellerSidebar from '@/components/web/pages/ad/AdSellerSidebar.vue';
import AdListSection from '@/components/web/pages/ad/AdListSection.vue';
import LastViewedAds from '@/components/web/pages/ad/LastViewedAds.vue';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';
import AdNavigation from '@/components/web/pages/ad/AdNavigation.vue';
import WebBreadcrumb, { type BreadcrumbItem } from '@/components/web/general/WebBreadcrumb.vue';
import PremiumModal from '@/components/web/pages/ad/PremiumModal.vue';
import { computed, ref } from 'vue';
import type { AdDetails, FormattedAd } from '@/types';

interface Props {
    ad?: AdDetails;
    similarAds?: FormattedAd[];
    lastViewedAds?: FormattedAd[];
    breadcrumbs?: BreadcrumbItem[];
    navigationAds?: {
        previous?: { id: number; slug: string } | null;
        next?: { id: number; slug: string } | null;
    };
}

const props = defineProps<Props>();

const ad = computed((): AdDetails | undefined => {
    return props.ad;
});

const siteName = 'Bylaa';
const showPremiumModal = ref(false);



</script>

<template>
    <WebLayout>

        <!-- Breadcrumb -->
        <div class="container mx-auto py-2 ">
            <WebBreadcrumb v-if="props.breadcrumbs && props.breadcrumbs.length > 0" :items="props.breadcrumbs" />
        </div>
        <!-- Full-width horizontal line -->
        <hr class="w-full border-gray-lightest pb-2 " />

        <!-- Premium Modal - Overlay -->
        <PremiumModal v-model:open="showPremiumModal" />

        <!-- Main Content with Navigation and Sidebar -->
        <div class="container mx-auto  py-1 ">
            <div class="lg:flex lg:gap-8">
                <!-- Left Content - Main Ad Card -->
                <div class="flex-1">
                    <!-- Navigation Buttons -->
                    <AdNavigation 
                        :previous-ad="props.navigationAds?.previous || null"
                        :next-ad="props.navigationAds?.next || null" 
                    />

                    <!-- Main Ad Card -->
                    <div v-if="ad" class="bg-white rounded-lg overflow-hidden">
                        <!-- Image Gallery Section -->
                        <AdImageGallery :images="ad.images || []" />

                        <!-- Details Section -->
                        <AdInfo :ad="ad" :is-wishlisted="ad.is_wishlisted || false" />
                    </div>

                    <!-- Similar Ads Section -->
                    <AdListSection v-if="props.similarAds && props.similarAds.length > 0" :ads="props.similarAds"
                        class="font-medium text-large"
                        title="You might also be interested in the following Locanto ads" />

                    <!-- Last Viewed Items Section -->
                    <LastViewedAds v-if="props.lastViewedAds && props.lastViewedAds.length > 0"
                        :ads="props.lastViewedAds" title="Last Viewed Items" :limit="4" />
                </div>

                <!-- Right Sidebar - Seller Info -->
                <div v-if="ad" class="lg:w-96 lg:shrink-0">
                    <AdSellerSidebar :seller="ad.seller" :ad-id="ad.id" :phone-number="ad.phoneNumber"
                        @show-premium="showPremiumModal = true" />
                </div>
            </div>
        </div>

        <div class="bg-white lg:w-xl xl:w-5xl py-10 rounded-md">
            <!-- Hardcoded Heading -->
            <h3 class="text-black-light font-semibold text-normal md:text-large mb-2">
                More info about this ad
            </h3>

            <!-- Dynamic Title -->
            <p v-if="ad" class="text-black-light my-3">
                <span class=" text-small md:text-normal font-medium">
                    {{ ad.title }}
                </span>
                has been posted in the
                <span class="font-medium text-small md:text-large ">
                    {{ ad.category }}
                </span>
                category on
                <span class="font-medium text-small md:text-large ">
                    {{ siteName }}
                </span>
            </p>

            <!-- Dynamic Description -->
            <p v-if="ad" class="text-black-light text-xsmall md:text-small leading-relaxed">
                {{ ad.description }}
            </p>
        </div>


      

        <!-- Floating Action Buttons -->
        <FloatingActionButtons />
    </WebLayout>
</template>
