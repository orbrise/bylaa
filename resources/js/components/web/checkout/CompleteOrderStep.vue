<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';

const { route } = useRoute();

interface AdPackageItem {
    id: number;
    type?: string;
    title: string;
    duration?: string;
    price: number;
    icon?: string | null;
    ribbon_color?: string | null;
}

interface CartItem {
    id: number;
    type?: 'ad_package' | 'subscription';
    title: string; git
    description: string;
    price: number;
    product?: { id?: string | number; title: string; image: string; description?: string };
    packages?: AdPackageItem[];
}

interface AdProduct {
    id?: string | number;
    title: string;
    image: string;
    price?: number;
    description?: string;
    category?: { name: string; url: string };
}

interface Props {
    /** Cart/order items: subscription + ad package (preferred over legacy adProduct/selectedPackages) */
    items?: CartItem[];
    total?: number;
    currency?: string;
    expiryDate?: string;
    /** @deprecated Use items instead */
    adProduct?: AdProduct;
    /** @deprecated Use items (ad_package items with packages) instead */
    selectedPackages?: AdPackageItem[];
}

const props = withDefaults(defineProps<Props>(), {
    items: () => [],
    total: 0,
    currency: 'AED',
    expiryDate: '13/04/26',
    selectedPackages: () => [],
});

const subscriptionItems = computed(() =>
    (props.items || []).filter((item: CartItem) => item.type === 'subscription')
);
const adPackageItems = computed(() =>
    (props.items || []).filter(
        (item: CartItem) => item.type === 'ad_package' && item.product && item.packages && item.packages.length > 0
    )
);
const hasItems = computed(() => props.items?.length > 0);
const firstAdProduct = computed(() =>
    adPackageItems.value.length > 0 ? adPackageItems.value[0].product : props.adProduct
);
const allPackagesFromItems = computed(() => {
    const list: AdPackageItem[] = [];
    adPackageItems.value.forEach((item) => item.packages && list.push(...item.packages));
    return list.length > 0 ? list : (props.selectedPackages || []);
});

const orderSubtotal = computed(() => {
    const items = props.items || [];
    return items.reduce((sum: number, item: CartItem) => sum + (item.price || 0), 0);
});

const formatPrice = (price: number) => {
    return `${props.currency} ${price.toFixed(2)}`;
};

// Package icon: SVG (v-html), image URL, or first letter; background from ribbon_color (same as CartSummary)
const isValidSvgIcon = (icon: string | undefined | null): boolean => {
    if (!icon || typeof icon !== 'string') return false;
    const t = icon.trim();
    return t.includes('<svg') || t.includes('<SVG');
};
const processSvgIcon = (icon: string | undefined | null): string => {
    if (!icon || !isValidSvgIcon(icon)) return '';
    let out = icon
        .replace(/fill="[^"]*"/gi, 'fill="white"')
        .replace(/fill='[^']*'/gi, "fill='white'")
        .replace(/fill:\s*[^;]*/gi, 'fill: white');
    if (!out.includes('fill=') && !out.includes('fill:')) {
        out = out.replace(/<path/gi, '<path fill="white"').replace(/<circle/gi, '<circle fill="white"')
            .replace(/<rect/gi, '<rect fill="white"').replace(/<polygon/gi, '<polygon fill="white"');
    }
    out = out.replace(/stroke="[^"]*"/gi, 'stroke="white"').replace(/stroke:\s*[^;]*/gi, 'stroke: white');
    if (!out.includes('width=') && !out.includes('width:')) {
        out = out.replace(/<svg/gi, '<svg width="100%" height="100%"');
    }
    return out;
};
const packageIconUrl = (icon: string | null | undefined): string => {
    if (!icon || typeof icon !== 'string') return '';
    const t = icon.trim();
    if (t.startsWith('http') || t.startsWith('/')) return t;
    if (t.includes('<svg') || t.includes('<SVG')) return '';
    return asset(t);
};
const packageFirstLetter = (title: string) => (title ? title.charAt(0).toUpperCase() : '');
const packageIconStyle = (pkg: AdPackageItem): Record<string, string> => {
    const c = pkg.ribbon_color;
    if (c && typeof c === 'string' && c.trim() !== '') {
        return { backgroundColor: c.startsWith('#') ? c : `#${c}` };
    }
    return { backgroundColor: '#237CCA' };
};

const noImageUrl = asset('assets/images/no-image-available.jpg');
const getProductImageUrl = (product: { title: string; image: string } | undefined) => {
    if (!product?.image || typeof product.image !== 'string' || product.image.trim() === '') return noImageUrl;
    return product.image;
};
const onProductImageError = (e: Event) => {
    const el = e.target as HTMLImageElement;
    if (el) el.src = noImageUrl;
};
</script>

