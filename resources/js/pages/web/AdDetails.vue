<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AdImageGallery from '@/components/web/pages/ad/AdImageGallery.vue';
import AdInfo from '@/components/web/pages/ad/AdInfo.vue';
import AdSellerSidebar from '@/components/web/pages/ad/AdSellerSidebar.vue';
import AdListSection from '@/components/web/pages/ad/AdListSection.vue';
import LastViewedAds from '@/components/web/pages/ad/LastViewedAds.vue';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';
import WebBreadcrumb, { type BreadcrumbItem } from '@/components/web/general/WebBreadcrumb.vue';
import PremiumModal from '@/components/web/pages/ad/PremiumModal.vue';
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import type { AdDetails, FormattedAd } from '@/types';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';

const { route } = useRoute();

interface Props {
    ad?: AdDetails;
    similarAds?: FormattedAd[];
    lastViewedAds?: FormattedAd[];
    breadcrumbs?: BreadcrumbItem[];
}

const props = defineProps<Props>();

// Use props.ad if available, otherwise use sample data
const ad = computed((): AdDetails => {
    if (props.ad) {
        return props.ad;
    }
    // Fallback sample data (should not be used in production)
    return {
        id: 1,
        slug: 'iphone-airpod-pro',
        title: 'Iphone Airpod pro',
        price: 'PKR300',
        location: 'Boma 56989, India',
        description:
            'Powered by the Apple-designed H2 chip, AirPods Pro 3 feature a completely redesigned acoustic architecture that brings breathtaking, all-around-you audio to everything you listen to — from your pump-up playlist to your weekly FaceTime call with family.',
        images: ['/images/airpods.jpg', '/images/airpods-2.jpg'],
        category: 'Audio & Headphones',
        categoryPath: 'Multimedia & Electronics > Audio & Headphones',
        condition: 'Used',
        adId: '8117206522',
        shipping: '₹100',
        canShip: true,
        postedAt: 'just now',
        phoneNumber: '+9234567890',
        website: null,
        postalCode: null,
        status: 'active',
        views: 0,
        featured: false,
        attributes: {},
        created_at: new Date().toISOString(),
        updated_at: new Date().toISOString(),
        seller: {
            id: '15559619',
            name: 'Sample Seller',
            registeredDate: '19/12/25',
            rating: 0.0,
            followers: 0,
            isOnline: true,
            phone: '+923***',
        },
    };
});

const siteName = 'Bylaa';
const showPremiumModal = ref(false);

const Ad = {
    title: 'Mercedes G63',
    year: '2017',
    spec: 'GCC Spec in Dubai',
    category: 'Cars',
    description:
        "If you're still wanting to browse, there is so much to explore in the Cars category! Take a look at the ads 2025 TOYOTA LAND CRUISER VXR+ V6 4.0L 4WD 7-SEATER AUTOMATIC, Dubai, Ford Explorer V4 2.3 2016 LIMITED + Eco Boost, Dubai and Mercedes benz GLC businessbuy, Dubai discover more of what you're looking for. Currently, there are 24 ads posted in the Cars category in Dubai. You can find the Cars category and Vehicles. Want something else? Check out the related categories Bicycles, Motorcycles & Motorbikes and Trucks & Lorries Dubai. There are more ads within a 15 km radius for this category. If you want to view those ads, click here."
}



</script>

