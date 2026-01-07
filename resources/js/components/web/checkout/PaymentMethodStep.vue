<script setup lang="ts">
import { ref, computed } from 'vue';
import InputError from '@/components/default/InputError.vue';
import CartSummary from './CartSummary.vue';
import BillingAddressDisplay from './BillingAddressDisplay.vue';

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
};

const selectCard = (methodId: string, cardId: string) => {
    selectedMethod.value = methodId;
    selectedCard.value = cardId;
    emit('update:formData', { paymentMethod: methodId, selectedCard: cardId });
};

const handleNext = () => {
    emit('next');
};

const handleBack = () => {
    emit('back');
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
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Payment Method & Billing Address -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Payment Method Selection -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Select payment method</h2>
                    
                    <div class="space-y-4">
                        <!-- My Wallet -->
                        <div
                            @click="selectMethod('wallet')"
                            :class="[
                                'p-4 border-2 rounded-lg cursor-pointer transition-all',
                                selectedMethod === 'wallet'
                                    ? 'border-green-600 bg-green-50'
                                    : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'
                            ]"
                        >
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <div
                                        :class="[
                                            'w-12 h-12 rounded-full flex items-center justify-center text-2xl',
                                            selectedMethod === 'wallet' ? 'bg-purple-600' : 'bg-purple-100'
                                        ]"
                                    >
                                        💜
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">My Wallet</h3>
                                </div>
                                <div class="flex-shrink-0">
                                    <div
                                        :class="[
                                            'w-5 h-5 rounded-full border-2 flex items-center justify-center',
                                            selectedMethod === 'wallet'
                                                ? 'border-green-600 bg-green-600'
                                                : 'border-gray-300'
                                        ]"
                                    >
                                        <div
                                            v-if="selectedMethod === 'wallet'"
                                            class="w-2 h-2 rounded-full bg-white"
                                        ></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Credit Card -->
                        <div>
                            <div
                                @click="selectMethod('credit_card')"
                                :class="[
                                    'p-4 border-2 rounded-lg cursor-pointer transition-all',
                                    selectedMethod === 'credit_card'
                                        ? 'border-green-600 bg-green-50'
                                        : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'
                                ]"
                            >
                                <div class="flex items-center space-x-4">
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900">Credit card</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div
                                            :class="[
                                                'w-5 h-5 rounded-full border-2 flex items-center justify-center',
                                                selectedMethod === 'credit_card'
                                                    ? 'border-green-600 bg-green-600'
                                                    : 'border-gray-300'
                                            ]"
                                        >
                                            <div
                                                v-if="selectedMethod === 'credit_card'"
                                                class="w-2 h-2 rounded-full bg-white"
                                            ></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card Options -->
                            <div v-if="selectedMethod === 'credit_card'" class="mt-3 ml-4 space-y-2">
                                <div
                                    v-for="card in paymentMethods.find(m => m.id === 'credit_card')?.cards"
                                    :key="card.id"
                                    @click.stop="selectCard('credit_card', card.id)"
                                    :class="[
                                        'p-3 border rounded-lg cursor-pointer transition-all flex items-center space-x-3',
                                        selectedCard === card.id
                                            ? 'border-blue-500 bg-blue-50'
                                            : 'border-gray-200 hover:border-gray-300'
                                    ]"
                                >
                                    <div class="flex items-center space-x-2">
                                        <div v-if="card.logo === 'mastercard'" class="flex items-center space-x-1">
                                            <div class="w-8 h-5 bg-orange-500 rounded-l-full"></div>
                                            <div class="w-8 h-5 bg-red-500 rounded-r-full -ml-2"></div>
                                        </div>
                                        <div v-else-if="card.logo === 'visa'" class="flex items-center">
                                            <div class="w-10 h-6 bg-blue-600 rounded flex items-center justify-center">
                                                <span class="text-white text-xs font-bold">VISA</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">{{ card.name }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Debit Card -->
                        <div>
                            <div
                                @click="selectMethod('debit_card')"
                                :class="[
                                    'p-4 border-2 rounded-lg cursor-pointer transition-all',
                                    selectedMethod === 'debit_card'
                                        ? 'border-green-600 bg-green-50'
                                        : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'
                                ]"
                            >
                                <div class="flex items-center space-x-4">
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900">Debit card</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div
                                            :class="[
                                                'w-5 h-5 rounded-full border-2 flex items-center justify-center',
                                                selectedMethod === 'debit_card'
                                                    ? 'border-green-600 bg-green-600'
                                                    : 'border-gray-300'
                                            ]"
                                        >
                                            <div
                                                v-if="selectedMethod === 'debit_card'"
                                                class="w-2 h-2 rounded-full bg-white"
                                            ></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card Options -->
                            <div v-if="selectedMethod === 'debit_card'" class="mt-3 ml-4 space-y-2">
                                <div
                                    v-for="card in paymentMethods.find(m => m.id === 'debit_card')?.cards"
                                    :key="card.id"
                                    @click.stop="selectCard('debit_card', card.id)"
                                    :class="[
                                        'p-3 border rounded-lg cursor-pointer transition-all flex items-center space-x-3',
                                        selectedCard === card.id
                                            ? 'border-blue-500 bg-blue-50'
                                            : 'border-gray-200 hover:border-gray-300'
                                    ]"
                                >
                                    <div class="flex items-center space-x-2">
                                        <div v-if="card.logo === 'mastercard'" class="flex items-center space-x-1">
                                            <div class="w-8 h-5 bg-orange-500 rounded-l-full"></div>
                                            <div class="w-8 h-5 bg-red-500 rounded-r-full -ml-2"></div>
                                        </div>
                                        <div v-else-if="card.logo === 'visa'" class="flex items-center">
                                            <div class="w-10 h-6 bg-blue-600 rounded flex items-center justify-center">
                                                <span class="text-white text-xs font-bold">VISA</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">{{ card.name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <InputError :message="errors?.paymentMethod" />

                    <!-- Pay Now Button -->
                    <div class="mt-6">
                        <button
                            @click="handleNext"
                            :disabled="!canProceed"
                            class="w-full py-3 px-4 bg-gray-200 hover:bg-gray-300 disabled:bg-gray-100 disabled:cursor-not-allowed text-gray-700 font-semibold rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2"
                        >
                            Pay now
                        </button>
                    </div>
                </div>

                <!-- Billing Address -->
                <BillingAddressDisplay
                    :address="addressInfo"
                    @change="handleChangeAddress"
                />
            </div>

            <!-- Right Column - Shopping Cart -->
            <div class="lg:col-span-1">
                <CartSummary
                    :items="cartItems"
                    :total="total"
                    :currency="currency"
                />
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="mt-6 flex justify-start">
            <button
                @click="handleBack"
                class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2"
            >
                Back
            </button>
        </div>
    </div>
</template>

