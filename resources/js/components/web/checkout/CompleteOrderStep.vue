<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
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

const { isMobile } = useDeviceDetection();
interface Props {
    /** Cart/order items: subscription + ad package (preferred over legacy adProduct/selectedPackages) */
    items?: CartItem[];
    total?: number;
    currency?: string;
    expiryDate?: string;
    /** From completed order flash (CheckoutService); client falls back to cart package lines */
    packagePrice?: number | null;
    packageDurationLabel?: string | null;
    packageExpiryFormatted?: string | null;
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
    packagePrice: null,
    packageDurationLabel: null,
    packageExpiryFormatted: null,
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

const orderSubtotal = computed(() => {
    const items = props.items || [];
    if (items.length > 0) {
        return items.reduce((sum: number, item: CartItem) => sum + (item.price || 0), 0);
    }
    const fromPackages = allPackagesFromItems.value.reduce(
        (sum: number, pkg: AdPackageItem) => sum + (typeof pkg.price === 'number' ? pkg.price : 0),
        0
    );
    return fromPackages > 0 ? fromPackages : props.total;
});

const formatPrice = (price: number) => {
    return `${props.currency} ${price.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
};

const isValidSvgIcon = (icon: string | undefined | null): boolean => {
    if (!icon || typeof icon !== 'string') return false;
    const t = icon.trim();
    return t.includes('<svg') || t.includes('<SVG');
};
/** Admin package SVG: render as stored; only add dimensions when missing so it scales in the chip. */
const preparePackageSvgIcon = (icon: string | undefined | null): string => {
    if (!icon || !isValidSvgIcon(icon)) return '';
    let s = icon.trim();
    if (!s.includes('width=') && !s.includes('width:')) {
        s = s.replace(/<svg/gi, '<svg width="100%" height="100%"');
    }
    return s;
};
const packageIconUrl = (icon: string | null | undefined): string => {
    if (!icon || typeof icon !== 'string') return '';
    const t = icon.trim();
    if (t.startsWith('http') || t.startsWith('/')) return t;
    if (t.includes('<svg') || t.includes('<SVG')) return '';
    return asset(t);
};
const packageFirstLetter = (title: string) => (title ? title.charAt(0).toUpperCase() : '');

const primaryAdPackages = computed(() => {
    const first = adPackageItems.value[0];
    return first?.packages ?? [];
});

const fallbackPackagePriceSum = computed(() =>
    primaryAdPackages.value.reduce(
        (sum: number, p: AdPackageItem) => sum + (typeof p.price === 'number' ? p.price : 0),
        0
    )
);

const displayPackagePrice = computed((): number | null => {
    const fromBackend = props.packagePrice;
    if (typeof fromBackend === 'number' && !Number.isNaN(fromBackend)) {
        return fromBackend;
    }
    const sum = fallbackPackagePriceSum.value;
    return sum > 0 ? sum : null;
});

const displayPackageDuration = computed((): string | null => {
    const fromBackend = props.packageDurationLabel?.trim();
    if (fromBackend) {
        return fromBackend;
    }
    const durations = primaryAdPackages.value.map((p: AdPackageItem) => p.duration).filter(Boolean) as string[];
    if (!durations.length) {
        return null;
    }
    return [...new Set(durations)].join(' · ');
});

const displayPackageExpiry = computed((): string | null => {
    const fromBackend = props.packageExpiryFormatted?.trim();
    return fromBackend || null;
});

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
    <div class="mx-auto max-w-4xl  pt-2 md:pb-14 md:pt-4">
        <div
            class="rounded-xl bg-white  pt-4 pb-10 md:pb-4  "
        >
            <!-- Success -->
            <div class="mb-6 text-center md:mb-12">
                <div class="mb-5 flex justify-center">
                    <img  v-if="isMobile" :src="asset('web/images/blue-check.png')" alt="check" class="h-[4.5rem] w-[4.5rem] shrink-0 md:h-16 md:w-16" />
                    <svg v-if="!isMobile"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        class="h-[4.5rem] w-[4.5rem] shrink-0 md:h-16 md:w-16 "
                        aria-hidden="true"
                    >
                        <path
                            d="m22.72 10.35 -1.84 -1.48a1.09 1.09 0 0 1 -0.4 -1l0.25 -2.34a2.09 2.09 0 0 0 -2.3 -2.31l-2.35 0.25a1.09 1.09 0 0 1 -1 -0.4l-1.45 -1.81a2.16 2.16 0 0 0 -3.26 0L8.89 3.1a1.09 1.09 0 0 1 -1 0.4l-2.32 -0.25a2.09 2.09 0 0 0 -2.3 2.31l0.25 2.34a1.09 1.09 0 0 1 -0.4 1l-1.84 1.45a2.09 2.09 0 0 0 0 3.26l1.84 1.48a1.1 1.1 0 0 1 0.4 1l-0.25 2.35a2.07 2.07 0 0 0 0.6 1.7 2 2 0 0 0 1.7 0.6l2.35 -0.25a1.09 1.09 0 0 1 1 0.4l1.48 1.84a2.09 2.09 0 0 0 3.26 0l1.48 -1.84a1.09 1.09 0 0 1 1 -0.4l2.35 0.25a2 2 0 0 0 1.7 -0.6 2.07 2.07 0 0 0 0.6 -1.7l-0.25 -2.35a1.1 1.1 0 0 1 0.4 -1l1.84 -1.48a2.09 2.09 0 0 0 0 -3.26Zm-10.32 4.7a1.79 1.79 0 0 1 -2.67 0.19L7.29 12.8a1 1 0 1 1 1.42 -1.42L11 13.63l3.91 -5.21a1 1 0 0 1 1.6 1.2Z"
                            fill="#00C896"
                            stroke-width="1"
                        />
                    </svg>


                </div>
                <h2 class="text-xxlarge font-semibold text-[#00C896] md:text-3xl text-left md:text-center ">Thank you for your purchase!</h2>
                <p class="mx-auto  max-w-2xl text-sm leading-relaxed text-black-light md:text-base text-left md:text-center  " >
                    <template v-if="subscriptionItems.length > 0">
                        You have successfully purchased a Bylaa Premium account. Your Premium account will remain active
                        until
                        <span class="font-medium text-gray-900">{{ expiryDate }}</span
                        >.
                    </template>

                    <template v-else> Your order has been completed successfully. </template>
                </p>
            </div>

            <!-- Order details -->
            <div class="mb-5 md:mb-2 overflow-hidden rounded-lg border border-gray-normal ">
                <div v-if="isMobile"
                    class="flex items-center justify-between gap-4 md:bg-[#F9FBFC] px-2 md:px-4 py-2"
                >
                    <h3 class="min-w-0 text-normal xxl:text-nlarge font-semibold text-black-light">Order details</h3>
                    <span
                        class="shrink-0 text-normal font-semibold tabular-nums text-light-blue  "
                        >{{ formatPrice(props.total) }}</span
                    >
                    </div>
                    <div v-if="!isMobile"
                    class=" flex items-center justify-center gap-2 md:bg-[#F9FBFC] px-2 md:px-4 py-2"
                >
                <img :src="asset('web/images/rocket.png')" alt="check" class=" shrink-0 h-5 w-5" />
                    <h3 class="min-w-0 text-normal xxl:text-large font-semibold text-center text-black-light">Your Ad is Fully <span class="text-green">Boosted</span></h3>
                </div>
                <!-- md:py-6 -->
                <div class="space-y-5 px-2 md:px-4 py-2 ">
                    <!-- Subscription rows -->
                    <div v-if="subscriptionItems.length > 0" class="space-y-4">
                        <div
                            v-for="item in subscriptionItems"
                            :key="item.id"
                            class="flex gap-3 border-b border-gray-100 pb-4 last:border-0 last:pb-0"
                        >
                            <div
                                class="flex h-7.5 w-7.5 shrink-0 items-center justify-center rounded-full bgc-blue text-white"
                            >
                            <svg
                                class="h-5 w-5 text-white"
                                viewBox="0 0 15 20"
                                aria-hidden="true"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M5.32031 11.1429L6.14062 8.42857L3.98438 6.66667H6.65625L7.5 4L8.34375 6.66667H11.0156L8.83594 8.42857L9.65625 11.1429L7.5 9.45238L5.32031 11.1429ZM1.875 20V12.6429C1.28125 11.9762 0.820313 11.2143 0.492188 10.3571C0.164063 9.5 0 8.5873 0 7.61905C0 5.49206 0.726562 3.69048 2.17969 2.21429C3.63281 0.738095 5.40625 0 7.5 0C9.59375 0 11.3672 0.738095 12.8203 2.21429C14.2734 3.69048 15 5.49206 15 7.61905C15 8.5873 14.8359 9.5 14.5078 10.3571C14.1797 11.2143 13.7188 11.9762 13.125 12.6429V20L7.5 18.0952L1.875 20ZM7.5 13.3333C9.0625 13.3333 10.3906 12.7778 11.4844 11.6667C12.5781 10.5556 13.125 9.20635 13.125 7.61905C13.125 6.03175 12.5781 4.68254 11.4844 3.57143C10.3906 2.46032 9.0625 1.90476 7.5 1.90476C5.9375 1.90476 4.60938 2.46032 3.51562 3.57143C2.42188 4.68254 1.875 6.03175 1.875 7.61905C1.875 9.20635 2.42188 10.5556 3.51562 11.6667C4.60938 12.7778 5.9375 13.3333 7.5 13.3333ZM3.75 17.1667L7.5 16.1905L11.25 17.1667V14.2143C10.7031 14.5317 10.1131 14.7819 9.48 14.9648C8.84688 15.1476 8.18688 15.2387 7.5 15.2381C6.81313 15.2375 6.15281 15.146 5.51906 14.9638C4.88531 14.7816 4.29563 14.5321 3.75 14.2152V17.1667Z"
                                    fill="currentColor"
                                />
                            </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-normal xxl:text-nlarge font-semibold text-black-light">
                                    {{ item.title || item.description || 'Bylaa Premium' }}
                                </p>
                                <p
                                    v-if="item.description && item.description !== item.title"
                                    class="mt-1 text-small leading-relaxed text-black-light"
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
                            <!-- <div
                                class="flex h-16 w-16 shrink-0 overflow-hidden rounded-md border border-gray-200 bg-white md:h-20 md:w-20"
                            >
                                <img
                                    :src="getProductImageUrl(item.product)"
                                    :alt="item.product!.title"
                                    class="h-full w-full object-cover"
                                    @error="onProductImageError"
                                />
                            </div> -->
                            <div class="min-w-0 flex-1">
                                <!-- <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                                    <p class="text-normal xxl:text-nlarge font-medium text-black-light w-30 md:w-60 ">
                                        {{ item.product!.title }}
                                    </p>
                                    <span class="shrink-0 text-sm font-bold text-light-blue md:text-base">{{
                                        formatPrice(item.price)
                                    }}</span>
                                </div> -->
                                <div class="mt-2 space-y-4">
                                    <div
                                        v-for="pkg in item.packages"
                                        :key="pkg.id"
                                        class="flex w-full flex-nowrap items-center gap-3 md:flex-wrap"
                                    >
                                        <span
                                            class="flex h-6 w-6 shrink-0 items-center justify-center overflow-hidden rounded-full text-black-light"
                                        >
                                            <span
                                                v-if="isValidSvgIcon(pkg.icon)"
                                                v-html="preparePackageSvgIcon(pkg.icon)"
                                                class="flex h-full w-full items-center justify-center [&>svg]:m-auto [&>svg]:block [&>svg]:h-full [&>svg]:w-full"
                                            />
                                            <img
                                                v-else-if="packageIconUrl(pkg.icon)"
                                                :src="packageIconUrl(pkg.icon)"
                                                :alt="pkg.title"
                                                class="h-full w-full object-contain"
                                            />
                                            <span v-else class="text-small font-bold leading-none">{{
                                                packageFirstLetter(pkg.title)
                                            }}</span>
                                        </span>
                                        <span class="min-w-24 flex-1 text-nsmall xxl:text-nlarge text-black-light md:flex-none">{{
                                            pkg.title
                                        }}</span>
                                        <!-- <span
                                            v-if="pkg.duration"
                                            class="ml-auto shrink-0 rounded-full  bgc-green px-2.5 py-0.5 text-xxsmall font-semibold uppercase tracking-wide text-white md:ml-0"
                                            >{{ pkg.duration }}</span
                                        > -->
                                        <span
                                            class="ml-auto inline-flex shrink-0 items-center gap-2 rounded-full bg-[#DCFCE7] px-3 py-1.5 text-xsmall font-medium uppercase tracking-wide text-[#34803D] md:ml-0"
                                        >
                                            <span
                                                class="size-2 shrink-0 rounded-full bg-[#00C853]"
                                                aria-hidden="true"
                                            />
                                            Active now
                                        </span>
                                    </div>
                                </div>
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
                                        class="flex h-6 w-6 shrink-0 items-center justify-center overflow-hidden rounded-full text-black-light"
                                    >
                                        <span
                                            v-if="isValidSvgIcon(pkg.icon)"
                                            v-html="preparePackageSvgIcon(pkg.icon)"
                                            class="flex h-full w-full items-center justify-center [&>svg]:m-auto [&>svg]:block [&>svg]:h-full [&>svg]:w-full"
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

                    <!-- Subtotal & total (dynamic; matches order summary reference) -->
                    <!-- <div class="mt-4 space-y-3 border-t border-gray-200 pt-4">
                        <div class="flex items-center justify-between gap-4 text-sm text-black-light md:text-base">
                            <span>Subtotal</span>
                            <span class="shrink-0 font-medium text-black-light tabular-nums">{{
                                formatPrice(orderSubtotal)
                            }}</span>
                        </div>
                        <div
                            class="flex items-center justify-between gap-4 text-sm font-semibold text-black-light md:text-base"
                        >
                            <span>Total</span>
                            <span class="shrink-0 font-semibold text-light-blue tabular-nums">{{
                                formatPrice(props.total)
                            }}</span>
                        </div>
                    </div> -->
                </div>

                <p v-if="adPackageItems.length > 0 && !isMobile"

                    class="text-normal w-2xl text-black-light leading-relaxed my-4 px-2 md:px-5">
                    Your ad(s) will appear within <span class="font-medium text-black-dark">60 Minutes</span>.
                    <template v-if="adCategoryName"> Category: <span class="font-medium text-black-dark">{{ adCategoryName }}</span>.</template>
                    Please reload the category page to see your ad.
                </p>
                <div
                    v-if="adPackageItems.length > 0"
                    class="mx-4 mt-4 mb-4 border-t border-graylightest px-1 pt-4 md:px-2"
                >
                    <div class="grid grid-cols-2 gap-x-4 gap-y-4 sm:grid-cols-4 sm:gap-6">
                        <div class="flex min-w-0 flex-col gap-1">
                            <span class="text-xxsmall uppercase tracking-wide text-icity"
                                >Package price</span
                            >
                            <span class="text-nsmall font-medium tabular-nums text-black-darker">{{
                                displayPackagePrice != null ? formatPrice(displayPackagePrice) : '—'
                            }}</span>
                        </div>
                        <div class="flex w-22 ms-auto md:mx-auto flex-col gap-1">
                            <span class="text-xxsmall uppercase tracking-wide text-icity"
                                >Duration</span
                            >
                            <span class="text-nsmall font-medium text-black-darker">{{
                                displayPackageDuration ?? '—'
                            }}</span>
                        </div>
                        <div class="flex w-25 md:ms-auto   flex-col gap-1">
                            <span class="text-xxsmall  uppercase tracking-wide text-icity"
                                >Expiry date</span
                            >
                            <span class="text-nsmall font-medium text-black-darker">{{
                                displayPackageExpiry ?? '—'
                            }}</span>
                        </div>
                        <div class="flex w-22 ms-auto  min-w-0 flex-col gap-1">
                            <span class="text-xxsmall  uppercase tracking-wide text-icity"
                                >Order details</span
                            >
                            <span class="text-nsmall font-medium tabular-nums text-light-blue">{{
                                formatPrice(props.total)
                            }}</span>
                        </div>
                    </div>
                </div>

            </div>
            <div v-if="isMobile" class="flex items-start gap-1.5 bg-[#0ACF83]/10 px-2 py-1 rounded-md" >
                <svg width="22" height="22" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7 10.5C7.19833 10.5 7.3647 10.4328 7.4991 10.2984C7.6335 10.164 7.70046 9.99786 7.7 9.8V7C7.7 6.80166 7.6328 6.63553 7.4984 6.5016C7.364 6.36766 7.19786 6.30047 7 6.3C6.80213 6.29953 6.636 6.36673 6.5016 6.5016C6.3672 6.63647 6.3 6.8026 6.3 7V9.8C6.3 9.99833 6.3672 10.1647 6.5016 10.2991C6.636 10.4335 6.80213 10.5005 7 10.5ZM7 4.9C7.19833 4.9 7.3647 4.8328 7.4991 4.6984C7.6335 4.564 7.70046 4.39787 7.7 4.2C7.69953 4.00213 7.63233 3.836 7.4984 3.7016C7.36446 3.5672 7.19833 3.5 7 3.5C6.80166 3.5 6.63553 3.5672 6.5016 3.7016C6.36766 3.836 6.30046 4.00213 6.3 4.2C6.29953 4.39787 6.36673 4.56423 6.5016 4.6991C6.63646 4.83397 6.8026 4.90093 7 4.9ZM7 14C6.03166 14 5.12166 13.8161 4.27 13.4484C3.41833 13.0807 2.6775 12.582 2.0475 11.9525C1.4175 11.323 0.918867 10.5821 0.551601 9.73C0.184334 8.87786 0.000467552 7.96786 8.86075e-07 7C-0.00046578 6.03213 0.183401 5.12213 0.551601 4.27C0.9198 3.41787 1.41843 2.67703 2.0475 2.0475C2.67657 1.41797 3.4174 0.919333 4.27 0.5516C5.1226 0.183867 6.0326 0 7 0C7.9674 0 8.87739 0.183867 9.72999 0.5516C10.5826 0.919333 11.3234 1.41797 11.9525 2.0475C12.5816 2.67703 13.0804 3.41787 13.4491 4.27C13.8178 5.12213 14.0014 6.03213 14 7C13.9986 7.96786 13.8147 8.87786 13.4484 9.73C13.0821 10.5821 12.5834 11.323 11.9525 11.9525C11.3216 12.582 10.5807 13.0809 9.72999 13.4491C8.87926 13.8173 7.96926 14.0009 7 14ZM7 12.6C8.56333 12.6 9.88749 12.0575 10.9725 10.9725C12.0575 9.8875 12.6 8.56333 12.6 7C12.6 5.43667 12.0575 4.1125 10.9725 3.0275C9.88749 1.9425 8.56333 1.4 7 1.4C5.43666 1.4 4.1125 1.9425 3.0275 3.0275C1.9425 4.1125 1.4 5.43667 1.4 7C1.4 8.56333 1.9425 9.8875 3.0275 10.9725C4.1125 12.0575 5.43666 12.6 7 12.6Z" fill="#17B782"/>
</svg>

            <p class="text-xsmall  text-black-light leading-relaxed mt-0.5  ">
                Your ad(s) will appear within <span class="text-xsmall font-medium text-black-dark">60 Minutes</span>.
                <template v-if="adCategoryName"> Category: <span class="text-xsmall font-medium text-black-dark">{{ adCategoryName }}</span>.</template>
                Please reload the category page to see your ad.
            </p>
            </div>

        </div>


        <!-- Ad Details Card (only when we have ad product from items or legacy) -->
        <div v-if="firstAdProduct && !isMobile"
            class="bg-white rounded-sm border border-gray-normal overflow-hidden mb-4">
            <div class="bg-premium-column px-4 py-3 border-b border-gray-normal flex justify-between items-center">
                <h3 class="text-normal xxl:text-nlarge font-semibold text-black-light">Ad details</h3>
                <span v-if="firstAdProduct?.id != null" class="text-nsmall xxl:text-normal font-semibold text-black-light">(ID. {{
                    firstAdProduct.id }})</span>
            </div>
            <div class="px-4 py-8">
                <div class="flex flex-col md:flex-row gap-6">
                    <!-- Left: image -->
                    <div class="w-full h-40 md:w-52 md:h-48 bg-gray-50 rounded-md overflow-hidden shrink-0">
                        <img :src="getProductImageUrl(firstAdProduct)" :alt="resolvedAdTitle"
                            class="w-full h-full " @error="onProductImageError" />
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
        </div>
         <!-- CTA -->
         <div class="flex justify-center  pt-8">
                <Link
                    :href="route('my-account.my-ads')"
                    class="w-64  rounded-lg md:rounded-md bg-[#FF7262] md:bg-[#00C896]  py-2 text-center text-large font-medium text-white  transition-colors hover:bg-[#00b386] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#00C896]/40 "
                >
                    Go to My Ads
                </Link>
            </div>
    </div>
</template>
