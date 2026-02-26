<script setup lang="ts">
import { computed } from 'vue';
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
    title: string;
    image: string;
}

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
    <div class="border border-gray-normal rounded-lg px-3 py-2 md:p-4 bg-white md:bg-[#f9fbfc] mb-6">
        <!-- Product Title -->
        <h2 class="text-normal text-black-light md:mb-3">"{{ product.title }}"</h2>

        <div class="md:border-t border-gray-lightest  pt-2 md:pt-4 flex gap-3">
            <!-- Product Image Section -->
            <div
                class="relative w-30 h-26 md:w-36 md:h-34    md:flex items-center md:justify-center  ">
                <img
                    :src="productImageUrl"
                    :alt="product.title"
                    class="w-full h-full object-cover object-center rounded-lg"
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

            <!-- Package List Section -->
            <div class="grow  space-y-4 md:space-y-8 md:py-2 mt-3 md:mt-0 ">
                <div v-for="(item, idx) in processedPackages" :key="idx"
                    class=" md:border-b border-gray-lightest md:last:border-b">
                    <template v-if="item.isGroup">
                        <div v-for="pkg in item.items" :key="pkg.id"
                            :class="[pkg.type === 'pole' ? 'py-0.5  ' : ' md:pb-4 ', 'flex items-center justify-between ']">
                            <div class="flex items-center gap-1">
                                <!-- Package icon: SVG (v-html), image URL, or first letter; background from ribbon_color or type -->
                                <div :style="getPackageIconStyle(pkg)"
                                    :class="[pkg.type === 'pole' ? 'w-5 h-5  ' : '  w-5 h-5   ' ,'  rounded-full flex items-center justify-center text-white  shrink-0 overflow-hidden']">
                                    <span v-if="isValidSvgIcon(pkg.icon)" v-html="processSvgIcon(pkg.icon)"
                                        class="flex items-center justify-center  w-full h-full  [&>svg]:w-full  [&>svg]:h-full [&>svg]: block [&>svg]:m-auto" />
                                    <img v-else-if="packageIconUrl(pkg.icon)" :src="packageIconUrl(pkg.icon)"
                                        :alt="pkg.title" class="  w-full h-full object-contain" />
                                    <span v-else class="text-large font-semibold leading-none"
                                        :class="pkg.type === 'pole' ? 'text-[8px]' : 'text-[10px]'">
                                        {{ firstLetter(pkg.title) }}
                                    </span>
                                </div>

                                <!-- Title & Duration -->
                                <div class="flex items-center gap-2">
                                    <span class="text-small   text-black-dark">{{ pkg.title }}</span>
                                    <span v-if="pkg.duration"
                                        class="px-1 py-0.5 bg-blue-100 text-black-light text-xxsmall font-medium rounded-sm  uppercase">
                                        {{ pkg.duration }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="text-nsmall  text-[#237CCA] md:text-gray-600 ">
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
                        <div class="flex items-center justify-between pb-2 md:pb-4">
                            <div class="flex items-center gap-2">
                                <!-- Package icon: SVG (v-html), image URL, or first letter; background from ribbon_color or type -->
                                <div :style="getPackageIconStyle(item.pkg)"
                                    class="w-7 h-7  rounded-full flex items-center justify-center text-white shadow-sm shrink-0 overflow-hidden">
                                    <span v-if="isValidSvgIcon(item.pkg.icon)" v-html="processSvgIcon(item.pkg.icon)"
                                        class="flex items-center justify-center w-full h-full [&>svg]:w-5 [&>svg]:h-5  [&>svg]:block [&>svg]:m-auto" />
                                    <img v-else-if="packageIconUrl(item.pkg.icon)" :src="packageIconUrl(item.pkg.icon)"
                                        :alt="item.pkg.title" class="w-full h-full object-contain" />
                                    <span v-else class="font-semibold text-[10px] leading-none">
                                        {{ firstLetter(item.pkg.title) }}
                                    </span>
                                </div>

                                <!-- Title & Duration -->
                                <div class="flex flex-col md:flex-row items-start md:items-center gap-1 md:gap-2">
                                    <span class="text-nsmall text-black-dark">{{ item.pkg.title }}</span>
                                    <span v-if="item.pkg.duration"
                                        class="px-1 py-0.5 bg-blue-100 text-black-light text-xxsmall font-medium rounded-sm uppercase">
                                        {{ item.pkg.duration }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="text-nsmall  text-[#237CCA] md:text-gray-600">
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

        <!-- Subtotal Section -->
        <div v-if="!isMobile" class="mt-6 flex justify-end items-center gap-2">
            <span class="text-normal text-black-dark">Subtotal</span>
            <span class="text-normal text-black-dark">{{ formatPrice(subtotal) }}</span>
        </div>
    </div>
</template>

<style scoped>
/* Ensure the component blends with existing styles */
</style>
