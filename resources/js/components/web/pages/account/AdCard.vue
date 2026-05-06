<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';
import type { FormattedAd } from '@/types';
import PremiumFeatures from './PremiumFeatures.vue';
import PremiumFeaturesMobile from './PremiumFeaturesMobile.vue';
import WishlistStarButton from '@/components/web/WishlistStarButton.vue';
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';
import { isValidSvgIcon, processSvgIcon, preparePackageSvgIcon, hexToRgba } from '@/utils/packageUtils';
import { asset } from '@/lib/utils';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
    type?: number;
    is_spotlight?: boolean;
}

interface PurchasedPackageRow {
    id: number;
    title: string;
    icon?: string | null;
    ribbon_color?: string | null;
    type: number;
    expires_at: string | null;
}

interface Props {
    ad: FormattedAd & {
        simple_packages?: SimplePackage[];
        purchased_simple_package_ids?: number[];
        purchased_packages?: PurchasedPackageRow[];
    };
    showPackages?: boolean;
    packages?: SimplePackage[];
    /** From server: all active non-Spotlight simple package ids; used to gate Spotlight */
    prerequisiteNonSpotlightPackageIds?: number[];
    /** When true (e.g. on My Ads page), show status badge and Deactivate/Activate actions */
    showActions?: boolean;
    /** Above-the-fold LCP candidate; loads thumb image eagerly with high fetch priority */
    eagerImage?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    showPackages: true,
    packages: () => [],
    prerequisiteNonSpotlightPackageIds: () => [],
    showActions: false,
    eagerImage: false,
});

const { route: getRoute } = useRoute();
const { toast } = useSweetAlert();
const showDetails = ref(false);
const showMenu = ref(false);
const showPackagesModal = ref(false);
const actionLoading = ref<'deactivate' | 'activate' | null>(null);
const { isMobile } = useDeviceDetection(768);
const canDeactivate = computed(() => props.showActions && props.ad.status === 'Active');
const canActivate = computed(() => props.showActions && props.ad.status !== 'Active');

const purchasedPackageLines = computed((): PurchasedPackageRow[] => {
    const list = props.ad.purchased_packages;
    if (Array.isArray(list) && list.length > 0) {
        return list;
    }

    // Fallback for cards where backend payload has simple_packages but no purchased_packages.
    const simple = props.ad.simple_packages;
    if (!Array.isArray(simple) || simple.length === 0) {
        return [];
    }

    return simple.map((pkg) => ({
        id: pkg.id,
        title: pkg.title,
        icon: pkg.icon ?? null,
        ribbon_color: pkg.ribbon_color ?? null,
        type: typeof pkg.type === 'number' ? pkg.type : 0,
        expires_at: null,
    }));
});

/**
 * Renders after the title: "31 Dec 2023 (12 days remaining)" or no-expiry / expired text.
 */
