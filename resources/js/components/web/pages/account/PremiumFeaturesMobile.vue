<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import {
    isValidSvgIcon,
} from '@/utils/packageUtils';

const { route } = useRoute();

interface SimplePackage {
    id: number
    title: string
    icon?: string
    slug: string
    ribbon_color?: string
    type?: number
    is_spotlight?: boolean
    default_option_id?: number | null
}

interface Props {
    autoShow?: boolean
    packages?: SimplePackage[]
    adId?: number
}

const props = withDefaults(defineProps<Props>(), {
    autoShow: false,
    packages: () => [],
});

const handlePackageClick = (pkg: SimplePackage) => {
    console.log('Package clicked:', pkg, 'adId:', props.adId);
    // Spotlight simple package: add ad + spotlight package to cart and go to cart page
    if (pkg.is_spotlight && props.adId && pkg.default_option_id) {
        router.post(route('cart.add-ad-packages'), {
            ad_id: props.adId,
            simple_packages: [{ package_id: pkg.id, option_id: pkg.default_option_id }],
            promotion_packages: [],
            boost_packages: [],
        }, {
            preserveState: false,
            preserveScroll: false,
            onSuccess: () => {
                // Backend redirects to cart; Inertia will follow
            },
        });
        return;
    }
    // Other packages: go to packages page with ad and package slug pre-selected
    const query = new URLSearchParams();
    if (props.adId) query.set('adId', String(props.adId));
    query.set('package', pkg.slug);
    router.visit(`${route('packages')}?${query.toString()}`);
};

// Helper function to get light background color from ribbon_color
const getLightBackgroundColor = (pkg: SimplePackage, index: number, fallbackColors: string[] = ['#FFE5D9', '#E0F2FE', '#F3E8FF', '#D1FAE5']): string => {
    const ribbonColor = pkg.ribbon_color;
    if (ribbonColor && typeof ribbonColor === 'string' && ribbonColor.trim() !== '') {
        // Convert hex to rgba with low opacity for light background
        try {
            const hex = ribbonColor.replace('#', '').trim();
            if (hex.length === 6) {
                const r = parseInt(hex.substr(0, 2), 16);
                const g = parseInt(hex.substr(2, 2), 16);
                const b = parseInt(hex.substr(4, 2), 16);
                if (!isNaN(r) && !isNaN(g) && !isNaN(b)) {
                    // Use rgba with ~20% opacity for light background
                    return `rgba(${r}, ${g}, ${b}, 0.2)`;
                }
            }
        } catch (e) {
            console.warn('Error processing ribbon_color for light background:', e, pkg);
        }
    }
    return fallbackColors[index % fallbackColors.length];
};

// Process SVG icon with custom color (for mobile, we want colored icons)
const processSvgIconWithColor = (icon: string | undefined | null, color: string): string => {
    if (!icon || !isValidSvgIcon(icon)) {
        return '';
    }
    let processedIcon = icon
        .replace(/fill="[^"]*"/gi, `fill="${color}"`)
        .replace(/fill='[^']*'/gi, `fill='${color}'`)
        .replace(/fill:\s*[^;]*/gi, `fill: ${color}`);

    if (!processedIcon.includes('fill=') && !processedIcon.includes('fill:')) {
        processedIcon = processedIcon.replace(/<path/gi, `<path fill="${color}"`)
        processedIcon = processedIcon.replace(/<circle/gi, `<circle fill="${color}"`)
        processedIcon = processedIcon.replace(/<rect/gi, `<rect fill="${color}"`)
        processedIcon = processedIcon.replace(/<polygon/gi, `<polygon fill="${color}"`)
    }

    processedIcon = processedIcon.replace(/stroke="[^"]*"/gi, `stroke="${color}"`)
        .replace(/stroke='[^']*'/gi, `stroke='${color}'`)
        .replace(/stroke:\s*[^;]*/gi, `stroke: ${color}`);

    if (!processedIcon.includes('width=') && !processedIcon.includes('width:')) {
        processedIcon = processedIcon.replace(/<svg/gi, '<svg width="100%" height="100%"')
    }

    if (!processedIcon.includes('style=')) {
        processedIcon = processedIcon.replace(/<svg/gi, '<svg style="display: block; width: 100%; height: 100%;"')
    } else {
        processedIcon = processedIcon.replace(/style="([^"]*)"/gi, (match, styles) => {
            if (!styles.includes('display')) {
                return `style="${styles}; display: block; width: 100%; height: 100%;"`
            }
            if (!styles.includes('width')) {
                return `style="${styles}; width: 100%; height: 100%;"`
            }
            return match
        })
    }

    return processedIcon;
};

