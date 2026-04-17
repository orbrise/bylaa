<script setup lang="ts">
import { computed, ref } from 'vue';
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import DurationSelector from '@/components/web/pages/premium/DurationSelector.vue';
import AccountComparisonCards from '@/components/web/pages/premium/AccountComparisonCards.vue';
import AccountComparisonCardsMobile from '@/components/web/pages/premium/AccountComparisonCardsMobile.vue';
import ComparisonTable from '@/components/web/pages/premium/ComparisonTable.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection();

interface SubscriptionFeature {
    id: number;
    title: string;
    fav_ico: string | null;
    sort_order: number;
}

interface Subscription {
    id: number;
    title: string;
    description: string;
    duration_type: string;
    duration_value: number;
    price: number;
    status: string;
    features?: SubscriptionFeature[];
}

interface Props {
    freeSubscription: Subscription | null;
    premiumSubscriptions: Subscription[];
    currentSubscription: any;
}

const props = defineProps<Props>();
const page = usePage();
const defaultCurrency = computed(() => (page.props as any).defaultCurrency || 'AED');

// Get free account features
const freeAccountFeatures = computed(() => {
    if (!props.freeSubscription?.features) return [];
    return props.freeSubscription.features.map(f => f.title);
});

// Get premium features (from first premium subscription, or combine all)
const premiumFeatures = computed(() => {
    if (!props.premiumSubscriptions || props.premiumSubscriptions.length === 0) return [];
    // Use features from the first premium subscription
    const firstPremium = props.premiumSubscriptions[0];
    return firstPremium.features?.map(f => f.title) || [];
});

// Build duration prices from premium subscriptions
const durationPrices = computed(() => {
    const prices: Record<string, { price: number; label: string }> = {};
    props.premiumSubscriptions.forEach(sub => {
        const key = sub.duration_value.toString();
        const type = sub.duration_type === 'month' ? 'month' : sub.duration_type;
        prices[key] = {
            price: parseFloat(sub.price.toString()),
            label: `${sub.duration_value} ${type}${sub.duration_value > 1 ? 's' : ''}`
        };
    });
    return prices;
});

// Selected duration (default to first available or '3')
const selectedDuration = ref<'1' | '3' | '6'>('3');
if (props.premiumSubscriptions.length > 0) {
    const availableDurations = props.premiumSubscriptions
        .map(sub => sub.duration_value.toString())
        .filter((value): value is '1' | '3' | '6' => ['1', '3', '6'].includes(value));

    if (!availableDurations.includes('3') && availableDurations.length > 0) {
        selectedDuration.value = availableDurations[0];
    }
}

// Current price based on selected duration
const currentPrice = computed(() => {
    const key = selectedDuration.value;
    return durationPrices.value[key]?.price || 0;
});

// Current duration value and type based on selected duration
const currentDurationValue = computed(() => {
    const selectedSub = props.premiumSubscriptions.find(
        sub => sub.duration_value.toString() === selectedDuration.value.toString()
    );
    return selectedSub?.duration_value || null;
});

const currentDurationType = computed(() => {
    const selectedSub = props.premiumSubscriptions.find(
        sub => sub.duration_value.toString() === selectedDuration.value.toString()
    );
    return selectedSub?.duration_type || null;
});

// Current subscription (for selected duration) – used to add to cart
const currentSubscription = computed(() => {
    return props.premiumSubscriptions.find(
        sub => sub.duration_value.toString() === selectedDuration.value.toString()
    ) ?? null;
});

// Build comparison features from free and premium subscriptions
const comparisonFeatures = computed(() => {
    const features: Array<{ name: string; free: boolean | string; premium: boolean | string; fav_ico?: string | null }> = [];

    // Create maps of features by title for easy lookup
    const freeFeaturesMap = new Map<string, SubscriptionFeature>();
    props.freeSubscription?.features?.forEach(f => {
        freeFeaturesMap.set(f.title, f);
    });

    const premiumFeaturesMap = new Map<string, SubscriptionFeature>();
    props.premiumSubscriptions.forEach(sub => {
        sub.features?.forEach(f => {
            if (!premiumFeaturesMap.has(f.title)) {
                premiumFeaturesMap.set(f.title, f);
            }
        });
    });

    // Get all unique feature titles
    const allFeatureTitles = new Set([...freeFeaturesMap.keys(), ...premiumFeaturesMap.keys()]);

    allFeatureTitles.forEach(title => {
        const freeFeature = freeFeaturesMap.get(title);
        const premiumFeature = premiumFeaturesMap.get(title);

        // Use icon from premium feature if available, otherwise from free feature
        const icon = premiumFeature?.fav_ico || freeFeature?.fav_ico || null;

        features.push({
            name: title,
            free: freeFeature ? true : false,
            premium: premiumFeature ? true : false,
            fav_ico: icon,
        });
    });

    return features;
});

// Format currency helper
const formatCurrency = (amount: number) => {
    return `${defaultCurrency.value} ${amount.toFixed(2)}`;
};
</script>