<template>
    <WebLayout>

        <!-- Breadcrumb -->
        <div class="container mx-auto px-8 py-2 sm:px-6 lg:px-11">
            <WebBreadcrumb
                v-if="props.breadcrumbs && props.breadcrumbs.length > 0"
                :items="props.breadcrumbs"
            />
        </div>
            <!-- Full-width horizontal line -->
            <hr class="w-full border-gray-200 pb-2 " />

        <!-- Premium Modal - Overlay -->
        <PremiumModal v-model:open="showPremiumModal" />

        <!-- Main Content with Navigation and Sidebar -->
        <div class="container mx-auto px-8 py-5 sm:px-6 lg:px-11">
            <div class="lg:flex lg:gap-8">
                <!-- Left Content - Main Ad Card -->
                <div class="flex-1">
                    <!-- Navigation Buttons -->
                    <div class="flex items-center justify-between pb-4">
                        <!-- Back Button -->
                        <div>
                            <Link
                                href="#"
                                class="inline-flex items-center gap-1.5 text-slate-700 bg-gray-200 px-3 py-1.5 rounded-md text-normal font-medium "
                            >
                            <img :src="asset('web/images/leftarrow.png')" >
                                <span>Back</span>
                            </Link>
                        </div>

                        <!-- Next ad Button -->
                        <div>
                            <Link
                                href="#"
                                class="inline-flex items-center gap-1.5 text-gray-700 bg-gray-200 px-3 py-1.5 rounded-md text-normal font-medium "
                            >
                                <span>Next ad</span>
                                <img :src="asset('web/images/rightarrow.png')" >
                            </Link>
                        </div>
                    </div>

                    <!-- Main Ad Card -->
                    <div class="bg-white rounded-lg overflow-hidden">
                        <!-- Image Gallery Section -->
                        <AdImageGallery :images="ad.images || []" />

                        <!-- Details Section -->
                        <AdInfo :ad="ad" :is-wishlisted="ad.is_wishlisted || false" />
                    </div>

                    <!-- Similar Ads Section -->
                    <AdListSection
                        v-if="props.similarAds && props.similarAds.length > 0"
                        :ads="props.similarAds"
                        class="font-medium text-large"
                        title="You might also be interested in the following Locanto ads"
                    />

                    <!-- Last Viewed Items Section -->
                    <LastViewedAds
                        v-if="props.lastViewedAds && props.lastViewedAds.length > 0"
                        :ads="props.lastViewedAds"
                        title="Last Viewed Items"
                        :limit="4"
                    />
                </div>

                <!-- Right Sidebar - Seller Info -->
                <div class="lg:w-96 lg:shrink-0">
                    <AdSellerSidebar
                        :seller="ad.seller"
                        :ad-id="ad.id"
                        :phone-number="ad.phoneNumber"
                        @show-premium="showPremiumModal = true"
                    />
                </div>
            </div>
        </div>

        <div class="bg-white lg:w-xl xl:w-5xl pl-11 py-4 rounded-md">
    <!-- Hardcoded Heading -->
    <h3 class="text-slate-600 font-semibold text-xlarge mb-3">
        More info about this ad
    </h3>

    <!-- Dynamic Title -->
    <p class="text-slate-600 text-large mb-2">
        <span class="font-medium text-large ">
            {{ Ad.title }}
        </span>
        /
        <span class="font-medium text-large ">
            {{ Ad.year }}
        </span>
        /
        <span class="font-medium text-large ">
            {{ Ad.spec }}
        </span>
        has been posted in the
        <span class="font-medium text-large ">
            {{ Ad.category }}
        </span>
        category on
        <span class="font-medium text-large ">
            {{ siteName }}
        </span>
    </p>

    <!-- Dynamic Description -->
    <p class="text-slate-500 text-base font-medium leading-relaxed">
        {{ Ad.description }}
    </p>
</div>


        <!-- Post Free Ad Button -->
         <div class="justify-center items-center pt-6 w-60 mx-auto mb-15">
             <Link
                 :href="route('post')"
                 class=" bg-gray-100 border rounded-md border-gray-600/50 text-slate-600 font-semibold text-xlarge items-center gap-2 px-6 flex justify-center py-3"
             >
                  <img class="h-5" :src="asset('web/images/post.png')" >
                 Post Free Ad
             </Link>
         </div>

        <!-- Floating Action Buttons -->
        <FloatingActionButtons />
    </WebLayout>
</template>
