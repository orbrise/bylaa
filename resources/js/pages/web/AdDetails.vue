<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AdImageGallery from '@/components/web/pages/ad/AdImageGallery.vue';
import AdInfo from '@/components/web/pages/ad/AdInfo.vue';
import AdSellerSidebar from '@/components/web/pages/ad/AdSellerSidebar.vue';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { AdDetails } from '@/types';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface Props {
    ad?: AdDetails;
}

const props = defineProps<Props>();

// Use props.ad if available, otherwise use sample data
const ad = computed((): AdDetails => {
    if (props.ad) {
        return props.ad;
    }
    // Fallback sample data (should not be used in production)
    return {
        id: 1,
        slug: 'iphone-airpod-pro',
        title: 'Iphone Airpod pro',
        price: '₹300',
        location: 'Boma 56989, India',
        description:
            'Powered by the Apple-designed H2 chip, AirPods Pro 3 feature a completely redesigned acoustic architecture that brings breathtaking, all-around-you audio to everything you listen to — from your pump-up playlist to your weekly FaceTime call with family.',
        images: ['/images/airpods.jpg', '/images/airpods-2.jpg'],
        category: 'Audio & Headphones',
        categoryPath: 'Multimedia & Electronics > Audio & Headphones',
        condition: 'Used',
        adId: '8117206522',
        shipping: '₹100',
        canShip: true,
        postedAt: 'just now',
        phoneNumber: '+9234567890',
        website: null,
        postalCode: null,
        status: 'active',
        views: 0,
        featured: false,
        attributes: {},
        created_at: new Date().toISOString(),
        updated_at: new Date().toISOString(),
        seller: {
            id: '15559619',
            name: 'Sample Seller',
            registeredDate: '19/12/25',
            rating: 0.0,
            followers: 0,
            isOnline: true,
            phone: '+923***',
        },
    };
});
</script>

<template>
    <WebLayout>
        <!-- Breadcrumb and Navigation -->
        <div class="container mx-auto px-8 py-2 sm:px-6 lg:px-11">
            <!-- Breadcrumb -->
            <nav class="mb-4 flex items-center space-x-2 text-sm">
                <Link href="/" class="text-gray-600 hover:text-gray-900">
                    <svg
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                        />
                    </svg>
                </Link>
                <span>></span>
                <Link href="#" class="text-gray-600 hover:text-gray-900">
                    Multimedia & Electronics
                </Link>
                <span>></span>
                <Link href="#" class="text-gray-600 hover:text-gray-900">
                    Audio & Headphones
                </Link>
                <span>></span>
                <span class="text-gray-900 font-bold">{{ ad.title }}</span>
            </nav>

            <!-- Navigation -->
            <div class="flex items-center justify-between py-4">
                <!-- Left Next Button -->
                <div>
                    <Link
                        href="#"
                        class="inline-flex items-center gap-2 text-gray-700 bg-gray-200 px-3 py-1.5 rounded-md text-sm"
                    >
                        <svg
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5l7 7-7 7"
                            />
                        </svg>
                        <span>Next ad</span>
                    </Link>
                </div>

                <!-- Right Back Button -->
                <div>
                    <Link
                        href="#"
                        class="inline-flex items-center gap-2 text-gray-700 bg-gray-200 px-3 py-1.5 rounded-md text-sm"
                    >
                        <svg
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 19l-7-7 7-7"
                            />
                        </svg>
                        <span>Back</span>
                    </Link>
                </div>
            </div>
        </div>

        <!-- Main Content - Card Style Layout -->
        <div class="container mx-auto px-8 py-2 sm:px-6 lg:px-11">
            <div class="lg:flex lg:gap-8">
                <!-- Left Content - Main Ad Card -->
                <div class="flex-1">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <!-- Image Gallery Section -->
                        <AdImageGallery :images="ad.images || []" />

                        <!-- Details Section -->
                        <AdInfo :ad="ad" :is-wishlisted="ad.is_wishlisted || false" />
                    </div>
                </div>

                <!-- Right Sidebar - Seller Info -->
                <div class="mt-6 lg:mt-0 lg:w-80 lg:shrink-0">
                    <AdSellerSidebar
                        :seller="ad.seller"
                        :ad-id="ad.id"
                        :phone-number="ad.phoneNumber"
                    />
                </div>
            </div>
        </div>
    </WebLayout>
</template>
