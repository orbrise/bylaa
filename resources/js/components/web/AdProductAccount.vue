<script setup lang="ts">
import { computed, useId } from 'vue';
import { asset } from '@/lib/utils';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection();

interface AdPackage {
    id: number;
    type: 'top' | 'pole' | 'gallery';
    title: string;
    duration?: string;
    price: number;
    icon?: string | null;
    ribbon_color?: string | null;
    /** For simple packages: send with remove to identify selection entry */
    option_id?: number;
    /** For promotion gallery child: send as package_id when removing (removes whole promotion) */
    remove_package_id?: number;
}

interface Product {
    id?: number | null;
    title: string;
    image: string;
    description?: string | null;
    /** City name only (not full address) */
    locationCity?: string | null;
}

const locationPinGradientId = useId().replace(/\W/g, '');

const props = defineProps<{
    product: Product;
    packages: AdPackage[];
    currency?: string;
    /** When set, show remove button per package and call on remove */
    onRemovePackage?: (pkg: AdPackage) => void;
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

/** Background for package icon: ribbon_color if set, else type-based fallback (always visible) */
const getPackageIconStyle = (pkg: AdPackage): Record<string, string> => {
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
    return { backgroundColor: fallback[pkg.type] || '#9ca3af' };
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
    if (t.includes('<svg') || t.includes('<SVG')) return ''; // SVG string, not URL
    return asset(t);
};
const firstLetter = (title: string) => (title ? title.charAt(0).toUpperCase() : '');

const productImageUrl = computed(() => {
    const img = props.product?.image;
    if (!img || typeof img !== 'string' || img.trim() === '') {
        return asset('assets/images/no-image-available.jpg');
    }
    return img;
});

const onProductImageError = (e: Event) => {
    const el = e.target as HTMLImageElement;
    if (el) el.src = asset('assets/images/no-image-available.jpg');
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
    <div class=" rounded-md px-2 py-2 md:p-4 bg-white mb-6 md:mb-4 ">
        <!-- Product Title -->
        <h2 v-if="isMobile" class="text-normal xxl:text-nlarge text-black-light md:mb-3">{{ product.title }}</h2>

        <div class="pt-2  md:p-2 flex flex-row items-start md:items-center gap-3 md:gap-4  md:bg-[#F9FBFC] rounded-md ">
            <!-- Product Image Section -->
            <div
                class="relative h-26 w-30 shrink-0 overflow-hidden rounded-lg md:h-26 md:w-36 md:flex md:items-center md:justify-center"
            >
                <img
                    :src="productImageUrl"
                    :alt="product.title"
                    class="h-full w-full rounded-lg md:rounded-sm object-cover"
                    @error="onProductImageError"
                />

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
            <!-- Tablet / desktop: image left, title + description + city stacked right -->
            <div
                v-if="!isMobile"
                class="flex min-h-0 min-w-0 flex-1 flex-col gap-1.5"
            >
                <h2
                    class="text-normal font-medium uppercase leading-snug text-black-light xxl:text-nlarge"
                >{{ product.title }}</h2>
                <p
                    v-if="product.description && String(product.description).trim() !== ''"
                    class="line-clamp-2 text-xsmall leading-snug text-black-light w-sm"
                >{{ product.description }}</p>
                <div
                    v-if="product.locationCity && String(product.locationCity).trim() !== ''"
                    class="flex items-center gap-2"
                >
                <svg width="15" height="17" viewBox="0 0 15 18" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                    <span class="text-black-light text-xsmall leading-snug md:text-xsmall xxl:text-normal">{{ product.locationCity }}</span>
                </div>
            </div>

            <!-- Package List Section -->
            <div v-if="isMobile" class="grow  space-y-4 mt-3  ">
                <div v-for="(item, idx) in processedPackages" :key="idx">
                    <template v-if="item.isGroup">
                        <div v-for="pkg in item.items" :key="pkg.id"
                            :class="[pkg.type === 'pole' ? 'py-0.5  ' : ' md:pb-4 ', 'flex items-start justify-between ']">
                            <div class="grid grid-cols-[auto_1fr] items-center gap-x-2 gap-y-1 mb-6 md:mb-4">
                                <!-- Package icon: SVG (v-html), image URL, or first letter; background from ribbon_color or type -->
                                <div :style="getPackageIconStyle(pkg)"
                                    :class="[pkg.type === 'pole' ? 'w-5 h-5' : 'w-5 h-5', 'rounded-full flex items-center justify-center text-white shrink-0 overflow-hidden']">
                                    <span v-if="isValidSvgIcon(pkg.icon)" v-html="processSvgIcon(pkg.icon)"
                                        class="flex items-center justify-center w-full h-full [&>svg]:w-full [&>svg]:h-full [&>svg]:block [&>svg]:m-auto" />
                                    <img v-else-if="packageIconUrl(pkg.icon)" :src="packageIconUrl(pkg.icon)"
                                        :alt="pkg.title" class="w-full h-full object-contain" />
                                    <span v-else class="font-semibold leading-none text-small">
                                        {{ firstLetter(pkg.title) }}
                                    </span>
                                </div>

                                <!-- Title (centered with icon) & Duration (below title) -->
                                <span class="min-w-0 text-small xxl:text-normal text-black-dark">{{ pkg.title }}</span>
                                <span v-if="pkg.duration"
                                    class="col-start-2 w-fit px-2 py-0.5  rounded-full bgc-green text-white text-xxsmall font-medium  uppercase">
                                    {{ pkg.duration }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="text-nsmall xxl:text-normal text-[#237CCA] md:text-gray-600 ">
                                    {{ pkg.type === 'pole' ? '+' : '' }} {{ formatPrice(pkg.price) }}
                                </span>
                                <button v-if="!isMobile && onRemovePackage" type="button"
                                    class="w-5 h-5  rounded-full bgc-orange flex items-center justify-center text-white transition-colors hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-gray-400"
                                    aria-label="Remove package" @click="onRemovePackage(pkg)">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div class="flex items-start justify-between pb-2 ">
                            <div class="grid grid-cols-[auto_1fr] items-center gap-x-2 gap-y-1">
                                <!-- Package icon: SVG (v-html), image URL, or first letter; background from ribbon_color or type -->
                                <div :style="getPackageIconStyle(item.pkg)"
                                    class="w-6 h-6 rounded-full flex items-center justify-center text-white shadow-sm shrink-0 overflow-hidden">
                                    <span v-if="isValidSvgIcon(item.pkg.icon)" v-html="processSvgIcon(item.pkg.icon)"
                                        class="flex items-center justify-center w-full h-full [&>svg]:w-3.5 [&>svg]:h-3.5 [&>svg]:block [&>svg]:m-auto" />
                                    <img v-else-if="packageIconUrl(item.pkg.icon)" :src="packageIconUrl(item.pkg.icon)"
                                        :alt="item.pkg.title" class="w-full h-full object-contain" />
                                    <span v-else class="font-semibold text-[10px] leading-none">
                                        {{ firstLetter(item.pkg.title) }}
                                    </span>
                                </div>

                                <!-- Title (centered with icon) & Duration (below title) -->
                                <span class="min-w-0 text-small xxl:text-normal text-black-dark">{{ item.pkg.title }}</span>
                                <span v-if="item.pkg.duration"
                                    class="col-start-2 w-fit px-2 py-0.5  rounded-full bgc-green text-white text-xxsmall font-medium  uppercase">
                                    {{ item.pkg.duration }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="text-nsmall xxl:text-normal  text-[#237CCA] md:text-gray-600">
                                    {{ formatPrice(item.pkg.price) }}
                                </span>
                                <button v-if="!isMobile && onRemovePackage" type="button"
                                    class="w-5 h-5 rounded-full bgc-orange flex items-center justify-center text-white transition-colors hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-gray-400"
                                    aria-label="Remove package" @click="onRemovePackage(item.pkg)">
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
          <!-- Package List Section -->
          <div v-if="!isMobile" class="grow  space-y-3  md:py-6 mt-3 md:mt-0 ">
                <div v-for="(item, idx) in processedPackages" :key="idx">
                    <template v-if="item.isGroup">
                        <div v-for="pkg in item.items" :key="pkg.id"
                            :class="[pkg.type === 'pole' ? 'py-0.5  ' : ' md:pb-4 ', 'flex items-center justify-between gap-3 ']">
                            <div class="flex min-w-0  items-center gap-2">
                                <!-- Package icon: SVG (v-html), image URL, or first letter; background from ribbon_color or type -->
                                <div :style="getPackageIconStyle(pkg)"
                                    :class="[pkg.type === 'pole' ? 'w-5 h-5' : 'w-5 h-5', 'rounded-full flex items-center justify-center text-white shrink-0 overflow-hidden']">
                                    <span v-if="isValidSvgIcon(pkg.icon)" v-html="processSvgIcon(pkg.icon)"
                                        class="flex items-center justify-center w-full h-full [&>svg]:w-full [&>svg]:h-full [&>svg]:block [&>svg]:m-auto" />
                                    <img v-else-if="packageIconUrl(pkg.icon)" :src="packageIconUrl(pkg.icon)"
                                        :alt="pkg.title" class="w-full h-full object-contain" />
                                    <span v-else class="font-semibold leading-none text-small">
                                        {{ firstLetter(pkg.title) }}
                                    </span>
                                </div>

                                <div class="flex min-w-0  items-center gap-3 overflow-hidden">
                                    <span class="min-w-27  truncate text-small xxl:text-normal text-black-dark">{{ pkg.title }}</span>
                                    <span v-if="pkg.duration"
                                        class="shrink-0 whitespace-nowrap px-2 py-0.5  rounded-full bgc-green text-white text-xxsmall font-medium  uppercase">
                                        {{ pkg.duration }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                <span class="text-nsmall xxl:text-normal text-[#237CCA] md:text-gray-600 ">
                                    {{ pkg.type === 'pole' ? '+' : '' }} {{ formatPrice(pkg.price) }}
                                </span>
                                <button v-if="!isMobile && onRemovePackage" type="button"
                                    class="w-5 h-5  rounded-full bgc-orange flex items-center justify-center text-white transition-colors hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-gray-400"
                                    aria-label="Remove package" @click="onRemovePackage(pkg)">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div class="flex items-center justify-between gap-3 pb-2">
                            <div class="flex min-w-0 flex-1 items-center gap-2">
                                <!-- Package icon: SVG (v-html), image URL, or first letter; background from ribbon_color or type -->
                                <div :style="getPackageIconStyle(item.pkg)"
                                    class="w-6 h-6 rounded-full flex items-center justify-center text-white shadow-sm shrink-0 overflow-hidden">
                                    <span v-if="isValidSvgIcon(item.pkg.icon)" v-html="processSvgIcon(item.pkg.icon)"
                                        class="flex items-center justify-center w-full h-full [&>svg]:w-3.5 [&>svg]:h-3.5 [&>svg]:block [&>svg]:m-auto" />
                                    <img v-else-if="packageIconUrl(item.pkg.icon)" :src="packageIconUrl(item.pkg.icon)"
                                        :alt="item.pkg.title" class="w-full h-full object-contain" />
                                    <span v-else class="font-semibold text-[10px] leading-none">
                                        {{ firstLetter(item.pkg.title) }}
                                    </span>
                                </div>

                                <div class="flex min-w-0  items-center gap-3 overflow-hidden">
                                    <span class="min-w-26 flex-1 truncate text-small xxl:text-normal text-black-dark">{{ item.pkg.title }}</span>
                                    <span v-if="item.pkg.duration"
                                        class="shrink-0 whitespace-nowrap px-2 py-0.5  rounded-full bgc-green text-white text-xxsmall font-medium  uppercase">
                                        {{ item.pkg.duration }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                <span class="text-nsmall xxl:text-normal  text-[#237CCA] md:text-gray-600">
                                    {{ formatPrice(item.pkg.price) }}
                                </span>
                                <button v-if="!isMobile && onRemovePackage" type="button"
                                    class="w-5 h-5 rounded-full bgc-orange flex items-center justify-center text-white transition-colors hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-gray-400"
                                    aria-label="Remove package" @click="onRemovePackage(item.pkg)">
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

        <!-- Subtotal Section -->
        <div v-if="!isMobile" class="mt-6 flex justify-end items-center gap-2">
            <span class="text-normal xxl:text-nlarge text-black-dark">Subtotal</span>
            <span class="text-normal xxl:text-nlarge text-black-dark">{{ formatPrice(subtotal) }}</span>
        </div>
    </div>
</template>

<style scoped>
/* Ensure the component blends with existing styles */
</style>
