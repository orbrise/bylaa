<script setup lang="ts">
import { ref, computed } from 'vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import InputError from '@/components/default/InputError.vue';
import CartSummary from './CartSummary.vue';
import BillingAddressDisplay from './BillingAddressDisplay.vue';
import { asset } from '@/lib/utils';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface PaymentMethod {
    id: string;
    name: string;
    icon?: string;
    description?: string;
    cards?: Array<{
        id: string;
        name: string;
        logo?: string;
    }>;
}

interface AdPackageItem {
    id: number;
    type?: string;
    title: string;
    duration?: string;
    price: number;
}

interface CartItem {
    id: number;
    type?: 'ad_package' | 'subscription';
    title: string;
    description: string;
    price: number;
    icon?: string;
    product?: { title: string; image: string };
    packages?: AdPackageItem[];
}

interface AddressInfo {
    company?: string;
    firstName?: string;
    lastName?: string;
    street?: string;
    postcode?: string;
    city?: string;
    emirate?: string;
    country?: string;
}

interface Props {
    formData?: {
        paymentMethod?: string;
        selectedCard?: string;
    };
    cartItems?: CartItem[];
    total?: number;
    currency?: string;
    walletBalance?: number;
    walletCurrency?: string;
    addressInfo?: AddressInfo;
    adProduct?: {
        title: string;
        image: string;
        packages: any[];
    };
    errors?: Record<string, string>;
    loading?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    formData: () => ({}),
    cartItems: () => [],
    total: 0,
    currency: 'AED',
    walletBalance: 0,
    walletCurrency: 'AED',
    addressInfo: () => ({}),
    errors: () => ({}),
    loading: false,
});

const walletBalanceDisplay = computed(() => props.walletBalance ?? 0);
const walletCurrencyDisplay = computed(() => props.walletCurrency ?? props.currency ?? 'AED');
const walletInsufficient = computed(
    () => (props.total ?? 0) > 0 && (props.walletBalance ?? 0) < (props.total ?? 0)
);
const formatPrice = (amount: number, curr?: string) =>
    `${curr ?? walletCurrencyDisplay.value} ${Number(amount).toFixed(2)}`;

const emit = defineEmits<{
    (e: 'update:formData', value: Record<string, any>): void;
    (e: 'next'): void;
    (e: 'back'): void;
    (e: 'changeAddress'): void;
}>();

const selectedMethod = ref(props.formData?.paymentMethod || '');
const selectedCard = ref(props.formData?.selectedCard || '');
const showUploadModal = ref(false);
const { isMobile } = useDeviceDetection(768);
const creditCardCollapsed = ref(true);
const debitCardCollapsed = ref(true);

const paymentMethods = ref<PaymentMethod[]>([
    {
        id: 'wallet',
        name: 'My Wallet',
        icon: '💜',
    },
    {
        id: 'credit_card',
        name: 'Credit card',
        cards: [
            { id: 'mastercard', name: 'MasterCard', logo: 'mastercard' },
            { id: 'visa', name: 'Visa', logo: 'visa' },
        ],
    },
    {
        id: 'debit_card',
        name: 'Debit card',
        cards: [
            { id: 'debit_mastercard', name: 'Debit Master Card', logo: 'mastercard' },
            { id: 'visa_debit', name: 'Visa Debit', logo: 'visa' },
        ],
    },
]);

const selectMethod = (methodId: string) => {
    selectedMethod.value = methodId;
    selectedCard.value = ''; // Reset card selection when changing method
    emit('update:formData', { paymentMethod: methodId, selectedCard: '' });

    // Auto-expand section on mobile when selected
    if (isMobile.value) {
        if (methodId === 'credit_card') {
            creditCardCollapsed.value = false;
        } else if (methodId === 'debit_card') {
            debitCardCollapsed.value = false;
        }
    }
};

const selectCard = (methodId: string, cardId: string) => {
    selectedMethod.value = methodId;
    selectedCard.value = cardId;
    emit('update:formData', { paymentMethod: methodId, selectedCard: cardId });

    // Auto-expand section on mobile when card is selected
    if (isMobile.value) {
        if (methodId === 'credit_card') {
            creditCardCollapsed.value = false;
        } else if (methodId === 'debit_card') {
            debitCardCollapsed.value = false;
        }
    }
};

const handleNext = () => {
    emit('next');
};



const handleChangeAddress = () => {
    emit('changeAddress');
};

