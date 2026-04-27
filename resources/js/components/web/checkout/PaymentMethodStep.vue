<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import InputError from '@/components/default/InputError.vue';
import CartSummary from './CartSummary.vue';
import BillingAddressDisplay from './BillingAddressDisplay.vue';
import UploadMoneyModal from '@/components/web/pages/account/UploadMoneyModal.vue';
import { asset } from '@/lib/utils';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';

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
    (e: 'update:form-data', value: Record<string, any>): void;
    (e: 'next'): void;
    (e: 'back'): void;
    (e: 'changeAddress'): void;
}>();

const { route } = useRoute();
const { toast } = useSweetAlert();
const selectedMethod = ref(props.formData?.paymentMethod || '');
const selectedCard = ref(props.formData?.selectedCard || '');
const showUploadModal = ref(false);
const isUploadSubmitting = ref(false);
const { isMobile } = useDeviceDetection(768);
const walletCollapsed = ref(false); // Default open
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

watch(
    () => props.formData,
    (data) => {
        selectedMethod.value = data?.paymentMethod || '';
        selectedCard.value = data?.selectedCard || '';
    },
    { deep: true, immediate: true }
);

const selectMethod = (methodId: string) => {
    selectedMethod.value = methodId;
    selectedCard.value = ''; // Reset card selection when changing method
    emit('update:form-data', { paymentMethod: methodId, selectedCard: '' });

    // Auto-expand/collapse sections on mobile when selected
    if (isMobile.value) {
        if (methodId === 'wallet') {
            walletCollapsed.value = false; // Open wallet
            creditCardCollapsed.value = true; // Close credit card
            debitCardCollapsed.value = true; // Close debit card
        } else if (methodId === 'credit_card') {
            creditCardCollapsed.value = false; // Open credit card
            walletCollapsed.value = true; // Close wallet
            debitCardCollapsed.value = true; // Close debit card
        } else if (methodId === 'debit_card') {
            debitCardCollapsed.value = false; // Open debit card
            walletCollapsed.value = true; // Close wallet
            creditCardCollapsed.value = true; // Close credit card
        }
    }
};

const selectCard = (methodId: string, cardId: string) => {
    selectedMethod.value = methodId;
    selectedCard.value = cardId;
    emit('update:form-data', { paymentMethod: methodId, selectedCard: cardId });

    // Auto-expand section on mobile when card is selected and collapse others
    if (isMobile.value) {
        if (methodId === 'credit_card') {
            creditCardCollapsed.value = false; // Open credit card
            walletCollapsed.value = true; // Close wallet
            debitCardCollapsed.value = true; // Close debit card
        } else if (methodId === 'debit_card') {
            debitCardCollapsed.value = false; // Open debit card
            walletCollapsed.value = true; // Close wallet
            creditCardCollapsed.value = true; // Close credit card
        }
    }
};

const handleNext = () => {
    emit('next');
};



const handleChangeAddress = () => {
    emit('changeAddress');
};

// Handle collapse button clicks - ensure only one section is open at a time
const toggleWalletCollapse = () => {
    if (isMobile.value) {
        walletCollapsed.value = !walletCollapsed.value;
        // If opening wallet, close others and select wallet
        if (!walletCollapsed.value) {
            creditCardCollapsed.value = true;
            debitCardCollapsed.value = true;
            selectMethod('wallet');
        }
    }
};

const toggleCreditCardCollapse = () => {
    if (isMobile.value) {
        creditCardCollapsed.value = !creditCardCollapsed.value;
        // If opening credit card, close others and select credit card
        if (!creditCardCollapsed.value) {
            walletCollapsed.value = true;
            debitCardCollapsed.value = true;
            selectMethod('credit_card');
        }
    }
};