// Get icon color from package
const getIconColor = (pkg: SimplePackage, index: number, fallbackColors: string[] = ['#FF7262', '#22829F', '#7B7BFF', '#4ADE80']): string => {
    return pkg.ribbon_color || fallbackColors[index % fallbackColors.length];
};
</script>

<template>
    <div v-if="packages && packages.length > 0" class="mt-10 relative overflow-hidden rounded-lg bg-gray-100">
        <!-- Content -->
        <div class="relative px-4 py-3">
            <!-- Header -->
            <div class="mb-1 flex items-center gap-1">
                <!-- Lightning bolt icon -->
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" fill="#FF7262" stroke="#FF7262" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <h3 class="text-normal text-gray-800">Get more views</h3>
                <!-- Info icon -->
                <div class="flex h-4 w-4 items-center justify-center rounded-full bg-gray-300">
                    <svg width="12" height="12" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.5 0C10.7543 0 12.9163 0.895533 14.5104 2.48959C16.1045 4.08365 17 6.24566 17 8.5C17 10.7543 16.1045 12.9163 14.5104 14.5104C12.9163 16.1045 10.7543 17 8.5 17C6.24566 17 4.08365 16.1045 2.48959 14.5104C0.895533 12.9163 0 10.7543 0 8.5C0 6.24566 0.895533 4.08365 2.48959 2.48959C4.08365 0.895533 6.24566 0 8.5 0ZM9.77491 5.21863C10.4063 5.21863 10.9187 4.7803 10.9187 4.1307C10.9187 3.48111 10.4051 3.04278 9.77491 3.04278C9.14353 3.04278 8.63356 3.48111 8.63356 4.1307C8.63356 4.7803 9.14353 5.21863 9.77491 5.21863ZM9.99711 12.0509C9.99711 11.921 10.042 11.5835 10.0165 11.3916L9.01846 12.5402C8.81205 12.7576 8.55342 12.9081 8.432 12.8681C8.37692 12.8478 8.33087 12.8085 8.30216 12.7573C8.27344 12.7062 8.26395 12.6464 8.27537 12.5888L9.93883 7.33376C10.0748 6.66717 9.70084 6.05885 8.90797 5.98114C8.07139 5.98114 6.84019 6.82987 6.09103 7.90686C6.09103 8.03557 6.06675 8.35612 6.09224 8.54796L7.0891 7.39811C7.29552 7.1832 7.53593 7.03143 7.65735 7.07271C7.71717 7.09418 7.76619 7.13825 7.79388 7.19546C7.82158 7.25266 7.82574 7.31845 7.80548 7.37869L6.1566 12.6082C5.96597 13.2202 6.32658 13.82 7.20081 13.956C8.48786 13.956 9.24795 13.1279 9.99832 12.0509H9.99711Z"
                            fill="#666" />
                    </svg>
                </div>
            </div>

            <!-- Subtitle -->
            <p class="mb-3 text-xsmall text-gray-600">
                Add a Premium Feature to stand out in the search results!
            </p>

            <!-- Feature Buttons Grid (2x2) -->
            <div class="grid grid-cols-2 gap-3">
                <button
                    v-for="(pkg, index) in packages"
                    :key="pkg.id"
                    type="button"
                    class="group flex flex-col items-center gap-2 rounded-sm py-3 px-2 transition-all hover:opacity-90 cursor-pointer"
                    :style="{ backgroundColor: getLightBackgroundColor(pkg, index) }"
                    @click="handlePackageClick(pkg)">
                    <!-- Icon from package data or fallback SVG -->
                    <div
                        v-if="pkg.icon && isValidSvgIcon(pkg.icon)"
                        class="h-8 w-8 flex items-center justify-center [&>svg]:w-6 [&>svg]:h-6 pointer-events-none"
                        v-html="processSvgIconWithColor(pkg.icon, getIconColor(pkg, index))">
                    </div>
                    <div
                        v-else
                        class="h-8 w-8 flex items-center justify-center pointer-events-none">
                        <svg class="h-6 w-6" :fill="getIconColor(pkg, index)" :stroke="getIconColor(pkg, index)" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <span class="text-small font-medium text-gray-800">{{ pkg.title }}</span>
                </button>
            </div>
        </div>
    </div>
</template>

