<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';
import type { FormattedAd } from '@/types';
import PremiumFeatures from './PremiumFeatures.vue';
import PremiumFeaturesMobile from './PremiumFeaturesMobile.vue';
import { isValidSvgIcon, processSvgIcon, darkenColor, hexToRgba } from '@/utils/packageUtils';
import { asset } from '@/lib/utils';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
}

interface Props {
    ad: FormattedAd & {
        simple_packages?: SimplePackage[];
    };
    showPackages?: boolean;
    packages?: SimplePackage[];
    /** When true (e.g. on My Ads page), show status badge and Deactivate/Activate actions */
    showActions?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    showPackages: true,
    packages: () => [],
    showActions: false,
});

const { route: getRoute } = useRoute();
const { toast } = useSweetAlert();
const showDetails = ref(false);
const showMenu = ref(false);
const actionLoading = ref<'deactivate' | 'activate' | null>(null);
const { isMobile } = useDeviceDetection(768);
const canDeactivate = computed(() => props.showActions && props.ad.status === 'Active');
const canActivate = computed(() => props.showActions && props.ad.status !== 'Active');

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

// Check if ad has any packages
const hasPackages = computed(() => {
    return !!(props.ad.simple_packages && Array.isArray(props.ad.simple_packages) && props.ad.simple_packages.length > 0);
});

