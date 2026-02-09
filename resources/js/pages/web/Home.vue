<script setup lang="ts">
import BlogSection from '@/components/web/pages/home/BlogSection.vue';
import EmiratesSection from '@/components/web/general/EmiratesSection.vue';
import InfoSection from '@/components/web/pages/home/InfoSection.vue';
import LocationsSection from '@/components/web/general/LocationsSection.vue';
import RecentAdsSection from '@/components/web/pages/home/RecentAdsSection.vue';
import MobileCategory from '@/components/web/general/MobileCategory.vue';
import SellRentHomeSection from '@/components/web/pages/home/SellRentHomeSection.vue';
import FeaturedAdsSection from '@/components/web/pages/home/FeaturedAdsSection.vue';
import RecentAdsMobile from '@/components/web/pages/home/RecentAdsMobile.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';

interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
}

interface Props {
    featuredAds?: FormattedAd[];
    packages?: SimplePackage[];
    recentAds?: FormattedAd[];
}

const props = withDefaults(defineProps<Props>(), {
    featuredAds: () => [],
    packages: () => [],
    recentAds: () => [],
});

// Debug: Log props in development
if (import.meta.env.DEV) {
    console.log('Home.vue - Featured Ads:', props.featuredAds);
    console.log('Home.vue - Packages:', props.packages);
}

</script>

<template>

    <Head title="bylaa" />
    <WebLayout mainClass="bg-white md:bgc-main">
        <!-- Sell/Rent Home Section - Desktop only -->
        <SellRentHomeSection class="hidden md:block" />

        <!-- Mobile Categories - Mobile only -->
        <MobileCategory />

        <!-- Featured Ads Section - Mobile only -->
        <FeaturedAdsSection :ads="props.featuredAds" :packages="props.packages" />

        <!-- Recent Ads Section - Mobile only -->
        <RecentAdsMobile :ads="props.recentAds" title="Recent Ads" />

        <div class="container mx-auto  py-4 ">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 ">
                <!-- LEFT PANEL -->
                <div class="lg:col-span-8 hidden md:block ">
                    <LocationsSection />

                    <EmiratesSection />
                </div>

                <!-- RIGHT PANEL -->
                <div class="space-y-6 lg:col-span-4 hidden md:block ">
                    <BlogSection />
                    <RecentAdsSection />
                </div>
            </div>

            <!-- INFO SECTION -->
            <div class="hidden md:block">
                <InfoSection />
            </div>


        </div>
    </WebLayout>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: all 0.25s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    max-height: 0;
}
</style>
