<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import AdListing from '@/components/web/pages/category/AdListing.vue';
import type { Ad, Pagination } from '@/types';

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
                    <div class="mb-5 flex gap-2  bg-slate-50 p-3 rounded-md items-center ">
                        <div class=" bgc-blue p-1.5 rounded-full ">
                            <!-- Bell Icon -->
                            <svg width="17" height="17" viewBox="0 0 19 18" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.50596 14.2664L4.2524 17L5.25596 11.2101L1 7.11004L6.87322 6.26763L9.5 1L12.1268 6.26763L18 7.11004L13.744 11.2101L14.7476 17L9.50596 14.2664Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>



                        </div>
                        <div>
                            <h1 class="text-nlarge  text-black-light">Favourite Ads</h1>
                            <p class="text-small text-gray-lighter">
                                Favourite Ads lets you save interesting ads so that you can access them again later.
                            </p>
                        </div>
                    </div>


                    <!-- Section Header -->
                    <div class="mb-6">
                        <h2 class="text-large font-medium text-gray-900 border-b-2 border-orange pb-2 inline-block">
                            Favourite Ads
                        </h2>
                    </div>

                    <!-- Ads Listing -->
                    <AdListing :ads="ads" :pagination="pagination" />
                </div>
            </div>
        </div>
    </WebLayout>
</template>
