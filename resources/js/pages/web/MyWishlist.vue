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
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">My Wishlist</h1>
                        <p class="text-gray-600">
                            Your saved ads will appear here
                        </p>
                    </div>
                    <AdListing :ads="ads" :pagination="pagination" />
                </div>
            </div>
        </div>
    </WebLayout>
</template>

