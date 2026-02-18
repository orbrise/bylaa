<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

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
const { isMobile } = useDeviceDetection(768);
const defaultCurrency = computed(() => (page.props as any).defaultCurrency || 'AED');
const currency = computed(() => props.currency || defaultCurrency.value);

const formatCurrency = (amount: number) => {
    return `${defaultCurrency.value} ${amount.toFixed(2)}`;
};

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
</script>

<template>
    <div v-if="!isMobile" class="flex  flex-col-reverse  md:flex-row justify-between lg:justify-center mx-auto  gap-6 md:gap-7 lg:gap-10 mb-4">
        <!-- Free Account -->
        <div class="border border-gray-200 rounded-lg px-6 py-3 bg-white w-full md:w-72 lg:w-80 mx-auto  lg:mx-0  ">
            <h3 class="  text-large  md:text-large font-medium text-black-light mb-1">Free Account</h3>
            <p class=" text-xsmall  md:text-nsmall text-gray-light mb-1">Explore basic features</p>
            <div class=" text-xlarge md:text-xlarge font-semibold text-black-light ">
                {{ formatCurrency(0) }} <span class="  text-xsmall md:text-small  text-gray-light">Forever</span>
            </div>
            <button
                class="w-full  py-1.5  px-2 border-2 border-gray-300 rounded-lg  text-normal md:text-large text-black-light font-medium hover:bg-gray-50 transition-colors mb-4">
                Get Started
            </button>
            <div class="space-y-2 mb-4">
                <p class=" text-normal text-black-light mb-2">What you get:</p>
                <div v-for="(feature, index) in (freeSubscriptionFeatures || freeAccountFeatures.map(title => ({ id: index, title, fav_ico: null, sort_order: index })))" :key="feature.id || index"
                    class="flex items-center  gap-1 md:gap-2 text-xsmall  md:text-nsmall text-gray-light">
                    <div v-if="feature.fav_ico" class="w-[18px] h-[18px] flex-shrink-0" v-html="feature.fav_ico"></div>
                    <svg v-else width="18" height="18" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M9.243 15.3141L5 11.0701L6.414 9.65615L9.243 12.4841L14.899 6.82715L16.314 8.24215L9.243 15.3141Z"
                            fill="#11A96F" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M0 11C0 4.925 4.925 0 11 0C17.075 0 22 4.925 22 11C22 17.075 17.075 22 11 22C4.925 22 0 17.075 0 11ZM11 20C9.8181 20 8.64778 19.7672 7.55585 19.3149C6.46392 18.8626 5.47177 18.1997 4.63604 17.364C3.80031 16.5282 3.13738 15.5361 2.68508 14.4442C2.23279 13.3522 2 12.1819 2 11C2 9.8181 2.23279 8.64778 2.68508 7.55585C3.13738 6.46392 3.80031 5.47177 4.63604 4.63604C5.47177 3.80031 6.46392 3.13738 7.55585 2.68508C8.64778 2.23279 9.8181 2 11 2C13.3869 2 15.6761 2.94821 17.364 4.63604C19.0518 6.32387 20 8.61305 20 11C20 13.3869 19.0518 15.6761 17.364 17.364C15.6761 19.0518 13.3869 20 11 20Z"
                            fill="#11A96F" />
                    </svg>

                    <span>{{ feature.title || feature }}</span>
                </div>
            </div>
            <button href="#" class=" text-xsmall md:text-small text-blue hover:underline pt-17 ">View all
                benefit</button>
        </div>

        <!-- Premium Account -->
        <div class="border border-gray-200 rounded-lg px-6 py-3  w-full md:w-72 lg:w-80 mx-auto lg:mx-0">
            <h3 class=" text-large  md:text-large font-medium text-black-light mb-1">Premium</h3>
            <p class="text-xsmall  md:text-nsmall text-gray-light mb-1">Best for getting noticed</p>
            <div class="text-xlarge md:text-xlarge font-semibold text-black-light ">
                {{ formatCurrency(currentPrice) }} <span class="text-xsmall md:text-small text-gray-light" v-if="durationValue && durationType">/ per {{ durationValue }} {{ durationType }}{{ durationValue > 1 ? 's' : '' }}</span>
            </div>
            <button
                v-if="subscriptionId != null && price != null"
                type="button"
                :disabled="addingToCart"
                @click="addSubscriptionToCart"
                class="w-full py-1.5 px-2 rounded-lg text-normal md:text-large text-white font-medium bgc-blue transition-colors mb-4 inline-block text-center disabled:opacity-70">
                {{ addingToCart ? 'Adding…' : 'Get Started' }}
            </button>
            <Link v-else :href="route('cart')"
                class="w-full py-1.5 px-2 rounded-lg text-normal md:text-large text-white font-medium bgc-blue transition-colors mb-4 inline-block text-center">
                Get Started
            </Link>
            <div class="space-y-2 mb-4">
                <p class="text-normal  text-black-light mb-2">All free benefits, plus:</p>
                <div v-for="(feature, index) in (premiumSubscriptionFeatures || premiumFeatures.map(title => ({ id: index, title, fav_ico: null, sort_order: index })))" :key="feature.id || index"
                    class="flex items-center gap-1 md:gap-2 text-xsmall  md:text-nsmall text-gray-light">
                    <div v-if="feature.fav_ico" class="w-[20px] h-[20px] flex-shrink-0" v-html="feature.fav_ico"></div>
                    <svg v-else width="20" height="20" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M9.243 15.3141L5 11.0701L6.414 9.65615L9.243 12.4841L14.899 6.82715L16.314 8.24215L9.243 15.3141Z"
                            fill="#11A96F" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M0 11C0 4.925 4.925 0 11 0C17.075 0 22 4.925 22 11C22 17.075 17.075 22 11 22C4.925 22 0 17.075 0 11ZM11 20C9.8181 20 8.64778 19.7672 7.55585 19.3149C6.46392 18.8626 5.47177 18.1997 4.63604 17.364C3.80031 16.5282 3.13738 15.5361 2.68508 14.4442C2.23279 13.3522 2 12.1819 2 11C2 9.8181 2.23279 8.64778 2.68508 7.55585C3.13738 6.46392 3.80031 5.47177 4.63604 4.63604C5.47177 3.80031 6.46392 3.13738 7.55585 2.68508C8.64778 2.23279 9.8181 2 11 2C13.3869 2 15.6761 2.94821 17.364 4.63604C19.0518 6.32387 20 8.61305 20 11C20 13.3869 19.0518 15.6761 17.364 17.364C15.6761 19.0518 13.3869 20 11 20Z"
                            fill="#11A96F" />
                    </svg>

                    <span>{{ feature.title || feature }}</span>
                </div>
            </div>
            <a href="#" class="text-xsmall md:text-small text-blue hover:underline">View all benefit</a>
        </div>
    </div>
</template>
