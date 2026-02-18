<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';

interface Props {
    freeAccountFeatures: string[];
    premiumFeatures: string[];
    currentPrice: number;
    durationValue?: number;
    durationType?: string;
    freeSubscriptionFeatures?: Array<{ id: number; title: string; fav_ico: string | null; sort_order: number }>;
    premiumSubscriptionFeatures?: Array<{ id: number; title: string; fav_ico: string | null; sort_order: number }>;
    /** When set, "Get Started" adds this subscription to cart then redirects to cart */
    subscriptionId?: number;
    /** Price for the subscription (required when subscriptionId is set) */
    price?: number;
    /** Currency code (optional, uses default from page when not set) */
    currency?: string;
}

const props = defineProps<Props>();
const { route } = useRoute();
const page = usePage();
const { toast } = useSweetAlert();
const defaultCurrency = computed(() => (page.props as any).defaultCurrency || 'AED');
const currency = computed(() => props.currency || defaultCurrency.value);


const addingToCart = ref(false);

const addSubscriptionToCart = () => {
    if (props.subscriptionId == null || props.price == null || props.price < 0) {
        router.visit(route('cart'));
        return;
    }
    addingToCart.value = true;
    router.post(route('cart.add-subscription'), {
        subscription_id: props.subscriptionId,
        price: props.price,
        currency: currency.value,
    }, {
        preserveScroll: false,
        onFinish: () => { addingToCart.value = false; },
        onError: (errors) => {
            const msg = (errors as Record<string, string>)?.cart ?? '';
            if (msg && /already.*active.*subscription/i.test(msg)) {
                toast('You already have an active subscription.', 'error');
            }
        },
    });
};

// Show toast when page loads with active-subscription error (e.g. after redirect back)
watch(
    () => (page.props as any).errors?.cart,
    (cartError) => {
        if (cartError && /already.*active.*subscription/i.test(String(cartError))) {
            toast('You already have an active subscription.', 'error');
        }
    },
    { immediate: true },
);

// Format price display for mobile (large bold number)
const formatPriceDisplay = (amount: number) => {
    return amount.toFixed(2);
};

// Format duration text for mobile
const formatDurationText = () => {
    if (!props.durationValue || !props.durationType) return '/month';
    // For mobile, show simplified format: "/month" or "/per 3 months" etc.
    if (props.durationValue === 1 && props.durationType === 'month') {
        return '/month';
    }
    return `/ per ${props.durationValue} ${props.durationType}${props.durationValue > 1 ? 's' : ''}`;
};

// Mobile-specific feature lists matching the image exactly
const mobilePremiumFeatures = [
    'Unlimited chats per day',
    'Unlimited Sneak&Pic(s)',
    '15 images per ad',
    'Verify your account',
    'Unlimited chats history',
    'Instant notifications'
];

const mobileFreeFeatures = [
    'Up to 5 chats per day',
    '5 images per ad',
    '1 featured post'
];
</script>

