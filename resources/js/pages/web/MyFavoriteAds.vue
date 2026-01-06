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
            <aside class="hidden lg:block w-100 mb-2 shrink-0 bg-white border-gray-200">
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mt-4 border border-gray-200 rounded-[5px] mx-auto px-4 py-8">
                    <!-- Header Banner -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
                        <div class="flex items-center space-x-3 mb-2">
                            <svg
                                class="w-6 h-6 text-blue-600"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                                />
                            </svg>
                            <h1 class="text-2xl font-bold text-gray-900">Favourite Ads</h1>
                        </div>
                        <p class="text-gray-600 text-sm">
                            Favourite Ads lets you save interesting ads so that you can access them again later.
                        </p>
                    </div>

                    <!-- Section Header -->
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 border-b-2 border-blue-600 pb-2 inline-block">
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