const toggleDebitCardCollapse = () => {
    if (isMobile.value) {
        debitCardCollapsed.value = !debitCardCollapsed.value;
        // If opening debit card, close others and select debit card
        if (!debitCardCollapsed.value) {
            walletCollapsed.value = true;
            creditCardCollapsed.value = true;
            selectMethod('debit_card');
        }
    }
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

const handleUploadMoneySubmit = async (data: { amount: string; slipImage: File | null; referenceText: string }) => {
    if (!data.amount || parseFloat(data.amount) <= 0) return;
    isUploadSubmitting.value = true;
    try {
        const formData = new FormData();
        formData.append('amount', data.amount);
        formData.append('payment_method', 'whatsapp');
        if (data.slipImage) {
            formData.append('slip_image', data.slipImage);
        }
        if (data.referenceText) {
            formData.append('reference_text', data.referenceText);
        }
        const response = await axios.post(route('my-account.wallet.topup-request'), formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        if (response.data.success) {
            toast(response.data.message || 'Topup request submitted successfully!', 'success');
            showUploadModal.value = false;
            if (response.data.redirect_url) {
                window.open(response.data.redirect_url, '_blank');
            }
            router.reload();
        } else {
            toast(response.data.message || 'Failed to submit topup request.', 'error');
        }
    } catch (err: any) {
        const msg = err?.response?.data?.message || 'Failed to submit topup request.';
        toast(msg, 'error');
    } finally {
        isUploadSubmitting.value = false;
    }
};
</script>

<template><!-- Show images if available -->
    <div class="mx-auto min-w-0 max-w-5xl py-1 lg:px-0 lg:py-2">
        <div class="grid min-w-0 grid-cols-1 gap-6 pb-6 md:pb-0 lg:grid-cols-12">
            <!-- Left Column - Payment Method & Billing Address (~58%) -->
            <div class="min-w-0 space-y-6 lg:col-span-7">
                <!--Mobile Billing Address-->
                <div v-if="isMobile && addressInfo && (addressInfo.street || addressInfo.city || addressInfo.postcode)"
                    class="mb-6">
                    <!-- Header with Title and Change Button -->
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-normal font-medium text-black-dark">Billing Address</h3>
                        <button @click="handleChangeAddress" type="button"
                            class="text-blue  text-small  flex items-center gap-0.5 transition-colors">
                            <span>Change</span>
                            <svg class="w-4 h-4" fill="none" stroke="#237CCA" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>

                    <!-- Address Card -->
                    <div class="bgc-lighter-gray rounded-lg px-3 py-4 flex items-center gap-3">
                        <!-- Location Icon -->
                        <div class="  flex items-center justify-center w-16 h-16 rounded-2xl bg-[#75C8FF]/15 p-1">
                            <div class="shrink-0 w-10 h-10 bg-[#75C8FF] rounded-lg flex items-center justify-center">
                                <svg width="15" height="19" viewBox="0 0 15 19" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.2998 1C8.97067 1 10.5734 1.66422 11.7549 2.8457C12.9361 4.02711 13.5996 5.62915 13.5996 7.2998C13.5996 9.86864 12.009 12.2995 10.3311 14.1348C9.50112 15.0425 8.6694 15.783 8.04492 16.2969C7.73697 16.5503 7.4798 16.7475 7.2998 16.8818C7.11986 16.7475 6.86341 16.5501 6.55566 16.2969C5.93114 15.7829 5.09861 15.0426 4.26855 14.1348C2.59063 12.2995 1 9.8686 1 7.2998C1.00005 5.62901 1.66427 4.02714 2.8457 2.8457C4.02714 1.66427 5.62901 1.00005 7.2998 1ZM7.2998 4.25C6.49097 4.25005 5.71549 4.57161 5.14355 5.14355C4.57161 5.71549 4.25005 6.49097 4.25 7.2998C4.25 8.10871 4.57157 8.88504 5.14355 9.45703C5.71547 10.0288 6.4911 10.3496 7.2998 10.3496C8.10871 10.3496 8.88504 10.029 9.45703 9.45703C10.029 8.88504 10.3496 8.10871 10.3496 7.2998C10.3496 6.4911 10.0288 5.71547 9.45703 5.14355C8.88505 4.57157 8.10872 4.25 7.2998 4.25Z"
                                        stroke="white" />
                                    <path
                                        d="M14.1 7.3C14.1 12.825 7.3 17.5 7.3 17.5C7.3 17.5 0.5 12.825 0.5 7.3C0.5 5.49653 1.21643 3.76692 2.49167 2.49167C3.76692 1.21643 5.49653 0.5 7.3 0.5C9.10347 0.5 10.8331 1.21643 12.1083 2.49167C13.3836 3.76692 14.1 5.49653 14.1 7.3Z"
                                        stroke="white" />
                                    <path
                                        d="M9.85 7.3C9.85 7.9763 9.58134 8.6249 9.10312 9.10312C8.6249 9.58134 7.9763 9.85 7.3 9.85C6.6237 9.85 5.9751 9.58134 5.49688 9.10312C5.01866 8.6249 4.75 7.9763 4.75 7.3C4.75 6.6237 5.01866 5.9751 5.49688 5.49688C5.9751 5.01866 6.6237 4.75 7.3 4.75C7.9763 4.75 8.6249 5.01866 9.10312 5.49688C9.58134 5.9751 9.85 6.6237 9.85 7.3Z"
                                        stroke="white" />
                                </svg>

                            </div>
                        </div>

                        <!-- Address Text -->
                        <div class="flex-1 text-small text-gray-500 leading-relaxed">
                            <p v-if="addressInfo.street" class="mb-0.5">{{ addressInfo.street }}</p>
                            <p v-if="addressInfo.city || addressInfo.postcode" class="mb-0.5">
                                {{ [addressInfo.city, addressInfo.postcode].filter(Boolean).join(', ') }}
                            </p>
                            <p v-if="addressInfo.country">{{ addressInfo.country }}</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Selection -->
                <div class="bg-white rounded-xl md:rounded-md md:border border-gray-normal overflow-hidden">
                    <div class="md:bg-[#F9FBFC]  md:px-6 md:py-3  md:border-b border-gray-normal">
                        <h2 class=" text-large md:text-normal xxl:text-nlarge font-medium text-black-light">Select payment method</h2>
                    </div>

                    <div class="md:p-6">
                        <div class=" space-y-4 md:space-y-2">
                            <!-- My Wallet -->
                            <div class="group rounded-lg border border-gray-normal md:border-none  px-4  transition-all"
                                :class="selectedMethod === 'wallet' ? 'border-blue bg-blue-50/40 ring-2 ring-blue-500  ' : 'border-transparent'">
                                <div @click="isMobile ? toggleWalletCollapse() : selectMethod('wallet')"
                                    class="flex items-center justify-between md:mb-4 py-2.5 cursor-pointer">
                                    <div class="flex items-center justify-between w-full">
                                        <div class="flex items-center gap-2">
                                            <!-- Icon with green dot indicator -->
                                            <div class="relative">
                                                <!-- Green dot indicator -->
                                                <div v-if="isMobile && selectedMethod === 'wallet'"
                                                    class="absolute -left-2.5 top-1/2 -translate-y-1/2 w-2 h-2 bg-green-500 rounded-full z-10">
                                                </div>
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10.75 0.75H6.75C3.92156 0.75 2.50733 0.75 1.62911 1.64244C0.750889 2.53489 0.75 3.97133 0.75 6.84511V8.87711C0.75 11.75 0.75 13.1873 1.62911 14.0798C2.50733 14.9722 3.92156 14.9722 6.75 14.9722H10.75C13.5784 14.9722 14.9927 14.9722 15.8718 14.0798C16.7509 13.1873 16.75 11.7509 16.75 8.87711V6.84511C16.75 3.97222 16.75 2.53489 15.8718 1.64244C14.9927 0.75 13.5784 0.75 10.75 0.75Z"
                                                        stroke="#434343" stroke-width="1.5" />
                                                    <path d="M4.30566 4.30566H6.97233" stroke="#434343" stroke-width="1.5"
                                                        stroke-linecap="round" />
                                                    <path
                                                        d="M14.9721 11.4164H13.1943C12.3561 11.4164 11.9374 11.4164 11.6769 11.156C11.4165 10.8955 11.4165 10.4768 11.4165 9.63862C11.4165 8.8004 11.4165 8.38173 11.6769 8.12128C11.9374 7.86084 12.3561 7.86084 13.1943 7.86084H14.9721C15.8103 7.86084 16.2289 7.86084 16.4894 8.12128C16.7498 8.38173 16.7498 8.8004 16.7498 9.63862C16.7498 10.4768 16.7498 10.8955 16.4894 11.156C16.2289 11.4164 15.8103 11.4164 14.9721 11.4164Z"
                                                        stroke="#434343" stroke-width="1.5" />
                                                </svg>
                                            </div>

                                            <h3 class="text-black-dark text-normal ">My Wallet</h3>
                                        </div>
                                        <!-- Mobile Collapse Button -->
                                        <button v-if="isMobile" @click.stop="toggleWalletCollapse" type="button"
                                            class="ml-2 p-1 transition-transform"
                                            :class="{ 'rotate-180': !walletCollapsed }">
                                            <svg class="w-5 h-5 text-gray-normal" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                    </div>

                                </div>
                                <div
                                    v-if="!isMobile || !walletCollapsed"
                                    class="flex items-center gap-6 transition-all duration-300"
                                    :class="walletBalanceDisplay <= 0 ? 'mb-0' : 'mb-3'"
                                >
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
                                    <div class="flex flex-col items-center gap-1 flex-1">

                                        <button @click="showUploadModal = true"
                                            class="mb-1 bgc-green text-white rounded-xl px-2 transition-colors ">
                                            <svg class="h-5 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                        <span class="text-[10px] xxl:text-small text-green font-medium">Upload Money</span>
                                    </div>
                                </div>
                                <p v-if="walletInsufficient" class="text-xsmall text-orange mb-2  ">
                                            Your wallet balance is less than the order total. Top up to pay with wallet.
                                        </p>
                            </div>

                            <div v-if="!isMobile" class="border-b border-gray-normal"></div>

                            <!-- Credit Card -->
                            <div class="group rounded-lg border border-gray-normal md:border-none px-4 py-2.5 md:py-0.5  transition-all"
                                :class="selectedMethod === 'credit_card' ? 'border-blue  bg-blue-50/40 ring-2 ring-blue-500   ' : 'border-transparent'">
                                <div @click="isMobile ? toggleCreditCardCollapse() : selectMethod('credit_card')"
                                    class="cursor-pointer flex items-center justify-between md:pt-2">
                                    <div class="flex items-center gap-2">
                                        <!-- Icon with green dot indicator -->
                                        <div class="relative">
                                            <!-- Green dot indicator -->
                                            <div v-if="isMobile && selectedMethod === 'credit_card'"
                                                class="absolute -left-2.5 top-1/2 -translate-y-1/2 w-2 h-2 bg-green-500 rounded-full z-10">
                                            </div>
                                            <svg width="19" height="15" viewBox="0 0 19 15" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M0.75 5.39286H17.75M4.52778 10.0357H4.53722M8.30556 10.0357H10.1944M0.75 3.53571C0.75 2.7969 1.04851 2.08834 1.57986 1.56592C2.11122 1.04349 2.83189 0.75 3.58333 0.75H14.9167C15.6681 0.75 16.3888 1.04349 16.9201 1.56592C17.4515 2.08834 17.75 2.7969 17.75 3.53571V10.9643C17.75 11.7031 17.4515 12.4117 16.9201 12.9341C16.3888 13.4565 15.6681 13.75 14.9167 13.75H3.58333C2.83189 13.75 2.11122 13.4565 1.57986 12.9341C1.04851 12.4117 0.75 11.7031 0.75 10.9643V3.53571Z"
                                                    stroke="#434343" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>

                                        <h3 class="text-black-dark text-normal flex-1">Credit card</h3>
                                    </div>
                                    <!-- Mobile Collapse Button -->
                                    <button v-if="isMobile" @click.stop="toggleCreditCardCollapse" type="button"
                                        class="ml-2 p-1 transition-transform"
                                        :class="{ 'rotate-180': !creditCardCollapsed }">
                                        <svg class="w-5 h-5 text-gray-normal" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>

                                <div v-if="!isMobile || !creditCardCollapsed"
                                    class="pl-0 mb-3 transition-all duration-300">
                                    <div class="flex space-x-6 my-2 ">
                                        <!-- Mastercard Selection -->
                                        <div @click.stop="selectCard('credit_card', 'mastercard')"
                                            class="cursor-pointer flex flex-col items-center space-y-2">
                                            <div
                                                :class="['w-16 h-16 flex items-center  justify-center rounded-xl transition-all', selectedCard === 'mastercard' ? 'bg-orange-50 border-2 border-orange-200' : 'bg-gray-100 border border-gray-100']">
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
                            <div class="group rounded-lg border border-gray-normal md:border-none px-4 py-2.5 mb-1 md:py-0.5 transition-all"
                                :class="selectedMethod === 'debit_card' ? 'border-blue bg-blue-50/40 ring-2 ring-blue-500' : 'border-transparent'">
                                <div @click="isMobile ? toggleDebitCardCollapse() : selectMethod('debit_card')"
                                    class="cursor-pointer flex items-center justify-between md:pt-2">
                                    <div class="flex items-center gap-2">
                                        <!-- Icon with green dot indicator -->
                                        <div class="relative">
                                            <!-- Green dot indicator -->
                                            <div v-if="isMobile && selectedMethod === 'debit_card'"
                                                class="absolute -left-2.5 top-1/2 -translate-y-1/2 w-2 h-2 bg-green-500 rounded-full z-10">
                                            </div>
                                            <svg width="19" height="15" viewBox="0 0 19 15" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M0.75 5.39286H17.75M4.52778 10.0357H4.53722M8.30556 10.0357H10.1944M0.75 3.53571C0.75 2.7969 1.04851 2.08834 1.57986 1.56592C2.11122 1.04349 2.83189 0.75 3.58333 0.75H14.9167C15.6681 0.75 16.3888 1.04349 16.9201 1.56592C17.4515 2.08834 17.75 2.7969 17.75 3.53571V10.9643C17.75 11.7031 17.4515 12.4117 16.9201 12.9341C16.3888 13.4565 15.6681 13.75 14.9167 13.75H3.58333C2.83189 13.75 2.11122 13.4565 1.57986 12.9341C1.04851 12.4117 0.75 11.7031 0.75 10.9643V3.53571Z"
                                                    stroke="#434343" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>

                                        <h3 class="text-black-dark text-normal flex-1">Debit card</h3>
                                    </div>
                                    <!-- Mobile Collapse Button -->
                                    <button v-if="isMobile" @click.stop="toggleDebitCardCollapse" type="button"
                                        class="ml-2 p-1 transition-transform"
                                        :class="{ 'rotate-180': !debitCardCollapsed }">
                                        <svg class="w-5 h-5 text-gray-normal" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>

                                <div v-if="!isMobile || !debitCardCollapsed"
                                    class="pl-0 mb-3 transition-all duration-300">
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

                <!-- Pay Now — same primary treatment as billing “Select this address” -->
                <div class="my-12 flex justify-center">
                    <button
                        type="button"
                        :disabled="!canProceed || loading"
                        class="flex w-full max-w-md items-center justify-center gap-2 rounded-md px-8 py-3 text-center font-medium text-white shadow-sm transition-all focus:outline-none focus:ring-1 focus:ring-offset-2 focus:ring-green-500 md:w-auto md:min-w-[16rem]"
                        :class="[
                            canProceed || loading
                                ? 'cursor-pointer bg-[#FF7262] md:bg-[#0BC47D]'
                                : 'cursor-not-allowed bg-[#FF7262] opacity-45 md:bg-[#0BC47D] md:opacity-45',
                            { 'opacity-90': loading },
                        ]"
                        @click="handleNext"
                    >
                        <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.6)" />
                        <span v-if="loading" >Paying...</span>
                        <span v-else>Pay now</span>
                    </button>
                </div>

                <!-- Billing Address Box -->
                <div v-if="!isMobile" class="bg-white rounded-xl border border-gray-light overflow-hidden">
                    <div class="">
                        <BillingAddressDisplay :address="addressInfo" :show-edit-button="false"
                            class="!border-0 !p-0 !shadow-none" />
                    </div>
                </div>
            </div>

            <!-- Right Column - Shopping Cart (~42% on lg; was 1/3 in a 3-col grid) -->
            <div class="min-w-0 lg:col-span-5">
                <CartSummary :items="cartItems" :total="total" :currency="currency" :adProduct="adProduct" />
            </div>
        </div>

        <!-- Upload Money Modal -->
        <UploadMoneyModal :model-value="showUploadModal" :currency="walletCurrencyDisplay"
            :is-submitting="isUploadSubmitting" @update:open="showUploadModal = $event"
            @submit="handleUploadMoneySubmit" />
    </div>
</template>
