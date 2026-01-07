<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
const page = usePage();

interface CartItem {
    id: number;
    title: string;
    description: string;
    price: number;
    currency: string;
    icon?: string;
}

const props = defineProps<{
    cartItems?: CartItem[];
    total?: number;
    currency?: string;
}>();

const cartItems = computed(() => props.cartItems || []);
const total = computed(() => props.total || 0);
const currency = computed(() => props.currency || 'AED');

const formatPrice = (price: number) => {
    return `${currency.value} ${price.toFixed(2)}`;
};

const removeItem = (itemId: number) => {
    // TODO: Implement remove item logic
    console.log('Remove item:', itemId);
};

const emptyCart = () => {
    // TODO: Implement empty cart logic
    console.log('Empty cart');
};
</script>

<template>
    <Head title="Shopping Cart - Bylaa" />
    <WebLayout :show-navbar="false" :show-search="false" main-class="bg-white" :box="false">
        <div class="min-h-screen">
            <!-- Page Header with Gradient Background -->
            <div class="bg-gradient-to-r from-[#0ACF831A] to-[#A259FF1A] py-4">
                <div class="max-w-4xl mx-auto text-center">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">Complete your purchase</h1>
                    <Link :href="route('home')" class="text-sm md:text-base text-gray-500 hover:text-gray-700 transition-colors inline-block">
                        Continue Shopping
                    </Link>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="py-8 px-4">

            <!-- Shopping Cart Card -->
            <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                <!-- Cart Header -->
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200 bg-white">
                    <h2 class="text-xl font-semibold text-gray-900">Shopping cart</h2>
                    <button 
                        @click="router.visit(route('home'))"
                        class="w-7 h-7 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                        aria-label="Close cart"
                    >
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Cart Items -->
                <div v-if="cartItems.length > 0" class="px-6 py-5">
                    <div v-for="item in cartItems" :key="item.id" class="mb-6 last:mb-0">
                        <!-- Item Title -->
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">{{ item.title }}</h3>
                        
                        <!-- Item Details Row -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3 flex-1">
                                <!-- Premium Icon -->
                                <div v-if="item.icon === 'premium'" class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-500 shrink-0 shadow-sm">
                                    <svg class="w-4.5 h-4.5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 2c0 1.1-.9 2-2 2H7c-1.1 0-2-.9-2-2v-1h14v1z"/>
                                    </svg>
                                </div>
                                
                                <!-- Item Description -->
                                <p class="text-sm text-gray-600 leading-relaxed">{{ item.description }}</p>
                            </div>

                            <!-- Price and Remove Button -->
                            <div class="flex items-center space-x-3 ml-6">
                                <span class="text-base font-semibold text-gray-900 whitespace-nowrap">{{ formatPrice(item.price) }}</span>
                                <button 
                                    @click="removeItem(item.id)"
                                    class="w-7 h-7 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2"
                                    aria-label="Remove item"
                                >
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty Cart Message -->
                <div v-else class="px-6 py-16 text-center">
                    <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <p class="text-gray-500 text-lg mb-4">Your cart is empty</p>
                    <Link :href="route('home')" class="inline-block text-blue-600 hover:text-blue-700 font-medium transition-colors">
                        Continue Shopping
                    </Link>
                </div>

                <!-- Cart Footer -->
                <div v-if="cartItems.length > 0" class="px-6 py-5 border-t border-gray-200 bg-gray-50">
                    <!-- Total -->
                    <div class="flex items-center justify-between mb-5">
                        <span class="text-base font-semibold text-gray-700">Total:</span>
                        <div class="text-right">
                            <span class="text-2xl font-bold text-blue-600">{{ formatPrice(total) }}</span>
                            <p class="text-xs text-gray-500 mt-1">Additional taxes may apply.</p>
                        </div>
                    </div>

                    <!-- Empty Cart Button -->
                    <div class="flex items-center justify-end">
                        <button 
                            @click="emptyCart"
                            class="px-5 py-2.5 border-2 border-blue-300 text-blue-600 font-medium rounded-lg hover:bg-blue-50 hover:border-blue-400 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Empty shopping cart
                        </button>
                    </div>
                </div>
            </div>

            <!-- Go to Checkout Button -->
            <div v-if="cartItems.length > 0" class="max-w-3xl mx-auto mt-6 text-center">
                <Link 
                    :href="route('checkout')"
                    class="inline-block px-10 py-3.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                >
                    Go to checkout
                </Link>
            </div>
            </div>
        </div>
    </WebLayout>
</template>

