<script setup lang="ts">
import { defineAsyncComponent, onMounted } from 'vue';
import { fetchVisitorLocation } from '@/composables/useVisitorLocation';
import EmiratesSection from '@/components/web/general/EmiratesSection.vue';
import LocationsSection from '@/components/web/general/LocationsSection.vue';
import RecentAdsSection from '@/components/web/pages/home/RecentAdsSection.vue';
import MobileCategory from '@/components/web/general/MobileCategory.vue';
import SellRentHomeSection from '@/components/web/pages/home/SellRentHomeSection.vue';
import FeaturedAdsSection from '@/components/web/pages/home/FeaturedAdsSection.vue';
import RecentAdsMobile from '@/components/web/pages/home/RecentAdsMobile.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import type { FormattedAd, VisitorLocation } from '@/types';

const BlogSection = defineAsyncComponent(() => import('@/components/web/pages/home/BlogSection.vue'));
const InfoSection = defineAsyncComponent(() => import('@/components/web/pages/home/InfoSection.vue'));

interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
}

interface CategoryContent {
    title?: string | null;
    description?: string | null;
    content?: string | null;
    keywords?: string | null;
    tags?: string | null;
}

interface Props {
    featuredAds?: FormattedAd[];
    packages?: SimplePackage[];
    recentAds?: FormattedAd[];
    categoryContent?: CategoryContent | null;
}

const props = withDefaults(defineProps<Props>(), {
    featuredAds: () => [],
    packages: () => [],
    recentAds: () => [],
    categoryContent: null,
});

const page = usePage();
const googlePlaceApiKey = (page.props as { googlePlaceApiKey?: string }).googlePlaceApiKey;

const isLocalIp = (ip: string) =>
    !ip || ip === '127.0.0.1' || ip === '::1' || ip.startsWith('192.168.') || ip.startsWith('10.');

function logVisitorLocation(location: VisitorLocation | null) {
    // Backend session: data stored in Laravel session (visitor_geo) and shared via Inertia props
    // console.log('Backend session (visitor location):', location);

    // Frontend data: same data received from props (page.props.visitorLocation)
    // console.log('Frontend (visitor location from props):', location);

    // if (location) {
    //     console.log('Visitor IP:', location.ip);
    //     console.log('Visitor country:', location.country);
    //     console.log('Visitor city:', location.city);
    // } else {
    //     console.log('Visitor IP: (not available)');
    //     console.log('Visitor country: (not available)');
    //     console.log('Visitor city: (not available)');
    // }
}

async function saveVisitorLocationAndReload(payload: {
    ip: string;
    country: string | null;
    country_code: string | null;
    region: string | null;
    city: string | null;
    lat: number | null;
    lng: number | null;
    timezone: string | null;
}) {
    const csrfToken = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content;
    const res = await fetch('/visitor-location', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(csrfToken && { 'X-CSRF-TOKEN': csrfToken }),
        },
        body: JSON.stringify(payload),
    });
    if (res.ok) {
        // Refresh shared visitorLocation + home props in one round-trip (partial merge).
        router.reload({
            only: ['featuredAds', 'packages', 'recentAds', 'categoryContent', 'googlePlaceApiKey'],
            preserveScroll: true,
        });
    }
}

onMounted(() => {
    void (async () => {
        const location = page.props.visitorLocation as VisitorLocation | null;

        // Need to resolve: no session data, or server saw localhost, or missing country
        if (!location || isLocalIp(location.ip) || !location.country) {
            try {
                const payload = await fetchVisitorLocation(googlePlaceApiKey);
                if (payload) {
                    try {
                        await saveVisitorLocationAndReload(payload);
                    } catch (e) {
                        if (import.meta.env.DEV) {
                            console.warn('Visitor location save failed:', e);
                        }
                    }
                    return;
                }
            } catch (e) {
                if (import.meta.env.DEV) {
                    console.warn('Visitor location fetch failed:', e);
                }
            }
        }

        logVisitorLocation(location);
    })();
});
</script>

<template>

    <Head :title="(props.categoryContent?.title as string) || 'bylaa'" :description="(props.categoryContent?.description as string) || undefined" />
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
                    <LocationsSection :padding="false" />

                    <EmiratesSection :padding="false" />
                </div>

                <!-- RIGHT PANEL -->
                <div class="space-y-6 lg:col-span-4 hidden md:block ">
                    <BlogSection />
                    <RecentAdsSection :ads="props.recentAds" />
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
