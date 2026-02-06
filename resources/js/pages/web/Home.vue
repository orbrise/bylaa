<script setup lang="ts">
import BlogSection from '@/components/web/pages/home/BlogSection.vue';
import EmiratesSection from '@/components/web/general/EmiratesSection.vue';
import InfoSection from '@/components/web/pages/home/InfoSection.vue';
import LocationsSection from '@/components/web/general/LocationsSection.vue';
import RecentAdsSection from '@/components/web/pages/home/RecentAdsSection.vue';
import MobileCategory from '@/components/web/general/MobileCategory.vue';
import SellRentHomeSection from '@/components/web/pages/home/SellRentHomeSection.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head } from '@inertiajs/vue3';



</script>

<template>

    <Head title="bylaa" />
    <WebLayout mainClass="bg-white md:bgc-main">
        <!-- Sell/Rent Home Section - Desktop only -->
        <SellRentHomeSection class="hidden md:block" />

        <!-- Mobile Categories - Mobile only -->
        <MobileCategory />

        <div class="container mx-auto  py-4 ">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 ">
                <!-- LEFT PANEL -->
                <div class="lg:col-span-8 ">
                    <LocationsSection />

                    <EmiratesSection />
                </div>

                <!-- RIGHT PANEL -->
                <div class="space-y-6 lg:col-span-4">
                    <BlogSection />
                    <RecentAdsSection />
                </div>
            </div>

            <!-- INFO SECTION -->
            <InfoSection />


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
