<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface CartItem {
    id: number;
    title: string;
    description: string;
    price: number;
    icon?: string;
}

interface Props {
    items?: CartItem[];
    total?: number;
    currency?: string;
}

const props = withDefaults(defineProps<Props>(), {
    items: () => [],
    total: 0,
    currency: 'AED',
});

const formatPrice = (price: number) => {
    return `${props.currency} ${price.toFixed(2)}`;
};
</script>

<template>
    <div class="bg-white rounded-xl shadow-md border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Shopping Cart</h3>
            <Link :href="route('cart')" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                Edit
            </Link>
        </div>

        <div class="space-y-4 mb-4">
            <div v-for="item in items" :key="item.id" class="flex items-start justify-between">
                <div class="flex items-start space-x-3 flex-1">
                    <!-- Premium Icon -->
                    <div v-if="item.icon === 'premium'" class="w-6 h-6 flex items-center justify-center rounded-full bg-blue-500 shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 2c0 1.1-.9 2-2 2H7c-1.1 0-2-.9-2-2v-1h14v1z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-700">{{ item.description || item.title }}</p>
                </div>
                <span class="text-sm font-semibold text-gray-900 ml-4">{{ formatPrice(item.price) }}</span>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-200">
            <div class="flex items-center justify-between mb-2">
                <span class="text-base font-semibold text-gray-900">Total</span>
                <span class="text-lg font-bold text-gray-900">{{ formatPrice(total) }}</span>
            </div>
            <p class="text-xs text-gray-500 mt-2">
                *Your payment will be processed on behalf of Yalwa, Bahnstraße 2, 65205 Wiesbaden, Germany
            </p>
        </div>
    </div>
</template>

