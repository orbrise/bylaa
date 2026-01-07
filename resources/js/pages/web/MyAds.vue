<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import MyAdsContent from '@/components/web/pages/account/MyAdsContent.vue';
import type { Ad, Pagination } from '@/types';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';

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
                <div class="container mx-auto px-4 py-4">
                    <MyAdsContent :ads="ads" :pagination="pagination" />
                </div>
            </div>

        </div>
        <FloatingActionButtons />

    </WebLayout>
</template>