<template>

    <Head title="Upgrade Your Account" />
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">


            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mx-auto md:px-3  py-2 md:py-5">
                    <!-- Page Header -->
                    <!-- Active Premium Users Badge: stacked avatars (overlap + white ring cutout) -->
                    <div v-if="!isMobile" class="mb-1 flex items-center justify-center md:mb-2">
                        <div class="relative flex -space-x-2 sm:-space-x-3">
                            <img
                                :src="asset('web/images/81590.png')"
                                alt=""
                                class="relative mt-0.5 h-10 w-10  rounded-full  sm:h-11 sm:w-11 md:h-11 md:w-11"
                            />
                            <img
                                :src="asset('web/images/3961.png')"
                                alt=""
                                class="relative right-2  h-10 w-10  rounded-full border-[3px] border-white  sm:h-11 sm:w-11 md:h-12 md:w-12"
                            />
                            <img
                                :src="asset('web/images/13176.png')"
                                alt=""
                                class="relative right-5  h-10 w-10  rounded-full border-[3px] border-white   sm:h-11 sm:w-11 md:h-12 md:w-12"
                            />
                        </div>
                        <div
                            class="flex items-center bg-light-blue pl-3 md:pl-5  pr-3 md:pr-8 py-2 md:py-3 rounded-full -ml-10 relative">
                            <svg width="19" height="25" viewBox="0 0 19 25" fill="none" class=" mr-1 md:mr-3"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.73906 13.9286L7.77813 10.5357L5.04688 8.33333H8.43125L9.5 5L10.5687 8.33333H13.9531L11.1922 10.5357L12.2312 13.9286L9.5 11.8155L6.73906 13.9286ZM2.375 25V15.8036C1.62292 14.9702 1.03906 14.0179 0.623438 12.9464C0.207813 11.875 0 10.7341 0 9.52381C0 6.86508 0.920312 4.61309 2.76094 2.76786C4.60156 0.922619 6.84792 0 9.5 0C12.1521 0 14.3984 0.922619 16.2391 2.76786C18.0797 4.61309 19 6.86508 19 9.52381C19 10.7341 18.7922 11.875 18.3766 12.9464C17.9609 14.0179 17.3771 14.9702 16.625 15.8036V25L9.5 22.619L2.375 25ZM9.5 16.6667C11.4792 16.6667 13.1615 15.9722 14.5469 14.5833C15.9323 13.1944 16.625 11.5079 16.625 9.52381C16.625 7.53968 15.9323 5.85317 14.5469 4.46429C13.1615 3.0754 11.4792 2.38095 9.5 2.38095C7.52083 2.38095 5.83854 3.0754 4.45312 4.46429C3.06771 5.85317 2.375 7.53968 2.375 9.52381C2.375 11.5079 3.06771 13.1944 4.45312 14.5833C5.83854 15.9722 7.52083 16.6667 9.5 16.6667ZM4.75 21.4583L9.5 20.2381L14.25 21.4583V17.7679C13.5573 18.1647 12.81 18.4774 12.008 18.706C11.206 18.9345 10.37 19.0484 9.5 19.0476C8.62996 19.0468 7.79356 18.9325 6.99081 18.7048C6.18806 18.477 5.44112 18.1651 4.75 17.769V21.4583Z"
                                    fill="#237CCA" />
                            </svg>
                            <span class=" relative z-40 text-blue text-xsmall md:text-small   ">30,000+ Active Premium users</span>
                        </div>
                    </div>

                    <!-- Premium Account Content -->
                    <div class="bg-white">
                        <!-- Header Section -->
                        <div class="text-center mb-2">
                            <h2
                                class="font-medium text-large md:text-xlarge lg:2xlarge pt-2 md:pt-0 text-black-dark mb-1 ">
                                More trust & visibility with a Premium Account
                            </h2>
                            <p v-if="!isMobile" class=" text-small md:text-nsmall lg:text-nlarge font-medium text-black-light">
                                Everything you need to meet people and stay connected!
                            </p>
                            <p v-if="isMobile" class=" text-small w-80 mx-auto   text-pcity">
                                Upgrade to a premium Account to see new ads before others!
                            </p>
                        </div>

                        <!-- Duration Selection -->
                        <DurationSelector v-model="selectedDuration" :duration-prices="durationPrices" />

                        <!-- Account Comparison Cards -->
                        <!-- Mobile Version -->
                        <AccountComparisonCardsMobile
                            v-if="isMobile"
                            :free-account-features="freeAccountFeatures"
                            :premium-features="premiumFeatures"
                            :current-price="currentPrice"
                            :duration-value="currentDurationValue ?? undefined"
                            :duration-type="currentDurationType ?? undefined"
                            :free-subscription-features="freeSubscription?.features"
                            :premium-subscription-features="premiumSubscriptions[0]?.features"
                            :subscription-id="currentSubscription?.id"
                            :price="currentPrice"
                            :currency="defaultCurrency" />

                        <!-- Desktop/Tablet Version -->
                        <AccountComparisonCards
                            v-if="!isMobile"
                            :free-account-features="freeAccountFeatures"
                            :premium-features="premiumFeatures"
                            :current-price="currentPrice"
                            :duration-value="currentDurationValue ?? undefined"
                            :duration-type="currentDurationType ?? undefined"
                            :free-subscription-features="freeSubscription?.features"
                            :premium-subscription-features="premiumSubscriptions[0]?.features"
                            :subscription-id="currentSubscription?.id"
                            :price="currentPrice"
                            :currency="defaultCurrency" />

                        <!-- Detailed Comparison Table -->
                        <ComparisonTable
                            :comparison-features="comparisonFeatures"
                            :current-price="currentPrice"
                            :default-currency="defaultCurrency"
                            :duration-value="currentDurationValue ?? undefined"
                            :duration-type="currentDurationType ?? undefined"
                            :subscription-id="currentSubscription?.id"
                            :currency="defaultCurrency" />
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
