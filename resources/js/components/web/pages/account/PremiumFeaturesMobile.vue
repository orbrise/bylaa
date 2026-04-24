<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { isValidSvgIcon, preparePackageSvgIcon } from '@/utils/packageUtils';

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
    query.set('duration', '3');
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

</script>

<template>
    <div v-if="packages && packages.length > 0"
        class="  relative overflow-hidden rounded-lg ">
        <!-- Content -->
        <div class="  ">
            <!-- Header -->
            <div class=" flex items-center gap-1">
                <!-- Lightning bolt icon -->
                <svg width="10" height="16" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.33333 8.90909H0L4.66667 0V5.09091H8L3.33333 14V8.90909Z" fill="#FF9215" />
                </svg>

                <h3 class="text-normal text-black-dark">Get more views</h3>
                <!-- Info icon -->
                <div class="flex h-4 w-4 items-center justify-center rounded-full ">
                    <svg width="11" height="11" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M4.5 0C5.69347 0 6.83807 0.474106 7.68198 1.31802C8.52589 2.16193 9 3.30653 9 4.5C9 5.69347 8.52589 6.83807 7.68198 7.68198C6.83807 8.52589 5.69347 9 4.5 9C3.30653 9 2.16193 8.52589 1.31802 7.68198C0.474106 6.83807 0 5.69347 0 4.5C0 3.30653 0.474106 2.16193 1.31802 1.31802C2.16193 0.474106 3.30653 0 4.5 0ZM5.17495 2.7628C5.50921 2.7628 5.78048 2.53075 5.78048 2.18684C5.78048 1.84294 5.50857 1.61089 5.17495 1.61089C4.84069 1.61089 4.57071 1.84294 4.57071 2.18684C4.57071 2.53075 4.84069 2.7628 5.17495 2.7628ZM5.29259 6.3799C5.29259 6.31112 5.31637 6.13242 5.30287 6.03086L4.77448 6.63895C4.6652 6.75402 4.52828 6.83373 4.464 6.81251C4.43484 6.80178 4.41046 6.78099 4.39526 6.75389C4.38006 6.72679 4.37503 6.69515 4.38108 6.66467L5.26173 3.88258C5.33373 3.52968 5.13574 3.20763 4.71599 3.16649C4.27309 3.16649 3.62128 3.61581 3.22466 4.18599C3.22466 4.25412 3.21181 4.42383 3.22531 4.52539L3.75305 3.91665C3.86233 3.80287 3.98961 3.72252 4.05389 3.74438C4.08556 3.75574 4.11151 3.77907 4.12617 3.80936C4.14083 3.83964 4.14304 3.87447 4.13231 3.90636L3.25937 6.67495C3.15845 6.99893 3.34937 7.31648 3.81219 7.38847C4.49357 7.38847 4.89597 6.95008 5.29323 6.3799H5.29259Z"
                            fill="#ABABAB" />
                    </svg>

                </div>
            </div>

            <!-- Subtitle -->
            <p class="mb-3 text-xsmall text-pcity">
                Add a Premium Feature to stand out in the search results!
            </p>

            <!-- Feature Buttons Grid (2x2) -->
            <div class="grid grid-cols-2 gap-3">
                <button v-for="(pkg, index) in packages" :key="pkg.id" type="button"
                    class="group flex  items-center gap-1 rounded-lg py-1 px-1  transition-all hover:opacity-90 cursor-pointer"
                    :style="{ backgroundColor: getLightBackgroundColor(pkg, index) }" @click="handlePackageClick(pkg)">
                    <!-- Admin SVG as stored, or sparkles fallback (no extra icon chip color) -->
                    <div
                        v-if="pkg.icon && isValidSvgIcon(pkg.icon)"
                        class="pointer-events-none flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-md p-1 [&>svg]:block [&>svg]:h-full [&>svg]:w-full"
                        v-html="preparePackageSvgIcon(pkg.icon)"
                    />
                    <div
                        v-else
                        class="pointer-events-none flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-black-light"
                    >
                        <svg class="h-6 w-6" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <span class="text-small font-medium text-black-light">{{ pkg.title }}</span>
                </button>
            </div>
        </div>
    </div>
</template>
