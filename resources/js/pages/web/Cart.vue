<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';
import AdProductAccount from '@/components/web/AdProductAccount.vue';
import {useDeviceDetection} from '@/composables/useDeviceDetection';

const { route } = useRoute();
const { isMobile } = useDeviceDetection();

const noImageUrl = asset('assets/images/no-image-available.jpg');

interface AdPackageItem {
    id: number;
    type: 'top' | 'pole' | 'gallery';
    title: string;
    duration?: string;
    price: number;
    option_id?: number;
    remove_package_id?: number;
}

interface CartItem {
    id: number;
    type?: 'ad_package' | 'subscription';
    title: string;
    description: string;
    price: number;
    currency: string;
    icon?: string;
    ad_package_batch_id?: string;
    ad_id?: number;
    product?: {
        title: string;
        image: string;
        description?: string | null;
        locationCity?: string | null;
    };
    packages?: AdPackageItem[];
}

const props = defineProps<{
    cartItems?: CartItem[];
    total?: number;
    currency?: string;
    defaultCurrency?: string;
}>();

const cartItems = computed(() => props.cartItems || []);
const total = computed(() => props.total || 0);
const currency = computed(() => props.currency || props.defaultCurrency || 'AED');

const formatPrice = (price: number) => {
    return `${currency.value} ${price.toFixed(2)}`;
};

const removeItem = (itemId: number) => {
    router.post(route('cart.remove'), { cart_id: itemId }, { preserveScroll: true });
};

/** Remove a single package from an ad-package cart item (only for selection-based items with ad_id). */
const removePackage = (item: CartItem, pkg: AdPackageItem) => {
    const packageId = pkg.remove_package_id ?? pkg.id;
    const payload: Record<string, number | string> = {
        cart_id: item.id,
        package_id: packageId,
    };
    if (pkg.option_id != null) {
        payload.option_id = pkg.option_id;
    }
    router.post(route('cart.remove-package'), payload, { preserveScroll: true });
};

const emptyCart = () => {
    router.post(route('cart.empty'), {}, { preserveScroll: true });
};

/** Cart items that have ad + packages data for AdProductAccount block */
const adPackageCartItems = computed(() =>
    (props.cartItems || [])
        .filter(
            (item: CartItem) => item.type === 'ad_package' && item.product && item.packages && item.packages.length > 0
        )
        .map((item: CartItem) => ({
            ...item,
            product: {
                title: item.product!.title,
                image: item.product!.image && String(item.product!.image).trim() !== ''
                    ? item.product!.image
                    : noImageUrl,
                description: item.product!.description ?? null,
                locationCity: item.product!.locationCity ?? null,
            },
        }))
);

/** Subscription (upgrade) cart items – shown with card design (title, description, premium icon, price, remove) */
const subscriptionCartItems = computed(() =>
    (props.cartItems || []).filter((item: CartItem) => item.type === 'subscription')
);
</script>

