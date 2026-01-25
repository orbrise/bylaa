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

// Console log ads and their packages
onMounted(() => {
    console.log('=== MyAds Component Data ===');
    console.log('Total ads:', props.ads?.length || 0);
    console.log('Simple packages available:', props.simplePackages?.length || 0);
    console.log('Simple packages:', props.simplePackages);
    
    if (props.ads && props.ads.length > 0) {
        console.log('\n=== Ads with Packages ===');
        props.ads.forEach((ad, index) => {
            console.log(`\nAd #${index + 1} (ID: ${ad.id}):`, {
                title: ad.title,
                slug: ad.slug,
                hasSimplePackages: !!(ad.simple_packages && ad.simple_packages.length > 0),
                simplePackagesCount: ad.simple_packages?.length || 0,
                simplePackages: ad.simple_packages,
            });
        });
    } else {
        console.log('No ads found');
    }
    
    console.log('\n=== Full Props ===', {
        ads: props.ads,
        pagination: props.pagination,
        simplePackages: props.simplePackages,
    });
});

// Watch for changes in ads or packages
watch(() => props.ads, (newAds) => {
    console.log('Ads updated:', newAds?.length || 0, 'ads');
    if (newAds && newAds.length > 0) {
        newAds.forEach((ad) => {
            if (ad.simple_packages && ad.simple_packages.length > 0) {
                console.log(`Ad ${ad.id} (${ad.title}) has packages:`, ad.simple_packages);
            }
        });
    }
}, { deep: true });

watch(() => props.simplePackages, (newPackages) => {
    console.log('Simple packages updated:', newPackages?.length || 0, 'packages available');
    console.log('Available packages:', newPackages);
}, { deep: true });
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