<template>
    <div class="flex flex-col gap-4 mb-4">
        <!-- Premium Card (Top) -->
        <div class="relative border border-dark-green rounded-xl px-4 py-2 bg-white">
            <!-- Recommended Badge -->
            <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                <span class="bg-linear-to-r from-[#FF8D14] to-[#FFCD62] text-white text-xsmall font-medium px-3 py-0.5 rounded-full">
                    Recommended
                </span>
            </div>

            <!-- Premium Title -->
            <h3 class="text-large font-medium text-black-light mb-1 mt-2">Premium</h3>
            <p class="text-xsmall text-gray-light mb-2">Best for getting noticed.</p>

            <!-- Price Display -->
            <div class="mb-3">
                <span class="text-small text-black-light">{{ defaultCurrency }}</span>
                <span class="text-xlarge font-semibold text-black-light ml-1">{{ formatPriceDisplay(currentPrice) }}</span>
                <span class="text-xsmall text-gray-light ml-1">{{ formatDurationText() }}</span>
            </div>



            <!-- Features List -->
            <div class="space-y-4 mb-4">
                <div v-for="(featureTitle, index) in mobilePremiumFeatures" :key="index"
                    class="flex items-center gap-2 text-xsmall text-gray-light">
                    <!-- Green Check Circle Icon -->
                    <svg width="18" height="18" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0">
                        <path
                            d="M9.243 15.3141L5 11.0701L6.414 9.65615L9.243 12.4841L14.899 6.82715L16.314 8.24215L9.243 15.3141Z"
                            fill="#11A96F" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M0 11C0 4.925 4.925 0 11 0C17.075 0 22 4.925 22 11C22 17.075 17.075 22 11 22C4.925 22 0 17.075 0 11ZM11 20C9.8181 20 8.64778 19.7672 7.55585 19.3149C6.46392 18.8626 5.47177 18.1997 4.63604 17.364C3.80031 16.5282 3.13738 15.5361 2.68508 14.4442C2.23279 13.3522 2 12.1819 2 11C2 9.8181 2.23279 8.64778 2.68508 7.55585C3.13738 6.46392 3.80031 5.47177 4.63604 4.63604C5.47177 3.80031 6.46392 3.13738 7.55585 2.68508C8.64778 2.23279 9.8181 2 11 2C13.3869 2 15.6761 2.94821 17.364 4.63604C19.0518 6.32387 20 8.61305 20 11C20 13.3869 19.0518 15.6761 17.364 17.364C15.6761 19.0518 13.3869 20 11 20Z"
                            fill="#11A96F" />
                    </svg>
                    <span>{{ featureTitle }}</span>
                </div>
            </div>
             <!-- Get Premium Button -->
             <button
                v-if="subscriptionId != null && price != null"
                type="button"
                :disabled="addingToCart"
                @click="addSubscriptionToCart"
                class="w-full py-2 px-4 rounded-lg text-normal text-white font-medium bgc-dark-green transition-colors mb-4 disabled:opacity-70">
                {{ addingToCart ? 'Adding…' : 'Get Premium' }}
            </button>
            <Link v-else :href="route('cart')"
                class="w-full py-2 px-4 rounded-lg text-normal text-white font-medium bg-dark-green transition-colors mb-4 inline-block text-center">
                Get Premium
            </Link>
        </div>

        <!-- Free Account Card (Bottom) -->
        <div class="border border-dark-green rounded-xl px-4 py-2 bg-white">
            <!-- Free Account Title -->
            <h3 class="text-large font-medium text-black-light mb-1">Free Account</h3>
            <p class="text-xsmall text-gray-light mb-2">Explore basic features.</p>

            <!-- Price Display -->
            <div class="mb-3">
                <span class="text-small text-black-light">{{ defaultCurrency }}</span>
                <span class="text-xlarge font-semibold text-black-light ml-1">0.00</span>
                <span class="text-xsmall text-gray-light ml-1">/month</span>
            </div>

            <!-- Features List -->
            <div class="space-y-4 mb-4">
                <div v-for="(featureTitle, index) in mobileFreeFeatures" :key="index"
                    class="flex items-center gap-2 text-xsmall text-gray-light">
                    <!-- Green Check Circle Icon -->
                    <svg width="18" height="18" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0">
                        <path
                            d="M9.243 15.3141L5 11.0701L6.414 9.65615L9.243 12.4841L14.899 6.82715L16.314 8.24215L9.243 15.3141Z"
                            fill="#11A96F" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M0 11C0 4.925 4.925 0 11 0C17.075 0 22 4.925 22 11C22 17.075 17.075 22 11 22C4.925 22 0 17.075 0 11ZM11 20C9.8181 20 8.64778 19.7672 7.55585 19.3149C6.46392 18.8626 5.47177 18.1997 4.63604 17.364C3.80031 16.5282 3.13738 15.5361 2.68508 14.4442C2.23279 13.3522 2 12.1819 2 11C2 9.8181 2.23279 8.64778 2.68508 7.55585C3.13738 6.46392 3.80031 5.47177 4.63604 4.63604C5.47177 3.80031 6.46392 3.13738 7.55585 2.68508C8.64778 2.23279 9.8181 2 11 2C13.3869 2 15.6761 2.94821 17.364 4.63604C19.0518 6.32387 20 8.61305 20 11C20 13.3869 19.0518 15.6761 17.364 17.364C15.6761 19.0518 13.3869 20 11 20Z"
                            fill="#11A96F" />
                    </svg>
                    <span>{{ featureTitle }}</span>
                </div>
            </div>
             <!-- Continue FREE Button -->
             <button
                type="button"
                class="w-full py-2 px-4 border border-gray-normal rounded-lg text-normal text-pcity  bg-white hover:bg-gray-50 transition-colors mb-4">
                Continue FREE
            </button>
        </div>
    </div>
</template>