<template>

    <Head title="Shopping Cart - Bylaa" />
    <WebLayout
        :show-navbar="false"
        :show-search="false"
        main-class="bg-white"
        :box="false"
        full-width
    >
        <!-- Full-bleed gradient: requires fullWidth shell on WebLayout (avoids w-screen horizontal overflow) -->
            <div
                v-if="!isMobile"
                class="w-full bg-gradient-to-r from-[#0ACF831A] to-[#A259FF1A] py-4"
            >
                <div class="container mx-auto px-4 text-center lg:px-18">
                    <h1 class="text-xlarge font-medium text-black-light">Complete your purchase</h1>
                    <Link :href="route('home')" class="text-normal text-gray-normal transition-colors inline-block">
                        Continue Shopping
                    </Link>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="py-8 px-4">

                <!-- Mobile Header -->
                <div v-if="isMobile" class="mb-4">
                    <!-- Continue Shopping Label -->
                    <div class="mb-2">
                        <Link :href="route('home')" class="text-small text-gray-normal transition-colors">
                            Continue Shopping
                        </Link>
                    </div>

                    <!-- Shopping Cart Input Field -->
                    <div class="relative">
                        <div class="bgc-lighter-gray rounded-lg px-2 py-2.5 flex items-center justify-between">
                            <span class="text-normal text-black-dark">Shopping cart</span>
                            <button
                                @click="emptyCart"
                                type="button"
                                class="w-5 h-5 flex items-center justify-center rounded-full bg-gray-400/50  transition-colors focus:outline-none"
                                aria-label="Clear cart">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Shopping Cart Card -->
                <div  class="max-w-3xl mx-auto bg-white rounded-sm  md:border border-gray-normal overflow-hidden">
                    <!-- Cart Header -->
                    <div v-if="!isMobile" class="flex items-center justify-between px-4 py-2.5  bg-premium-column">
                        <h2 class="text-normal xxl:text-nlarge font-medium text-black-light">Shopping cart</h2>

                    </div>

                    <!-- Cart Items: ad_package → AdProductAccount design -->
                    <div v-if="adPackageCartItems.length > 0" class="md:px-8 md:pt-4 space-y-6">
                        <AdProductAccount v-for="item in adPackageCartItems" :key="item.id" :product="item.product!"
                            :packages="item.packages!" :currency="item.currency || currency"
                            :on-remove-package="item.ad_id ? (pkg) => removePackage(item, pkg) : undefined" />
                    </div>

                    <!-- Subscription (upgrade) items → card design with premium icon -->
                    <div v-if="subscriptionCartItems.length > 0" class="md:px-8 pt-4"
                        :class="{ 'mt-4': adPackageCartItems.length > 0 }">
                        <div v-for="item in subscriptionCartItems" :key="item.id"
                            class="bg-premium-column p-2 mb-6 last:mb-0">
                            <h3 class="text-normal text-black-light mb-2">{{ item.title }}</h3>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div
                                        class="w-7 h-7 flex items-center justify-center rounded-full bgc-blue shrink-0 shadow-sm">
                                        <svg width="13" height="17" viewBox="0 0 13 17" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M4.61094 9.47143L5.32188 7.16429L3.45312 5.66667H5.76875L6.5 3.4L7.23125 5.66667H9.54688L7.65781 7.16429L8.36875 9.47143L6.5 8.03452L4.61094 9.47143ZM1.625 17V10.7464C1.11042 10.1798 0.710938 9.53214 0.426563 8.80357C0.142188 8.075 0 7.29921 0 6.47619C0 4.66825 0.629687 3.1369 1.88906 1.88214C3.14844 0.627381 4.68542 0 6.5 0C8.31458 0 9.85156 0.627381 11.1109 1.88214C12.3703 3.1369 13 4.66825 13 6.47619C13 7.29921 12.8578 8.075 12.5734 8.80357C12.2891 9.53214 11.8896 10.1798 11.375 10.7464V17L6.5 15.381L1.625 17ZM6.5 11.3333C7.85417 11.3333 9.00521 10.8611 9.95312 9.91667C10.901 8.97222 11.375 7.8254 11.375 6.47619C11.375 5.12698 10.901 3.98016 9.95312 3.03571C9.00521 2.09127 7.85417 1.61905 6.5 1.61905C5.14583 1.61905 3.99479 2.09127 3.04688 3.03571C2.09896 3.98016 1.625 5.12698 1.625 6.47619C1.625 7.8254 2.09896 8.97222 3.04688 9.91667C3.99479 10.8611 5.14583 11.3333 6.5 11.3333ZM3.25 14.5917L6.5 13.7619L9.75 14.5917V12.0821C9.27604 12.352 8.76471 12.5646 8.216 12.72C7.66729 12.8755 7.09529 12.9529 6.5 12.9524C5.90471 12.9518 5.33244 12.8741 4.78319 12.7192C4.23394 12.5643 3.72288 12.3523 3.25 12.083V14.5917Z"
                                                fill="white" />
                                        </svg>
                                    </div>
                                    <p class="text-nsmall text-gray-normal">{{ item.description }}</p>
                                </div>
                                <div class="flex items-center space-x-3 ml-6">
                                    <span class="text-normal font-medium text-black-light whitespace-nowrap">{{
                                        formatPrice(item.price) }}</span>
                                    <button @click="removeItem(item.id)"
                                        class="w-6 h-6 flex items-center justify-center rounded-full bgc-gray-dark transition-colors focus:outline-none focus:ring-1 focus:ring-gray-300 focus:ring-offset-2"
                                        aria-label="Remove item">
                                        <svg class="w-5 h-5 text-black-light" fill="none" stroke="white" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Empty Cart Message -->
                    <div v-if="cartItems.length === 0" class="px-6 py-16 text-center">
                        <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <p class="text-gray-500 text-lg mb-4">Your cart is empty</p>
                        <Link :href="route('home')" class="inline-block text-blue font-medium transition-colors">
                            Continue Shopping
                        </Link>
                    </div>

                    <!-- Cart Footer -->
                    <div v-if="cartItems.length > 0" class="md:p-4 ">
                        <!-- Total -->
                        <div class="flex items-start justify-between mt-2 md:mt-0 mb-5 md:px-8">
                            <span class="text-normal xxl:text-large font-medium text-black-light">Total:</span>
                            <div class="text-right">
                                <span class="text-normal xxl:text-large font-medium text-blue">{{ formatPrice(total) }}</span>
                                <p class="text-xxsmall text-gray-dark  ">Additional taxes may apply.</p>
                            </div>
                        </div>

                        <!-- Empty Cart Button -->
                        <div class="flex items-center justify-center md:justify-end  px-8 ">
                            <button @click="emptyCart"
                                class=" w-full md:w-auto px-2 py-2.5 md:py-1.5 border border-[#DBE6F0] md:border-[#1ABCFE] text-small xxl:text-nsmall text-gray-600 md:text-[#1ABCFE] font-medium  rounded-lg md:rounded-sm  transition-all focus:outline-none focus:ring-1 focus:ring-blue-500 focus:ring-offset-2">
                                Empty shopping cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Go to Checkout Button -->
                <div v-if="cartItems.length > 0" class="max-w-3xl mx-auto mt-8 mb-8 md:mb-0 text-center">
                    <Link :href="route('checkout')"
                        class="inline-block w-full md:w-auto px-16 py-2.5 bg-[#FF7262] md:bg-[#0BC47D]  text-white  rounded-lg md:rounded-md transition-all focus:outline-none focus:ring-1 focus:ring-green-500 focus:ring-offset-2">
                        Go to checkout
                    </Link>
                </div>
            </div>
    </WebLayout>
</template>
