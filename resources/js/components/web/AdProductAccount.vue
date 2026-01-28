<script setup lang="ts">
import { computed } from 'vue';

interface AdPackage {
    id: number;
    type: 'top' | 'pole' | 'gallery';
    title: string;
    duration?: string;
    price: number;
}

interface Product {
    title: string;
    image: string;
}

const props = defineProps<{
    product: Product;
    packages: AdPackage[];
    currency?: string;
}>();

const currencySymbol = computed(() => props.currency || '₹');

const subtotal = computed(() => {
    return props.packages.reduce((sum: number, pkg: AdPackage) => sum + pkg.price, 0);
});

const getIconClass = (type: string) => {
    switch (type) {
        case 'top': return 'bg-[#FF9933]'; // Orange
        case 'pole': return 'bg-[#00C97C]'; // Green
        case 'gallery': return 'bg-[#00B8D4]'; // Teal/Cyan
        default: return 'bg-gray-400';
    }
};

const formatPrice = (price: number) => {
    return `${currencySymbol.value}${price}`;
};

const processedPackages = computed(() => {
    const result: any[] = [];
    let topPoleGroup: any = null;

    props.packages.forEach((pkg: AdPackage) => {
        if (pkg.type === 'top' || pkg.type === 'pole') {
            if (!topPoleGroup) {
                topPoleGroup = { isGroup: true, items: [] };
                result.push(topPoleGroup);
            }
            topPoleGroup.items.push(pkg);
        } else {
            topPoleGroup = null;
            result.push({ isGroup: false, pkg });
        }
    });
    return result;
});
</script>

<template>
    <div class="border border-gray-normal rounded-lg p-4 bg-premium-column mb-6">
        <!-- Product Title -->
        <h2 class="text-normal text-black-light mb-3">"{{ product.title }}"</h2>

        <div class="border-t border-gray-lightest pt-4 flex gap-3">
            <!-- Product Image Section -->
            <div
                class="relative w-36 h-36 bg-white rounded-sm  flex items-center justify-center overflow-hidden shrink-0">
                <img :src="product.image" :alt="product.title" class="max-w-full max-h-full object-contain" />

                <!-- Navigation Arrows (Static for UI) -->
                <!-- <button
                    class="absolute left-1 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-white hover:bg-black/60 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button
                    class="absolute right-1 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-white hover:bg-black/60 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button> -->
            </div>

            <!-- Package List Section -->
            <div class="grow space-y-8">
                <div v-for="(item, idx) in processedPackages" :key="idx"
                    class="border-b border-gray-lightest last:border-b">
                    <template v-if="item.isGroup">
                        <div v-for="pkg in item.items" :key="pkg.id"
                            :class="[pkg.type === 'pole' ? 'py-0.5' : 'py-1', 'flex items-center justify-between']">
                            <div class="flex items-center gap-1">
                                <!-- Icon -->
                                <div
                                    :class="[getIconClass(pkg.type), pkg.type === 'pole' ? 'w-4 h-4 ml-1.5' : 'w-7 h-7', 'rounded-full flex items-center justify-center shadow-sm shrink-0']">
                                    <!-- Top Ad Thumb -->
                                    <svg v-if="pkg.type === 'top'" class="w-4 h-4 text-white" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M1 21h4V9H1v12zm22-11c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L14.17 1 7.59 7.59C7.22 7.95 7 8.45 7 9v10c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-2z" />
                                    </svg>
                                    <!-- Pole Position Plus -->
                                    <svg v-else-if="pkg.type === 'pole'" class="w-2.5 h-2.5 text-white" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="5"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </div>

                                <!-- Title & Duration -->
                                <div class="flex items-center gap-2">
                                    <span class="text-nsmall   text-black-dark">{{ pkg.title }}</span>
                                    <span v-if="pkg.duration"
                                        class="px-1 py-0.5 bg-blue-100 text-black-light text-xxsmall font-medium rounded-sm  uppercase">
                                        {{ pkg.duration }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="text-nsmall  text-black-light">
                                    {{ pkg.type === 'pole' ? '+' : '' }} {{ formatPrice(pkg.price) }}
                                </span>
                                <button
                                    class="w-5 h-5 rounded-full bgc-gray-dark flex items-center justify-center text-white  transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div class="flex items-center justify-between pb-4">
                            <div class="flex items-center gap-1">
                                <!-- Icon -->
                                <div
                                    :class="[getIconClass(item.pkg.type), 'w-7 h-7 rounded-full flex items-center justify-center shadow-sm shrink-0']">
                                    <!-- Gallery Ad Image -->
                                    <svg v-if="item.pkg.type === 'gallery'" class="w-5 h-5 text-white" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <!-- Title & Duration -->
                                <div class="flex items-center gap-2">
                                    <span class="text-nsmall   text-black-dark">{{ item.pkg.title }}</span>
                                    <span v-if="item.pkg.duration"
                                        class="px-1 py-0.5 bg-blue-100 text-black-light text-xxsmall font-medium rounded-sm  uppercase">
                                        {{ item.pkg.duration }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="text-nsmall  text-black-light">
                                    {{ formatPrice(item.pkg.price) }}
                                </span>
                                <button
                                    class="w-5 h-5 rounded-full bgc-gray-dark flex items-center justify-center text-white  transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Subtotal Section -->
        <div class="mt-6 flex justify-end items-center gap-2">
            <span class="text-normal text-black-dark">Subtotal</span>
            <span class="text-normal text-black-dark">{{ formatPrice(subtotal) }}</span>
        </div>
    </div>
</template>

<style scoped>
/* Ensure the component blends with existing styles */
</style>
