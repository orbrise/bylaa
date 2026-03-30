<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';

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
    title: string;
    description: string;
    price: number;
    product?: {
        id?: string | number;
        title: string;
        image: string;
        description?: string;
        price?: number | string;
        category?: { name: string; url: string };
    };
    packages?: AdPackageItem[];
}

interface AdProduct {
    id?: string | number;
    title: string;
    image: string;
    price?: number | string;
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

const { route } = useRoute();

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
const firstAdItem = computed(() =>
    adPackageItems.value.length > 0 ? adPackageItems.value[0] : null
);
const resolvedAdTitle = computed(() =>
    firstAdProduct.value?.title || firstAdItem.value?.title || ''
);
const resolvedAdDescription = computed(() =>
    firstAdProduct.value?.description ?? firstAdItem.value?.description ?? ''
);
const resolvedAdPrice = computed(() => {
    const adPrice = firstAdProduct.value?.price;
    if (adPrice != null && (typeof adPrice === 'number' ? adPrice : parseFloat(String(adPrice))) > 0) {
        return typeof adPrice === 'number' ? adPrice : parseFloat(String(adPrice));
    }
    return firstAdItem.value?.price ?? 0;
});
const adCategoryName = computed(() => firstAdProduct.value?.category?.name?.trim() || '');
const allPackagesFromItems = computed(() => {
    const list: AdPackageItem[] = [];
    adPackageItems.value.forEach((item) => item.packages && list.push(...item.packages));
    return list.length > 0 ? list : (props.selectedPackages || []);
});

const formatPrice = (price: number) => {
    return `${props.currency} ${price.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
};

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
        out = out
            .replace(/<path/gi, '<path fill="white"')
            .replace(/<circle/gi, '<circle fill="white"')
            .replace(/<rect/gi, '<rect fill="white"')
            .replace(/<polygon/gi, '<polygon fill="white"');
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
    <div class="mx-auto max-w-4xl pb-10 pt-2 md:pb-14 md:pt-4">
        <div
            class="rounded-xl border border-gray-200/90 bg-white px-5 py-8 shadow-sm md:px-10 md:py-10"
        >
            <!-- Success -->
            <div class="mb-10 text-center md:mb-12">
                <div class="mb-5 flex justify-center">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        class="h-[4.5rem] w-[4.5rem] shrink-0 md:h-16 md:w-16"
                        aria-hidden="true"
                    >
                        <path
                            d="m22.72 10.35 -1.84 -1.48a1.09 1.09 0 0 1 -0.4 -1l0.25 -2.34a2.09 2.09 0 0 0 -2.3 -2.31l-2.35 0.25a1.09 1.09 0 0 1 -1 -0.4l-1.45 -1.81a2.16 2.16 0 0 0 -3.26 0L8.89 3.1a1.09 1.09 0 0 1 -1 0.4l-2.32 -0.25a2.09 2.09 0 0 0 -2.3 2.31l0.25 2.34a1.09 1.09 0 0 1 -0.4 1l-1.84 1.45a2.09 2.09 0 0 0 0 3.26l1.84 1.48a1.1 1.1 0 0 1 0.4 1l-0.25 2.35a2.07 2.07 0 0 0 0.6 1.7 2 2 0 0 0 1.7 0.6l2.35 -0.25a1.09 1.09 0 0 1 1 0.4l1.48 1.84a2.09 2.09 0 0 0 3.26 0l1.48 -1.84a1.09 1.09 0 0 1 1 -0.4l2.35 0.25a2 2 0 0 0 1.7 -0.6 2.07 2.07 0 0 0 0.6 -1.7l-0.25 -2.35a1.1 1.1 0 0 1 0.4 -1l1.84 -1.48a2.09 2.09 0 0 0 0 -3.26Zm-10.32 4.7a1.79 1.79 0 0 1 -2.67 0.19L7.29 12.8a1 1 0 1 1 1.42 -1.42L11 13.63l3.91 -5.21a1 1 0 0 1 1.6 1.2Z"
                            fill="#00C896"
                            stroke-width="1"
                        />
                    </svg>
                </div>
                <h2 class="text-2xl font-semibold text-[#00C896] md:text-3xl">Thank you for your purchase!</h2>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-gray-700 md:text-base">
                    <template v-if="subscriptionItems.length > 0">
                        You have successfully purchased a Bylaa Premium account. Your Premium account will remain active
                        until
                        <span class="font-medium text-gray-900">{{ expiryDate }}</span
                        >.
                    </template>
                    <template v-else-if="adPackageItems.length > 0">
                        You have successfully completed your purchase. Thank you for choosing Bylaa.
                    </template>
                    <template v-else> Your order has been completed successfully. </template>
                </p>
            </div>

            <!-- Order details -->
            <div class="mb-6 overflow-hidden rounded-lg border border-gray-200 md:mb-8">
                <div
                    class="flex items-center justify-between border-b border-gray-100 bg-gray-50/90 px-4 py-3 md:px-5"
                >
                    <h3 class="text-sm font-semibold text-gray-800 md:text-base">Order details</h3>
                    <span class="text-sm font-bold text-light-blue md:text-base">{{ formatPrice(total) }}</span>
                </div>

                <div class="space-y-5 px-4 py-5 md:px-5 md:py-6">
                    <!-- Subscription rows -->
                    <div v-if="subscriptionItems.length > 0" class="space-y-4">
                        <div
                            v-for="item in subscriptionItems"
                            :key="item.id"
                            class="flex gap-3 border-b border-gray-100 pb-4 last:border-0 last:pb-0"
                        >
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-[#237CCA] text-white"
                            >
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"
                                    />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-gray-800">
                                    {{ item.title || item.description || 'Bylaa Premium' }}
                                </p>
                                <p
                                    v-if="item.description && item.description !== item.title"
                                    class="mt-1 text-sm leading-relaxed text-gray-600"
                                >
                                    {{ item.description }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Ad package line items -->
                    <template v-if="adPackageItems.length > 0">
                        <div
                            v-for="item in adPackageItems"
                            :key="item.id"
                            :class="{ 'border-t border-gray-100 pt-5': subscriptionItems.length > 0 }"
                            class="flex gap-3"
                        >
                            <div
                                class="flex h-16 w-16 shrink-0 overflow-hidden rounded-md border border-gray-200 bg-white md:h-20 md:w-20"
                            >
                                <img
                                    :src="getProductImageUrl(item.product)"
                                    :alt="item.product!.title"
                                    class="h-full w-full object-cover"
                                    @error="onProductImageError"
                                />
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <p class="text-sm font-semibold text-gray-800 md:text-base">
                                        {{ item.product!.title }}
                                    </p>
                                    <span class="shrink-0 text-sm font-bold text-light-blue md:text-base">{{
                                        formatPrice(item.price)
                                    }}</span>
                                </div>
                                <div class="mt-2 space-y-2">
                                    <div
                                        v-for="pkg in item.packages"
                                        :key="pkg.id"
                                        class="flex flex-wrap items-center gap-2"
                                    >
                                        <span
                                            :style="packageIconStyle(pkg)"
                                            class="flex h-7 w-7 shrink-0 items-center justify-center overflow-hidden rounded-full text-white"
                                        >
                                            <span
                                                v-if="isValidSvgIcon(pkg.icon)"
                                                v-html="processSvgIcon(pkg.icon)"
                                                class="flex h-full w-full items-center justify-center [&>svg]:m-auto [&>svg]:block [&>svg]:h-3.5 [&>svg]:w-3.5"
                                            />
                                            <img
                                                v-else-if="packageIconUrl(pkg.icon)"
                                                :src="packageIconUrl(pkg.icon)"
                                                :alt="pkg.title"
                                                class="h-full w-full object-contain"
                                            />
                                            <span v-else class="text-[9px] font-bold leading-none">{{
                                                packageFirstLetter(pkg.title)
                                            }}</span>
                                        </span>
                                        <span class="text-sm text-gray-700">{{ pkg.title }}</span>
                                        <span
                                            v-if="pkg.duration"
                                            class="rounded-full bg-[#00C896] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-white"
                                            >{{ pkg.duration }}</span
                                        >
                                    </div>
                                </div>
                                <p class="mt-3 text-sm leading-relaxed text-gray-600">
                                    Your ad will appear within
                                    <span class="font-bold text-gray-900">60 Minutes</span>.
                                    <template v-if="adCategoryName">
                                        Category:
                                        <span class="font-bold text-[#FF7F66]">{{ adCategoryName }}</span
                                        >.
                                    </template>
                                    Please reload the category page to see your ad.
                                </p>
                            </div>
                        </div>
                    </template>

                    <!-- Legacy packages -->
                    <template v-if="!hasItems && (adProduct || selectedPackages?.length)">
                        <div class="space-y-3">
                            <div
                                v-for="pkg in allPackagesFromItems"
                                :key="pkg.id"
                                class="flex items-center justify-between gap-2"
                            >
                                <div class="flex items-center gap-2">
                                    <span
                                        :style="packageIconStyle(pkg)"
                                        class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full text-white"
                                    >
                                        <span
                                            v-if="isValidSvgIcon(pkg.icon)"
                                            v-html="processSvgIcon(pkg.icon)"
                                            class="flex h-full w-full items-center justify-center [&>svg]:m-auto [&>svg]:block [&>svg]:h-4 [&>svg]:w-4"
                                        />
                                        <img
                                            v-else-if="packageIconUrl(pkg.icon)"
                                            :src="packageIconUrl(pkg.icon)"
                                            :alt="pkg.title"
                                            class="h-full w-full object-contain"
                                        />
                                        <span v-else class="text-[10px] font-bold leading-none">{{
                                            packageFirstLetter(pkg.title)
                                        }}</span>
                                    </span>
                                    <span class="text-sm font-medium text-gray-800">{{ pkg.title }}</span>
                                    <span
                                        v-if="pkg.duration"
                                        class="rounded-full bg-[#00C896] px-2 py-0.5 text-[10px] font-semibold uppercase text-white"
                                        >{{ pkg.duration }}</span
                                    >
                                </div>
                                <span
                                    v-if="typeof pkg.price === 'number'"
                                    class="text-sm font-bold text-light-blue"
                                    >{{ formatPrice(pkg.price) }}</span
                                >
                            </div>
                        </div>
                    </template>
                </div>

                <p v-if="adPackageItems.length > 0 && !isMobile"
                    class="text-small w-xl text-black-light leading-relaxed mt-4">
                    Your ad(s) will appear within <span class="font-medium text-black-dark">60 Minutes</span>.
                    <template v-if="adCategoryName"> Category: <span class="font-medium text-black-dark">{{ adCategoryName }}</span>.</template>
                    Please reload the category page to see your ad.
                </p>
            </div>

            <p class="text-xsmall  text-black-light leading-relaxed mt-0.5  ">
                Your ad(s) will appear within <span class="text-xsmall font-medium text-black-dark">60 Minutes</span>.
                <template v-if="adCategoryName"> Category: <span class="text-xsmall font-medium text-black-dark">{{ adCategoryName }}</span>.</template>
                Please reload the category page to see your ad.
            </p>
        </div>


        <!-- Ad Details Card (only when we have ad product from items or legacy) -->
        <div v-if="firstAdProduct && !isMobile"
            class="bg-white rounded-sm border border-gray-normal overflow-hidden mb-12">
            <div class="bg-premium-column px-4 py-3 border-b border-gray-normal flex justify-between items-center">
                <h3 class="text-normal xxl:text-nlarge font-semibold text-black-light">Ad details</h3>
                <span v-if="firstAdProduct?.id != null" class="text-nsmall xxl:text-normal font-semibold text-black-light">(ID. {{
                    firstAdProduct.id }})</span>
            </div>
            <div class="px-6 py-8">
                <div class="flex flex-col md:flex-row gap-6">
                    <!-- Left: image -->
                    <div class="w-full h-40 md:w-52 md:h-48 bg-gray-50 rounded-md overflow-hidden shrink-0">
                        <img :src="getProductImageUrl(firstAdProduct)" :alt="resolvedAdTitle"
                            class="w-full h-full object-cover" @error="onProductImageError" />
                    </div>
                    <!-- Right: title, price, description -->
                    <div class="flex flex-col justify-center gap-2 ">
                        <h4 class="text-normal xxl:text-nlarge font-medium text-black-light  uppercase tracking-wide">{{
                            resolvedAdTitle }}</h4>
                        <p v-if="resolvedAdPrice > 0"
                            class="text-nlarge xxl:text-xlarge font-semibold text-blue ">{{ formatPrice(resolvedAdPrice) }}</p>
                        <p v-if="resolvedAdDescription"
                            class=" w-md lg:w-lg  text-small text-black-light leading-relaxed whitespace-pre-line line-clamp-4 ">
                            {{ resolvedAdDescription }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="flex justify-center border-t border-gray-100 pt-8">
                <Link
                    :href="route('my-account.my-ads')"
                    class="w-full max-w-md rounded-lg bg-[#00C896] px-8 py-3.5 text-center text-sm font-medium text-white shadow-sm transition-colors hover:bg-[#00b386] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#00C896]/40 md:w-auto md:min-w-[14rem]"
                >
                    Go to My Ads
                </Link>
            </div>
        </div>
    </div>
</template>
