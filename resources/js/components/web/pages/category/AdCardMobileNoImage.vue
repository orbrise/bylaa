<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import WishlistHeartButton from '@/components/web/WishlistHeartButton.vue';
import { useRoute } from '@/composables/useRoute';
import { computed } from 'vue';
import { isValidSvgIcon, processSvgIcon, getPackageIconStyle } from '@/utils/packageUtils';
import CategoryIcon from '@/components/web/general/CategoryIcon.vue';
import WebSearch from '../../general/WebSearch.vue';

const { route } = useRoute();

interface Props {
    ad: FormattedAd;
}

const props = defineProps<Props>();

// Get location (city) from location string
const locationCity = computed(() => {
    if (!props.ad.location) return '';
    const parts = props.ad.location.split(',');
    return parts[parts.length - 1].trim();
});

// Get package icon URL (for non-SVG icons)
const packageIconUrl = (icon: string | null | undefined): string => {
    if (!icon || typeof icon !== 'string') return '';
    const trimmedIcon = icon.trim();
    if (trimmedIcon.startsWith('http') || trimmedIcon.startsWith('/')) return trimmedIcon;
    if (trimmedIcon.includes('<svg') || trimmedIcon.includes('<SVG')) return '';
    return `/storage/${trimmedIcon}`;
};

// Get first letter of package title as fallback
const packageFirstLetter = (title: string): string => {
    return title ? title.charAt(0).toUpperCase() : '';
};


// Format attribute value
function formatAttributeValue(value: any, attributeType?: string): string {
    if (value === null || value === undefined || value === '') {
        return 'Not specified';
    }

    if (attributeType === 'checkbox' || attributeType === 'radio' || attributeType === 'boolean') {
        if (typeof value === 'boolean') {
            return value ? 'Yes' : 'No';
        }
        if (value === '1' || value === 1 || value === 'true' || value === true) {
            return 'Yes';
        }
        if (value === '0' || value === 0 || value === 'false' || value === false) {
            return 'No';
        }
        return 'No';
    }

    if (typeof value === 'boolean') {
        return value ? 'Yes' : 'No';
    }

    return String(value);
}

// Get attribute icon type
function getAttributeIcon(attributeKey: string): string {
    const key = attributeKey.toLowerCase();
    if (key.includes('fuel')) {
        return 'fuel';
    }
    if (key.includes('year')) {
        return 'calendar';
    }
    if (key.includes('transmission')) {
        return 'gear';
    }
    if (key.includes('body') || key.includes('type') || key.includes('make') || key.includes('model')) {
        return 'car';
    }
    if (key.includes('color') || key.includes('colour')) {
        return 'palette';
    }
    if (key.includes('mileage') || key.includes('miles')) {
        return 'gauge';
    }
    return 'info';
}

// Get attributes as array for display
const displayAttributes = computed(() => {
    if (!props.ad.attributes) return [];
    return Object.entries(props.ad.attributes).map(([key, value]) => ({
        key,
        value: typeof value === 'object' && value !== null && 'value' in value ? value.value : value,
        type: typeof value === 'object' && value !== null && 'type' in value ? value.type : undefined,
        label: typeof value === 'object' && value !== null && 'label' in value ? value.label : formatKeyAsLabel(key),
    }));
});

// Format attribute key as human-readable label (fallback when backend doesn't provide label)
function formatKeyAsLabel(key: string): string {
    return key
        .replace(/[_-]/g, ' ')
        .replace(/\b\w/g, c => c.toUpperCase());
}

// Get first package for package button
const firstPackage = computed(() => {
    return props.ad.simple_packages && props.ad.simple_packages.length > 0 ? props.ad.simple_packages[0] : null;
});

// Check if has low mileage attribute
const hasLowMileage = computed(() => {
    if (!props.ad.attributes) return false;
    const mileageKey = Object.keys(props.ad.attributes).find(key => key.toLowerCase().includes('mileage'));
    if (!mileageKey) return false;
    const mileageValue = props.ad.attributes[mileageKey];
    const value = typeof mileageValue === 'object' && mileageValue !== null && 'value' in mileageValue
        ? mileageValue.value
        : mileageValue;
    // Check if mileage is considered "low" (you can adjust this logic)
    if (typeof value === 'string' && value.toLowerCase().includes('low')) return true;
    return false;
});

// Check if verified (this would come from backend, for now using a placeholder)
const isVerified = computed(() => {
    // This should come from backend - user verification status
    // For now, returning false as placeholder
    return false;
});
</script>

