<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface OrderSummary {
    items: Array<{
        title: string;
        description: string;
        price: number;
    }>;
    subtotal: number;
    tax?: number;
    total: number;
    currency: string;
}

interface ContactInfo {
    firstName: string;
    lastName: string;
    companyName?: string;
}

interface AddressInfo {
    street: string;
    postcode: string;
    city: string;
    emirate?: string;
    country: string;
}

interface Props {
    orderSummary?: OrderSummary;
    contactInfo?: ContactInfo;
    addressInfo?: AddressInfo;
    paymentMethod?: string;
}

const props = defineProps<Props>();

const formatPrice = (price: number) => {
    const currency = props.orderSummary?.currency || 'AED';
    return `${currency} ${price.toFixed(2)}`;
};

const isOrderComplete = computed(() => {
    return props.orderSummary && props.contactInfo && props.addressInfo && props.paymentMethod;
});
</script>

<template>
    <div class="max-w-4xl mx-auto">
        <!-- Success Message -->
        <div v-if="isOrderComplete" class="bg-white rounded-xl border border-gray-200 p-4 md:p-8 mb-6">
            <div class="text-center">
                <div class="w-20 h-20 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 class="text-2xl font-semibold text-black-light mb-1">Order Complete!</h2>
                <p class="text-gray-light mb-6">Thank you for your purchase. Your order has been successfully placed.
                </p>
            </div>
        </div>

        <!-- Order Summary -->
        <div v-if="orderSummary" class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 mb-6">
            <h3 class="text-xl font-medium text-black-light mb-4">Order Summary</h3>

            <div class="space-y-4 mb-6">
                <div v-for="(item, index) in orderSummary.items" :key="index"
                    class="flex justify-between py-2 border-b border-gray-100">
                    <div class="flex-1">
                        <p class="font-medium text-black-light">{{ item.title }}</p>
                        <p class="text-sm text-gray-light">{{ item.description }}</p>
                    </div>
                    <p class="font-semibold text-black-light ml-4">{{ formatPrice(item.price) }}</p>
                </div>
            </div>

            <div class="space-y-2 pt-4 border-t border-gray-200">
                <div class="flex justify-between text-black-light font-medium">
                    <span>Subtotal:</span>
                    <span>{{ formatPrice(orderSummary.subtotal) }}</span>
                </div>
                <div v-if="orderSummary.tax" class="flex justify-between text-gray-light">
                    <span>Tax:</span>
                    <span class="font-bold">{{ formatPrice(orderSummary.tax) }}</span>
                </div>
                <div class="flex justify-between text-lg font-semibold text-black-light pt-2">
                    <span>Total:</span>
                    <span class="text-green">{{ formatPrice(orderSummary.total) }}</span>
                </div>
            </div>
        </div>

        <!-- Contact & Address Info -->
        <div v-if="contactInfo || addressInfo" class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 mb-6">
            <h3 class="text-xl font-semibold text-black-light mb-4">Delivery Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Contact Info -->
                <div v-if="contactInfo">
                    <h4 class="font-medium text-black-light mb-2">Contact</h4>
                    <p class="text-gray-light">{{ contactInfo.firstName }} {{ contactInfo.lastName }}</p>
                    <p v-if="contactInfo.companyName" class="text-gray-light">{{ contactInfo.companyName }}</p>
                </div>

                <!-- Address Info -->
                <div v-if="addressInfo">
                    <h4 class="font-medium text-black-light mb-2">Address</h4>
                    <p class="text-gray-light">{{ addressInfo.street }}</p>
                    <p class="text-gray-light">{{ addressInfo.city }}, {{ addressInfo.postcode }}</p>
                    <p v-if="addressInfo.emirate" class="text-gray-light">{{ addressInfo.emirate }}</p>
                    <p class="text-gray-light">{{ addressInfo.country }}</p>
                </div>
            </div>

            <!-- Payment Method -->
            <div v-if="paymentMethod" class="mt-6 pt-6 border-t border-gray-200">
                <h4 class="font-medium text-black-light mb-2">Payment Method</h4>
                <p class="text-gray-light capitalize">{{ paymentMethod.replace('_', ' ') }}</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="text-center">
            <Link :href="route('home')"
                class="inline-block px-15 py-3.5 bgc-green hover:bg-green-500/90 text-white font-medium rounded-md transition-all shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                Continue Shopping
            </Link>
        </div>
    </div>
</template>
