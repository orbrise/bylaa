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
                    <div class="flex items-center justify-between pb-3">
                        <!-- Back Button -->
                        <div>
                            <Link href="#"
                                class="inline-flex items-center gap-1.5 text-black-light bgc-gray-lighter px-3 py-1.5 rounded-md text-xsmall ">
                                <svg width="7" height="12" viewBox="0 0 7 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2.54513 6L7 1.33312L5.72744 -2.50354e-07L2.62268e-07 6L5.72744 12L7 10.6669L2.54513 6Z"
                                        fill="#445F77" />
                                </svg>

                                <span class="test-small">Back</span>
                            </Link>
                        </div>

                        <!-- Next ad Button -->
                        <div>
                            <Link href="#"
                                class="inline-flex items-center gap-1.5 text-black-light bgc-gray-lighter px-3 py-1.5 rounded-md text-xsmall ">
                                <span>Next ad</span>
                                <svg width="7" height="12" viewBox="0 0 7 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M4.45487 6L4.18564e-07 1.33312L1.27256 -2.50354e-07L7 6L1.27256 12L1.05732e-08 10.6669L4.45487 6Z"
                                        fill="#445F77" />
                                </svg>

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
                    <AdListSection v-if="props.similarAds && props.similarAds.length > 0" :ads="props.similarAds"
                        class="font-medium text-large"
                        title="You might also be interested in the following Locanto ads" />

                    <!-- Last Viewed Items Section -->
                    <LastViewedAds v-if="props.lastViewedAds && props.lastViewedAds.length > 0"
                        :ads="props.lastViewedAds" title="Last Viewed Items" :limit="4" />
                </div>

                <!-- Right Sidebar - Seller Info -->
                <div class="lg:w-96 lg:shrink-0">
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
            <p class="text-black-light my-3">
                <span class=" text-small md:text-normal font-medium">
                    {{ Ad.title }}
                </span>
                /
                <span class="font-medium text-small md:text-large ">
                    {{ Ad.year }}
                </span>
                /
                <span class="font-medium text-small md:text-large ">
                    {{ Ad.spec }}
                </span>
                has been posted in the
                <span class="font-medium text-small md:text-large ">
                    {{ Ad.category }}
                </span>
                category on
                <span class="font-medium text-small md:text-large ">
                    {{ siteName }}
                </span>
            </p>

            <!-- Dynamic Description -->
            <p class="text-black-light text-xsmall md:text-small leading-relaxed">
                {{ Ad.description }}
            </p>
        </div>


        <!-- Post Free Ad Button -->
        <div class="justify-center items-center pt-6 w-60 mx-auto mb-10">
            <Link :href="route('post')"
                class=" bg-gray-100 border rounded-md border-gray-600/50 text-black-light font-medium text-normal items-center gap-2 px-6 flex justify-center py-2">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M0 3.27273C0 2.40475 0.344804 1.57231 0.95856 0.95856C1.57231 0.344804 2.40475 0 3.27273 0H15.6364C16.5043 0 17.3368 0.344804 17.9505 0.95856C18.5643 1.57231 18.9091 2.40475 18.9091 3.27273V9.66691C18.3709 9.18469 17.7565 8.79494 17.0909 8.51346V3.27273C17.0909 2.88696 16.9377 2.51699 16.6649 2.24421C16.3921 1.97143 16.0221 1.81818 15.6364 1.81818H3.27273C2.88696 1.81818 2.51699 1.97143 2.24421 2.24421C1.97143 2.51699 1.81818 2.88696 1.81818 3.27273V15.6364C1.81818 16.0221 1.97143 16.3921 2.24421 16.6649C2.51699 16.9377 2.88696 17.0909 3.27273 17.0909H8.51346C8.79494 17.7565 9.18469 18.3709 9.66691 18.9091H3.27273C2.40475 18.9091 1.57231 18.5643 0.95856 17.9505C0.344804 17.3368 0 16.5043 0 15.6364V3.27273ZM14.5455 20C15.9921 20 17.3795 19.4253 18.4024 18.4024C19.4253 17.3795 20 15.9921 20 14.5455C20 13.0988 19.4253 11.7114 18.4024 10.6885C17.3795 9.66558 15.9921 9.09091 14.5455 9.09091C13.0988 9.09091 11.7114 9.66558 10.6885 10.6885C9.66558 11.7114 9.09091 13.0988 9.09091 14.5455C9.09091 15.9921 9.66558 17.3795 10.6885 18.4024C11.7114 19.4253 13.0988 20 14.5455 20ZM15.2727 11.0909V13.8182H18C18.1447 13.8182 18.2834 13.8756 18.3857 13.9779C18.488 14.0802 18.5455 14.219 18.5455 14.3636C18.5455 14.5083 18.488 14.647 18.3857 14.7493C18.2834 14.8516 18.1447 14.9091 18 14.9091H15.2727V17.6364C15.2727 17.781 15.2153 17.9198 15.113 18.0221C15.0107 18.1244 14.8719 18.1818 14.7273 18.1818C14.5826 18.1818 14.4439 18.1244 14.3416 18.0221C14.2393 17.9198 14.1818 17.781 14.1818 17.6364V14.9091H11.4545C11.3099 14.9091 11.1711 14.8516 11.0689 14.7493C10.9666 14.647 10.9091 14.5083 10.9091 14.3636C10.9091 14.219 10.9666 14.0802 11.0689 13.9779C11.1711 13.8756 11.3099 13.8182 11.4545 13.8182H14.1818V11.0909C14.1818 10.9462 14.2393 10.8075 14.3416 10.7052C14.4439 10.6029 14.5826 10.5455 14.7273 10.5455C14.8719 10.5455 15.0107 10.6029 15.113 10.7052C15.2153 10.8075 15.2727 10.9462 15.2727 11.0909Z"
                        fill="#445F77" />
                </svg>
                Post Free Ad
            </Link>
        </div>

        <!-- Floating Action Buttons -->
        <FloatingActionButtons />
    </WebLayout>
</template>
