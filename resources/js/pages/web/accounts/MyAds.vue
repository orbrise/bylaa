<script setup lang="ts">
import { onMounted, watch } from 'vue';
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import MyAdsContent from '@/components/web/pages/account/MyAdsContent.vue';
import type { Ad, Pagination } from '@/types';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';

interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
}

interface Props {
    ads?: Ad[];
    pagination?: Pagination;
    simplePackages?: SimplePackage[];
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
    simplePackages: () => [],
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
                <div class="container mx-auto  py-4">
                    <MyAdsContent :ads="ads" :pagination="pagination" :simple-packages="simplePackages" />
                </div>
            </div>

        </div>
        <FloatingActionButtons />

    </WebLayout>
</template>