function formatPurchasedPackageExpiryText(pkg: PurchasedPackageRow): string {
    if (pkg.expires_at === null || pkg.expires_at === '') {
        return 'No end date';
    }
    const end = new Date(pkg.expires_at);
    if (Number.isNaN(end.getTime())) {
        return '—';
    }
    const dateStr = end.toLocaleDateString(undefined, {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
    const endDay = new Date(end.getFullYear(), end.getMonth(), end.getDate());
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const dayDiff = Math.round((endDay.getTime() - today.getTime()) / (1000 * 60 * 60 * 24));
    if (dayDiff < 0) {
        return `${dateStr} (expired)`;
    }
    if (dayDiff === 0) {
        return `${dateStr} (ends today)`;
    }
    return `${dateStr} (${dayDiff} day${dayDiff === 1 ? '' : 's'} remaining)`;
}

function formatRemainingTime(pkg: PurchasedPackageRow): string {
    if (!pkg.expires_at) {
        return 'No expiry';
    }
    const end = new Date(pkg.expires_at);
    if (Number.isNaN(end.getTime())) {
        return 'Unknown';
    }
    const ms = end.getTime() - Date.now();
    if (ms <= 0) {
        return 'Expired';
    }
    const totalHours = Math.floor(ms / (1000 * 60 * 60));
    const days = Math.floor(totalHours / 24);
    const hours = totalHours % 24;
    if (days > 0) {
        return `${days}d ${hours}h left`;
    }

    return `${hours}h left`;
}

function openPackagesModal(): void {
    showMenu.value = false;
    showPackagesModal.value = true;
}

function packageRowStyle(pkg: PurchasedPackageRow): Record<string, string> {
    const color = pkg.ribbon_color;
    if (!color) {
        return { backgroundColor: '#ffffff' };
    }
    return {
        borderColor: color,
        backgroundColor: '#ffffff',
    };
}

function packageBadgeStyle(pkg: PurchasedPackageRow): Record<string, string> {
    const color = pkg.ribbon_color;
    if (!color) {
        return {};
    }
    return {
        backgroundColor: color,
    };
}

function deactivateAd() {
    if (!canDeactivate.value) return;
    actionLoading.value = 'deactivate';
    showMenu.value = false;
    const url = getRoute('ads.deactivate', { ad: props.ad.id });
    const targetUrl = url === '#' ? `/ads/${props.ad.id}/deactivate` : url;
    router.patch(targetUrl, {}, {
        preserveScroll: false,
        onSuccess: () => toast('Ad deactivated', 'success'),
        onError: (errors) => toast(Array.isArray(errors?.message) ? errors.message[0] : (errors?.message ?? 'Unable to deactivate ad'), 'error'),
        onFinish: () => { actionLoading.value = null; },
    });
}

function activateAd() {
    if (!canActivate.value) return;
    actionLoading.value = 'activate';
    showMenu.value = false;
    const url = getRoute('ads.activate', { ad: props.ad.id });
    const targetUrl = url === '#' ? `/ads/${props.ad.id}/activate` : url;
    router.patch(targetUrl, {}, {
        preserveScroll: false,
        onSuccess: () => toast('Ad activated', 'success'),
        onError: (errors) => toast(Array.isArray(errors?.message) ? errors.message[0] : (errors?.message ?? 'Unable to activate ad'), 'error'),
        onFinish: () => { actionLoading.value = null; },
    });
}

const activePackage = computed(() => {
    return props.ad.simple_packages && props.ad.simple_packages.length > 0 ? props.ad.simple_packages[0] : null;
});

/**
 * Type-0 simple package ids on the ad. Prefer `purchased_simple_package_ids` (includes simple rows from
 * promotion bundles); fallback to `simple_packages` for older payloads.
 */
const activeType0PackageIds = computed(() => {
    const direct = props.ad.purchased_simple_package_ids;
    if (Array.isArray(direct) && direct.length > 0) {
        return new Set(direct);
    }
    const list = props.ad.simple_packages;
    if (!list || !Array.isArray(list)) {
        return new Set<number>();
    }
    return new Set(
        list
            .filter((p) => p.type === 0)
            .map((p) => p.id),
    );
});

const packagesToOffer = computed((): SimplePackage[] => {
    if (!props.showPackages || !props.packages?.length) {
        return [];
    }
    const active = activeType0PackageIds.value;
    const simplePackages = (props.packages ?? []).filter((pkg) => !pkg.is_spotlight);
    const spotlightPackage = (props.packages ?? []).find((pkg) => pkg.is_spotlight);
    const hasSpotlightActive = spotlightPackage ? active.has(spotlightPackage.id) : false;
    if (hasSpotlightActive) {
        return [];
    }
    const hasAllSimpleActive = simplePackages.length > 0 && simplePackages.every((pkg) => active.has(pkg.id));
    if (hasAllSimpleActive) {
        return spotlightPackage ? [spotlightPackage] : [];
    }

    return simplePackages.filter((pkg) => !active.has(pkg.id));
});

const showGetMoreViewsSection = computed((): boolean => {
    return props.showPackages && packagesToOffer.value.length > 0;
});

const cardStyle = computed(() => {
    if (!activePackage.value || !activePackage.value.ribbon_color) return {};
    const color = activePackage.value.ribbon_color;

    // Gradient border implementation using border-image usually conflicts with border-radius.
    // We'll use a solid color matching the package color as requested "border color is same as the package color"
    // The "gradient" part might refer to the badge or a subtle effect.
    // Given the constraints, I will set the border color to the package color.

    return {
        borderTop: `4px solid ${color}`,
        borderTopLeftRadius: '0.5rem',
        borderTopRightRadius: '0.5rem'
    };
});

const contentStyle = computed(() => {
    if (!activePackage.value || !activePackage.value.ribbon_color) return {};
    return {
        backgroundColor: hexToRgba(activePackage.value.ribbon_color, 0.08)
    };
});

// Format date for display (e.g., "2 days ago", "Today")
function formatDate(dateString?: string): string {
    if (!dateString) return '';

    try {
        const date = new Date(dateString);
        const now = new Date();
        const diffTime = Math.abs(now.getTime() - date.getTime());
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        if (diffDays === 0) {
            return 'Today';
        } else if (diffDays === 1) {
            return 'Yesterday';
        } else if (diffDays < 7) {
            return `${diffDays} days ago`;
        } else if (diffDays < 30) {
            const weeks = Math.floor(diffDays / 7);
            return `${weeks} week${weeks > 1 ? 's' : ''} ago`;
        } else if (diffDays < 365) {
            const months = Math.floor(diffDays / 30);
            return `${months} month${months > 1 ? 's' : ''} ago`;
        } else {
            const years = Math.floor(diffDays / 365);
            return `${years} year${years > 1 ? 's' : ''} ago`;
        }
    } catch {
        return dateString;
    }
}

// Computed property for formatted posted date
const formattedPostedDate = computed(() => {
    // Use postedDate if available, otherwise try to format from created_at if it exists
    if (props.ad.postedDate) {
        return formatDate(props.ad.postedDate);
    }
    // If postedDate is not available, return empty string (backend should provide it)
    return '';
});

// Handle image error
function handleImageError(e: Event) {
    const target = e.target as HTMLImageElement;
    if (target) {
        target.src = asset('assets/images/no-image-available.jpg');
    }
}
const getThumbImage = (ad: FormattedAd): string => {
    if (Array.isArray(ad.images) && ad.images.length > 0) {
        const primary = ad.images.find((img) => img.is_primary) || ad.images[0];
        if (primary?.mobile_thumb_image_url) return primary.mobile_thumb_image_url;
        if (primary?.thumb_image_url) return primary.thumb_image_url;
        if (primary?.image_url) return primary.image_url;
    }

    return ad.image || asset('assets/images/no-image-available.jpg');
};
</script>

<template>
    <!-- Simple Package Badge (Top) -->
    <!-- Only show this if we are NOT showing the special top-right badge style, or maybe strictly follow "when a package is selected... display like image" -->
    <!-- The user request implies replacing the default look when a package is present. Assuming "selected" means ad has packages. -->
    <div v-if="!activePackage && ad.simple_packages && ad.simple_packages.length > 0" class="flex flex-wrap gap-2  ">
        <div v-for="(pkg, index) in ad.simple_packages" :key="index"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-medium text-white" :style="{
                backgroundColor: pkg.ribbon_color || '#3b82f6'
            }">
            <span v-if="pkg.icon && isValidSvgIcon(pkg.icon)" v-html="processSvgIcon(pkg.icon)"
                class="w-4 h-4 flex items-center justify-center [&>svg]:w-4 [&>svg]:h-4 [&>svg]:block"></span>
            <span v-else-if="pkg.title" class="text-xs font-bold">{{ pkg.title.charAt(0).toUpperCase() }}</span>
            <span class="text-white">{{ pkg.title }}</span>
        </div>
    </div>

    <div class="relative rounded-lg flex flex-col my-10 transition-all duration-300"
        :class="[!activePackage ? 'bg-white border border-gray-darker px-2 py-2 md:px-4 md:py-4' : 'bg-white border border-gray-darker p-2 md:p-4']"
        :style="cardStyle">

        <!-- Top Right Package Badge -->
        <!-- Top Right Package Badge -->
        <div v-if="activePackage"
            class="absolute -top-7 right-0 px-6 py-1 text-white font-medium text-small z-10 shadow-sm" :style="{
                backgroundColor: activePackage.ribbon_color || '#3b82f6',
                clipPath: 'polygon(15px 0, 100% 0, 100% 100%, 0 100%)',
                borderTopRightRadius: '0.5rem'
            }">
            {{ activePackage.title }}
        </div>


        <!-- Main Ad Content (Image + Info) -->
        <div class="flex flex-row items-start rounded-lg bg-white md:bg-[#F5F8FC]" :style="contentStyle">
            <!-- Image Section -->
            <div class="relative  h-30 w-32  md:h-44 md:w-48  lg:h-44  lg:w-40 xl:w-56 xl:h-52   ">
                <div class="w-full h-full  rounded-xl  md:rounded-sm bg-gray-100 overflow-hidden">
                    <img
                        :src="getThumbImage(ad)"
                        :alt="ad.title"
                        width="224"
                        height="208"
                        sizes="(min-width: 1280px) 224px, (min-width: 1024px) 160px, (min-width: 768px) 192px, 128px"
                        :loading="props.eagerImage ? 'eager' : 'lazy'"
                        :fetchpriority="props.eagerImage ? 'high' : 'auto'"
                        decoding="async"
                        class="w-full h-full object-cover"
                        @error="handleImageError"
                    />
                </div>
            </div>

            <!-- Content Section -->
            <div class="flex-1 flex flex-col  min-h-0 rounded-sm ps-2 md:ps-3 pe-2 md:py-2 min-w-0">
                <div class="flex justify-between  items-center xl:items-start mt-2 xl:mt-0 md:mb-3">
                    <div class="flex items-center gap-2 min-w-0 flex-1">
                        <Link :href="getRoute('ad.details', { slug: ad.slug || String(ad.id) })"
                            class="text-nlarge xxl:text-large font-medium text-black-light  xl:mt-6   uppercase line-clamp-1">
                            {{ ad.title }}
                        </Link>
                    </div>
                    <!-- Badge + Actions (My Ads page) -->
                    <div v-if="showActions" class="flex items-start gap-2 shrink-0 ml-2">
                        <!-- Status badge -->
                        <span
                            class="hidden md:inline shrink-0 px-2 py-0.5 rounded text-small font-medium" :class="{
                                'bg-green-100 text-green-800': ad.status === 'Active',
                                'bg-gray-100 text-gray-700': ad.status === 'Inactive' || ad.status === 'Draft',
                                'bg-red-100 text-red-800': ad.status === 'Deleted'
                            }">
                            {{ ad.status }}
                        </span>
                        <!-- Actions dropdown -->
                        <div class="relative shrink-0">
                        <button type="button" @click="showMenu = !showMenu"
                            class="  md:bg-[#237CCA] text-white  p-0.5 md:p-1  relative -top-0.5 -right-0.5 md:-right-0 rounded-full hover:bg-[#1a5a96] transition-colors">
                            <svg class=" text-[#737373] md:text-white h-6 w-6  md:w-4 md:h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
                            </svg>
                        </button>
                        <div v-if="showMenu"
                            class="absolute right-0  top-full mt-1 py-1 w-40 bg-white border border-gray-200 rounded shadow-lg z-50">
                            <button
                                type="button"
                                @click="openPackagesModal"
                                class="w-full text-left px-3 py-2 text-small text-gray-700 hover:bg-gray-100"
                            >
                                Packages
                            </button>
                            <button v-if="canDeactivate" type="button" @click="deactivateAd"
                                :disabled="actionLoading !== null"
                                class="w-full text-left px-3 py-2 text-small text-gray-700 hover:bg-gray-100 disabled:opacity-50">
                                {{ actionLoading === 'deactivate' ? 'Deactivating…' : 'Deactivate' }}
                            </button>
                            <button v-if="canActivate" type="button" @click="activateAd"
                                :disabled="actionLoading !== null"
                                class="w-full text-left px-3 py-2 text-small text-gray-700 hover:bg-gray-100 disabled:opacity-50">
                                {{ actionLoading === 'activate' ? 'Activating…' : 'Make active' }}
                            </button>
                        </div>
                        <!-- Close menu when clicking outside (use mousedown so it runs before click on button) -->
                        <div v-if="showMenu" class="fixed inset-0 z-40" @mousedown="showMenu = false"
                            aria-hidden="true" />
                        </div>
                    </div>
                    <WishlistStarButton v-else :ad-id="ad.id" :is-wishlisted="ad.is_wishlisted || false" size="md"
                        class="shrink-0 ml-2" />
                </div>
                <div v-if="showActions" class="md:hidden mt-1">
                    <button
                        type="button"
                        class="inline-flex items-center rounded-full bg-[#eef6ff] px-2.5 py-1 text-xsmall font-medium text-[#237CCA]"
                        @click="showPackagesModal = true"
                    >
                        Packages
                    </button>
                </div>

                <div v-if="!isMobile && ad.description" class="ad-card-description-wrapper">
                    <p class="ad-card-description max-w-sm xl:max-w-2xl text-black-light pb-2 text-small xxl:text-normal leading-relaxed line-clamp-2">
                        {{ ad.description }}
                    </p>
                </div>
                <p v-if="isMobile" class="text-blue font-medium text-nsmall mb-1 ">
                    {{ ad.price }}
                </p>

                <div class="shrink-0">
                    <div class="text-small xxl:text-normal font-medium text-black-light md:mt-4 md:mb-4">
                        Category {{ ad.category }}
                    </div>
                </div>

                <!-- Location and Time Posted -->
                <div class="flex items-center flex-wrap gap-2 md:gap-4 mt-2">
                    <!-- Location -->
                    <div class="flex items-center space-x-1 text-black-light font-medium">
                        <svg v-if="!isMobile" width="14" height="14" viewBox="0 0 15 18" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M15 14.375C15 16.25 11.6425 17.5 7.5 17.5C3.3575 17.5 0 16.25 0 14.375C0 12.5 3.3575 11.25 7.5 11.25C11.6425 11.25 15 12.5 15 14.375Z"
                                fill="url(#paint0_radial_1466_1746)" />
                            <path
                                d="M7.5 0C5.8424 0 4.25269 0.65848 3.08058 1.83058C1.90848 3.00269 1.25 4.5924 1.25 6.25C1.25 7.68 2.0625 9.1875 2.99125 10.465C3.9375 11.7687 5.0875 12.9475 5.92375 13.74C6.34808 14.146 6.91272 14.3726 7.5 14.3726C8.08728 14.3726 8.65192 14.146 9.07625 13.74C9.9125 12.9475 11.0625 11.7687 12.0088 10.465C12.9363 9.1875 13.75 7.68 13.75 6.25C13.75 5.42924 13.5883 4.61651 13.2742 3.85823C12.9602 3.09994 12.4998 2.41095 11.9194 1.83058C11.3391 1.25022 10.6501 0.789845 9.89177 0.475753C9.13349 0.161661 8.32076 0 7.5 0Z"
                                fill="url(#paint1_linear_1466_1746)" />
                            <path
                                d="M9.375 6.25C9.375 6.74728 9.17746 7.22419 8.82583 7.57583C8.47419 7.92746 7.99728 8.125 7.5 8.125C7.00272 8.125 6.52581 7.92746 6.17417 7.57583C5.82254 7.22419 5.625 6.74728 5.625 6.25C5.625 5.75272 5.82254 5.27581 6.17417 4.92417C6.52581 4.57254 7.00272 4.375 7.5 4.375C7.99728 4.375 8.47419 4.57254 8.82583 4.92417C9.17746 5.27581 9.375 5.75272 9.375 6.25Z"
                                fill="url(#paint2_linear_1466_1746)" />
                            <defs>
                                <radialGradient id="paint0_radial_1466_1746" cx="0" cy="0" r="1"
                                    gradientUnits="userSpaceOnUse"
                                    gradientTransform="translate(6.9625 13.3325) rotate(-10.024) scale(11.9684 4.9956)">
                                    <stop stop-color="#7B7BFF" />
                                    <stop offset="0.502" stop-color="#A3A3FF" />
                                    <stop offset="1" stop-color="#CEB0FF" />
                                </radialGradient>
                                <linearGradient id="paint1_linear_1466_1746" x1="-1.48375" y1="-4.10625"
                                    x2="8.71125" y2="12.1687" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#F97DBD" />
                                    <stop offset="1" stop-color="#D7257D" />
                                </linearGradient>
                                <linearGradient id="paint2_linear_1466_1746" x1="5.8425" y1="6.41625" x2="7.795"
                                    y2="8.44625" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FDFDFD" />
                                    <stop offset="1" stop-color="#FECBE6" />
                                </linearGradient>
                            </defs>
                        </svg>
                        <svg v-if="isMobile" width="10" height="12" viewBox="0 0 10 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M4.80042 0.800293C5.86109 0.800396 6.8785 1.2212 7.62854 1.97119C8.37869 2.72134 8.80042 3.73943 8.80042 4.80029C8.80025 6.43269 7.78697 7.98668 6.70471 9.17041C6.17066 9.75452 5.63515 10.2321 5.23303 10.563C5.06027 10.7051 4.911 10.8176 4.79944 10.9019C4.68794 10.8177 4.53925 10.7049 4.36682 10.563C3.9647 10.2321 3.42919 9.75452 2.89514 9.17041C1.81292 7.98669 0.800577 6.43265 0.800415 4.80029C0.800415 3.73943 1.22117 2.72134 1.97131 1.97119C2.72146 1.22105 3.73955 0.800293 4.80042 0.800293ZM4.80042 2.74951C4.25672 2.74951 3.73467 2.96565 3.35022 3.3501C2.96577 3.73455 2.74963 4.2566 2.74963 4.80029C2.74974 5.3438 2.96592 5.86516 3.35022 6.24951C3.73467 6.63396 4.25672 6.8501 4.80042 6.8501C5.34397 6.84999 5.86528 6.63387 6.24963 6.24951C6.63399 5.86515 6.85012 5.34385 6.85022 4.80029C6.85022 4.2566 6.63408 3.73455 6.24963 3.3501C5.86529 2.9658 5.34392 2.74962 4.80042 2.74951Z"
                                stroke="#FF7262" stroke-width="0.8" />
                            <path
                                d="M9.20002 4.7999C9.20002 8.3749 4.80002 11.3999 4.80002 11.3999C4.80002 11.3999 0.400024 8.3749 0.400024 4.7999C0.400024 3.63295 0.863595 2.51379 1.68875 1.68863C2.51391 0.863473 3.63307 0.399902 4.80002 0.399902C5.96698 0.399902 7.08613 0.863473 7.91129 1.68863C8.73645 2.51379 9.20002 3.63295 9.20002 4.7999Z"
                                stroke="#FF7262" stroke-width="0.8" />
                            <path
                                d="M6.45002 4.7999C6.45002 5.23751 6.27619 5.65719 5.96675 5.96663C5.65732 6.27606 5.23763 6.4499 4.80002 6.4499C4.36242 6.4499 3.94273 6.27606 3.6333 5.96663C3.32386 5.65719 3.15002 5.23751 3.15002 4.7999C3.15002 4.3623 3.32386 3.94261 3.6333 3.63318C3.94273 3.32374 4.36242 3.1499 4.80002 3.1499C5.23763 3.1499 5.65732 3.32374 5.96675 3.63318C6.27619 3.94261 6.45002 4.3623 6.45002 4.7999Z"
                                stroke="#FF7262" stroke-width="0.8" />
                        </svg>
                        <span class=" text-pcity text-xsmall xxl:text-nsmall">{{ ad.location }}</span>
                    </div>

                    <!-- Time Posted -->
                    <div v-if="formattedPostedDate"
                        class="flex items-center space-x-1 text-pcity ">
                        <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M5.76129 11.691L5.75462 11.6921L5.71516 11.7116L5.70404 11.7138L5.69626 11.7116L5.6568 11.6915C5.65087 11.6901 5.64642 11.6912 5.64346 11.6949L5.64124 11.7004L5.63179 11.9383L5.63457 11.9494L5.64013 11.9567L5.69793 11.9978L5.70626 12L5.71293 11.9978L5.77074 11.9567L5.77741 11.9478L5.77963 11.9383L5.77018 11.701C5.7687 11.6951 5.76573 11.6917 5.76129 11.691ZM5.90802 11.6282L5.90023 11.6293L5.79797 11.681L5.79241 11.6865L5.79074 11.6927L5.80075 11.9316L5.80353 11.9383L5.80797 11.9428L5.91969 11.9939C5.92673 11.9957 5.9321 11.9943 5.93581 11.9894L5.93803 11.9817L5.91913 11.6404C5.91728 11.6334 5.91357 11.6293 5.90802 11.6282ZM5.51063 11.6293C5.50818 11.6278 5.50525 11.6273 5.50245 11.628C5.49966 11.6286 5.49721 11.6302 5.49562 11.6326L5.49229 11.6404L5.47339 11.9817C5.47376 11.9883 5.47691 11.9928 5.48284 11.995L5.49117 11.9939L5.60289 11.9422L5.60845 11.9378L5.61011 11.9316L5.62012 11.6927L5.61845 11.686L5.61289 11.6804L5.51063 11.6293Z"
                                fill="#737373" />
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M4.86143 0.432903C4.89397 0.576619 4.8681 0.727373 4.78952 0.852023C4.71093 0.976673 4.58607 1.06501 4.44237 1.09763C4.33331 1.12244 4.22522 1.15136 4.11834 1.18433C4.0486 1.20586 3.97531 1.21345 3.90264 1.20665C3.82996 1.19985 3.75934 1.17881 3.69481 1.14472C3.63027 1.11063 3.57308 1.06417 3.5265 1.00798C3.47992 0.951786 3.44486 0.88697 3.42333 0.817231C3.4018 0.747492 3.39421 0.674194 3.40101 0.601524C3.4078 0.528853 3.42885 0.458233 3.46293 0.393695C3.49702 0.329157 3.54349 0.271965 3.59968 0.225384C3.65587 0.178804 3.72069 0.143747 3.79043 0.122216C3.92382 0.0807172 4.05906 0.0445908 4.19615 0.0138371C4.26735 -0.00235469 4.34105 -0.00435779 4.41302 0.0079421C4.485 0.020242 4.55384 0.0466038 4.61562 0.0855212C4.67741 0.124439 4.73092 0.175149 4.77309 0.234754C4.81527 0.294359 4.84529 0.361691 4.86143 0.432903ZM6.0008 0.432903C6.03341 0.289204 6.12176 0.164336 6.24641 0.0857528C6.37106 0.00716926 6.52181 -0.0186983 6.66553 0.0138371C9.14101 0.575185 10.9896 2.78834 10.9896 5.4339C10.9896 8.50352 8.50074 10.9918 5.43167 10.9918C2.78556 10.9918 0.572405 9.14379 0.0110576 6.66831C-0.0177554 6.52601 0.0102526 6.3781 0.0890913 6.25619C0.16793 6.13428 0.291341 6.04806 0.432929 6.01596C0.574518 5.98387 0.723044 6.00845 0.846742 6.08445C0.970441 6.16045 1.05949 6.28184 1.09485 6.42265C1.27171 7.19728 1.65292 7.91037 2.19881 8.48772C2.74471 9.06508 3.43534 9.4856 4.19886 9.70554C4.96239 9.92548 5.7709 9.9368 6.54028 9.73832C7.30966 9.53984 8.01179 9.13882 8.57364 8.57697C9.13548 8.01513 9.5365 7.31299 9.73498 6.54361C9.93346 5.77423 9.92214 4.96572 9.7022 4.2022C9.48226 3.43868 9.06174 2.74804 8.48439 2.20215C7.90703 1.65625 7.19395 1.27504 6.41931 1.09818C6.27559 1.06545 6.15077 0.976976 6.07228 0.852213C5.9938 0.727451 5.96808 0.576621 6.0008 0.432903ZM2.43763 1.38775C2.48734 1.44127 2.52601 1.50406 2.55143 1.57253C2.57685 1.641 2.58853 1.71381 2.5858 1.7868C2.58306 1.85979 2.56596 1.93152 2.53549 1.99789C2.50501 2.06427 2.46175 2.12399 2.40818 2.17364C2.32592 2.24959 2.24681 2.32852 2.17086 2.4104C2.06989 2.51546 1.93171 2.57666 1.78606 2.58084C1.64042 2.58502 1.49895 2.53183 1.39213 2.43274C1.28531 2.33364 1.22168 2.19656 1.21493 2.05101C1.20819 1.90546 1.25887 1.76308 1.35607 1.65453C1.45055 1.55226 1.54911 1.45352 1.65175 1.35829C1.70527 1.30859 1.76805 1.26992 1.83653 1.2445C1.905 1.21907 1.97781 1.2074 2.0508 1.21013C2.12378 1.21287 2.19552 1.22996 2.26189 1.26044C2.32827 1.29092 2.38799 1.33418 2.43763 1.38775ZM5.43112 2.09916C5.57852 2.09916 5.71989 2.15772 5.82412 2.26195C5.92835 2.36618 5.98691 2.50754 5.98691 2.65495V5.2038L7.49143 6.70832C7.59267 6.81315 7.64869 6.95354 7.64742 7.09927C7.64616 7.24499 7.58771 7.38439 7.48466 7.48744C7.38161 7.59049 7.24221 7.64894 7.09649 7.6502C6.95076 7.65147 6.81037 7.59545 6.70554 7.49421L5.03817 5.82684C4.93394 5.72263 4.87536 5.58129 4.87533 5.4339V2.65495C4.87533 2.50754 4.93388 2.36618 5.03811 2.26195C5.14235 2.15772 5.28371 2.09916 5.43112 2.09916ZM0.814174 3.42638C0.955006 3.46981 1.07282 3.5674 1.14172 3.69768C1.21061 3.82797 1.22494 3.98028 1.18155 4.12112C1.14858 4.228 1.11966 4.33609 1.09485 4.44515C1.05949 4.58596 0.970441 4.70734 0.846742 4.78334C0.723044 4.85934 0.574518 4.88393 0.432929 4.85183C0.291341 4.81974 0.16793 4.73352 0.0890913 4.61161C0.0102526 4.4897 -0.0177554 4.34178 0.0110576 4.19949C0.0421818 4.06239 0.0783082 3.92715 0.119437 3.79376C0.162866 3.65293 0.260452 3.53511 0.390734 3.46622C0.521017 3.39732 0.673329 3.383 0.814174 3.42638Z"
                                fill="#737373" />
                        </svg>
                        <span class="text-pcity text-xsmall xxl:text-nsmall">{{ formattedPostedDate }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats and Details Row -->
        <div class="flex items-center gap-2 md:gap-4 mt-2">
            <!-- Stats Row (always visible, shows text labels when details are open) -->
            <div class="flex items-center space-x-3 transition-all duration-300">
                <!-- Views -->
                <div class="flex items-center space-x-1 bg-white px-3 py-1 rounded-full shadow-xs transition-all duration-300">
                    <svg width="11" height="11" viewBox="0 0 13 13" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M9.4973 0.188717C10.2381 0.0395399 10.994 -0.0215529 11.7491 0.00670936C11.9236 0.013488 12.089 0.0858227 12.2125 0.209267C12.3359 0.332712 12.4082 0.498179 12.415 0.672625C12.4323 1.08171 12.4344 1.9435 12.233 2.9246C12.1146 3.50327 11.4187 3.66014 11.035 3.27619L10.4812 2.72266C10.2656 2.91778 10.0525 3.11569 9.84194 3.31635C9.29566 3.83666 8.61043 4.52453 8.03238 5.21125C7.5407 5.79541 6.5975 5.79136 6.13586 5.1448C5.84395 4.73488 5.5407 4.33315 5.22646 3.94009C4.5811 4.38182 3.24126 5.39846 1.73503 7.12088C1.64143 7.22777 1.54745 7.33736 1.45308 7.44965C1.35436 7.56688 1.21311 7.64009 1.06042 7.65317C0.907725 7.66626 0.756087 7.61814 0.638864 7.51942C0.52164 7.42069 0.448435 7.27944 0.435352 7.12673C0.422268 6.97403 0.470378 6.82238 0.569098 6.70515C0.668474 6.58767 0.767079 6.47278 0.864914 6.36049C2.47977 4.51384 3.92331 3.42758 4.61836 2.95609C5.10455 2.62646 5.74241 2.74 6.09918 3.18144C6.43712 3.60249 6.76283 4.03323 7.07589 4.47311C7.07798 4.47574 7.08053 4.47799 7.0834 4.47975C7.09008 4.4826 7.09723 4.48417 7.10449 4.48438C7.11263 4.48494 7.1208 4.48367 7.1284 4.48067C7.136 4.47767 7.14283 4.47302 7.1484 4.46704C7.76545 3.7341 8.48477 3.0133 9.04462 2.4797C9.28526 2.2506 9.49817 2.05415 9.66312 1.90478L9.14602 1.3865C8.76209 1.00284 8.91896 0.307166 9.49759 0.188428M9.32079 11.9091C9.28266 11.3862 9.24453 10.4533 9.24453 8.81066C9.24453 7.16797 9.28266 6.2354 9.32079 5.71191C9.36297 5.13122 9.78705 4.67823 10.3902 4.64125C10.5821 4.62969 10.8227 4.6216 11.1223 4.6216C11.4218 4.6216 11.6625 4.62969 11.8543 4.64125C12.4575 4.67823 12.8816 5.13122 12.9237 5.71191C12.9619 6.2354 13 7.16797 13 8.81066C13 10.4533 12.9619 11.3859 12.9237 11.9094C12.8816 12.4901 12.4575 12.9431 11.8543 12.9801C11.6625 12.9916 11.4218 12.9997 11.1223 12.9997C10.8227 12.9997 10.5821 12.9916 10.3902 12.9801C9.78705 12.9431 9.36297 12.4898 9.32079 11.9091ZM0.04911 12.0669C0.0210884 11.7941 0 11.4012 0 10.8332C0 10.2653 0.0210884 9.87237 0.0488211 9.59964C0.106887 9.02473 0.568232 8.6951 1.07349 8.67805C1.34149 8.66976 1.60961 8.6659 1.87774 8.6665C2.22064 8.6665 2.48352 8.67141 2.68198 8.67805C3.18724 8.6951 3.64859 9.02473 3.70665 9.59964C3.73438 9.87237 3.75547 10.2653 3.75547 10.8332C3.75547 11.4012 3.73438 11.7941 3.70694 12.0669C3.64859 12.6418 3.18695 12.9714 2.68198 12.9884C2.48352 12.9951 2.22064 13 1.87774 13C1.53483 13 1.27195 12.9951 1.07349 12.9884C0.568232 12.9714 0.107175 12.6418 0.04911 12.0669ZM4.62212 9.96655C4.62212 10.952 4.65072 11.574 4.68365 11.9649C4.73334 12.5565 5.18631 12.9607 5.75829 12.9858C5.95011 12.9942 6.19335 13 6.49986 13C6.80636 13 7.0496 12.9942 7.24142 12.9856C7.8134 12.9607 8.26637 12.5565 8.31606 11.9649C8.34899 11.574 8.37759 10.952 8.37759 9.96655C8.37759 8.98111 8.34899 8.35911 8.31635 7.96822C8.26637 7.37656 7.81369 6.97238 7.24142 6.94725C7.0496 6.93887 6.80636 6.93309 6.49986 6.93309C6.19335 6.93309 5.95011 6.93887 5.75858 6.94754C5.18631 6.97238 4.73305 7.37656 4.68336 7.96822C4.65101 8.35911 4.62212 8.98111 4.62212 9.96655Z"
                            fill="#445F77" />
                    </svg>
                    <span class="text-xsmall font-medium text-[#445F77] transition-all duration-300">
                        {{  ad.views  }}
                    </span>
                </div>
                <!-- Messages -->
                <div class="flex items-center space-x-1 bg-white px-3 py-1 rounded-full shadow-xs transition-all duration-300">
                    <svg width="11" height="11" viewBox="0 0 15 13" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M13.9505 0.973959C13.6237 0.664009 13.2348 0.418296 12.8062 0.251099C12.3777 0.0839027 11.9181 -0.00144426 11.4543 1.84885e-05H3.53074C3.06645 1.75033e-05 2.60671 0.0862313 2.17785 0.253724C1.749 0.421217 1.35944 0.6667 1.03148 0.976119C0.703525 1.28554 0.443609 1.65282 0.266614 2.05693C0.0896199 2.46104 -0.000977803 2.89406 7.95853e-06 3.33118V7.98915C-0.000977803 8.42627 0.0896199 8.85928 0.266614 9.2634C0.443609 9.66751 0.703525 10.0348 1.03148 10.3442C1.35944 10.6536 1.749 10.8991 2.17785 11.0666C2.60671 11.2341 3.06645 11.3203 3.53074 11.3203H5.27737L6.73914 12.6895C6.83434 12.7904 6.95203 12.8694 7.08396 12.9224C7.21515 12.9732 7.35458 13 7.49626 13C7.63918 12.9981 7.77662 12.9722 7.90855 12.9224C8.03083 12.8675 8.14235 12.7935 8.23839 12.7036L9.73763 11.2921H11.4843C11.9479 11.2924 12.4071 11.2065 12.8355 11.0394C13.2639 10.8722 13.653 10.6271 13.9805 10.3181C14.3015 10.0067 14.556 9.64015 14.7301 9.23833C14.9055 8.83253 14.9978 8.39849 15 7.96092V3.30295C14.9966 2.8688 14.9022 2.43955 14.7221 2.03987C14.542 1.64019 14.2798 1.27795 13.9505 0.973959ZM4.02549 6.73997C3.77938 6.73997 3.53879 6.67126 3.33415 6.54252C3.12952 6.41379 2.97002 6.23082 2.87584 6.01675C2.78165 5.80267 2.75701 5.56712 2.80503 5.33986C2.85304 5.1126 2.97156 4.90385 3.14559 4.74C3.31961 4.57616 3.54134 4.46458 3.78273 4.41937C4.02411 4.37417 4.27432 4.39737 4.5017 4.48604C4.72908 4.57472 4.92342 4.72488 5.06015 4.91754C5.19689 5.1102 5.26987 5.3367 5.26987 5.56842C5.2679 5.87856 5.13617 6.17547 4.90323 6.39478C4.67029 6.61409 4.35492 6.73811 4.02549 6.73997ZM7.49626 6.73997C7.33284 6.73997 7.17103 6.70966 7.02005 6.65079C6.86908 6.59191 6.7319 6.50561 6.61635 6.39683C6.5008 6.28804 6.40914 6.15889 6.3466 6.01675C6.28407 5.87461 6.25188 5.72227 6.25188 5.56842C6.25188 5.41457 6.28407 5.26222 6.3466 5.12008C6.40914 4.97794 6.5008 4.84879 6.61635 4.74C6.7319 4.63121 6.86908 4.54492 7.02005 4.48604C7.17103 4.42717 7.33284 4.39686 7.49626 4.39686C7.82629 4.39686 8.1428 4.52029 8.37616 4.74C8.60953 4.95971 8.74063 5.2577 8.74063 5.56842C8.74063 5.87913 8.60953 6.17712 8.37616 6.39683C8.1428 6.61653 7.82629 6.73997 7.49626 6.73997ZM10.9595 6.73997C10.7134 6.73997 10.4728 6.67126 10.2682 6.54252C10.0635 6.41379 9.90405 6.23082 9.80987 6.01675C9.71568 5.80267 9.69104 5.56712 9.73906 5.33986C9.78707 5.1126 9.90559 4.90385 10.0796 4.74C10.2536 4.57616 10.4754 4.46458 10.7168 4.41937C10.9581 4.37417 11.2083 4.39737 11.4357 4.48604C11.6631 4.57472 11.8575 4.72488 11.9942 4.91754C12.1309 5.1102 12.2039 5.3367 12.2039 5.56842C12.2019 5.87856 12.0702 6.17547 11.8373 6.39478C11.6043 6.61409 11.2889 6.73811 10.9595 6.73997Z"
                            fill="#445F77" />
                    </svg>
                    <span class="text-sm font-medium text-[#445F77] transition-all duration-300">
                        {{ad.messages}}
                    </span>
                </div>
                <!-- Time/Favorites -->
                <div class="flex items-center space-x-1 bg-white px-3 py-1 rounded-full shadow-xs transition-all duration-300">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M0 11.05C0 12.155 0.845 13 1.95 13H11.05C12.155 13 13 12.155 13 11.05V5.85H0V11.05ZM11.05 1.3H9.75V0.65C9.75 0.26 9.49 0 9.1 0C8.71 0 8.45 0.26 8.45 0.65V1.3H4.55V0.65C4.55 0.26 4.29 0 3.9 0C3.51 0 3.25 0.26 3.25 0.65V1.3H1.95C0.845 1.3 0 2.145 0 3.25V4.55H13V3.25C13 2.145 12.155 1.3 11.05 1.3Z"
                            fill="#445F77" />
                    </svg>
                    <span class="text-xsmall font-medium text-[#445F77] transition-all duration-300">
                        {{ ad.favorites}}
                    </span>
                </div>
            </div>

            <!-- Details Button -->
            <button @click="showDetails = !showDetails"
                class="ml-auto bg-[#17B782] md:bg-[#237CCA] text-xsmall text-white px-2 py-1 rounded-full flex items-center space-x-1">
                <span>Details</span>
                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': showDetails }" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>

        <!-- Detailed Stats Row (appears below with smooth transition) -->
        <Transition name="slide-down">
            <div
                v-if="showDetails"
                class="mt-3 w-full space-y-2"
            >
                <div class="flex flex-wrap items-center justify-start gap-2 sm:gap-3">
                <!-- Views -->
                <div class="flex items-center space-x-1 bg-[#F5F8FC] px-3 py-1 rounded-full shadow-xs">
                    <svg width="8" height="8" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M9.4973 0.188717C10.2381 0.0395399 10.994 -0.0215529 11.7491 0.00670936C11.9236 0.013488 12.089 0.0858227 12.2125 0.209267C12.3359 0.332712 12.4082 0.498179 12.415 0.672625C12.4323 1.08171 12.4344 1.9435 12.233 2.9246C12.1146 3.50327 11.4187 3.66014 11.035 3.27619L10.4812 2.72266C10.2656 2.91778 10.0525 3.11569 9.84194 3.31635C9.29566 3.83666 8.61043 4.52453 8.03238 5.21125C7.5407 5.79541 6.5975 5.79136 6.13586 5.1448C5.84395 4.73488 5.5407 4.33315 5.22646 3.94009C4.5811 4.38182 3.24126 5.39846 1.73503 7.12088C1.64143 7.22777 1.54745 7.33736 1.45308 7.44965C1.35436 7.56688 1.21311 7.64009 1.06042 7.65317C0.907725 7.66626 0.756087 7.61814 0.638864 7.51942C0.52164 7.42069 0.448435 7.27944 0.435352 7.12673C0.422268 6.97403 0.470378 6.82238 0.569098 6.70515C0.668474 6.58767 0.767079 6.47278 0.864914 6.36049C2.47977 4.51384 3.92331 3.42758 4.61836 2.95609C5.10455 2.62646 5.74241 2.74 6.09918 3.18144C6.43712 3.60249 6.76283 4.03323 7.07589 4.47311C7.07798 4.47574 7.08053 4.47799 7.0834 4.47975C7.09008 4.4826 7.09723 4.48417 7.10449 4.48438C7.11263 4.48494 7.1208 4.48367 7.1284 4.48067C7.136 4.47767 7.14283 4.47302 7.1484 4.46704C7.76545 3.7341 8.48477 3.0133 9.04462 2.4797C9.28526 2.2506 9.49817 2.05415 9.66312 1.90478L9.14602 1.3865C8.76209 1.00284 8.91896 0.307166 9.49759 0.188428M9.32079 11.9091C9.28266 11.3862 9.24453 10.4533 9.24453 8.81066C9.24453 7.16797 9.28266 6.2354 9.32079 5.71191C9.36297 5.13122 9.78705 4.67823 10.3902 4.64125C10.5821 4.62969 10.8227 4.6216 11.1223 4.6216C11.4218 4.6216 11.6625 4.62969 11.8543 4.64125C12.4575 4.67823 12.8816 5.13122 12.9237 5.71191C12.9619 6.2354 13 7.16797 13 8.81066C13 10.4533 12.9619 11.3859 12.9237 11.9094C12.8816 12.4901 12.4575 12.9431 11.8543 12.9801C11.6625 12.9916 11.4218 12.9997 11.1223 12.9997C10.8227 12.9997 10.5821 12.9916 10.3902 12.9801C9.78705 12.9431 9.36297 12.4898 9.32079 11.9091ZM0.04911 12.0669C0.0210884 11.7941 0 11.4012 0 10.8332C0 10.2653 0.0210884 9.87237 0.0488211 9.59964C0.106887 9.02473 0.568232 8.6951 1.07349 8.67805C1.34149 8.66976 1.60961 8.6659 1.87774 8.6665C2.22064 8.6665 2.48352 8.67141 2.68198 8.67805C3.18724 8.6951 3.64859 9.02473 3.70665 9.59964C3.73438 9.87237 3.75547 10.2653 3.75547 10.8332C3.75547 11.4012 3.73438 11.7941 3.70694 12.0669C3.64859 12.6418 3.18695 12.9714 2.68198 12.9884C2.48352 12.9951 2.22064 13 1.87774 13C1.53483 13 1.27195 12.9951 1.07349 12.9884C0.568232 12.9714 0.107175 12.6418 0.04911 12.0669ZM4.62212 9.96655C4.62212 10.952 4.65072 11.574 4.68365 11.9649C4.73334 12.5565 5.18631 12.9607 5.75829 12.9858C5.95011 12.9942 6.19335 13 6.49986 13C6.80636 13 7.0496 12.9942 7.24142 12.9856C7.8134 12.9607 8.26637 12.5565 8.31606 11.9649C8.34899 11.574 8.37759 10.952 8.37759 9.96655C8.37759 8.98111 8.34899 8.35911 8.31635 7.96822C8.26637 7.37656 7.81369 6.97238 7.24142 6.94725C7.0496 6.93887 6.80636 6.93309 6.49986 6.93309C6.19335 6.93309 5.95011 6.93887 5.75858 6.94754C5.18631 6.97238 4.73305 7.37656 4.68336 7.96822C4.65101 8.35911 4.62212 8.98111 4.62212 9.96655Z"
                        fill="#445F77" />
                    </svg>
                    <span class="text-xsmall xxl:text-small font-medium text-[#445F77]">{{ ad.views }} Views</span>
                </div>
                <!-- Messages -->
                <div class="flex items-center space-x-1 bg-[#F5F8FC] px-3 py-1 rounded-full shadow-xs">
                    <svg width="11" height="11" viewBox="0 0 15 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M13.9505 0.973959C13.6237 0.664009 13.2348 0.418296 12.8062 0.251099C12.3777 0.0839027 11.9181 -0.00144426 11.4543 1.84885e-05H3.53074C3.06645 1.75033e-05 2.60671 0.0862313 2.17785 0.253724C1.749 0.421217 1.35944 0.6667 1.03148 0.976119C0.703525 1.28554 0.443609 1.65282 0.266614 2.05693C0.0896199 2.46104 -0.000977803 2.89406 7.95853e-06 3.33118V7.98915C-0.000977803 8.42627 0.0896199 8.85928 0.266614 9.2634C0.443609 9.66751 0.703525 10.0348 1.03148 10.3442C1.35944 10.6536 1.749 10.8991 2.17785 11.0666C2.60671 11.2341 3.06645 11.3203 3.53074 11.3203H5.27737L6.73914 12.6895C6.83434 12.7904 6.95203 12.8694 7.08396 12.9224C7.21515 12.9732 7.35458 13 7.49626 13C7.63918 12.9981 7.77662 12.9722 7.90855 12.9224C8.03083 12.8675 8.14235 12.7935 8.23839 12.7036L9.73763 11.2921H11.4843C11.9479 11.2924 12.4071 11.2065 12.8355 11.0394C13.2639 10.8722 13.653 10.6271 13.9805 10.3181C14.3015 10.0067 14.556 9.64015 14.7301 9.23833C14.9055 8.83253 14.9978 8.39849 15 7.96092V3.30295C14.9966 2.8688 14.9022 2.43955 14.7221 2.03987C14.542 1.64019 14.2798 1.27795 13.9505 0.973959ZM4.02549 6.73997C3.77938 6.73997 3.53879 6.67126 3.33415 6.54252C3.12952 6.41379 2.97002 6.23082 2.87584 6.01675C2.78165 5.80267 2.75701 5.56712 2.80503 5.33986C2.85304 5.1126 2.97156 4.90385 3.14559 4.74C3.31961 4.57616 3.54134 4.46458 3.78273 4.41937C4.02411 4.37417 4.27432 4.39737 4.5017 4.48604C4.72908 4.57472 4.92342 4.72488 5.06015 4.91754C5.19689 5.1102 5.26987 5.3367 5.26987 5.56842C5.2679 5.87856 5.13617 6.17547 4.90323 6.39478C4.67029 6.61409 4.35492 6.73811 4.02549 6.73997ZM7.49626 6.73997C7.33284 6.73997 7.17103 6.70966 7.02005 6.65079C6.86908 6.59191 6.7319 6.50561 6.61635 6.39683C6.5008 6.28804 6.40914 6.15889 6.3466 6.01675C6.28407 5.87461 6.25188 5.72227 6.25188 5.56842C6.25188 5.41457 6.28407 5.26222 6.3466 5.12008C6.40914 4.97794 6.5008 4.84879 6.61635 4.74C6.7319 4.63121 6.86908 4.54492 7.02005 4.48604C7.17103 4.42717 7.33284 4.39686 7.49626 4.39686C7.82629 4.39686 8.1428 4.52029 8.37616 4.74C8.60953 4.95971 8.74063 5.2577 8.74063 5.56842C8.74063 5.87913 8.60953 6.17712 8.37616 6.39683C8.1428 6.61653 7.82629 6.73997 7.49626 6.73997ZM10.9595 6.73997C10.7134 6.73997 10.4728 6.67126 10.2682 6.54252C10.0635 6.41379 9.90405 6.23082 9.80987 6.01675C9.71568 5.80267 9.69104 5.56712 9.73906 5.33986C9.78707 5.1126 9.90559 4.90385 10.0796 4.74C10.2536 4.57616 10.4754 4.46458 10.7168 4.41937C10.9581 4.37417 11.2083 4.39737 11.4357 4.48604C11.6631 4.57472 11.8575 4.72488 11.9942 4.91754C12.1309 5.1102 12.2039 5.3367 12.2039 5.56842C12.2019 5.87856 12.0702 6.17547 11.8373 6.39478C11.6043 6.61409 11.2889 6.73811 10.9595 6.73997Z"
                            fill="#445F77" />
                    </svg>
                    <span class="text-xsmall xxl:text-small font-medium text-[#445F77]">{{ ad.messages }} Messages</span>
                </div>
                <!-- Time/Favorites -->
                <div class="flex items-center space-x-1 bg-[#F5F8FC] px-3 py-1 rounded-full shadow-xs">
                    <svg width="11" height="11" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M0 11.05C0 12.155 0.845 13 1.95 13H11.05C12.155 13 13 12.155 13 11.05V5.85H0V11.05ZM11.05 1.3H9.75V0.65C9.75 0.26 9.49 0 9.1 0C8.71 0 8.45 0.26 8.45 0.65V1.3H4.55V0.65C4.55 0.26 4.29 0 3.9 0C3.51 0 3.25 0.26 3.25 0.65V1.3H1.95C0.845 1.3 0 2.145 0 3.25V4.55H13V3.25C13 2.145 12.155 1.3 11.05 1.3Z"
                            fill="#445F77" />
                    </svg>
                    <span class="text-xsmall xxl:text-small font-medium text-[#445F77]">{{ ad.favorites }} Favorites</span>
                </div>
                </div>
                <div
                    v-if="purchasedPackageLines.length > 0"
                    class="w-full border-t border-gray-200 pt-3"
                >
                    <p class="text-xsmall font-semibold text-[#314a5c] mb-2">Packages</p>
                    <div class="space-y-2">
                        <div
                            v-for="(pkg, index) in purchasedPackageLines"
                            :key="`purchased-pkg-details-${ad.id}-${pkg.id}-${index}`"
                            class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-3 py-2.5"
                            :style="packageRowStyle(pkg)"
                        >
                            <div class="flex items-center gap-3 min-w-0 pr-2">
                                <span
                                    v-if="pkg.icon && isValidSvgIcon(pkg.icon)"
                                    v-html="preparePackageSvgIcon(pkg.icon)"
                                    class="package-modal-icon shrink-0 flex h-10 w-10 items-center justify-center bg-transparent [&>svg]:block [&>svg]:h-full [&>svg]:w-full [&>svg]:max-h-10"
                                />
                                <span
                                    v-else
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-gray-200 bg-white text-small font-semibold text-[#5a7286]"
                                >
                                    {{ pkg.title.charAt(0).toUpperCase() }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-small font-semibold text-[#314a5c]">{{ pkg.title }}</p>
                                    <p class="text-xsmall text-[#5a7286]">{{ formatPurchasedPackageExpiryText(pkg) }}</p>
                                </div>
                            </div>
                            <span
                                class="shrink-0 rounded-full bg-[#17B782] px-2.5 py-0.5 text-[11px] font-semibold text-white"
                                :style="packageBadgeStyle(pkg)"
                            >
                                {{ formatRemainingTime(pkg) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>

        <template v-if="showGetMoreViewsSection">
        <div v-if="isMobile" class="border-t border-gray-normal mt-6"></div>
        <!-- Premium Features Section (hidden when the ad has every listed package, including Spotlight) -->
         <!-- Mobile Premium Features Banner - Show after every ad -->
        <div class="pt-5 md:pt-0">
        <PremiumFeaturesMobile v-if="isMobile" :packages="packagesToOffer" :ad-id="ad.id" />
        </div>

        <!-- Desktop/Tablet Premium Features Banner -->
        <PremiumFeatures v-if="!isMobile" :packages="packagesToOffer" :ad-id="ad.id" />
        </template>
    </div>

    <!-- Same Dialog + portal stack as MyWallet (overlay z-[9999], content z-[10000]) so the modal covers the full viewport above header and nav. -->
    <Dialog v-model:open="showPackagesModal">
        <DialogContent
            :show-close-button="false"
            class="w-full max-w-md gap-0 border-0 bg-white p-0 shadow-xl sm:max-w-md md:max-w-md lg:max-w-md xl:max-w-md"
        >
            <div class="overflow-hidden rounded-2xl">
                <div class="flex min-w-0 items-center justify-between gap-2 border-b border-gray-200 px-4 py-3">
                    <h3
                        id="ad-active-packages-title"
                        class="min-w-0 flex-1 truncate text-small font-semibold text-[#314a5c]"
                        :title="ad.title"
                    >
                        {{ ad.title }}
                    </h3>
                    <button
                        type="button"
                        class="shrink-0 text-gray-500 hover:text-gray-700"
                        @click="showPackagesModal = false"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="max-h-[60vh] overflow-y-auto px-4 py-3">
                    <div v-if="purchasedPackageLines.length === 0" class="text-small text-gray-500">
                        No active packages on this ad.
                    </div>
                    <div v-else class="space-y-2">
                        <div
                            v-for="(pkg, index) in purchasedPackageLines"
                            :key="`active-pkg-modal-${ad.id}-${pkg.id}-${index}`"
                            class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-3 py-2"
                            :style="packageRowStyle(pkg)"
                        >
                            <div class="flex items-center gap-3 min-w-0">
                                <!-- Admin SVGs include their own circle/gradient; do not add a second background. -->
                                <span
                                    v-if="pkg.icon && isValidSvgIcon(pkg.icon)"
                                    v-html="preparePackageSvgIcon(pkg.icon)"
                                    class="package-modal-icon shrink-0 flex h-10 w-10 items-center justify-center bg-transparent [&>svg]:block [&>svg]:h-full [&>svg]:w-full [&>svg]:max-h-10"
                                />
                                <span
                                    v-else
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-gray-200 bg-white text-small font-semibold text-[#5a7286]"
                                >
                                    {{ pkg.title.charAt(0).toUpperCase() }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-small font-semibold text-[#314a5c]">{{ pkg.title }}</p>
                                    <p class="text-xsmall text-[#5a7286]">{{ formatPurchasedPackageExpiryText(pkg) }}</p>
                                </div>
                            </div>
                            <span
                                class="shrink-0 rounded-full bg-[#17B782] px-2.5 py-0.5 text-[11px] font-semibold text-white"
                                :style="packageBadgeStyle(pkg)"
                            >
                                {{ formatRemainingTime(pkg) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </DialogContent>
    </Dialog>



</template>

<style scoped>
/* Smooth slide-down transition for detailed stats */
.slide-down-enter-active {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
}

.slide-down-leave-active {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
}

.slide-down-enter-from {
    opacity: 0;
    transform: translateY(-15px);
    max-height: 0;
    margin-top: 0;
}

.slide-down-enter-to {
    opacity: 1;
    transform: translateY(0);
    max-height: 800px;
    margin-top: 0.75rem;
}

.slide-down-leave-from {
    opacity: 1;
    transform: translateY(0);
    max-height: 800px;
    margin-top: 0.75rem;
}

.slide-down-leave-to {
    opacity: 0;
    transform: translateY(-15px);
    max-height: 0;
    margin-top: 0;
}

/* Description: strict 2-line clamp with fixed height so it never bleeds into category */
.ad-card-description-wrapper {
    min-height: 0;
    overflow: hidden;
    flex-shrink: 0;
}



    .ad-card-description-wrapper .ad-card-description {
        /* xxl:text-normal = 1rem, 2 lines ≈ 3.25rem */
        max-height: 2.7rem;
    }

</style>