const canProceed = computed(() => {
    if (!selectedMethod.value) return false;
    if (selectedMethod.value === 'wallet' && walletInsufficient.value) return false;
    const method = paymentMethods.value.find(m => m.id === selectedMethod.value);
    if (method?.cards && method.cards.length > 0) {
        return selectedCard.value !== '';
    }
    return true;
});
</script>

<template>
    <div class="max-w-4xl mx-auto px-4 md:px-0">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Payment Method & Billing Address -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Payment Method Selection -->
                <div class="bg-white rounded-xl border border-gray-light overflow-hidden">
                    <div class="bg-premium-column px-6 py-3 border-b border-gray-normal">
                        <h2 class="text-normal font-medium text-black-light">Select payment method</h2>
                    </div>

                    <div class="p-6">
                        <div class="space-y-2">
                            <!-- My Wallet -->
                            <div class="group rounded-md border  px-4 transition-all"
                                :class="selectedMethod === 'wallet' ? 'border-blue bg-blue-50/40 ring-1 ring-blue-500' : 'border-transparent'">
                                <div class=" flex items-center justify-between mb-4">
                                    <h3 class="text-black-light text-normal ">My Wallet</h3>
                                    <p v-if="walletInsufficient" class=" text-xsmall w-56 text-orange ">
                                        Your wallet balance is less than the order total. Top up to pay with wallet.
                                    </p>
                                </div>
                                <div class="  flex justify-between items-center mb-3 transition-all duration-300">
                                    <div class="cursor-pointer" @click="selectMethod('wallet')">
                                        <div
                                            class="relative bg-blue-100/80 p-2 rounded-lg flex items-center justify-center my-2 w-16 h-16">
                                            <!-- Wallet SVG -->
                                            <img :src="asset('web/images/WALLET.png')" alt="wallet" />
                                            <!-- Balance badge over wallet image -->
                                            <span
                                                class="absolute -top-2 right-0  translate-x-1/2 min-w-[3.5rem] px-1.5 py-0.5 rounded-md text-[10px] font-semibold text-white bg-blue-600 whitespace-nowrap">
                                                {{ formatPrice(walletBalanceDisplay, walletCurrencyDisplay) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-center w-56 ">
                                        <button @click="showUploadModal = true"
                                            class="mb-1 bgc-green text-white rounded-xl px-2 transition-colors ">
                                            <svg class="h-4 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                        <span class="text-[10px] text-green font-medium">Upload Money</span>
                                    </div>
                                </div>
                            </div>

                            <div v-if="!isMobile" class="border-b border-gray-normal"></div>

                            <!-- Credit Card -->
                            <div class="group rounded-md border border-gray-normal md:border-none px-4 py-2 md:py-0 transition-all"
                                :class="selectedMethod === 'credit_card' ? 'border-blue  bg-blue-50/40 ring-1 ring-blue-500   ' : 'border-transparent'">
                                <div @click="selectMethod('credit_card')" class="   cursor-pointer flex items-center md:pt-2">
                                    <h3 class="text-black-light text-normal flex-1">Credit card</h3>
                                    <!-- Mobile Collapse Button -->
                                    <button
                                        v-if="isMobile"
                                        @click.stop="creditCardCollapsed = !creditCardCollapsed"
                                        type="button"
                                        class="ml-2 p-1 transition-transform"
                                        :class="{ 'rotate-180': !creditCardCollapsed }">
                                        <svg class="w-5 h-5 text-gray-normal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>

                                <div v-if="!isMobile || !creditCardCollapsed" class="pl-0 mb-3 transition-all duration-300">
                                    <div class="flex space-x-6 my-2 ">
                                        <!-- Mastercard Selection -->
                                        <div @click.stop="selectCard('credit_card', 'mastercard')"
                                            class="cursor-pointer flex flex-col items-center space-y-2">
                                            <div
                                                :class="['w-16 h-16 flex items-center justify-center rounded-xl transition-all', selectedCard === 'mastercard' ? 'bg-orange-50 border-2 border-orange-200' : 'bg-gray-100 border border-gray-100']">
                                                <!-- Mastercard SVG -->
                                                <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="7" cy="12" r="7" fill="#EB001B" fill-opacity="0.8" />
                                                    <circle cx="17" cy="12" r="7" fill="#F79E1B" fill-opacity="0.8" />
                                                </svg>
                                            </div>
                                            <span class="text-xs text-gray-normal font-medium">MasterCard</span>
                                        </div>

                                        <!-- Visa Selection -->
                                        <div @click.stop="selectCard('credit_card', 'visa')"
                                            class="cursor-pointer flex flex-col items-center space-y-2">
                                            <div
                                                :class="['w-16 h-16 flex items-center justify-center rounded-xl transition-all', selectedCard === 'visa' ? 'bg-blue-50 border-2 border-blue-200' : 'bg-gray-100 border border-gray-100']">
                                                <!-- Visa SVG -->
                                                <img :src="asset('web/images/visa.png')" alt="" />

                                            </div>
                                            <span class="text-xs text-gray-normal font-medium">Visa</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="!isMobile" class="border-b border-gray-normal"></div>

                            <!-- Debit Card -->
                            <div class="group rounded-md border border-gray-normal md:border-none px-4 py-2 md:py-0 transition-all"
                                :class="selectedMethod === 'debit_card' ? 'border-blue bg-blue-50/40 ring-1 ring-blue-500' : 'border-transparent'">
                                <div @click="selectMethod('debit_card')" class="cursor-pointer flex items-center md:pt-2">
                                    <h3 class="text-black-light text-normal flex-1">Debit card</h3>
                                    <!-- Mobile Collapse Button -->
                                    <button
                                        v-if="isMobile"
                                        @click.stop="debitCardCollapsed = !debitCardCollapsed"
                                        type="button"
                                        class="ml-2 p-1 transition-transform"
                                        :class="{ 'rotate-180': !debitCardCollapsed }">
                                        <svg class="w-5 h-5 text-gray-normal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>

                                <div v-if="!isMobile || !debitCardCollapsed" class="pl-0 mb-3 transition-all duration-300">
                                    <div class="flex space-x-8 my-2">
                                        <!-- Mastercard Selection -->
                                        <div @click.stop="selectCard('debit_card', 'debit_mastercard')"
                                            class="cursor-pointer flex flex-col items-center space-y-2">
                                            <div
                                                :class="['w-16 h-16 flex items-center justify-center rounded-xl transition-all', selectedCard === 'debit_mastercard' ? 'bg-orange-50 border-2 border-orange-200' : 'bg-gray-100 border border-gray-100']">
                                                <!-- Mastercard SVG -->
                                                <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="7" cy="12" r="7" fill="#EB001B" fill-opacity="0.8" />
                                                    <circle cx="17" cy="12" r="7" fill="#F79E1B" fill-opacity="0.8" />
                                                </svg>
                                            </div>
                                            <span
                                                class="text-xs text-gray-normal text-center font-medium max-w-[80px]">Debit
                                                Master Card</span>
                                        </div>

                                        <!-- Visa Selection -->
                                        <div @click.stop="selectCard('debit_card', 'visa_debit')"
                                            class="cursor-pointer flex flex-col items-center space-y-2">
                                            <div
                                                :class="['w-16 h-16 flex items-center justify-center rounded-xl transition-all', selectedCard === 'visa_debit' ? 'bg-blue-50 border-2 border-blue-200' : 'bg-gray-100 border border-gray-100']">
                                                <!-- Visa SVG -->
                                                <img :src="asset('web/images/visa.png')" alt="" />

                                            </div>
                                            <span class="text-xs text-gray-normal font-medium">Visa Debit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>

                <InputError :message="errors?.paymentMethod || errors?.payment" />

                <!-- Pay Now Button (enabled only when payment method selected and valid) -->
                <div class="my-12 flex justify-center">
                    <button @click="handleNext" :disabled="!canProceed || loading"
                        class="w-full py-2 font-medium rounded-sm transition-all shadow-sm focus:outline-none focus:ring-1 focus:ring-offset-2 flex items-center justify-center gap-2"
                        :class="[
                            (canProceed || loading)
                                ? ' w-full  bg-[#FF7262] md:bg-[#0BC47D] text-white focus:ring-green-500 cursor-pointer'
                                : 'bg-gray-200 text-gray-400 cursor-not-allowed focus:ring-gray-300',
                            { 'opacity-80': loading }
                        ]">
                        <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.6);" />
                        <span>Pay now</span>
                    </button>
                </div>

                <!-- Billing Address Box -->
                <div class="bg-white rounded-xl border border-gray-light overflow-hidden">
                    <div class="">
                        <BillingAddressDisplay :address="addressInfo" :show-edit-button="false"
                            class="!border-0 !p-0 !shadow-none" />
                    </div>
                </div>
            </div>

            <!-- Right Column - Shopping Cart -->
            <div class="lg:col-span-1">
                <CartSummary :items="cartItems" :total="total" :currency="currency" :adProduct="adProduct" />
            </div>
        </div>
    </div>
</template>
