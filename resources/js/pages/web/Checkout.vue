<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { useRoute } from '@/composables/useRoute';
import ContactInfoStep from '@/components/web/checkout/ContactInfoStep.vue';
import AddressStep from '@/components/web/checkout/AddressStep.vue';
import PaymentMethodStep from '@/components/web/checkout/PaymentMethodStep.vue';
import CompleteOrderStep from '@/components/web/checkout/CompleteOrderStep.vue';

const { route } = useRoute();

interface Props {
    cartItems?: Array<{
        id: number;
        title: string;
        description: string;
        price: number;
    }>;
    total?: number;
    currency?: string;
    emirates?: Array<{
        id: number;
        name: string;
        iso_code: string;
    }>;
    countries?: Array<{
        id: number;
        name: string;
        iso_code: string;
    }>;
    existingAddresses?: Array<{
        id: number;
        company?: string;
        firstName: string;
        lastName: string;
        street: string;
        postcode: string;
        city: string;
        emirate?: string;
        country: string;
    }>;
}

const props = defineProps<Props>();

const currentStep = ref(1);
const totalSteps = 4;

const cartItems = computed(() => props.cartItems || []);
const total = computed(() => props.total || 0);
const currency = computed(() => props.currency || 'AED');

const checkoutData = ref({
    contactInfo: {},
    addressInfo: {},
    paymentMethod: '',
});

const orderSummary = computed(() => {
    if (!props.cartItems || props.cartItems.length === 0) return null;
    
    return {
        items: props.cartItems.map(item => ({
            title: item.title,
            description: item.description,
            price: item.price,
        })),
        subtotal: props.total || 0,
        total: props.total || 0,
        currency: props.currency || 'AED',
    };
});

const handleContactInfoUpdate = (data: Record<string, any>) => {
    // Split contact and address data
    const { companyName, firstName, lastName, ...addressData } = data;
    checkoutData.value.contactInfo = { companyName, firstName, lastName };
    // Also update address info if provided in step 1
    if (Object.keys(addressData).length > 0) {
        checkoutData.value.addressInfo = { ...checkoutData.value.addressInfo, ...addressData };
    }
};

const handleAddressUpdate = (data: Record<string, any>) => {
    checkoutData.value.addressInfo = data;
};

const handlePaymentMethodUpdate = (data: Record<string, any>) => {
    checkoutData.value.paymentMethod = data.paymentMethod || '';
};

const handleDeleteAddress = (addressId: number) => {
    // TODO: Implement delete address API call
    console.log('Delete address:', addressId);
};

const nextStep = () => {
    if (currentStep.value < totalSteps) {
        currentStep.value++;
    }
};

const prevStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--;
    }
};

const stepTitles = [
    'Contact Information',
    'Billing Address',
    'Payment Method',
    'Complete Order',
];
</script>

<template>
    <Head title="Checkout - Bylaa" />
    <WebLayout :show-navbar="false" :show-search="false" :box="false" main-class="bg-white">
        <div class="min-h-screen">
            <!-- Page Header with Gradient Background -->
            <div class="bg-gradient-to-r from-[#0ACF831A] to-[#A259FF1A] py-4">
                <div class="max-w-4xl mx-auto text-center px-4">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">Complete your purchase</h1>
                    <Link :href="route('home')" class="text-sm md:text-base text-gray-500 hover:text-gray-700 transition-colors inline-block">
                        Continue Shopping
                    </Link>
                </div>
            </div>

            <!-- Step Indicator -->
            <div class="max-w-4xl mx-auto py-6">
                <div class="flex items-center justify-between">
                    <div
                        v-for="(title, index) in stepTitles"
                        :key="index"
                        class="flex items-center flex-1"
                    >
                        <div class="flex items-center">
                            <div
                                :class="[
                                    'w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold',
                                    currentStep > index + 1
                                        ? 'bg-green-600 text-white'
                                        : currentStep === index + 1
                                        ? 'bg-green-600 text-white'
                                        : 'bg-gray-200 text-gray-600'
                                ]"
                            >
                                <span v-if="currentStep > index + 1">✓</span>
                                <span v-else>{{ index + 1 }}</span>
                            </div>
                            <span
                                :class="[
                                    'ml-2 text-sm font-medium hidden md:block',
                                    currentStep >= index + 1 ? 'text-gray-900' : 'text-gray-400'
                                ]"
                            >
                                {{ title }}
                            </span>
                        </div>
                        <div
                            v-if="index < stepTitles.length - 1"
                            :class="[
                                'flex-1 h-0.5 mx-4',
                                currentStep > index + 1 ? 'bg-green-600' : 'bg-gray-200'
                            ]"
                        ></div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="pb-12 px-4">
                <!-- Step 1: Contact Info -->
                <ContactInfoStep
                    v-if="currentStep === 1"
                    :form-data="checkoutData.contactInfo"
                    :emirates="emirates || []"
                    :countries="countries || []"
                    @update:form-data="handleContactInfoUpdate"
                    @next="nextStep"
                />

                <!-- Step 2: Address -->
                <AddressStep
                    v-if="currentStep === 2"
                    :form-data="checkoutData.addressInfo"
                    :existing-addresses="existingAddresses || []"
                    :emirates="emirates || []"
                    :countries="countries || []"
                    @update:form-data="handleAddressUpdate"
                    @next="nextStep"
                    @back="prevStep"
                    @delete-address="handleDeleteAddress"
                />

                <!-- Step 3: Payment Method -->
                <PaymentMethodStep
                    v-if="currentStep === 3"
                    :form-data="{ paymentMethod: checkoutData.paymentMethod }"
                    :cart-items="cartItems"
                    :total="total"
                    :currency="currency"
                    :address-info="checkoutData.addressInfo as any"
                    @update:form-data="handlePaymentMethodUpdate"
                    @next="nextStep"
                    @back="prevStep"
                    @change-address="prevStep"
                />

                <!-- Step 4: Complete Order -->
                <CompleteOrderStep
                    v-if="currentStep === 4 && orderSummary"
                    :order-summary="orderSummary"
                    :contact-info="checkoutData.contactInfo as any"
                    :address-info="checkoutData.addressInfo as any"
                    :payment-method="checkoutData.paymentMethod"
                />
            </div>
        </div>
    </WebLayout>
</template>
