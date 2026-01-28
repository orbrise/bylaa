<script setup lang="ts">
import { ref, computed } from 'vue';
import InputError from '@/components/default/InputError.vue';
import CartSummary from './CartSummary.vue';
import BillingAddressDisplay from './BillingAddressDisplay.vue';
import { asset } from '@/lib/utils';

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

interface CartItem {
    id: number;
    title: string;
    description: string;
    price: number;
    icon?: string;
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
    addressInfo?: AddressInfo;
    errors?: Record<string, string>;
}

const props = withDefaults(defineProps<Props>(), {
    formData: () => ({}),
    cartItems: () => [],
    total: 0,
    currency: 'AED',
    addressInfo: () => ({}),
    errors: () => ({}),
});

const emit = defineEmits<{
    (e: 'update:formData', value: Record<string, any>): void;
    (e: 'next'): void;
    (e: 'back'): void;
    (e: 'changeAddress'): void;
}>();

const selectedMethod = ref(props.formData?.paymentMethod || '');
const selectedCard = ref(props.formData?.selectedCard || '');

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
    
    // If wallet is selected, automatically proceed to next step
    if (methodId === 'wallet') {
        // Small delay to ensure form data is updated
        setTimeout(() => {
            emit('next');
        }, 100);
    }
};

const selectCard = (methodId: string, cardId: string) => {
    selectedMethod.value = methodId;
    selectedCard.value = cardId;
    emit('update:formData', { paymentMethod: methodId, selectedCard: cardId });
};

const handleNext = () => {
    emit('next');
};



const handleChangeAddress = () => {
    emit('changeAddress');
};

const canProceed = computed(() => {
    if (!selectedMethod.value) return false;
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
                    <div class="bg-premium-column px-6 py-4 border-b border-gray-light">
                        <h2 class="text-nlarge font-semibold text-black-light">Select payment method</h2>
                    </div>

                    <div class="p-6">
                        <div class="space-y-6">
                            <!-- My Wallet -->
                            <div class="group">
                                <div @click="selectMethod('wallet')" class="cursor-pointer flex items-center mb-4">
                                    <h3 class="text-black-light text-normal flex-1">My Wallet</h3>
                                </div>
                                <div v-if="selectedMethod === 'wallet'" class="pl-0 mb-4 transition-all duration-300">
                                    <div
                                        class="bg-blue-50 p-4 rounded-lg flex items-center justify-center my-5 w-20 h-20">
                                        <!-- Wallet SVG -->
                                        <img :src="asset('web/images/WALLET.png')" alt="wallet" />

                                    </div>
                                </div>
                                <div class="border-b border-gray-100"></div>
                            </div>

                            <!-- Credit Card -->
                            <div class="group">
                                <div @click="selectMethod('credit_card')" class="cursor-pointer flex items-center pt-2">
                                    <h3 class="text-black-light text-normal flex-1">Credit card</h3>
                                </div>

                                <div v-if="selectedMethod === 'credit_card'"
                                    class="pl-0 mb-4 transition-all duration-300">
                                    <div class="flex space-x-8 my-5 ">
                                        <!-- Mastercard Selection -->
                                        <div @click.stop="selectCard('credit_card', 'mastercard')"
                                            class="cursor-pointer flex flex-col items-center space-y-2">
                                            <div
                                                :class="['w-20 h-20 flex items-center justify-center rounded-xl transition-all', selectedCard === 'mastercard' ? 'bg-orange-50 border-2 border-orange-200' : 'bg-gray-50 border border-gray-100']">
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
                                                :class="['w-20 h-20 flex items-center justify-center rounded-xl transition-all', selectedCard === 'visa' ? 'bg-blue-50 border-2 border-blue-200' : 'bg-gray-50 border border-gray-100']">
                                                <!-- Visa SVG -->
                                                <img :src="asset('web/images/visa.png')" alt="" />

                                            </div>
                                            <span class="text-xs text-gray-normal font-medium">Visa</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="border-b border-gray-100"></div>
                            </div>

                            <!-- Debit Card -->
                            <div class="group">
                                <div @click="selectMethod('debit_card')" class="cursor-pointer flex items-center pt-2">
                                    <h3 class="text-black-light text-normal flex-1">Debit card</h3>
                                </div>

                                <div v-if="selectedMethod === 'debit_card'"
                                    class="pl-0 mb-4 transition-all duration-300">
                                    <div class="flex space-x-8 my-5">
                                        <!-- Mastercard Selection -->
                                        <div @click.stop="selectCard('debit_card', 'debit_mastercard')"
                                            class="cursor-pointer flex flex-col items-center space-y-2">
                                            <div
                                                :class="['w-20 h-20 flex items-center justify-center rounded-xl transition-all', selectedCard === 'debit_mastercard' ? 'bg-orange-50 border-2 border-orange-200' : 'bg-gray-50 border border-gray-100']">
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
                                                :class="['w-20 h-20 flex items-center justify-center rounded-xl transition-all', selectedCard === 'visa_debit' ? 'bg-blue-50 border-2 border-blue-200' : 'bg-gray-50 border border-gray-100']">
                                                <!-- Visa SVG -->
                                                <img :src="asset('web/images/visa.png')" alt="" />

                                            </div>
                                            <span class="text-xs text-gray-normal font-medium">Visa Debit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <InputError :message="errors?.paymentMethod" />

                        <!-- Pay Now Button -->
                        <div class="mt-12 mb-5 flex justify-center">
                            <button @click="handleNext" :disabled="!canProceed"
                                class="px-25 py-3 bg-gray-200 hover:bg-gray-300 disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed text-black-light font-semibold rounded-md transition-all shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2">
                                Pay now
                            </button>
                        </div>
                    </div>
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
                <CartSummary :items="cartItems" :total="total" :currency="currency" />
            </div>
        </div>
    </div>
</template>