<template>
    <Link v-if="props.ad" :href="route('ad.details', { slug: props.ad.slug || String(props.ad.id) })"
        class="md:hidden bg-white rounded-xl border border-gray-normal overflow-hidden mb-4 block">

        <!-- Main Section: Category Icon + All Content -->
        <div class="flex items-start gap-3 p-4 pb-3">
            <!-- Category Icon - Left -->
            <div class="shrink-0 relative">
                <CategoryIcon
                    :icon="props.ad.categoryData?.icon"
                    :color="props.ad.categoryData?.color"
                    :name="props.ad.category"
                    size="small"
                />
                <!-- Image Count Badge - Overlapping bottom-right corner -->
                <div v-if="props.ad.imageCount > 0"
                    class="absolute -bottom-1 -right-1 w-5 h-5 bg-blue rounded-full flex items-center justify-center text-white text-xsmall font-medium border-2 border-white z-20">
                    {{ props.ad.imageCount }}
                </div>
            </div>

            <!-- Right Content Section -->
            <div class="flex-1 min-w-0">
                <!-- Top Row: Title + Package Icons + Wishlist -->
                <div class="flex items-start justify-between gap-2 mb-0.5">
                    <div class="flex-1 min-w-0">
                        <!-- Category Name + Package Icons -->
                        <div class="flex items-center gap-2 ">
                            <span class="text-nsmall font-medium text-pcity">{{ props.ad.category }}</span>
                            <!-- Package Icons -->
                            <div v-if="props.ad.simple_packages && props.ad.simple_packages.length > 0" class="flex items-center gap-1">
                                <div
                                    v-for="(pkg, index) in props.ad.simple_packages"
                                    :key="pkg.id || index"
                                    class="w-4.5 h-4.5 rounded-full flex items-center justify-center text-white  shrink-0 overflow-hidden"
                                    :style="getPackageIconStyle(pkg, index)"
                                    :title="pkg.title"
                                >
                                    <!-- SVG Icon -->
                                    <span
                                        v-if="pkg.icon && isValidSvgIcon(pkg.icon)"
                                        v-html="processSvgIcon(pkg.icon)"
                                        class="flex items-center justify-center w-full h-full p-0.5 [&>svg]:w-5 [&>svg]:h-5 [&>svg]:block [&>svg]:m-auto"
                                    />
                                    <!-- Image Icon -->
                                    <img
                                        v-else-if="packageIconUrl(pkg.icon)"
                                        :src="packageIconUrl(pkg.icon)"
                                        :alt="pkg.title"
                                        class="w-full h-full object-contain p-0.5"
                                    />
                                    <!-- Fallback: First Letter -->
                                    <span v-else class="font-semibold text-[9px] leading-none">
                                        {{ packageFirstLetter(pkg.title) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Title -->
                        <h5 class="text-large font-medium text-black-dark line-clamp-1">
                            {{ props.ad.title }}
                        </h5>
                    </div>

                    <!-- Wishlist Heart Button - Top Right Corner -->
                    <div class="shrink-0" @click.stop>
                        <WishlistHeartButton :ad-id="props.ad.id" :is-wishlisted="props.ad.is_wishlisted || false" />
                    </div>
                </div>

                <!-- Location and Time Row -->
                <div class="flex items-center gap-3 mb-2">
                    <!-- Location with Pin Icon -->
                    <div class="flex items-center gap-1.5">
                        <svg width="13" height="13" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M4.80038 0.800385C5.86106 0.800488 6.87847 1.22129 7.62851 1.97128C8.37866 2.72143 8.80038 3.73952 8.80038 4.80038C8.80022 6.43278 7.78694 7.98677 6.70468 9.1705C6.17063 9.75462 5.63512 10.2322 5.233 10.5631C5.06024 10.7052 4.91097 10.8177 4.79941 10.9019C4.68791 10.8178 4.53922 10.705 4.36679 10.5631C3.96467 10.2322 3.42916 9.75462 2.89511 9.1705C1.81289 7.98678 0.800546 6.43274 0.800385 4.80038C0.800385 3.73952 1.22114 2.72143 1.97128 1.97128C2.72143 1.22114 3.73952 0.800385 4.80038 0.800385ZM4.80038 2.7496C4.25669 2.7496 3.73464 2.96574 3.35019 3.35019C2.96574 3.73464 2.7496 4.25669 2.7496 4.80038C2.74971 5.34389 2.96589 5.86525 3.35019 6.2496C3.73464 6.63405 4.25669 6.85019 4.80038 6.85019C5.34394 6.85009 5.86525 6.63396 6.2496 6.2496C6.63396 5.86525 6.85009 5.34394 6.85019 4.80038C6.85019 4.25669 6.63405 3.73464 6.2496 3.35019C5.86525 2.96589 5.34389 2.74971 4.80038 2.7496Z"
                                stroke="#FF7262" stroke-width="0.8" />
                            <path
                                d="M9.19999 4.79999C9.19999 8.37499 4.79999 11.4 4.79999 11.4C4.79999 11.4 0.399994 8.37499 0.399994 4.79999C0.399994 3.63304 0.863564 2.51388 1.68872 1.68872C2.51388 0.863564 3.63304 0.399994 4.79999 0.399994C5.96695 0.399994 7.0861 0.863564 7.91126 1.68872C8.73642 2.51388 9.19999 3.63304 9.19999 4.79999Z"
                                stroke="#FF7262" stroke-width="0.8" />
                            <path
                                d="M6.44999 4.79999C6.44999 5.2376 6.27616 5.65729 5.96672 5.96672C5.65729 6.27616 5.2376 6.44999 4.79999 6.44999C4.36239 6.44999 3.9427 6.27616 3.63327 5.96672C3.32383 5.65729 3.14999 5.2376 3.14999 4.79999C3.14999 4.36239 3.32383 3.9427 3.63327 3.63327C3.9427 3.32383 4.36239 3.14999 4.79999 3.14999C5.2376 3.14999 5.65729 3.32383 5.96672 3.63327C6.27616 3.9427 6.44999 4.36239 6.44999 4.79999Z"
                                stroke="#FF7262" stroke-width="0.8" />
                        </svg>
                        <span class="text-small text-pcity">{{ locationCity || props.ad.location }}</span>
                    </div>

                    <!-- Time Posted with Clock Icon -->
                    <div v-if="props.ad.postedDate" class="flex items-center gap-1.5">
                        <svg width="13" height="13" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M5.76126 11.691L5.75459 11.6921L5.71513 11.7116L5.70401 11.7138L5.69623 11.7116L5.65677 11.6915C5.65084 11.6901 5.64639 11.6912 5.64343 11.6949L5.64121 11.7004L5.63176 11.9383L5.63454 11.9494L5.6401 11.9567L5.6979 11.9978L5.70623 12L5.7129 11.9978L5.77071 11.9567L5.77737 11.9478L5.7796 11.9383L5.77015 11.701C5.76867 11.6951 5.7657 11.6917 5.76126 11.691ZM5.90799 11.6282L5.9002 11.6293L5.79794 11.681L5.79238 11.6865L5.79071 11.6927L5.80072 11.9316L5.8035 11.9383L5.80794 11.9428L5.91966 11.9939C5.9267 11.9957 5.93207 11.9943 5.93577 11.9894L5.938 11.9817L5.9191 11.6404C5.91725 11.6334 5.91354 11.6293 5.90799 11.6282ZM5.5106 11.6293C5.50815 11.6278 5.50522 11.6273 5.50242 11.628C5.49963 11.6286 5.49718 11.6302 5.49559 11.6326L5.49225 11.6404L5.47336 11.9817C5.47373 11.9883 5.47688 11.9928 5.48281 11.995L5.49114 11.9939L5.60286 11.9422L5.60842 11.9378L5.61008 11.9316L5.62009 11.6927L5.61842 11.686L5.61286 11.6804L5.5106 11.6293Z"
                                fill="#737373" />
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M4.86143 0.432903C4.89397 0.576619 4.8681 0.727373 4.78952 0.852023C4.71093 0.976673 4.58607 1.06501 4.44237 1.09763C4.33331 1.12244 4.22522 1.15136 4.11834 1.18433C4.0486 1.20586 3.97531 1.21345 3.90264 1.20665C3.82996 1.19985 3.75934 1.17881 3.69481 1.14472C3.63027 1.11063 3.57308 1.06417 3.5265 1.00798C3.47992 0.951786 3.44486 0.88697 3.42333 0.817231C3.4018 0.747492 3.39421 0.674194 3.40101 0.601524C3.4078 0.528853 3.42885 0.458233 3.46293 0.393695C3.49702 0.329157 3.54349 0.271965 3.59968 0.225384C3.65587 0.178804 3.72069 0.143747 3.79043 0.122216C3.92382 0.0807172 4.05906 0.0445908 4.19615 0.0138371C4.26735 -0.00235469 4.34105 -0.00435779 4.41302 0.0079421C4.485 0.020242 4.55384 0.0466038 4.61562 0.0855212C4.67741 0.124439 4.73092 0.175149 4.77309 0.234754C4.81527 0.294359 4.84529 0.361691 4.86143 0.432903ZM6.0008 0.432903C6.03341 0.289204 6.12176 0.164336 6.24641 0.0857528C6.37106 0.00716926 6.52181 -0.0186983 6.66553 0.0138371C9.14101 0.575185 10.9896 2.78834 10.9896 5.4339C10.9896 8.50352 8.50074 10.9918 5.43167 10.9918C2.78556 10.9918 0.572405 9.14379 0.0110576 6.66831C-0.0177554 6.52601 0.0102526 6.3781 0.0890913 6.25619C0.16793 6.13428 0.291341 6.04806 0.432929 6.01596C0.574518 5.98387 0.723044 6.00845 0.846742 6.08445C0.970441 6.16045 1.05949 6.28184 1.09485 6.42265C1.27171 7.19728 1.65292 7.91037 2.19881 8.48772C2.74471 9.06508 3.43534 9.4856 4.19886 9.70554C4.96239 9.92548 5.7709 9.9368 6.54028 9.73832C7.30966 9.53984 8.01179 9.13882 8.57364 8.57697C9.13548 8.01513 9.5365 7.31299 9.73498 6.54361C9.93346 5.77423 9.92214 4.96572 9.7022 4.2022C9.48226 3.43868 9.06174 2.74804 8.48439 2.20215C7.90703 1.65625 7.19395 1.27504 6.41931 1.09818C6.27559 1.06545 6.15077 0.976976 6.07228 0.852213C5.9938 0.727451 5.96808 0.576621 6.0008 0.432903ZM2.43763 1.38775C2.48734 1.44127 2.52601 1.50406 2.55143 1.57253C2.57685 1.641 2.58853 1.71381 2.5858 1.7868C2.58306 1.85979 2.56596 1.93152 2.53549 1.99789C2.50501 2.06427 2.46175 2.12399 2.40818 2.17364C2.32592 2.24959 2.24681 2.32852 2.17086 2.4104C2.06989 2.51546 1.93171 2.57666 1.78606 2.58084C1.64042 2.58502 1.49895 2.53183 1.39213 2.43274C1.28531 2.33364 1.22168 2.19656 1.21493 2.05101C1.20819 1.90546 1.25887 1.76308 1.35607 1.65453C1.45055 1.55226 1.54911 1.45352 1.65175 1.35829C1.70527 1.30859 1.76805 1.26992 1.83653 1.2445C1.905 1.21907 1.97781 1.2074 2.0508 1.21013C2.12378 1.21287 2.19552 1.22996 2.26189 1.26044C2.32827 1.29092 2.38799 1.33418 2.43763 1.38775ZM5.43112 2.09916C5.57852 2.09916 5.71989 2.15772 5.82412 2.26195C5.92835 2.36618 5.98691 2.50754 5.98691 2.65495V5.2038L7.49143 6.70832C7.59267 6.81315 7.64869 6.95354 7.64742 7.09927C7.64616 7.24499 7.58771 7.38439 7.48466 7.48744C7.38161 7.59049 7.24221 7.64894 7.09649 7.6502C6.95076 7.65147 6.81037 7.59545 6.70554 7.49421L5.03817 5.82684C4.93394 5.72263 4.87536 5.58129 4.87533 5.4339V2.65495C4.87533 2.50754 4.93388 2.36618 5.03811 2.26195C5.14235 2.15772 5.28371 2.09916 5.43112 2.09916ZM0.814174 3.42638C0.955006 3.46981 1.07282 3.5674 1.14172 3.69768C1.21061 3.82797 1.22494 3.98028 1.18155 4.12112C1.14858 4.228 1.11966 4.33609 1.09485 4.44515C1.05949 4.58596 0.970441 4.70734 0.846742 4.78334C0.723044 4.85934 0.574518 4.88393 0.432929 4.85183C0.291341 4.81974 0.16793 4.73352 0.0890913 4.61161C0.0102526 4.4897 -0.0177554 4.34178 0.0110576 4.19949C0.0421818 4.06239 0.0783082 3.92715 0.119437 3.79376C0.162866 3.65293 0.260452 3.53511 0.390734 3.46622C0.521017 3.39732 0.673329 3.383 0.814174 3.42638Z"
                                fill="#737373" />
                        </svg>
                        <span class="text-small text-pcity">{{ props.ad.postedDate }}</span>
                    </div>
                </div>

                <!-- Price Row -->
                <div v-if="props.ad.price">
                    <div class="text-large font-medium text-blue">
                        {{ props.ad.price }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Attributes Section with Icons -->
        <div v-if="displayAttributes.length > 0" class="px-3 pb-3">
            <div class="grid grid-cols-3 gap-x-8 gap-y-5 px-4 py-2">
                <div
                    v-for="attr in displayAttributes.slice(0, 6)"
                    :key="attr.key"
                    class="flex items-center gap-2"
                >
                    <!-- Icon -->
                    <div class="shrink-0">
                        <!-- Fuel Icon -->
                        <svg v-if="getAttributeIcon(attr.key) === 'fuel'" width="19" height="19" viewBox="0 0 20 20"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19.1152 5.17L19.1273 5.15778L14.6182 0.611111L13.3333 1.90667L15.8909 4.48556C14.7515 4.92556 13.9394 6.02556 13.9394 7.33333C13.9394 7.73459 14.0178 8.13193 14.1701 8.50264C14.3223 8.87336 14.5456 9.2102 14.8269 9.49394C15.3952 10.067 16.166 10.3889 16.9697 10.3889C17.4061 10.3889 17.8061 10.2911 18.1818 10.1322V18.9444C18.1818 19.2686 18.0541 19.5795 17.8268 19.8087C17.5995 20.0379 17.2912 20.1667 16.9697 20.1667C16.6482 20.1667 16.3399 20.0379 16.1126 19.8087C15.8853 19.5795 15.7576 19.2686 15.7576 18.9444V13.4444C15.7576 12.7961 15.5022 12.1744 15.0475 11.716C14.5929 11.2575 13.9763 11 13.3333 11H12.1212V2.44444C12.1212 1.79614 11.8658 1.17438 11.4112 0.715961C10.9565 0.257539 10.3399 0 9.69697 0H2.42424C1.78129 0 1.16468 0.257539 0.710044 0.715961C0.25541 1.17438 0 1.79614 0 2.44444V22H12.1212V12.8333H13.9394V18.9444C13.9394 19.7548 14.2587 20.532 14.8269 21.105C15.3952 21.6781 16.166 22 16.9697 22C17.3676 22 17.7617 21.921 18.1293 21.7674C18.497 21.6139 18.8311 21.3888 19.1124 21.105C19.3938 20.8213 19.617 20.4845 19.7693 20.1138C19.9216 19.743 20 19.3457 20 18.9444V7.33333C20 6.49 19.6606 5.72 19.1152 5.17ZM9.69697 12.8333V19.5556H2.42424V11H9.69697V12.8333ZM9.69697 8.55556H2.42424V2.44444H9.69697V8.55556ZM16.9697 8.55556C16.6482 8.55556 16.3399 8.42679 16.1126 8.19757C15.8853 7.96836 15.7576 7.65749 15.7576 7.33333C15.7576 7.00918 15.8853 6.6983 16.1126 6.46909C16.3399 6.23988 16.6482 6.11111 16.9697 6.11111C17.2912 6.11111 17.5995 6.23988 17.8268 6.46909C18.0541 6.6983 18.1818 7.00918 18.1818 7.33333C18.1818 7.65749 18.0541 7.96836 17.8268 8.19757C17.5995 8.42679 17.2912 8.55556 16.9697 8.55556Z"
                                fill="#445F77" />
                        </svg>
                        <!-- Calendar Icon -->
                        <svg v-else-if="getAttributeIcon(attr.key) === 'calendar'" width="19" height="19" viewBox="0 0 22 22"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M18.7 2.2H16.5V1.1C16.5 0.808262 16.3841 0.528472 16.1778 0.322183C15.9715 0.115892 15.6917 0 15.4 0C15.1083 0 14.8285 0.115892 14.6222 0.322183C14.4159 0.528472 14.3 0.808262 14.3 1.1V2.2H7.7V1.1C7.7 0.808262 7.58411 0.528472 7.37782 0.322183C7.17153 0.115892 6.89174 0 6.6 0C6.30826 0 6.02847 0.115892 5.82218 0.322183C5.61589 0.528472 5.5 0.808262 5.5 1.1V2.2H3.3C2.42479 2.2 1.58542 2.54768 0.966548 3.16655C0.347678 3.78542 0 4.62479 0 5.5V18.7C0 19.5752 0.347678 20.4146 0.966548 21.0335C1.58542 21.6523 2.42479 22 3.3 22H18.7C19.5752 22 20.4146 21.6523 21.0335 21.0335C21.6523 20.4146 22 19.5752 22 18.7V5.5C22 4.62479 21.6523 3.78542 21.0335 3.16655C20.4146 2.54768 19.5752 2.2 18.7 2.2ZM19.8 18.7C19.8 18.9917 19.6841 19.2715 19.4778 19.4778C19.2715 19.6841 18.9917 19.8 18.7 19.8H3.3C3.00826 19.8 2.72847 19.6841 2.52218 19.4778C2.31589 19.2715 2.2 18.9917 2.2 18.7V11H19.8V18.7ZM19.8 8.8H2.2V5.5C2.2 5.20826 2.31589 4.92847 2.52218 4.72218C2.72847 4.51589 3.00826 4.4 3.3 4.4H5.5V5.5C5.5 5.79174 5.61589 6.07153 5.82218 6.27782C6.02847 6.48411 6.30826 6.6 6.6 6.6C6.89174 6.6 7.17153 6.48411 7.37782 6.27782C7.58411 6.07153 7.7 5.79174 7.7 5.5V4.4H14.3V5.5C14.3 5.79174 14.4159 6.07153 14.6222 6.27782C14.8285 6.48411 15.1083 6.6 15.4 6.6C15.6917 6.6 15.9715 6.48411 16.1778 6.27782C16.3841 6.07153 16.5 5.79174 16.5 5.5V4.4H18.7C18.9917 4.4 19.2715 4.51589 19.4778 4.72218C19.6841 4.92847 19.8 5.20826 19.8 5.5V8.8Z"
                                fill="#445F77" />
                        </svg>
                        <!-- Gear Icon -->
                        <svg v-else-if="getAttributeIcon(attr.key) === 'gear'" width="19" height="19" viewBox="0 0 22 22"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 5V11H3M11 5V17M3 5V17" stroke="#445F77" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M21 3C21 3.53043 20.7893 4.03914 20.4142 4.41421C20.0391 4.78929 19.5304 5 19 5C18.4696 5 17.9609 4.78929 17.5858 4.41421C17.2107 4.03914 17 3.53043 17 3C17 2.46957 17.2107 1.96086 17.5858 1.58579C17.9609 1.21071 18.4696 1 19 1C19.5304 1 20.0391 1.21071 20.4142 1.58579C20.7893 1.96086 21 2.46957 21 3ZM13 3C13 3.53043 12.7893 4.03914 12.4142 4.41421C12.0391 4.78929 11.5304 5 11 5C10.4696 5 9.96086 4.78929 9.58579 4.41421C9.21071 4.03914 9 3.53043 9 3C9 2.46957 9.21071 1.96086 9.58579 1.58579C9.96086 1.21071 10.4696 1 11 1C11.5304 1 12.0391 1.21071 12.4142 1.58579C12.7893 1.96086 13 2.46957 13 3ZM5 3C5 3.53043 4.78929 4.03914 4.41421 4.41421C4.03914 4.78929 3.53043 5 3 5C2.46957 5 1.96086 4.78929 1.58579 4.41421C1.21071 4.03914 1 3.53043 1 3C1 2.46957 1.21071 1.96086 1.58579 1.58579C1.96086 1.21071 2.46957 1 3 1C3.53043 1 4.03914 1.21071 4.41421 1.58579C4.78929 1.96086 5 2.46957 5 3ZM13 19C13 19.5304 12.7893 20.0391 12.4142 20.4142C12.0391 20.7893 11.5304 21 11 21C10.4696 21 9.96086 20.7893 9.58579 20.4142C9.21071 20.0391 9 19.5304 9 19C9 18.4696 9.21071 17.9609 9.58579 17.5858C9.96086 17.2107 10.4696 17 11 17C11.5304 17 12.0391 17.2107 12.4142 17.5858C12.7893 17.9609 13 18.4696 13 19ZM5 19C5 19.5304 4.78929 20.0391 4.41421 20.4142C4.03914 20.7893 3.53043 21 3 21C2.46957 21 1.96086 20.7893 1.58579 20.4142C1.21071 20.0391 1 19.5304 1 19C1 18.4696 1.21071 17.9609 1.58579 17.5858C1.96086 17.2107 2.46957 17 3 17C3.53043 17 4.03914 17.2107 4.41421 17.5858C4.78929 17.9609 5 18.4696 5 19ZM19 21C19.5304 21 20.0391 20.7893 20.4142 20.4142C20.7893 20.0391 21 19.5304 21 19C21 18.4696 20.7893 17.9609 20.4142 17.5858C20.0391 17.2107 19.5304 17 19 17C18.4696 17 17.9609 17.2107 17.5858 17.5858C17.2107 17.9609 17 18.4696 17 19C17 19.5304 17.2107 20.0391 17.5858 20.4142C17.9609 20.7893 18.4696 21 19 21Z"
                                stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <!-- Car Icon -->
                        <svg v-else-if="getAttributeIcon(attr.key) === 'car'" width="25" height="16" viewBox="0 0 27 17"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M22.25 13.5H24.75C25.5 13.5 26 13 26 12.25V8.5C26 7.375 25.125 6.375 24.125 6.125C21.875 5.5 18.5 4.75 18.5 4.75C18.5 4.75 16.875 3 15.75 1.875C15.125 1.375 14.375 1 13.5 1H4.75C4 1 3.375 1.5 3 2.125L1.25 5.75C1.08447 6.23278 1 6.73963 1 7.25V12.25C1 13 1.5 13.5 2.25 13.5H4.75"
                                stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M7.25 16C8.63071 16 9.75 14.8807 9.75 13.5C9.75 12.1193 8.63071 11 7.25 11C5.86929 11 4.75 12.1193 4.75 13.5C4.75 14.8807 5.86929 16 7.25 16Z"
                                stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9.75 13.5H17.25" stroke="#445F77" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M19.75 16C21.1307 16 22.25 14.8807 22.25 13.5C22.25 12.1193 21.1307 11 19.75 11C18.3693 11 17.25 12.1193 17.25 13.5C17.25 14.8807 18.3693 16 19.75 16Z"
                                stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <!-- Color Icon -->
                        <svg v-else-if="getAttributeIcon(attr.key) === 'palette'" width="18" height="18" viewBox="0 0 21 21"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M2.46154 1H6.84615C7.23378 1 7.60553 1.15398 7.87962 1.42807C8.15371 1.70217 8.30769 2.07391 8.30769 2.46154V16.3462C8.30769 17.3152 7.92274 18.2446 7.23751 18.9298C6.55228 19.615 5.62291 20 4.65385 20C4.17402 20 3.69888 19.9055 3.25558 19.7219C2.81227 19.5382 2.40948 19.2691 2.07019 18.9298C1.38496 18.2446 1 17.3152 1 16.3462V2.46154C1 2.07391 1.15398 1.70217 1.42807 1.42807C1.70217 1.15398 2.07391 1 2.46154 1Z"
                                stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M8.3052 7.57694L13.4206 2.43233C13.6944 2.16012 14.0649 2.00732 14.451 2.00732C14.8371 2.00732 15.2075 2.16012 15.4814 2.43233L18.5652 5.53079C18.8374 5.80463 18.9902 6.17506 18.9902 6.56118C18.9902 6.94729 18.8374 7.31772 18.5652 7.59156L7.23828 18.9331"
                                stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M13.4231 12.6923H18.5385C18.9261 12.6923 19.2978 12.8463 19.5719 13.1204C19.846 13.3945 20 13.7663 20 14.1539V18.5385C20 18.9261 19.846 19.2979 19.5719 19.572C19.2978 19.8461 18.9261 20 18.5385 20H4.65385M1 6.84619H8.30769M1 12.6923H8.30769"
                                stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <!-- Mileage Icon -->
                        <svg v-else-if="getAttributeIcon(attr.key) === 'gauge'" width="25" height="18" viewBox="0 0 27 20"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M13.3209 0C11.5209 0 9.80416 0.35834 8.23746 1.00668L8.22413 1.01168L8.21747 1.01502C4.97922 2.36601 2.40004 4.93322 1.034 8.16515L1.00733 8.21515C0.998446 8.23959 0.991779 8.26348 0.987334 8.28682C-0.326221 11.5076 -0.329212 15.1141 0.979001 18.337C0.985668 18.3703 0.995112 18.4026 1.00733 18.4337C1.02289 18.4659 1.03956 18.4964 1.05734 18.5253C1.20567 18.872 1.36067 19.2137 1.53568 19.5437L1.62901 19.6854C1.76076 19.8432 1.94623 19.9468 2.14975 19.9762C2.35327 20.0056 2.56048 19.9587 2.73151 19.8446C2.90255 19.7304 3.02533 19.5571 3.07626 19.3578C3.12718 19.1586 3.10265 18.9476 3.00737 18.7653L2.90237 18.5487L5.16908 17.607C5.27508 17.5688 5.37224 17.5094 5.45467 17.4326C5.53709 17.3558 5.60308 17.263 5.64863 17.1599C5.69419 17.0569 5.71837 16.9456 5.71971 16.8329C5.72104 16.7203 5.69952 16.6085 5.65642 16.5044C5.61333 16.4002 5.54957 16.3059 5.46899 16.2272C5.38841 16.1484 5.2927 16.0868 5.18763 16.046C5.08256 16.0053 4.97032 15.9863 4.8577 15.9902C4.74508 15.9941 4.63441 16.0208 4.5324 16.0686L2.24902 17.012C1.45209 14.6208 1.45326 12.0356 2.25236 9.64517L4.53573 10.5885C4.73909 10.6685 4.96572 10.6654 5.16682 10.5799C5.36791 10.4944 5.52737 10.3333 5.61086 10.1314C5.69435 9.92944 5.69518 9.70279 5.61317 9.50024C5.53116 9.2977 5.37287 9.13547 5.17241 9.0485L2.9057 8.10681C4.03316 5.85819 5.85717 4.03417 8.1058 2.90672L9.04748 5.19009C9.13445 5.39056 9.29668 5.54884 9.49923 5.63085C9.70177 5.71286 9.92842 5.71203 10.1304 5.62855C10.3323 5.54506 10.4934 5.38559 10.5789 5.1845C10.6644 4.98341 10.6675 4.75677 10.5875 4.55342L9.64582 2.27004C12.037 1.47443 14.6215 1.47443 17.0126 2.27004L16.0659 4.55342C15.9815 4.75764 15.9817 4.98703 16.0664 5.19114C16.1511 5.39524 16.3134 5.55734 16.5176 5.64177C16.6187 5.68357 16.7271 5.70505 16.8365 5.70498C16.9459 5.7049 17.0543 5.68328 17.1553 5.64134C17.3594 5.55663 17.5215 5.39431 17.606 5.19009L18.5527 2.90672C20.8058 4.04145 22.6347 5.87029 23.7694 8.12348L21.486 9.0735C21.381 9.11256 21.285 9.1724 21.2036 9.24944C21.1222 9.32648 21.0573 9.41914 21.0125 9.52187C20.9678 9.62459 20.9442 9.73529 20.9433 9.84733C20.9423 9.95937 20.9639 10.0705 21.0069 10.1739C21.0498 10.2774 21.1132 10.3712 21.1932 10.4496C21.2732 10.5281 21.3682 10.5896 21.4725 10.6305C21.5769 10.6713 21.6884 10.6908 21.8004 10.6876C21.9124 10.6844 22.0226 10.6586 22.1244 10.6119L24.4078 9.66351C24.9349 11.2524 25.114 12.9361 24.9328 14.6003L26.4828 15.5553C26.605 14.8375 26.6661 14.0986 26.6661 13.3386C26.6661 5.97178 20.6994 0.00500013 13.3326 0.00500013L13.3209 0Z"
                                fill="#445F77" />
                            <path
                                d="M14.9016 10.3837C14.5148 10.1791 14.0913 10.0529 13.6556 10.0122C13.2199 9.97153 12.7805 10.0172 12.3624 10.1466C11.9444 10.2761 11.556 10.4867 11.2196 10.7665C10.8831 11.0463 10.6051 11.3897 10.4015 11.7771C10.1969 12.1639 10.0707 12.5873 10.03 13.023C9.98935 13.4587 10.035 13.8982 10.1645 14.3162C10.2939 14.7342 10.5045 15.1226 10.7843 15.4591C11.0641 15.7956 11.4075 16.0736 11.7949 16.2771C12.9566 16.8888 14.3116 16.7455 15.3116 16.0238L24.0618 19.9239C24.2553 20.0125 24.4755 20.0237 24.6771 19.9551C24.8787 19.8866 25.0463 19.7434 25.1457 19.5551C25.2451 19.3668 25.2686 19.1476 25.2115 18.9425C25.1543 18.7374 25.0209 18.562 24.8384 18.4522L16.6716 13.4187C16.6897 12.7964 16.5339 12.1813 16.2218 11.6426C15.9098 11.1038 15.4537 10.6627 14.9049 10.3687L14.9016 10.3837Z"
                                fill="#445F77" />
                        </svg>
                        <!-- Default Info Icon -->
                        <svg v-else class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <!-- Label + Value -->
                    <div class="flex flex-col min-w-0">
                        <span class="text-xxsmall text-pcity">{{ attr.label }}</span>
                        <span class="text-xsmall text-black-light">
                            {{ formatAttributeValue(attr.value, attr.type) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div v-if="props.ad.description" class=" w-sm px-7 pb-4">
            <p class="text-xsmall text-pcity leading-relaxed line-clamp-2">
                {{ props.ad.description }}
            </p>
        </div>

        <!-- Three Buttons: Package Type, Low Mileage, Verified -->
        <div class="flex items-center gap-2 px-6 pb-1.5">
            <!-- Package Type Button -->
            <button
                v-if="firstPackage"
                @click.stop
                class="flex items-center gap-1.5 px-2 py-1.5 rounded-full text-xsmall font-medium border "
                :style="{
                    color: firstPackage.ribbon_color || '#8B5CF6',
                    borderColor: firstPackage.ribbon_color || '#8B5CF6',
                }"
            >
                <!-- Package Icon (with package bg color) -->
                <span
                    class="w-4 h-4 shrink-0 rounded-full flex items-center justify-center overflow-hidden [&_svg]:shrink-0"
                    :style="{ backgroundColor: firstPackage.ribbon_color || '#8B5CF6' }"
                >
                    <span
                        v-if="firstPackage.icon && isValidSvgIcon(firstPackage.icon)"
                        v-html="processSvgIcon(firstPackage.icon)"
                        class="flex items-center justify-center w-full h-full p-0.5 [&>svg]:w-2.5 [&>svg]:h-2.5 [&>svg]:block [&>svg]:m-auto"
                    />
                    <img
                        v-else-if="packageIconUrl(firstPackage.icon)"
                        :src="packageIconUrl(firstPackage.icon)"
                        :alt="firstPackage.title"
                        class="w-2.5 h-2.5 object-contain"
                    />
                    <span v-else class="font-semibold text-[8px] leading-none text-white">
                        {{ packageFirstLetter(firstPackage.title) }}
                    </span>
                </span>
                <span>{{ firstPackage.title }}</span>
            </button>

            <!-- Low Mileage Button -->
            <button
                v-if="hasLowMileage"
                @click.stop
                class="px-3 py-1.5 rounded-full text-xsmall font-medium text-white bg-green-600"
            >
                Low Mileage
            </button>

            <!-- Verified Button -->
            <button
                v-if="isVerified"
                @click.stop
                class="px-3 py-1.5 rounded-full text-xsmall font-medium text-white bg-orange-500"
            >
                Verified
            </button>
        </div>

        <!-- Action Buttons: Share and View Details -->
        <div class="flex items-center gap-2 px-5 py-3  ">
            <!-- Share Button -->
            <button
                @click.stop
                class="flex-1 flex items-center justify-center gap-1.5 px-2 py-2 border border-gray-normal rounded-md transition-colors"
            >
                <svg width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M3.84122 7.55799L8.3532 10.1631M8.3532 10.1631C8.4664 9.96395 8.61787 9.78921 8.79888 9.64888C8.9799 9.50855 9.18688 9.40541 9.40792 9.3454C9.62895 9.28539 9.85968 9.26969 10.0868 9.29921C10.3139 9.32874 10.533 9.40289 10.7313 9.51741C10.9297 9.63193 11.1034 9.78456 11.2425 9.9665C11.3817 10.1484 11.4834 10.3561 11.542 10.5775C11.6005 10.799 11.6147 11.0298 11.5837 11.2567C11.5526 11.4836 11.477 11.7022 11.3612 11.8998C11.1292 12.2954 10.7502 12.5832 10.3069 12.7005C9.86348 12.8177 9.39174 12.7548 8.99458 12.5255C8.59741 12.2962 8.30707 11.9191 8.18691 11.4765C8.06675 11.0339 8.12653 10.5617 8.3532 10.1631ZM3.84122 5.82012L8.3532 3.21505M3.84122 5.82012C3.95525 6.01767 4.02926 6.23516 4.05902 6.46131C4.08877 6.68745 4.0737 6.91725 4.01464 7.13757C3.95559 7.35789 3.85373 7.56442 3.71486 7.74537C3.57599 7.92632 3.40284 8.07815 3.20529 8.19218C2.80633 8.42248 2.33222 8.48487 1.88727 8.36561C1.44231 8.24635 1.06296 7.95521 0.832653 7.55625C0.602351 7.15729 0.539967 6.68319 0.659227 6.23823C0.778486 5.79327 1.06962 5.41392 1.46858 5.18362C1.86754 4.95331 2.34165 4.89093 2.7866 5.01019C3.23156 5.12945 3.61092 5.42116 3.84122 5.82012ZM8.3532 3.21505C8.23736 3.01746 8.16176 2.79892 8.13073 2.57199C8.0997 2.34506 8.11387 2.11424 8.17241 1.89281C8.23095 1.67138 8.33271 1.46372 8.47184 1.28178C8.61096 1.09984 8.7847 0.947214 8.98305 0.832693C9.18141 0.718171 9.40045 0.644015 9.62758 0.614493C9.8547 0.584972 10.0854 0.600668 10.3065 0.660677C10.5275 0.720687 10.7345 0.823826 10.9155 0.964155C11.0965 1.10448 11.248 1.27923 11.3612 1.47834C11.5879 1.87702 11.6476 2.34917 11.5275 2.79175C11.4073 3.23434 11.117 3.61144 10.7198 3.84075C10.3226 4.07005 9.8509 4.13296 9.40752 4.01574C8.96415 3.89852 8.58514 3.61069 8.3532 3.21505ZM3.84122 7.55741C3.72718 7.75496 3.57536 7.92811 3.39441 8.06698C3.21345 8.20585 3.00692 8.30771 2.7866 8.36676C2.56628 8.42582 2.33649 8.44089 2.11034 8.41114C1.8842 8.38138 1.66612 8.30737 1.46858 8.19334C1.27103 8.0793 1.09788 7.92748 0.959015 7.74653C0.820146 7.56557 0.718278 7.35904 0.659226 7.13872C0.600175 6.9184 0.585097 6.68861 0.614854 6.46246C0.644611 6.23632 0.718619 6.01824 0.832653 5.8207C1.06296 5.42174 1.44231 5.13061 1.88727 5.01135C2.33222 4.89209 2.80633 4.95447 3.20529 5.18477C3.60425 5.41508 3.89539 5.79443 4.01464 6.23939C4.1339 6.68434 4.07152 7.15845 3.84122 7.55741Z"
                        stroke="#949191" stroke-width="1.2" stroke-linecap="square" />
                </svg>
                <span class="text-nsmall text-pcity">Share</span>
            </button>

            <!-- View Details Button -->
            <button
                @click.stop
                class="flex-1 flex items-center justify-center gap-1.5 px-2 py-2 border border-gray-normal rounded-md transition-colors"
            >
                <svg width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0.750183 5.41667C3.55018 -0.805555 11.9502 -0.805555 14.7502 5.41667" stroke="#737373"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M7.75017 8.52778C7.44376 8.52778 7.14034 8.46743 6.85724 8.35017C6.57415 8.23291 6.31693 8.06103 6.10026 7.84436C5.88359 7.62769 5.71171 7.37047 5.59445 7.08738C5.47719 6.80428 5.41684 6.50087 5.41684 6.19445C5.41684 5.88803 5.47719 5.58461 5.59445 5.30152C5.71171 5.01843 5.88359 4.7612 6.10026 4.54453C6.31693 4.32786 6.57415 4.15599 6.85724 4.03873C7.14034 3.92147 7.44376 3.86111 7.75017 3.86111C8.36901 3.86111 8.9625 4.10695 9.40009 4.54453C9.83767 4.98212 10.0835 5.57561 10.0835 6.19445C10.0835 6.81329 9.83767 7.40678 9.40009 7.84436C8.9625 8.28195 8.36901 8.52778 7.75017 8.52778Z"
                        stroke="#737373" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span class="text-nsmall text-pcity">View Details</span>
            </button>
        </div>
    </Link>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

