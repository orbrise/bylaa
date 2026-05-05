<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import AdListing from '@/components/web/pages/category/AdListing.vue';
import FavoriteAdsListingMobile from '@/components/web/pages/category/FavoriteAdsListingMobile.vue';
import type { Ad, Pagination } from '@/types';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection(768);

interface Props {
    ads?: Ad[];
    pagination?: Pagination;
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
});
</script>

<template>
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">
            <!-- Left Sidebar -->
            <aside class="hidden lg:block w-80 mb-2 shrink-0 bg-white border-gray-200">
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container rounded-[5px] mx-auto  py-4">
                    <!-- Header Banner -->
                    <div class="mb-2 md:mb-5 flex gap-2  bgc-lighter-gray p-2 rounded-md items-center ">
                        <div v-if="!isMobile" class=" bgc-blue p-1.5 rounded-full ">
                            <!-- Bell Icon -->
                            <svg width="17" height="17" viewBox="0 0 19 18" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.50596 14.2664L4.2524 17L5.25596 11.2101L1 7.11004L6.87322 6.26763L9.5 1L12.1268 6.26763L18 7.11004L13.744 11.2101L14.7476 17L9.50596 14.2664Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <div v-if="isMobile"
                            class="mb-0 flex items-center justify-center w-14 h-14 rounded-2xl bg-[#75C8FF]/15 p-4">
                            <div class="shrink-0 w-9 h-9 bg-[#75C8FF] rounded-xl flex items-center justify-center">
                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8.40528 13.3371L3.76979 15.8999L4.65528 10.4718L0.900024 6.62807L6.08228 5.8383L8.40002 0.899902L10.7178 5.8383L15.9 6.62807L12.1448 10.4718L13.0303 15.8999L8.40528 13.3371Z"
                                        stroke="white" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>


                            </div>
                        </div>

                        <div>
                            <h1 class="text-nlarge xxl:text-xlarge  text-black-light">Favourite Ads</h1>
                            <p class="text-small xxl:text-nsmall text-gray-normal">
                                Favourite Ads lets you save interesting ads so that you can access them again later.
                            </p>
                        </div>
                    </div>


                    <!-- Navigation Tabs -->
                    <div class="border-b border-graylightest overflow-x-auto mb-4">
                        <nav class="flex min-w-max">
                            <button
                                class="  pt-4 pb-2  text-small xxl:text-normal border-b-2 transition-colors border-orange text-orange"
                            >
                                Favourite Ads
                            </button>
                        </nav>
                    </div>

                    <!-- Ads Listing -->
                    <!-- Mobile View -->
                    <FavoriteAdsListingMobile v-if="isMobile" :ads="ads" :pagination="pagination" />
                    <!-- Desktop/Tablet View -->
                    <AdListing v-else :ads="ads" :pagination="pagination" compact-cards />
                </div>
            </div>
        </div>
    </WebLayout>
</template>
