<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AdDetailsMobile from '@/components/web/pages/ad/AdDetailsMobile.vue';
import AdDetailsDesktop from '@/components/web/pages/ad/AdDetailsDesktop.vue';
import type { BreadcrumbItem } from '@/components/web/general/WebBreadcrumb.vue';
import PremiumModal from '@/components/web/pages/ad/PremiumModal.vue';
import { computed, ref } from 'vue';
import type { AdDetails, FormattedAd } from '@/types';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection();

interface Props {
    ad?: AdDetails;
    similarAds?: FormattedAd[];
    lastViewedAds?: FormattedAd[];
    breadcrumbs?: BreadcrumbItem[];
    navigationAds?: {
        previous?: { id: number; slug: string } | null;
        next?: { id: number; slug: string } | null;
    };
}

const props = defineProps<Props>();

const ad = computed((): AdDetails | undefined => {
    return props.ad;
});

/** Full breadcrumb for mobile header: "Category > Subcategory > Ad Title" (dynamic from breadcrumbs) */
const categoryPathTitle = computed(() => {
    const crumbs = props.breadcrumbs;
    if (!crumbs || crumbs.length < 2) return ad.value?.category || ad.value?.title || 'Ad';
    return crumbs.slice(1).map((b) => b.title).join(' > ');
});

/** Back button on mobile: navigate to category listing when available */
const categoryBackHref = computed(() => {
    const crumbs = props.breadcrumbs;
    if (!crumbs || crumbs.length < 2) return undefined;
    const lastCategory = crumbs[crumbs.length - 2];
    return lastCategory?.href;
});

const siteName = 'Bylaa';
const showPremiumModal = ref(false);
</script>

<template>
    <WebLayout hide-search-on-mobile hide-mobile-header>
        <!-- Premium Modal - Overlay -->
        <PremiumModal v-model:open="showPremiumModal" />

        <!-- Mobile: AdDetailsMobile -->
        <AdDetailsMobile
            v-if="isMobile"
            :ad="ad"
            :similar-ads="similarAds"
            :last-viewed-ads="lastViewedAds"
            :navigation-ads="navigationAds"
            :category-path-title="categoryPathTitle"
            :category-back-href="categoryBackHref"
            :site-name="siteName"
            @show-premium="showPremiumModal = true"
        />

        <!-- Tablet & Desktop: AdDetailsDesktop -->
        <AdDetailsDesktop
            v-else
            :ad="ad"
            :similar-ads="similarAds"
            :last-viewed-ads="lastViewedAds"
            :breadcrumbs="breadcrumbs"
            :navigation-ads="navigationAds"
            :site-name="siteName"
            @show-premium="showPremiumModal = true"
        />
    </WebLayout>
</template>
