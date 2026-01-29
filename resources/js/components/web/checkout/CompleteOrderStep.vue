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
</script>

<template>
    <div class="max-w-4xl mx-auto p-4 p md:px-0">
        <!-- Success Header -->
        <div class="text-center mb-10">
            <div class="flex justify-center mb-3">
                <svg width="76" height="76" viewBox="0 0 76 76" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <mask id="mask0_1412_1697" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                        width="76" height="76">
                        <path d="M0 0H76V76H0V0Z" fill="white" />
                    </mask>
                    <g mask="url(#mask0_1412_1697)">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M26.2025 16.6244H29.1523L31.2423 14.5344L36.3248 9.45195C36.5454 9.23077 36.8075 9.0553 37.096 8.93557C37.3846 8.81583 37.6939 8.7542 38.0063 8.7542C38.3187 8.7542 38.628 8.81583 38.9165 8.93557C39.2051 9.0553 39.4672 9.23077 39.6878 9.45195L44.7703 14.5344L46.8603 16.6244H57.0063C57.6362 16.6244 58.2403 16.8747 58.6857 17.3201C59.1311 17.7655 59.3813 18.3696 59.3813 18.9994V29.1455L61.4713 31.2355L66.5538 36.3179C66.775 36.5386 66.9504 36.8007 67.0702 37.0892C67.1899 37.3777 67.2515 37.6871 67.2515 37.9995C67.2515 38.3118 67.1899 38.6212 67.0702 38.9097C66.9504 39.1982 66.775 39.4603 66.5538 39.681L61.4713 44.7635L59.3813 46.8535V56.9995C59.3813 57.6293 59.1311 58.2334 58.6857 58.6788C58.2403 59.1242 57.6362 59.3745 57.0063 59.3745H46.8603L44.7703 61.4645L39.6878 66.547C39.4672 66.7681 39.2051 66.9436 38.9165 67.0633C38.628 67.1831 38.3187 67.2447 38.0063 67.2447C37.6939 67.2447 37.3846 67.1831 37.096 67.0633C36.8075 66.9436 36.5454 66.7681 36.3248 66.547L31.2423 61.4645L29.1523 59.3745H19.0063C18.3764 59.3745 17.7723 59.1242 17.3269 58.6788C16.8815 58.2334 16.6313 57.6293 16.6313 56.9995V46.8535L14.5413 44.7635L9.45879 39.681C9.23761 39.4603 9.06213 39.1982 8.9424 38.9097C8.82267 38.6212 8.76104 38.3118 8.76104 37.9995C8.76104 37.6871 8.82267 37.3777 8.9424 37.0892C9.06213 36.8007 9.23761 36.5386 9.45879 36.3179L14.5413 31.2355L16.6313 29.1455V18.9994C16.6313 18.3696 16.8815 17.7655 17.3269 17.3201C17.7723 16.8747 18.3764 16.6244 19.0063 16.6244H26.2025ZM44.7275 4.4122C43.8452 3.52892 42.7975 2.82821 41.6442 2.35013C40.4909 1.87205 39.2547 1.62598 38.0063 1.62598C36.7578 1.62598 35.5216 1.87205 34.3684 2.35013C33.2151 2.82821 32.1673 3.52892 31.285 4.4122L26.2073 9.49945H19.0063C16.4867 9.49945 14.0704 10.5003 12.2888 12.2819C10.5072 14.0635 9.50629 16.4799 9.50629 18.9994V26.1957L4.41904 31.2782C3.53576 32.1605 2.83505 33.2082 2.35697 34.3615C1.87889 35.5148 1.63281 36.751 1.63281 37.9995C1.63281 39.2479 1.87889 40.4841 2.35697 41.6374C2.83505 42.7907 3.53576 43.8384 4.41904 44.7207L9.50629 49.7985V56.9995C9.50629 59.519 10.5072 61.9354 12.2888 63.717C14.0704 65.4986 16.4867 66.4995 19.0063 66.4995H26.2025L31.285 71.5867C32.1673 72.47 33.2151 73.1707 34.3684 73.6488C35.5216 74.1268 36.7578 74.3729 38.0063 74.3729C39.2547 74.3729 40.4909 74.1268 41.6442 73.6488C42.7975 73.1707 43.8452 72.47 44.7275 71.5867L49.8053 66.4995H57.0063C59.5258 66.4995 61.9422 65.4986 63.7238 63.717C65.5054 61.9354 66.5063 59.519 66.5063 56.9995V49.8032L71.5935 44.7207C72.4768 43.8384 73.1775 42.7907 73.6556 41.6374C74.1337 40.4841 74.3798 39.2479 74.3798 37.9995C74.3798 36.751 74.1337 35.5148 73.6556 34.3615C73.1775 33.2082 72.4768 32.1605 71.5935 31.2782L66.5063 26.2004V18.9994C66.5063 16.4799 65.5054 14.0635 63.7238 12.2819C61.9422 10.5003 59.5258 9.49945 57.0063 9.49945H49.81L44.7275 4.4122ZM52.7313 30.6369C53.012 30.2627 53.2162 29.8368 53.3323 29.3836C53.4484 28.9304 53.4741 28.4588 53.408 27.9956C53.3418 27.5325 53.1851 27.0869 52.9467 26.6844C52.7084 26.2818 52.3931 25.9302 52.0188 25.6495C51.6445 25.3687 51.2186 25.1645 50.7654 25.0484C50.3122 24.9323 49.8406 24.9066 49.3775 24.9728C48.9143 25.0389 48.4688 25.1957 48.0662 25.434C47.6637 25.6724 47.312 25.9877 47.0313 26.3619L35.2465 42.075L28.6488 35.4819C27.9735 34.8527 27.0802 34.5101 26.1573 34.5264C25.2344 34.5427 24.3538 34.9165 23.7011 35.5692C23.0484 36.222 22.6745 37.1025 22.6582 38.0255C22.6419 38.9484 22.9845 39.8416 23.6138 40.5169L33.1138 50.0169C33.4746 50.3777 33.9086 50.6567 34.3866 50.8352C34.8646 51.0136 35.3753 51.0873 35.8842 51.0513C36.3931 51.0152 36.8884 50.8703 37.3364 50.6263C37.7845 50.3823 38.1749 50.0449 38.4813 49.637L52.7313 30.6369Z"
                            fill="#0BC47D" />
                    </g>
                </svg>
            </div>
            <h2 class="text-3xlarge font-semibold text-green mb-3">Thank you for your purchase!</h2>
            <p class="text-black-light text-small leading-relaxed">
                <template v-if="subscriptionItems.length > 0">
                    Your Premium account will remain active until
                    <span class="text-black-dark">{{ expiryDate }}</span>.
                </template>
                <template v-else>
                    Your order has been completed successfully.
                </template>
            </p>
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
                                <svg width="35" height="35" viewBox="0 0 35 35" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                                    <rect width="35" height="35" rx="17.5" fill="#237CCA" />
                                    <path
                                        d="M15.3203 19.1429L16.1406 16.4286L13.9844 14.6667H16.6563L17.5 12L18.3438 14.6667H21.0156L18.8359 16.4286L19.6562 19.1429L17.5 17.4524L15.3203 19.1429ZM11.875 28V20.6429C11.2812 19.9762 10.8203 19.2143 10.4922 18.3571C10.1641 17.5 10 16.5873 10 15.619C10 13.4921 10.7266 11.6905 12.1797 10.2143C13.6328 8.7381 15.4062 8 17.5 8C19.5938 8 21.3672 8.7381 22.8203 10.2143C24.2734 11.6905 25 13.4921 25 15.619C25 16.5873 24.8359 17.5 24.5078 18.3571C24.1797 19.2143 23.7188 19.9762 23.125 20.6429V28L17.5 26.0952L11.875 28ZM17.5 21.3333C19.0625 21.3333 20.3906 20.7778 21.4844 19.6667C22.5781 18.5556 23.125 17.2063 23.125 15.619C23.125 14.0317 22.5781 12.6825 21.4844 11.5714C20.3906 10.4603 19.0625 9.90476 17.5 9.90476C15.9375 9.90476 14.6094 10.4603 13.5156 11.5714C12.4219 12.6825 11.875 14.0317 11.875 15.619C11.875 17.2063 12.4219 18.5556 13.5156 19.6667C14.6094 20.7778 15.9375 21.3333 17.5 21.3333ZM13.75 25.1667L17.5 24.1905L21.25 25.1667V22.2143C20.7031 22.5317 20.1131 22.7819 19.48 22.9648C18.8469 23.1476 18.1869 23.2387 17.5 23.2381C16.8131 23.2375 16.1528 23.146 15.5191 22.9638C14.8853 22.7816 14.2956 22.5321 13.75 22.2152V25.1667Z"
                                        fill="white" />
                                </svg>
                            </div>
                            <span class="text-nsmall font-medium text-black-light">{{ item.title }}</span>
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
                                <img :src="item.product!.image" :alt="item.product!.title"
                                    class="max-w-full max-h-full object-contain" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-nsmall font-medium text-black-light">"{{ item.product!.title }}"</p>
                                <div class="space-y-2 mt-1">
                                    <div v-for="pkg in item.packages" :key="pkg.id"
                                        class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-1.5 min-w-0">
                                            <span :style="packageIconStyle(pkg)"
                                                class="w-5 h-5 rounded-full flex items-center justify-center text-white shrink-0 overflow-hidden">
                                                <span v-if="isValidSvgIcon(pkg.icon)" v-html="processSvgIcon(pkg.icon)"
                                                    class="flex items-center justify-center w-full h-full [&>svg]:w-3.5 [&>svg]:h-3.5 [&>svg]:block [&>svg]:m-auto" />
                                                <img v-else-if="packageIconUrl(pkg.icon)"
                                                    :src="packageIconUrl(pkg.icon)" :alt="pkg.title"
                                                    class="w-full h-full   object-contain" />
                                                <span v-else class="font-semibold text-[8px] leading-none">
                                                    {{ packageFirstLetter(pkg.title) }}
                                                </span>
                                            </span>
                                            <span class="text-nsmall text-black-light truncate">{{ pkg.title }}</span>
                                            <span v-if="pkg.duration"
                                                class="px-1 py-0.5 bgc-green text-white text-[8px] font-medium rounded-sm uppercase shrink-0">{{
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
                        <img :src="firstAdProduct.image" :alt="firstAdProduct.title"
                            class="w-full h-full object-cover" />
                    </div>
                    <div class="flex-1 py-4 ">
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