<template>
    <div class="max-w-4xl mx-auto p-4 p md:px-0">
        <!-- Success Header -->
        <div class="flex items-center justify-center gap-2  mb-10">
            <div class="flex justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="Check-Badge--Streamline-Ultimate"
                    height="60" width="60">
                    <path
                        d="m22.72 10.35 -1.84 -1.48a1.09 1.09 0 0 1 -0.4 -1l0.25 -2.34a2.09 2.09 0 0 0 -2.3 -2.31l-2.35 0.25a1.09 1.09 0 0 1 -1 -0.4l-1.45 -1.81a2.16 2.16 0 0 0 -3.26 0L8.89 3.1a1.09 1.09 0 0 1 -1 0.4l-2.32 -0.25a2.09 2.09 0 0 0 -2.3 2.31l0.25 2.34a1.09 1.09 0 0 1 -0.4 1l-1.84 1.45a2.09 2.09 0 0 0 0 3.26l1.84 1.48a1.1 1.1 0 0 1 0.4 1l-0.25 2.35a2.07 2.07 0 0 0 0.6 1.7 2 2 0 0 0 1.7 0.6l2.35 -0.25a1.09 1.09 0 0 1 1 0.4l1.48 1.84a2.09 2.09 0 0 0 3.26 0l1.48 -1.84a1.09 1.09 0 0 1 1 -0.4l2.35 0.25a2 2 0 0 0 1.7 -0.6 2.07 2.07 0 0 0 0.6 -1.7l-0.25 -2.35a1.1 1.1 0 0 1 0.4 -1l1.84 -1.48a2.09 2.09 0 0 0 0 -3.26Zm-10.32 4.7a1.79 1.79 0 0 1 -2.67 0.19L7.29 12.8a1 1 0 1 1 1.42 -1.42L11 13.63l3.91 -5.21a1 1 0 0 1 1.6 1.2Z"
                        fill="#0bc47d" stroke-width="1"></path>
                </svg>
            </div>
            <div>
                <h2 class="text-3xlarge font-semibold  text-green mb-1">Thank you for your purchase!</h2>
                <p class="text-black-light ml-2 text-small leading-relaxed">
                    <template v-if="subscriptionItems.length > 0">
                        Your Premium account will remain active until
                        <span class="text-black-dark">{{ expiryDate }}</span>.
                    </template>
                    <template v-else>
                        Your order has been completed successfully.
                    </template>
                </p>
            </div>
        </div>


        <!-- Order Details Card -->
        <div class="bg-white rounded-sm border border-gray-normal overflow-hidden mb-6">
            <div class="bg-premium-column px-4 py-3 border-b border-gray-normal flex justify-between items-center">
                <h3 class="text-normal font-semibold text-black-light">Order details</h3>
                <!-- <span class="text-nsmall font-bold text-light-blue">{{ formatPrice(total) }}</span> -->
            </div>

            <div class="px-4 py-6">
                <!-- Subscription items -->
                <div v-if="subscriptionItems.length > 0" class="mb-5 space-y-3">
                    <div v-for="item in subscriptionItems" :key="item.id" class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div
                                class="w-7 h-7 rounded-full bg-blue flex items-center justify-center text-white shrink-0">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                </svg>
                            </div>
                            <span class="text-nsmall font-medium text-black-light">{{ item.title || item.description
                            }}</span>
                        </div>
                        <span class="text-nsmall font-medium text-light-blue">{{ formatPrice(item.price) }}</span>
                    </div>
                </div>

                <!-- Ad package items: product + packages list + price -->
                <template v-if="adPackageItems.length > 0">
                    <div v-for="item in adPackageItems" :key="item.id"
                        :class="{ 'mt-4 pt-4 border-t border-gray-lightest': subscriptionItems.length > 0 }"
                        class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3 flex-1 min-w-0">
                            <div
                                class="w-12 h-12 rounded-sm border border-gray-100 overflow-hidden shrink-0 flex items-center justify-center bg-white">
                                <img
                                    :src="getProductImageUrl(item.product)"
                                    :alt="item.product!.title"
                                    class="max-w-full max-h-full object-contain"
                                    @error="onProductImageError"
                                />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-nsmall font-medium text-black-light">"{{ item.product!.title }}"</p>
                                <div class="space-y-1.5 mt-1">
                                    <div v-for="pkg in item.packages" :key="pkg.id"
                                        class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span :style="packageIconStyle(pkg)"
                                                class="w-6 h-6 min-w-6 rounded-full flex items-center justify-center text-white shrink-0 overflow-hidden">
                                                <span v-if="isValidSvgIcon(pkg.icon)" v-html="processSvgIcon(pkg.icon)"
                                                    class="flex items-center justify-center w-full h-full [&>svg]:w-4 [&>svg]:h-4 [&>svg]:block [&>svg]:m-auto" />
                                                <img v-else-if="packageIconUrl(pkg.icon)"
                                                    :src="packageIconUrl(pkg.icon)" :alt="pkg.title"
                                                    class="w-full h-full   object-contain" />
                                                <span v-else class="font-semibold text-[8px] leading-none">
                                                    {{ packageFirstLetter(pkg.title) }}
                                                </span>
                                            </span>
                                            <span class="text-xxsmall text-black-light truncate">{{ pkg.title
                                            }}</span>
                                            <span v-if="pkg.duration"
                                                class="px-1 py-0.5 bgc-green text-white text-xxsmall font-medium rounded-sm uppercase shrink-0">{{
                                                    pkg.duration }}</span>
                                        </div>
                                        <!-- <span class="text-xxsmall font-medium text-light-blue shrink-0">{{
                                            formatPrice(pkg.price) }}</span> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="text-nsmall font-medium text-light-blue shrink-0">{{ formatPrice(item.price)
                        }}</span>
                    </div>
                </template>

                <!-- Legacy: single ad product + selected packages (when no items) -->
                <template v-if="!hasItems && (adProduct || selectedPackages?.length)">
                    <div class="mb-5">
                        <div v-for="pkg in allPackagesFromItems" :key="pkg.id"
                            class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span :style="packageIconStyle(pkg)"
                                    class="w-7 h-7 min-w-7 rounded-full flex items-center justify-center text-white shrink-0 overflow-hidden">
                                    <span v-if="isValidSvgIcon(pkg.icon)" v-html="processSvgIcon(pkg.icon)"
                                        class="flex items-center justify-center w-full h-full [&>svg]:w-4 [&>svg]:h-4 [&>svg]:block [&>svg]:m-auto" />
                                    <img v-else-if="packageIconUrl(pkg.icon)" :src="packageIconUrl(pkg.icon)"
                                        :alt="pkg.title" class="w-full h-full object-contain" />
                                    <span v-else class="font-semibold text-[10px] leading-none">{{
                                        packageFirstLetter(pkg.title) }}</span>
                                </span>
                                <span class="text-nsmall font-medium text-black-light">{{ pkg.title }}</span>
                                <span v-if="pkg.duration"
                                    class="px-1 py-0.5 bgc-green text-white text-xxsmall font-medium rounded-sm uppercase">{{
                                        pkg.duration }}</span>
                            </div>
                            <span v-if="typeof pkg.price === 'number'"
                                class="text-nsmall font-medium text-light-blue">{{ formatPrice(pkg.price) }}</span>
                        </div>
                    </div>
                </template>

                <!-- Subtotal & Total -->
                <div class="mt-5 pt-4 border-t border-gray-lightest space-y-3">
                    <div class="flex justify-between text-nsmall">
                        <span class="text-black-light">Subtotal</span>
                        <span class="font-medium text-black-dark">{{ formatPrice(orderSubtotal) }}</span>
                    </div>
                    <div class="flex justify-between text-normal font-semibold">
                        <span class="text-black-light">Total</span>
                        <span class="text-light-blue">{{ formatPrice(total) }}</span>
                    </div>
                </div>

                <p v-if="adPackageItems.length > 0" class="text-small w-xl text-black-light leading-relaxed mt-4">
                    Your ad(s) will appear within <span class="font-medium text-black-dark">60 Minutes</span>.
                    Please reload the category page to see your ad.
                </p>
            </div>
        </div>

        <!-- Ad Details Card (only when we have ad product from items or legacy) -->
        <div v-if="firstAdProduct" class="bg-white rounded-sm border border-gray-normal overflow-hidden mb-12">
            <div class="bg-premium-column px-4 py-3 border-b border-gray-normal flex justify-between items-center">
                <h3 class="text-normal font-semibold text-black-light">Ad details</h3>
                <span v-if="firstAdProduct?.id != null" class="text-nsmall font-semibold text-black-light">(ID. {{
                    firstAdProduct.id }})</span>
            </div>
            <div class="px-6 py-8">
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="w-full md:w-52 h-40 bg-gray-50 rounded-md overflow-hidden shrink-0">
                        <img
                            :src="getProductImageUrl(firstAdProduct)"
                            :alt="firstAdProduct.title"
                            class="w-full h-full object-cover"
                            @error="onProductImageError"
                        />
                    </div>
                    <div class="flex-1 py-4">
                        <h4 class="text-normal font-medium text-black-light mb-2 uppercase tracking-wide">{{
                            firstAdProduct.title }}</h4>
                        <p v-if="firstAdProduct?.description"
                            class="text-small text-black-light leading-relaxed whitespace-pre-line">
                            {{ firstAdProduct.description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Button -->
        <div class="flex justify-center mb-20">
            <Link :href="route('home')"
                class="w-48 py-1.5 bgc-green text-white font-medium rounded-sm transition-all text-center text-small">
                Go to Home
            </Link>
        </div>
    </div>
</template>
