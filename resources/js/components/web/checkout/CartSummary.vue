<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { route } = useRoute();
const { isMobile } = useDeviceDetection();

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
    icon?: string;
    product?: {
        title: string;
        image: string;
        description?: string | null;
        locationCity?: string | null;
    };
    packages?: AdPackageItem[];
}

interface Props {
    items?: CartItem[];
    total?: number;
    currency?: string;
    /** @deprecated Use items with type ad_package (product + packages) instead */
    adProduct?: { title: string; image: string; packages: AdPackageItem[] };
}

const props = withDefaults(defineProps<Props>(), {
    items: () => [],
    total: 0,
    currency: 'AED',
});

const formatPrice = (price: number) => {
    return `${props.currency} ${price.toFixed(2)}`;
};

/** Subscription (upgrade) items – show with premium icon, title, price */
const subscriptionItems = computed(() =>
    (props.items || []).filter((item: CartItem) => item.type === 'subscription')
);

/** Ad package items – show with ad product image + packages list */
const adPackageItems = computed(() =>
    (props.items || []).filter(
        (item: CartItem) => item.type === 'ad_package' && item.product && item.packages && item.packages.length > 0
    )
);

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
/** Always return a background so the icon circle is visible */
const packageIconStyle = (pkg: AdPackageItem): Record<string, string> => {
    const c = pkg.ribbon_color;
    if (c && typeof c === 'string' && c.trim() !== '') {
        const bg = c.startsWith('#') ? c : `#${c}`;
        return { backgroundColor: bg };
    }
    const fallback: Record<string, string> = {
        top: '#FF9933',
        pole: '#00C97C',
        gallery: '#00B8D4',
    };
    // Use gray fallback instead of blue to match AdProductAccount.vue and Packages.vue
    return { backgroundColor: fallback[pkg.type as keyof typeof fallback] || '#9ca3af' };
};
const packageIconClass = () => '';

const noImageUrl = asset('assets/images/no-image-available.jpg');
const getProductImageUrl = (
    product: { title: string; image: string; description?: string | null; locationCity?: string | null } | undefined
) => {
    if (!product?.image || typeof product.image !== 'string' || product.image.trim() === '') return noImageUrl;
    return product.image;
};

/** Stable SVG gradient id suffix per cart line (avoids duplicate defs when multiple ad rows). */
const locationPinId = (itemId: number) => `cartsum-loc-${itemId}`;
const onProductImageError = (e: Event) => {
    const el = e.target as HTMLImageElement;
    if (el) el.src = noImageUrl;
};
</script>

