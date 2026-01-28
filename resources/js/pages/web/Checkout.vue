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
    adProduct?: {
        title: string;
        image: string;
        packages: Array<{
            id: number;
            title: string;
            price: number;
        }>;
    };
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

// Dummy ad product data for verification
const adProduct = computed(() => props.adProduct || {
    title: 'Iphone Airpod pro',
    image: '/assets/web/images/image 26.png',
    packages: [
        { id: 1, title: 'Top Ad', price: 190 },
        { id: 2, title: 'Pole Position', price: 290 },
        { id: 3, title: 'Gallery Ad', price: 190 }
    ]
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
                <div class="max-w-4xl mx-auto text-center">
                    <h1 class=" text-xlarge font-medium text-black-light ">Complete your purchase</h1>
                    <!-- <Link :href="route('home')" class="text-nlarge text-gray-normal transition-colors inline-block">
                        Continue Shopping
                    </Link> -->
                </div>
            </div>

            <!-- Step Indicator -->
            <div class="max-w-4xl mx-auto p-6 ">
                <div class="flex mx-auto items-center justify-between">
                    <div v-for="(title, index) in stepTitles" :key="index" class="flex items-center flex-1">
                        <div class="flex items-center">
                            <div :class="[
                                'w-7 h-7 rounded-full flex items-center justify-center text-sm ',
                                currentStep > index + 1
                                    ? 'bgc-green text-white'
                                    : currentStep === index + 1
                                        ? 'bgc-green text-white'
                                        : 'bg-gray-200 text-black-light'
                            ]">
                                <span v-if="currentStep > index + 1">✓</span>
                                <span v-else>{{ index + 1 }}</span>
                            </div>
                            <span :class="[
                                'ml-2 text-sm hidden md:block',
                                currentStep >= index + 1 ? 'text-gray-900' : 'text-gray-400'
                            ]">
                                {{ title }}
                            </span>
                        </div>
                        <div v-if="index < stepTitles.length - 1" :class="[
                            'flex-1 h-0.5 mx-4',
                            currentStep > index + 1 ? 'bg-green-600' : 'bg-gray-200'
                        ]"></div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="pb-12 px-4">
                <!-- Step 1: Contact Info -->
                <ContactInfoStep v-if="currentStep === 1" :form-data="checkoutData.contactInfo"
                    :emirates="emirates || []" :countries="countries || []" @update:form-data="handleContactInfoUpdate"
                    @next="nextStep" />

                <!-- Step 2: Address -->
                <AddressStep v-if="currentStep === 2" :form-data="checkoutData.addressInfo"
                    :existing-addresses="existingAddresses || []" :emirates="emirates || []"
                    :countries="countries || []" @update:form-data="handleAddressUpdate" @next="nextStep"
                    @back="prevStep" @delete-address="handleDeleteAddress" />

                <!-- Step 3: Payment Method -->
                <PaymentMethodStep v-if="currentStep === 3" :form-data="{ paymentMethod: checkoutData.paymentMethod }"
                    :cart-items="cartItems" :total="total" :currency="currency"
                    :address-info="checkoutData.addressInfo as any" :ad-product="adProduct"
                    @update:form-data="handlePaymentMethodUpdate" @next="nextStep" @back="prevStep"
                    @change-address="prevStep" />

                <!-- Step 4: Complete Order -->
                <CompleteOrderStep v-if="currentStep === 4" :ad-product="{
                    id: '678493073',
                    title: 'NISSAN KICKS 2019 USA FOR SALE',
                    image: '/assets/web/images/image 26.png',
                    price: 25000.00,
                    description: 'Peugeot Rifter 2023 – Like New | Family \u0026 Business Ready\nImmaculate condition – barely used Spacious 7-seater\nideal for family',
                    category: { name: 'Vehicles', url: '#' }
                }" :selected-packages="[
                    { id: 1, type: 'gallery', title: 'Gallery ad', duration: '1 Week', price: 47.70 }
                ]" :total="47.70" :expiry-date="'13/04/26'" />
            </div>
        </div>
    </WebLayout>
</template>
