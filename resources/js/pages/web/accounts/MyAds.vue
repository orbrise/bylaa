<script setup lang="ts">
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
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

interface PageContent {
    title?: string | null;
    description?: string | null;
    keywords?: string | null;
}

interface Props {
    ads?: Ad[];
    pagination?: Pagination;
    simplePackages?: SimplePackage[];
    /** DB ids of all active non-Spotlight simple packages; used to gate Spotlight on the My Ads banner */
    prerequisiteNonSpotlightPackageIds?: number[];
    pageContent?: PageContent | null;
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
    simplePackages: () => [],
    prerequisiteNonSpotlightPackageIds: () => [],
    pageContent: null,
});

const pageTitle = computed(() => props.pageContent?.title?.trim() || 'My Ads - Bylaa');
const pageDescription = computed(() => props.pageContent?.description?.trim() || undefined);
const pageKeywords = computed(() => props.pageContent?.keywords?.trim() || undefined);
</script>

<template>
    <Head :title="pageTitle">
        <meta v-if="pageDescription" name="description" :content="pageDescription" />
        <meta v-if="pageKeywords" name="keywords" :content="pageKeywords" />
    </Head>
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">
            <!-- Left Sidebar -->
            <aside class="hidden lg:block w-80 mb-2 shrink-0 bg-white border-gray-200">
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mx-auto  py-4">
                    <MyAdsContent
                        :ads="ads"
                        :pagination="pagination"
                        :simple-packages="simplePackages"
                        :prerequisite-non-spotlight-package-ids="prerequisiteNonSpotlightPackageIds"
                    />
                </div>
            </div>

        </div>
        <FloatingActionButtons />

    </WebLayout>
</template>
