<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import SpotlightYourAd from './SpotlightYourAd.vue';
import SpotlightUnlocked from './SpotlightUnlocked.vue';

const { route } = useRoute();

interface SpotlightItem {
    id: number;
    title: string;
    image: string;
    link?: string;
}

interface SpotlightData {
    icon: string;
    title: string;
    subtitle: string;
    link?: string;
}

interface SpotlightModalData {
    icon: string;
    title: string;
    description: string;
    price: string;
    buttonText: string;
    cancelText: string;
    buttonLink?: string;
}

interface SpotlightUnlockedData {
    icon: string;
    title: string;
    subtitle: string;
    description1: string;
    description2: string;
    laptopImage: string;
    buttonText: string;
    buttonLink?: string;
}

interface Props {
    items?: SpotlightItem[];
    spotlightData?: SpotlightData;
    spotlightModalData?: SpotlightModalData;
    spotlightUnlockedData?: SpotlightUnlockedData;
    walletBalance?: number;
    spotlightPackagePrice?: number;
    spotlightPriceFormatted?: string;
}

const props = withDefaults(defineProps<Props>(), {
    items: () => [
        {
            id: 1,
            title: 'Dodge Challenger',
            image: '/assets/web/images/Dodge.png',
            link: '#'
        },
        {
            id: 2,
            title: 'Mercedes G Class',
            image: '/assets/web/images/Mercedes.png',
            link: '#'
        },
        {
            id: 3,
            title: 'Chevrolet Tahoe',
            image: '/assets/web/images/Chevrolet.png',
            link: '#'
        },
        {
            id: 4,
            title: 'Range Rover',
            image: '/assets/web/images/RangeRover.png',
            link: '#'
        },
        {
            id: 5,
            title: 'Peugeot Rifter',
            image: '/assets/web/images/Peugeot.png',
            link: '#'
        }

    ],
    spotlightData: () => ({
        icon: 'web/images/spot-white.png',
        title: 'Get maximum views now',
        subtitle: 'Try now',
        link: '#'
    }),
    walletBalance: 0,
    spotlightPackagePrice: 0,
    spotlightPriceFormatted: 'AED 0.00',
});

const walletTopUpUrl = computed(() => `${route('my-account.wallet')}?topup=1`);
const defaultSpotlightModalData = computed<SpotlightModalData>(() => ({
    icon: 'assets/web/images/Spot-green.png',
    title: 'Spotlight your ad',
    description: 'Spotlight is an exclusive feature for wallet users. If you would like your ad to appear in the Spotlight Space, please activate your wallet',
    price: 'AED 0.00',
    buttonText: 'Top up Wallet',
    cancelText: 'Cancel',
    buttonLink: walletTopUpUrl.value,
}));
// Modal data for "Spotlight your ad" / top-up: use passed price and wallet page link
const spotlightModalDataComputed = computed<SpotlightModalData>(() => ({
    ...defaultSpotlightModalData.value,
    ...props.spotlightModalData,
    price: props.spotlightPriceFormatted,
    buttonLink: props.spotlightModalData?.buttonLink ?? walletTopUpUrl.value,
}));

const handleItemClick = (item: SpotlightItem) => {
    if (item.link) {
        window.location.href = item.link;
    }
};

const showSpotlightModal = ref(false);
const showLearnMoreModal = ref(false);

const handleSpotlightClick = () => {
    const price = props.spotlightPackagePrice ?? 0;
    const balance = props.walletBalance ?? 0;
    // If user has enough balance for spotlight package, go to My Ads page
    if (price > 0 && balance >= price) {
        router.visit(route('my-account.my-ads'));
    } else {
        // Otherwise show "Spotlight your ad" / top-up modal
        showSpotlightModal.value = true;
    }
};

const handleLearnMore = () => {
    showLearnMoreModal.value = true;
};

const { isMobile } = useDeviceDetection(768);

// Mobile: 2 items + Try now. Desktop: 5 items + Try now
const displayItems = computed(() =>
    isMobile.value ? props.items.slice(0, 2) : props.items.slice(0, 5)
);

</script>

<template>
    <div class="rounded-lg bg-white overflow-hidden mt-10 md:mt-0">
        <!-- Header with gradient background -->
        <div class="bg-gradient-3 px-4 py-2.5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1">
                    <!-- Spotlight Icon -->
                    <div class="w-6 h-6 bg-white rounded-full flex items-center justify-center">
                        <img :src="asset('web/images/spot.png')" alt="" class="w-4 h-4" />
                    </div>
                    <h2 class="text-normal xxl:text-large font-medium text-white">Spotlight Space</h2>
                </div>
                <button @click="handleLearnMore"
                    class="px-2 py-1 bg-white transition-colors rounded-sm text-orange text-xsmall xxl:text-small ">
                    Learn more
                </button>
            </div>
        </div>
        <div class="bg-gradient-to-br from-[#e8f8ff] to-[#fdede9] p-3 rounded-b-xl">
            <!-- Card Body with gradient background -->
            <div class="bg-white  pt-6 pb-0.5   rounded-lg  ">
                <!-- Car Images Grid -->
                <div>
                    <div class="grid grid-cols-3 md:grid-cols-6 px-2 mb-8">
                        <!-- Regular Car Items -->
                        <div v-for="item in displayItems" :key="item.id" @click="handleItemClick(item)"
                            class="flex flex-col items-center cursor-pointer group">
                            <!-- Circular Image Container -->
                            <div
                                class=" w-22 h-22 md:w-30 md:h-30 rounded-full overflow-hidden p-1 border-2 border-[#E98ECB] mb-2  transition-colors">
                                <img :src="item.image" :alt="item.title"
                                    class="w-full h-full rounded-full object-cover group-hover:scale-110 transition-transform duration-200" />
                            </div>
                            <!-- Title -->
                            <p
                                class="text-xsmall xxl:text-nsmall text-center text-black-light group-hover:text-orange-600/80 transition-colors ">
                                {{ item.title }}
                            </p>
                        </div>

                        <!-- Spotlight Card -->
                        <div @click="handleSpotlightClick" class="flex flex-col items-center cursor-pointer group">

                            <!-- OUTER CIRCLE (border only) -->
                            <div class="w-22 h-22 md:w-30 md:h-30 rounded-full border-2 border-[#E98ECB] p-1 mb-2
                            group-hover:border-[#FF6B9D] transition-colors">

                                <!-- INNER CIRCLE (gradient) -->
                                <div class="w-full h-full rounded-full bg-gradient-to-br
                                     from-[#e799d0] to-[#c2aef8]
                                     flex flex-col items-center justify-center  group-hover:scale-110 transition-transform duration-200 ">

                                    <img :src="asset(spotlightData.icon)" alt="Spotlight"
                                        class="w-7 h-7 transition-transform duration-200" />

                                    <p class="text-xxsmall  text-white text-center leading-none">
                                        {{ spotlightData.title }}
                                    </p>

                                </div>
                            </div>

                            <!-- Title -->
                            <p class="text-xsmall xxl:text-nsmall text-center text-black-light
                            group-hover:text-orange-600/80 transition-colors">
                                {{ spotlightData.subtitle }}
                            </p>
                        </div>

                    </div>
                </div>


            </div>



        </div>

        <!-- Spotlight Your Ad Modal -->
        <SpotlightYourAd v-model="showSpotlightModal" :data="spotlightModalDataComputed" />

        <!-- Spotlight Unlocked Modal -->
        <SpotlightUnlocked v-model="showLearnMoreModal" :data="spotlightUnlockedData" />
    </div>
</template>

<style scoped>
/* Additional custom styles if needed */
</style>
