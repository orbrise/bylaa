<script setup lang="ts">
import AdImageGallery from '@/components/web/pages/ad/AdImageGallery.vue';
import AdInfo from '@/components/web/pages/ad/AdInfo.vue';
import AdSellerSidebar from '@/components/web/pages/ad/AdSellerSidebar.vue';
import AdListSection from '@/components/web/pages/ad/AdListSection.vue';
import LastViewedAds from '@/components/web/pages/ad/LastViewedAds.vue';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';
import AdNavigation from '@/components/web/pages/ad/AdNavigation.vue';
import WebBreadcrumb, { type BreadcrumbItem } from '@/components/web/general/WebBreadcrumb.vue';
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
    siteName: string;
}

defineProps<Props>();

const emits = defineEmits<{
    'show-premium': [];
}>();
</script>

<template>
    <div>
        <!-- Breadcrumb -->
        <div class="container mx-auto py-2 pt-12 md:pt-2">
            <WebBreadcrumb
                v-if="breadcrumbs && breadcrumbs.length > 0"
                :items="breadcrumbs"
            />
        </div>

        <!-- Full-width horizontal line -->
        <hr class="w-full border-gray-lightest pb-2" />

        <!-- Main Content with Navigation and Sidebar -->
        <div class="container mx-auto py-1">
            <div class="lg:flex lg:gap-8">
                <!-- Left Content - Main Ad Card -->
                <div class="flex-1">
                    <!-- Navigation Buttons -->
                    <AdNavigation
                        :previous-ad="navigationAds?.previous || null"
                        :next-ad="navigationAds?.next || null"
                    />

                    <!-- Main Ad Card -->
                    <div v-if="ad" class="bg-white rounded-lg overflow-hidden">
                        <!-- Image Gallery - Desktop -->
                        <AdImageGallery :images="ad.images || []" />

                        <!-- Details Section - Tablet & Desktop -->
                        <AdInfo :ad="ad" :is-wishlisted="ad.is_wishlisted || false" />
                    </div>

                    <!-- Similar Ads Section - Tablet & Desktop -->
                    <AdListSection
                        v-if="similarAds && similarAds.length > 0"
                        :ads="similarAds"
                        class="font-medium text-large xxl:text-xlarge"
                        title="You might also be interested in the following Locanto ads"
                    />

                    <!-- Last Viewed Items Section -->
                    <LastViewedAds
                        v-if="lastViewedAds && lastViewedAds.length > 0"
                        :ads="lastViewedAds"
                        title="Last Viewed Items"
                        :limit="4"
                    />
                </div>

                <!-- Right Sidebar - Seller Info (desktop only) -->
                <div v-if="ad" class="hidden lg:block lg:w-72 xl:w-96  lg:shrink-0 mt-10 ">
                    <AdSellerSidebar
                        :seller="ad.seller"
                        :ad-id="ad.id"
                        :phone-number="ad.phoneNumber"
                        @show-premium="emits('show-premium')"
                    />
                </div>
            </div>
        </div>

        <!-- More info about this ad -->
        <div class="bg-white lg:w-xl xl:w-5xl py-10 rounded-md">
            <h3 class="text-black-light font-semibold text-normal md:text-large xxl:text-xlarge mb-2">
                More info about this ad
            </h3>
            <p v-if="ad" class="text-black-light my-3">
                <span class="text-small md:text-normal xxl:text-xlarge font-medium">
                    {{ ad.title }}
                </span>
                has been posted in the
                <span class="font-medium text-small md:text-large xxl:text-xlarge">
                    {{ ad.category }}
                </span>
                category on
                <span class="font-medium text-small md:text-large xxl:text-xlarge">
                    {{ siteName }}
                </span>
            </p>
            <p v-if="ad" class="text-black-light text-xsmall md:text-small xxl:text-normal leading-relaxed">
                {{ ad.description }}
            </p>
        </div>

        <!-- Floating Action Buttons -->
        <FloatingActionButtons />
    </div>
</template>
