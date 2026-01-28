<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface AdPackage {
    id: number;
    type: 'top' | 'pole' | 'gallery';
    title: string;
    duration?: string;
    price: number;
}

interface AdProduct {
    title: string;
    image: string;
    packages: AdPackage[];
}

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
    adProduct?: AdProduct;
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
    <div class="space-y-4 lg:w-sm md:w-full w-full">
        <div class="bg-white rounded-xl border border-gray-lightest overflow-hidden">
            <div class="bg-premium-column p-3 border-b border-gray-lightest flex items-center justify-between">
                <h3 class="text-normal font-medium text-black-light">Shopping Cart</h3>
                <Link :href="route('cart')" class="text-small text-black-light hover:text-gray-900">
                    Edit
                </Link>
            </div>

            <div class="p-4">
                <div class="space-y-4 mb-6">
                    <div v-for="item in items" :key="item.id" class="flex items-start justify-between">
                        <div class="flex items-start space-x-2 flex-1">
                            <!-- Premium Icon -->
                            <div
                                class="w-6 h-6 flex items-center justify-center rounded-full bg-blue text-white shrink-0 mt-0.5">
                                <svg width="35" height="35" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                                    <rect width="35" height="35" rx="17.5" fill="#237CCA" />
                                    <path
                                        d="M15.3203 19.1429L16.1406 16.4286L13.9844 14.6667H16.6563L17.5 12L18.3438 14.6667H21.0156L18.8359 16.4286L19.6562 19.1429L17.5 17.4524L15.3203 19.1429ZM11.875 28V20.6429C11.2812 19.9762 10.8203 19.2143 10.4922 18.3571C10.1641 17.5 10 16.5873 10 15.619C10 13.4921 10.7266 11.6905 12.1797 10.2143C13.6328 8.7381 15.4062 8 17.5 8C19.5938 8 21.3672 8.7381 22.8203 10.2143C24.2734 11.6905 25 13.4921 25 15.619C25 16.5873 24.8359 17.5 24.5078 18.3571C24.1797 19.2143 23.7188 19.9762 23.125 20.6429V28L17.5 26.0952L11.875 28ZM17.5 21.3333C19.0625 21.3333 20.3906 20.7778 21.4844 19.6667C22.5781 18.5556 23.125 17.2063 23.125 15.619C23.125 14.0317 22.5781 12.6825 21.4844 11.5714C20.3906 10.4603 19.0625 9.90476 17.5 9.90476C15.9375 9.90476 14.6094 10.4603 13.5156 11.5714C12.4219 12.6825 11.875 14.0317 11.875 15.619C11.875 17.2063 12.4219 18.5556 13.5156 19.6667C14.6094 20.7778 15.9375 21.3333 17.5 21.3333ZM13.75 25.1667L17.5 24.1905L21.25 25.1667V22.2143C20.7031 22.5317 20.1131 22.7819 19.48 22.9648C18.8469 23.1476 18.1869 23.2387 17.5 23.2381C16.8131 23.2375 16.1528 23.146 15.5191 22.9638C14.8853 22.7816 14.2956 22.5321 13.75 22.2152V25.1667Z"
                                        fill="white" />
                                </svg>
                            </div>
                            <p class="text-xsmall w-48 text-black-light pt-1">{{ item.description || item.title }}
                            </p>
                        </div>
                        <span class="text-nsmall font-medium text-light-blue ml-4 pt-1">{{ formatPrice(item.price)
                            }}</span>
                    </div>

                    <!-- Compact Ad Product Summary -->
                    <div v-if="adProduct" class="mt-4 pt-4 border-t border-gray-lightest">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-16 h-16 bg-white border border-gray-100 rounded-sm overflow-hidden shrink-0 flex items-center justify-center">
                                <img :src="adProduct.image" :alt="adProduct.title"
                                    class="max-w-full max-h-full object-contain" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xsmall font-medium text-black-light truncate mb-1">"{{ adProduct.title
                                }}"</p>
                                <div class="space-y-0.5">
                                    <p v-for="pkg in adProduct.packages" :key="pkg.id"
                                        class="text-xxsmall text-gray-normal flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue"></span>
                                        {{ pkg.title }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="pt-6 border-t border-gray-lightest">
                    <div class="flex items-center justify-between">
                        <span class="text-normal font-medium text-black-light">Total</span>
                        <span class="text-nsmall font-semibold text-light-blue">{{ formatPrice(total) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <p class="text-xsmall text-gray-normal leading-relaxed px-1">
            *Your payment will be processed on behalf of Yalwa, Bahnstraße 2, 65205 Wiesbaden, Germany
        </p>
    </div>
</template>