// Check if packages are available to show
const canShowPremiumFeatures = computed(() => {
    return props.showPackages &&
           props.packages &&
           Array.isArray(props.packages) &&
           props.packages.length > 0 &&
           !hasPackages.value &&
           !showDetails.value;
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
</script>

<template>
    <!-- Simple Package Badge (Top) -->
    <!-- Only show this if we are NOT showing the special top-right badge style, or maybe strictly follow "when a package is selected... display like image" -->
    <!-- The user request implies replacing the default look when a package is present. Assuming "selected" means ad has packages. -->
    <div v-if="!activePackage && ad.simple_packages && ad.simple_packages.length > 0" class="flex flex-wrap gap-2">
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

    <div class="relative rounded-lg flex flex-col mb-10 transition-all duration-300"
        :class="[!activePackage ? 'bg-white border border-gray-darkest p-2 md:p-4' : 'bg-white border border-gray-darkest p-4']"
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
        <div class="flex flex-row  rounded-md bg-white md:bg-[#F5F8FC] " :style="contentStyle">
            <!-- Image Section -->
            <div class="relative  h-40 w-40  md:h-48 lg:w-48    ">
                <div class="w-full h-full  rounded-xl  md:rounded-sm bg-gray-100 overflow-hidden">
                    <img :src="ad.image || asset('assets/images/no-image-available.jpg')" :alt="ad.title" class="w-full h-full "
                        @error="(e) => { const t = e.target as HTMLImageElement; if (t) t.src = asset('assets/images/no-image-available.jpg'); }" />
                </div>
            </div>

            <!-- Content Section -->
            <div class="flex-1 flex flex-col rounded-sm ps-2 md:ps-5 pe-2 md:py-2  min-w-0 ">
                <div class="flex justify-between  items-center xl:items-start mt-2 xl:mt-0 md:mb-3">
                    <div class="flex items-center gap-2 min-w-0 flex-1">
                        <Link :href="`/ad/${ad.slug || ad.id}`"
                            class="text-nlarge font-medium text-black-light  xl:mt-6   uppercase line-clamp-1">
                            {{ ad.title }}
                        </Link>
                        <!-- Status badge (My Ads page) -->
                        <span v-if="showActions"  class="hidden md:inline shrink-0 px-2 py-0.5 rounded text-xsmall font-medium"
                            :class="{
                                'bg-green-100 text-green-800': ad.status === 'Active',
                                'bg-gray-100 text-gray-700': ad.status === 'Inactive' || ad.status === 'Draft',
                                'bg-red-100 text-red-800': ad.status === 'Deleted'
                            }">
                            {{ ad.status }}
                        </span>
                    </div>
                    <!-- Actions dropdown (My Ads page) -->
                    <div v-if="showActions" class="relative shrink-0 ml-2">
                        <button type="button" @click="showMenu = !showMenu"
                            class="  bg-[#237CCA] text-white  p-0.5 md:p-1 rounded-full hover:bg-[#1a5a96] transition-colors">
                            <svg class=" h-5 w-5  md:w-4 md:h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
                            </svg>
                        </button>
                        <div v-if="showMenu" class="absolute right-0 top-full mt-1 py-1 w-40 bg-white border border-gray-200 rounded shadow-lg z-50">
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
                        <div v-if="showMenu" class="fixed inset-0 z-40" @mousedown="showMenu = false" aria-hidden="true" />
                    </div>
                    <button v-else class="bg-[#237CCA] text-white p-1 rounded-full  shrink-0 ml-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
                        </svg>
                    </button>
                </div>

                <p v-if="!isMobile" class="text-black-light pb-2 line-clamp-2 text-small  leading-relaxed">
                    {{ ad.description }}
                </p>
                <p v-if="isMobile" class="text-blue font-medium text-nsmall mb-1 ">
                    {{ ad.price }}
                </p>

                <div class="">
                    <div  class="text-small text-black-light  md:mb-4">
                        Category {{ ad.category }}
                    </div>
                </div>

                <!-- Footer Section: Location, Stats and Details -->
                <div class="flex flex-wrap items-center justify-between  gap-2 md:gap-4 mt-2">
                    <div class="flex items-center flex-wrap  gap-2 md:gap-4">
                        <!-- Location -->
                        <div class="flex items-center space-x-1  text-black-light font-medium">
                            <svg width="14" height="14" viewBox="0 0 15 18" fill="none"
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

                            <span class="text-small  ">{{ ad.location }}</span>
                        </div>

                        <!-- Stats Row -->
                        <div v-if="!showDetails" class="flex items-center space-x-3">
                            <!-- Views -->
                            <div class="flex items-center space-x-1 bg-white px-3 py-1 rounded-full shadow-xs ">
                                <svg width="11" height="11" viewBox="0 0 13 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.4973 0.188717C10.2381 0.0395399 10.994 -0.0215529 11.7491 0.00670936C11.9236 0.013488 12.089 0.0858227 12.2125 0.209267C12.3359 0.332712 12.4082 0.498179 12.415 0.672625C12.4323 1.08171 12.4344 1.9435 12.233 2.9246C12.1146 3.50327 11.4187 3.66014 11.035 3.27619L10.4812 2.72266C10.2656 2.91778 10.0525 3.11569 9.84194 3.31635C9.29566 3.83666 8.61043 4.52453 8.03238 5.21125C7.5407 5.79541 6.5975 5.79136 6.13586 5.1448C5.84395 4.73488 5.5407 4.33315 5.22646 3.94009C4.5811 4.38182 3.24126 5.39846 1.73503 7.12088C1.64143 7.22777 1.54745 7.33736 1.45308 7.44965C1.35436 7.56688 1.21311 7.64009 1.06042 7.65317C0.907725 7.66626 0.756087 7.61814 0.638864 7.51942C0.52164 7.42069 0.448435 7.27944 0.435352 7.12673C0.422268 6.97403 0.470378 6.82238 0.569098 6.70515C0.668474 6.58767 0.767079 6.47278 0.864914 6.36049C2.47977 4.51384 3.92331 3.42758 4.61836 2.95609C5.10455 2.62646 5.74241 2.74 6.09918 3.18144C6.43712 3.60249 6.76283 4.03323 7.07589 4.47311C7.07798 4.47574 7.08053 4.47799 7.0834 4.47975C7.09008 4.4826 7.09723 4.48417 7.10449 4.48438C7.11263 4.48494 7.1208 4.48367 7.1284 4.48067C7.136 4.47767 7.14283 4.47302 7.1484 4.46704C7.76545 3.7341 8.48477 3.0133 9.04462 2.4797C9.28526 2.2506 9.49817 2.05415 9.66312 1.90478L9.14602 1.3865C8.76209 1.00284 8.91896 0.307166 9.49759 0.188428M9.32079 11.9091C9.28266 11.3862 9.24453 10.4533 9.24453 8.81066C9.24453 7.16797 9.28266 6.2354 9.32079 5.71191C9.36297 5.13122 9.78705 4.67823 10.3902 4.64125C10.5821 4.62969 10.8227 4.6216 11.1223 4.6216C11.4218 4.6216 11.6625 4.62969 11.8543 4.64125C12.4575 4.67823 12.8816 5.13122 12.9237 5.71191C12.9619 6.2354 13 7.16797 13 8.81066C13 10.4533 12.9619 11.3859 12.9237 11.9094C12.8816 12.4901 12.4575 12.9431 11.8543 12.9801C11.6625 12.9916 11.4218 12.9997 11.1223 12.9997C10.8227 12.9997 10.5821 12.9916 10.3902 12.9801C9.78705 12.9431 9.36297 12.4898 9.32079 11.9091ZM0.04911 12.0669C0.0210884 11.7941 0 11.4012 0 10.8332C0 10.2653 0.0210884 9.87237 0.0488211 9.59964C0.106887 9.02473 0.568232 8.6951 1.07349 8.67805C1.34149 8.66976 1.60961 8.6659 1.87774 8.6665C2.22064 8.6665 2.48352 8.67141 2.68198 8.67805C3.18724 8.6951 3.64859 9.02473 3.70665 9.59964C3.73438 9.87237 3.75547 10.2653 3.75547 10.8332C3.75547 11.4012 3.73438 11.7941 3.70694 12.0669C3.64859 12.6418 3.18695 12.9714 2.68198 12.9884C2.48352 12.9951 2.22064 13 1.87774 13C1.53483 13 1.27195 12.9951 1.07349 12.9884C0.568232 12.9714 0.107175 12.6418 0.04911 12.0669ZM4.62212 9.96655C4.62212 10.952 4.65072 11.574 4.68365 11.9649C4.73334 12.5565 5.18631 12.9607 5.75829 12.9858C5.95011 12.9942 6.19335 13 6.49986 13C6.80636 13 7.0496 12.9942 7.24142 12.9856C7.8134 12.9607 8.26637 12.5565 8.31606 11.9649C8.34899 11.574 8.37759 10.952 8.37759 9.96655C8.37759 8.98111 8.34899 8.35911 8.31635 7.96822C8.26637 7.37656 7.81369 6.97238 7.24142 6.94725C7.0496 6.93887 6.80636 6.93309 6.49986 6.93309C6.19335 6.93309 5.95011 6.93887 5.75858 6.94754C5.18631 6.97238 4.73305 7.37656 4.68336 7.96822C4.65101 8.35911 4.62212 8.98111 4.62212 9.96655Z"
                                        fill="#445F77" />
                                </svg>

                                <span class="text-xsmall font-medium text-[#445F77]">{{ ad.views }}</span>
                            </div>
                            <!-- Messages -->
                            <div class="flex items-center space-x-1 bg-white px-3 py-1 rounded-full shadow-xs ">
                                <svg width="11" height="11" viewBox="0 0 15 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M13.9505 0.973959C13.6237 0.664009 13.2348 0.418296 12.8062 0.251099C12.3777 0.0839027 11.9181 -0.00144426 11.4543 1.84885e-05H3.53074C3.06645 1.75033e-05 2.60671 0.0862313 2.17785 0.253724C1.749 0.421217 1.35944 0.6667 1.03148 0.976119C0.703525 1.28554 0.443609 1.65282 0.266614 2.05693C0.0896199 2.46104 -0.000977803 2.89406 7.95853e-06 3.33118V7.98915C-0.000977803 8.42627 0.0896199 8.85928 0.266614 9.2634C0.443609 9.66751 0.703525 10.0348 1.03148 10.3442C1.35944 10.6536 1.749 10.8991 2.17785 11.0666C2.60671 11.2341 3.06645 11.3203 3.53074 11.3203H5.27737L6.73914 12.6895C6.83434 12.7904 6.95203 12.8694 7.08396 12.9224C7.21515 12.9732 7.35458 13 7.49626 13C7.63918 12.9981 7.77662 12.9722 7.90855 12.9224C8.03083 12.8675 8.14235 12.7935 8.23839 12.7036L9.73763 11.2921H11.4843C11.9479 11.2924 12.4071 11.2065 12.8355 11.0394C13.2639 10.8722 13.653 10.6271 13.9805 10.3181C14.3015 10.0067 14.556 9.64015 14.7301 9.23833C14.9055 8.83253 14.9978 8.39849 15 7.96092V3.30295C14.9966 2.8688 14.9022 2.43955 14.7221 2.03987C14.542 1.64019 14.2798 1.27795 13.9505 0.973959ZM4.02549 6.73997C3.77938 6.73997 3.53879 6.67126 3.33415 6.54252C3.12952 6.41379 2.97002 6.23082 2.87584 6.01675C2.78165 5.80267 2.75701 5.56712 2.80503 5.33986C2.85304 5.1126 2.97156 4.90385 3.14559 4.74C3.31961 4.57616 3.54134 4.46458 3.78273 4.41937C4.02411 4.37417 4.27432 4.39737 4.5017 4.48604C4.72908 4.57472 4.92342 4.72488 5.06015 4.91754C5.19689 5.1102 5.26987 5.3367 5.26987 5.56842C5.2679 5.87856 5.13617 6.17547 4.90323 6.39478C4.67029 6.61409 4.35492 6.73811 4.02549 6.73997ZM7.49626 6.73997C7.33284 6.73997 7.17103 6.70966 7.02005 6.65079C6.86908 6.59191 6.7319 6.50561 6.61635 6.39683C6.5008 6.28804 6.40914 6.15889 6.3466 6.01675C6.28407 5.87461 6.25188 5.72227 6.25188 5.56842C6.25188 5.41457 6.28407 5.26222 6.3466 5.12008C6.40914 4.97794 6.5008 4.84879 6.61635 4.74C6.7319 4.63121 6.86908 4.54492 7.02005 4.48604C7.17103 4.42717 7.33284 4.39686 7.49626 4.39686C7.82629 4.39686 8.1428 4.52029 8.37616 4.74C8.60953 4.95971 8.74063 5.2577 8.74063 5.56842C8.74063 5.87913 8.60953 6.17712 8.37616 6.39683C8.1428 6.61653 7.82629 6.73997 7.49626 6.73997ZM10.9595 6.73997C10.7134 6.73997 10.4728 6.67126 10.2682 6.54252C10.0635 6.41379 9.90405 6.23082 9.80987 6.01675C9.71568 5.80267 9.69104 5.56712 9.73906 5.33986C9.78707 5.1126 9.90559 4.90385 10.0796 4.74C10.2536 4.57616 10.4754 4.46458 10.7168 4.41937C10.9581 4.37417 11.2083 4.39737 11.4357 4.48604C11.6631 4.57472 11.8575 4.72488 11.9942 4.91754C12.1309 5.1102 12.2039 5.3367 12.2039 5.56842C12.2019 5.87856 12.0702 6.17547 11.8373 6.39478C11.6043 6.61409 11.2889 6.73811 10.9595 6.73997Z"
                                        fill="#445F77" />
                                </svg>

                                <span class="text-sm font-medium text-[#445F77]">{{ ad.messages }}</span>
                            </div>
                            <!-- Time/Favorites -->
                            <div class="flex items-center space-x-1 bg-white px-3 py-1 rounded-full shadow-xs ">
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M0 11.05C0 12.155 0.845 13 1.95 13H11.05C12.155 13 13 12.155 13 11.05V5.85H0V11.05ZM11.05 1.3H9.75V0.65C9.75 0.26 9.49 0 9.1 0C8.71 0 8.45 0.26 8.45 0.65V1.3H4.55V0.65C4.55 0.26 4.29 0 3.9 0C3.51 0 3.25 0.26 3.25 0.65V1.3H1.95C0.845 1.3 0 2.145 0 3.25V4.55H13V3.25C13 2.145 12.155 1.3 11.05 1.3Z"
                                        fill="#445F77" />
                                </svg>

                                <span class="text-xsmall font-medium text-[#445F77]">{{ ad.favorites }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Details Button -->
                    <button @click="showDetails = !showDetails"
                        class="bgc-blue text-xsmall text-white px-2 py-1 rounded-full flex   items-center space-x-1 ">
                        <span>Details</span>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': showDetails }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Expanded Stats Row -->
        <div v-if="showDetails" class="flex items-center justify-end space-x-3 mt-3 ">
            <!-- Views -->
            <div class="flex items-center space-x-1 bg-[#F5F8FC] px-3 py-1 rounded-full shadow-xs ">
                <svg width="11" height="11" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.4973 0.188717C10.2381 0.0395399 10.994 -0.0215529 11.7491 0.00670936C11.9236 0.013488 12.089 0.0858227 12.2125 0.209267C12.3359 0.332712 12.4082 0.498179 12.415 0.672625C12.4323 1.08171 12.4344 1.9435 12.233 2.9246C12.1146 3.50327 11.4187 3.66014 11.035 3.27619L10.4812 2.72266C10.2656 2.91778 10.0525 3.11569 9.84194 3.31635C9.29566 3.83666 8.61043 4.52453 8.03238 5.21125C7.5407 5.79541 6.5975 5.79136 6.13586 5.1448C5.84395 4.73488 5.5407 4.33315 5.22646 3.94009C4.5811 4.38182 3.24126 5.39846 1.73503 7.12088C1.64143 7.22777 1.54745 7.33736 1.45308 7.44965C1.35436 7.56688 1.21311 7.64009 1.06042 7.65317C0.907725 7.66626 0.756087 7.61814 0.638864 7.51942C0.52164 7.42069 0.448435 7.27944 0.435352 7.12673C0.422268 6.97403 0.470378 6.82238 0.569098 6.70515C0.668474 6.58767 0.767079 6.47278 0.864914 6.36049C2.47977 4.51384 3.92331 3.42758 4.61836 2.95609C5.10455 2.62646 5.74241 2.74 6.09918 3.18144C6.43712 3.60249 6.76283 4.03323 7.07589 4.47311C7.07798 4.47574 7.08053 4.47799 7.0834 4.47975C7.09008 4.4826 7.09723 4.48417 7.10449 4.48438C7.11263 4.48494 7.1208 4.48367 7.1284 4.48067C7.136 4.47767 7.14283 4.47302 7.1484 4.46704C7.76545 3.7341 8.48477 3.0133 9.04462 2.4797C9.28526 2.2506 9.49817 2.05415 9.66312 1.90478L9.14602 1.3865C8.76209 1.00284 8.91896 0.307166 9.49759 0.188428M9.32079 11.9091C9.28266 11.3862 9.24453 10.4533 9.24453 8.81066C9.24453 7.16797 9.28266 6.2354 9.32079 5.71191C9.36297 5.13122 9.78705 4.67823 10.3902 4.64125C10.5821 4.62969 10.8227 4.6216 11.1223 4.6216C11.4218 4.6216 11.6625 4.62969 11.8543 4.64125C12.4575 4.67823 12.8816 5.13122 12.9237 5.71191C12.9619 6.2354 13 7.16797 13 8.81066C13 10.4533 12.9619 11.3859 12.9237 11.9094C12.8816 12.4901 12.4575 12.9431 11.8543 12.9801C11.6625 12.9916 11.4218 12.9997 11.1223 12.9997C10.8227 12.9997 10.5821 12.9916 10.3902 12.9801C9.78705 12.9431 9.36297 12.4898 9.32079 11.9091ZM0.04911 12.0669C0.0210884 11.7941 0 11.4012 0 10.8332C0 10.2653 0.0210884 9.87237 0.0488211 9.59964C0.106887 9.02473 0.568232 8.6951 1.07349 8.67805C1.34149 8.66976 1.60961 8.6659 1.87774 8.6665C2.22064 8.6665 2.48352 8.67141 2.68198 8.67805C3.18724 8.6951 3.64859 9.02473 3.70665 9.59964C3.73438 9.87237 3.75547 10.2653 3.75547 10.8332C3.75547 11.4012 3.73438 11.7941 3.70694 12.0669C3.64859 12.6418 3.18695 12.9714 2.68198 12.9884C2.48352 12.9951 2.22064 13 1.87774 13C1.53483 13 1.27195 12.9951 1.07349 12.9884C0.568232 12.9714 0.107175 12.6418 0.04911 12.0669ZM4.62212 9.96655C4.62212 10.952 4.65072 11.574 4.68365 11.9649C4.73334 12.5565 5.18631 12.9607 5.75829 12.9858C5.95011 12.9942 6.19335 13 6.49986 13C6.80636 13 7.0496 12.9942 7.24142 12.9856C7.8134 12.9607 8.26637 12.5565 8.31606 11.9649C8.34899 11.574 8.37759 10.952 8.37759 9.96655C8.37759 8.98111 8.34899 8.35911 8.31635 7.96822C8.26637 7.37656 7.81369 6.97238 7.24142 6.94725C7.0496 6.93887 6.80636 6.93309 6.49986 6.93309C6.19335 6.93309 5.95011 6.93887 5.75858 6.94754C5.18631 6.97238 4.73305 7.37656 4.68336 7.96822C4.65101 8.35911 4.62212 8.98111 4.62212 9.96655Z"
                        fill="#445F77" />
                </svg>

                <span class="text-xsmall font-medium text-[#445F77]">{{ ad.views }}</span>
            </div>
            <!-- Messages -->
            <div class="flex items-center space-x-1 bg-[#F5F8FC] px-3 py-1 rounded-full shadow-xs ">
                <svg width="11" height="11" viewBox="0 0 15 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M13.9505 0.973959C13.6237 0.664009 13.2348 0.418296 12.8062 0.251099C12.3777 0.0839027 11.9181 -0.00144426 11.4543 1.84885e-05H3.53074C3.06645 1.75033e-05 2.60671 0.0862313 2.17785 0.253724C1.749 0.421217 1.35944 0.6667 1.03148 0.976119C0.703525 1.28554 0.443609 1.65282 0.266614 2.05693C0.0896199 2.46104 -0.000977803 2.89406 7.95853e-06 3.33118V7.98915C-0.000977803 8.42627 0.0896199 8.85928 0.266614 9.2634C0.443609 9.66751 0.703525 10.0348 1.03148 10.3442C1.35944 10.6536 1.749 10.8991 2.17785 11.0666C2.60671 11.2341 3.06645 11.3203 3.53074 11.3203H5.27737L6.73914 12.6895C6.83434 12.7904 6.95203 12.8694 7.08396 12.9224C7.21515 12.9732 7.35458 13 7.49626 13C7.63918 12.9981 7.77662 12.9722 7.90855 12.9224C8.03083 12.8675 8.14235 12.7935 8.23839 12.7036L9.73763 11.2921H11.4843C11.9479 11.2924 12.4071 11.2065 12.8355 11.0394C13.2639 10.8722 13.653 10.6271 13.9805 10.3181C14.3015 10.0067 14.556 9.64015 14.7301 9.23833C14.9055 8.83253 14.9978 8.39849 15 7.96092V3.30295C14.9966 2.8688 14.9022 2.43955 14.7221 2.03987C14.542 1.64019 14.2798 1.27795 13.9505 0.973959ZM4.02549 6.73997C3.77938 6.73997 3.53879 6.67126 3.33415 6.54252C3.12952 6.41379 2.97002 6.23082 2.87584 6.01675C2.78165 5.80267 2.75701 5.56712 2.80503 5.33986C2.85304 5.1126 2.97156 4.90385 3.14559 4.74C3.31961 4.57616 3.54134 4.46458 3.78273 4.41937C4.02411 4.37417 4.27432 4.39737 4.5017 4.48604C4.72908 4.57472 4.92342 4.72488 5.06015 4.91754C5.19689 5.1102 5.26987 5.3367 5.26987 5.56842C5.2679 5.87856 5.13617 6.17547 4.90323 6.39478C4.67029 6.61409 4.35492 6.73811 4.02549 6.73997ZM7.49626 6.73997C7.33284 6.73997 7.17103 6.70966 7.02005 6.65079C6.86908 6.59191 6.7319 6.50561 6.61635 6.39683C6.5008 6.28804 6.40914 6.15889 6.3466 6.01675C6.28407 5.87461 6.25188 5.72227 6.25188 5.56842C6.25188 5.41457 6.28407 5.26222 6.3466 5.12008C6.40914 4.97794 6.5008 4.84879 6.61635 4.74C6.7319 4.63121 6.86908 4.54492 7.02005 4.48604C7.17103 4.42717 7.33284 4.39686 7.49626 4.39686C7.82629 4.39686 8.1428 4.52029 8.37616 4.74C8.60953 4.95971 8.74063 5.2577 8.74063 5.56842C8.74063 5.87913 8.60953 6.17712 8.37616 6.39683C8.1428 6.61653 7.82629 6.73997 7.49626 6.73997ZM10.9595 6.73997C10.7134 6.73997 10.4728 6.67126 10.2682 6.54252C10.0635 6.41379 9.90405 6.23082 9.80987 6.01675C9.71568 5.80267 9.69104 5.56712 9.73906 5.33986C9.78707 5.1126 9.90559 4.90385 10.0796 4.74C10.2536 4.57616 10.4754 4.46458 10.7168 4.41937C10.9581 4.37417 11.2083 4.39737 11.4357 4.48604C11.6631 4.57472 11.8575 4.72488 11.9942 4.91754C12.1309 5.1102 12.2039 5.3367 12.2039 5.56842C12.2019 5.87856 12.0702 6.17547 11.8373 6.39478C11.6043 6.61409 11.2889 6.73811 10.9595 6.73997Z"
                        fill="#445F77" />
                </svg>

                <span class="text-xsmall font-medium text-[#445F77]">{{ ad.messages }}</span>
            </div>
            <!-- Time/Favorites -->
            <div class="flex items-center space-x-1 bg-[#F5F8FC] px-3 py-1 rounded-full shadow-xs ">
                <svg width="11" height="11" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M0 11.05C0 12.155 0.845 13 1.95 13H11.05C12.155 13 13 12.155 13 11.05V5.85H0V11.05ZM11.05 1.3H9.75V0.65C9.75 0.26 9.49 0 9.1 0C8.71 0 8.45 0.26 8.45 0.65V1.3H4.55V0.65C4.55 0.26 4.29 0 3.9 0C3.51 0 3.25 0.26 3.25 0.65V1.3H1.95C0.845 1.3 0 2.145 0 3.25V4.55H13V3.25C13 2.145 12.155 1.3 11.05 1.3Z"
                        fill="#445F77" />
                </svg>

                <span class="text-xsmall font-medium text-[#445F77]">{{ ad.favorites }}</span>
            </div>
        </div>


        <!-- Premium Features Section -->

        <!-- Desktop/Tablet Premium Features Banner -->
        <PremiumFeatures
            v-if="!isMobile && packages && packages.length > 0"
            :packages="packages"
            :ad-id="ad.id" />
    </div>
        <!-- Mobile Premium Features Banner - Show after every ad -->
    <PremiumFeaturesMobile
            v-if="isMobile && packages && packages.length > 0"
            :packages="packages"
            :ad-id="ad.id" />


</template>