<template>
    <div class="w-full min-w-0 max-w-full space-y-4">
        <div class="min-w-0 max-w-full overflow-hidden rounded-md border border-gray-normal bg-white ">
            <div class="md:bg-[#F9FBFC] p-2 md:border-b border-gray-normal flex items-center justify-between">
                <h3 v-if="!isMobile" class="text-normal xxl:text-nlarge font-medium text-black-light">Shopping Cart</h3>
                <h3 v-else class="text-normal font-medium text-black-light">Order Summary</h3>
                <Link v-if="!isMobile" :href="route('cart')" class="text-small xxl:text-normal text-black-light hover:text-gray-900">
                    Edit
                </Link>
            </div>

            <div class="p-2">
                <div class="space-y-4 mb-4">
                    <!-- Subscription items: premium icon + description + price -->
                    <div v-for="item in subscriptionItems" :key="item.id" class="flex min-w-0 items-start justify-between gap-2">
                        <div class="flex min-w-0 flex-1 items-start space-x-2">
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
                            <p class="min-w-0 flex-1 truncate pt-1 text-xsmall text-black-light xxl:text-small">{{ item.description || item.title }}</p>
                        </div>
                        <span class="shrink-0 pt-1 text-nsmall font-medium text-light-blue xxl:text-normal">{{ formatPrice(item.price)
                        }}</span>
                    </div>

                    <!-- Ad package items: ad product image + packages list -->
                    <template v-for="item in adPackageItems" :key="item.id">
                        <div
                            class="flex flex-col gap-2  "
                            :class="{ 'mt-4 pt-4 border-t border-gray-lightest': subscriptionItems.length > 0 || adPackageItems.indexOf(item) > 0 }"
                        >
                            <div class="flex items-center pt-1 pb-2.5 gap-3  border-b border-grey-dark ">
                                <div
                                    class="h-20 w-26 shrink-0 overflow-hidden  bg-white flex items-center justify-center"
                                >
                                    <img
                                        :src="getProductImageUrl(item.product)"
                                        :alt="item.product!.title"
                                        class="h-full w-full object-cover rounded-xl "
                                        @error="onProductImageError"
                                    />
                                </div>
                                <div class="flex min-h-0 min-w-0 flex-1 flex-col gap-1 ">
                                    <p
                                        class="text-xsmall xxl:text-small font-medium uppercase leading-snug text-black-light  line-clamp-1"
                                    >{{ item.product!.title }}</p>
                                    <p
                                        v-if="item.product!.description && String(item.product!.description).trim() !== ''"
                                        class="line-clamp-2 text-xxsmall leading-snug text-black-light w-64"
                                    >{{ item.product!.description }}</p>
                                    <div
                                        v-if="item.product!.locationCity && String(item.product!.locationCity).trim() !== ''"
                                        class="flex items-center gap-1"
                                    >
                                    <svg width="11" height="13" viewBox="0 0 15 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M15 14.375C15 16.25 11.6425 17.5 7.5 17.5C3.3575 17.5 0 16.25 0 14.375C0 12.5 3.3575 11.25 7.5 11.25C11.6425 11.25 15 12.5 15 14.375Z"
                                fill="url(#paint0_radial_450_1586)" />
                            <path
                                d="M7.5 0C5.8424 0 4.25269 0.65848 3.08058 1.83058C1.90848 3.00269 1.25 4.5924 1.25 6.25C1.25 7.68 2.0625 9.1875 2.99125 10.465C3.9375 11.7687 5.0875 12.9475 5.92375 13.74C6.34808 14.146 6.91272 14.3726 7.5 14.3726C8.08728 14.3726 8.65192 14.146 9.07625 13.74C9.9125 12.9475 11.0625 11.7687 12.0088 10.465C12.9363 9.1875 13.75 7.68 13.75 6.25C13.75 5.42924 13.5883 4.61651 13.2742 3.85823C12.9602 3.09994 12.4998 2.41095 11.9194 1.83058C11.3391 1.25022 10.6501 0.789845 9.89177 0.475753C9.13349 0.161661 8.32076 0 7.5 0Z"
                                fill="url(#paint1_linear_450_1586)" />
                            <path
                                d="M9.375 6.25C9.375 6.74728 9.17746 7.22419 8.82583 7.57583C8.47419 7.92746 7.99728 8.125 7.5 8.125C7.00272 8.125 6.52581 7.92746 6.17417 7.57583C5.82254 7.22419 5.625 6.74728 5.625 6.25C5.625 5.75272 5.82254 5.27581 6.17417 4.92417C6.52581 4.57254 7.00272 4.375 7.5 4.375C7.99728 4.375 8.47419 4.57254 8.82583 4.92417C9.17746 5.27581 9.375 5.75272 9.375 6.25Z"
                                fill="url(#paint2_linear_450_1586)" />
                            <defs>
                                <radialGradient id="paint0_radial_450_1586" cx="0" cy="0" r="1"
                                    gradientUnits="userSpaceOnUse"
                                    gradientTransform="translate(6.9625 13.3325) rotate(-10.024) scale(11.9684 4.9956)">
                                    <stop stop-color="#7B7BFF" />
                                    <stop offset="0.502" stop-color="#A3A3FF" />
                                    <stop offset="1" stop-color="#CEB0FF" />
                                </radialGradient>
                                <linearGradient id="paint1_linear_450_1586" x1="-1.48375" y1="-4.10625" x2="8.71125"
                                    y2="12.1687" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#F97DBD" />
                                    <stop offset="1" stop-color="#D7257D" />
                                </linearGradient>
                                <linearGradient id="paint2_linear_450_1586" x1="5.8425" y1="6.41625" x2="7.795"
                                    y2="8.44625" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FDFDFD" />
                                    <stop offset="1" stop-color="#FECBE6" />
                                </linearGradient>
                            </defs>
                        </svg>
                                        <span class="text-black-light text-small leading-snug ">{{ item.product!.locationCity }}</span>
                                    </div>
                                </div>
                            </div>


                        <div class="min-w-0 flex-1 py-1">


                                <div class="space-y-2">
                                    <div v-for="pkg in item.packages" :key="pkg.id"
                                        class="text-small xxl:text-nsmall text-gray-normal flex items-center justify-between gap-1.5">
                                        <div class="flex items-center gap-2.5 truncate">
                                            <span :style="packageIconStyle(pkg)"
                                                :class="[pkg.type === 'pole' ? 'w-5 h-5' : 'w-5 h-5', 'min-w-4 p-1 rounded-full flex items-center justify-center text-white shrink-0 overflow-hidden shadow-xs']">
                                                <span v-if="isValidSvgIcon(pkg.icon)" v-html="processSvgIcon(pkg.icon)"
                                                    class="flex items-center justify-center w-full h-full [&>svg]:w-full [&>svg]:h-full [&>svg]:block [&>svg]:m-auto" />
                                                <img v-else-if="packageIconUrl(pkg.icon)"
                                                    :src="packageIconUrl(pkg.icon)" :alt="pkg.title"
                                                    class="w-full h-full object-contain" />
                                                <span v-else class="font-semibold text-[9px] leading-none">
                                                    {{ packageFirstLetter(pkg.title) }}
                                                </span>
                                            </span>
                                            <span class="truncate min-w-24  ">{{ pkg.title }}</span>
                                            <span v-if="pkg.duration"
                                        class="shrink-0 whitespace-nowrap px-2 py-0.5  rounded-full bgc-green text-white text-xxsmall font-medium  uppercase">
                                        {{ pkg.duration }}
                                    </span>
                                        </div>
                                        <span class=" text-black-light  shrink-0 ml-2">{{ formatPrice(pkg.price) }}</span>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                </div>

                <div class="pt-4 border-t border-grey-dark">
                    <div class="flex items-center justify-between">
                        <span class="text-normal xxl:text-nlarge font-medium text-black-light">Total</span>
                        <span class="text-nsmall xxl:text-normal font-semibold text-light-blue">{{ formatPrice(total) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <p class="text-xsmall text-gray-normal leading-relaxed px-1">
            *Your payment will be processed on behalf of Yalwa, Bahnstraße 2, 65205 Wiesbaden, Germany
        </p>
    </div>
</template>
