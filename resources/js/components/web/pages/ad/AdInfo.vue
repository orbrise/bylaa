<script setup lang="ts">
import type { AdDetails } from '@/types';
import WishlistButton from '@/components/web/WishlistButton.vue';
import { computed, ref, watch } from 'vue';
import { asset } from '@/lib/utils';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';

const { route } = useRoute();
const { toast } = useSweetAlert();

interface Props {
    ad: AdDetails;
    isWishlisted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isWishlisted: false,
});

// Local reactive state for wishlist status
const isWishlisted = ref(props.isWishlisted);
const isLoading = ref(false);

// Watch for prop changes and update local state
watch(() => props.isWishlisted, (newValue) => {
    isWishlisted.value = newValue;
});

// Toggle wishlist
const toggleWishlist = async () => {
    if (isLoading.value || !props.ad?.id) return;

    isLoading.value = true;

    try {
        const response = await axios.post(route('wishlist.toggle', { ad: props.ad.id }));

        if (response.data.success) {
            isWishlisted.value = response.data.is_wishlisted;
            toast(response.data.message, 'success');
        } else {
            toast(response.data.message || 'Failed to update wishlist', 'error');
        }
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || 'Failed to update wishlist';
        toast(errorMessage, 'error');
    } finally {
        isLoading.value = false;
    }
};

function formatAttributeName(key: string): string {
    // Convert snake_case to Title Case
    return key
        .split('_')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

function formatAttributeValue(value: any, attributeType?: string): string {
    if (value === null || value === undefined || value === '') {
        return 'Not specified';
    }

    // Handle checkbox/radio/boolean attributes
    if (attributeType === 'checkbox' || attributeType === 'radio' || attributeType === 'boolean') {
        if (typeof value === 'boolean') {
            return value ? 'Yes' : 'No';
        }
        if (value == '1' || value == 1 || value == 'true' || value == true) {
            return 'Yes';
        }
        if (value === '0' || value == 0 || value == 'false' || value == false) {
            return 'No';
        }
        return 'No';
    }

    if (typeof value === 'boolean') {
        return value ? 'Yes' : 'No';
    }

    if (value instanceof Date) {
        return value.toLocaleDateString();
    }

    return String(value);
}

// Format date for Posted button
function formatDate(dateString: string): string {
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
    } catch (error) {
        return dateString;
    }
}

/** Custom field icon from DB only (SVG or icon type). When not set, template shows default placeholder. */
function getCustomFieldIcon(attrData: unknown): string | null {
    if (attrData && typeof attrData === 'object' && 'icon' in attrData && typeof (attrData as { icon?: string }).icon === 'string') {
        const icon = (attrData as { icon: string }).icon.trim();
        return icon || null;
    }
    return null;
}

// Get location (city) from location string
const locationCity = computed(() => {
    if (!props.ad.location) return '';
    const parts = props.ad.location.split(',');
    return parts[parts.length - 1].trim();
});

// Generate tags from category and location
const tags = computed(() => {
    const tagList: string[] = [];
    if (props.ad.category) {
        tagList.push(props.ad.category);
    }
    if (locationCity.value) {
        tagList.push(`${props.ad.category || 'Ad'} ${locationCity.value}`);
    }
    return tagList;
});

// Related searches data
const relatedSearches = computed(() => {
    return [
        'Premium Cars Dubai',
        'AWD/4WD Dubai',
        'SUVs'
    ];
});

// Highlights / More details: use only custom field column is_highlighted from DB (no fallback).
function isHighlightAttr(_key: string, attrData: unknown): boolean {
    if (attrData && typeof attrData === 'object' && 'is_highlighted' in attrData) {
        return !!(attrData as { is_highlighted?: boolean }).is_highlighted;
    }
    return false;
}

type AttrData = { value?: any; type?: string; label?: string; icon?: string | null; is_highlighted?: boolean };

/** Display label for an attribute: custom field label from DB when set, else formatted key. */
function getAttributeLabel(key: string, attrData: unknown): string {
    if (attrData && typeof attrData === 'object' && attrData !== null && 'label' in attrData && typeof (attrData as { label?: string }).label === 'string') {
        const label = (attrData as { label: string }).label.trim();
        if (label) return label;
    }
    return formatAttributeName(key);
}

/** Attributes to show in Highlights (is_highlighted true from DB). Values and icons from custom fields (DB). */
const highlightAttributes = computed((): Record<string, AttrData | string | number | boolean | null> => {
    if (!props.ad.attributes) return {};
    const out: Record<string, AttrData | string | number | boolean | null> = {};
    Object.entries(props.ad.attributes).forEach(([key, value]) => {
        if (isHighlightAttr(key, value)) out[key] = value as AttrData | string | number | boolean | null;
    });
    return out;
});

/** Attributes to show in More details (is_highlighted false from DB). Values and icons from custom fields (DB). */
const moreDetailsAttributes = computed((): Record<string, AttrData | string | number | boolean | null> => {
    if (!props.ad.attributes) return {};
    const out: Record<string, AttrData | string | number | boolean | null> = {};
    Object.entries(props.ad.attributes).forEach(([key, value]) => {
        if (!isHighlightAttr(key, value)) out[key] = value as AttrData | string | number | boolean | null;
    });
    return out;
});
</script>

<template>
    <div class="hidden md:block pt-6 pb-2 bg-white">
        <!-- Title -->
        <h1 class="text-large md:text-nlarge xxl:text-xlarge font-medium text-black-light mb-2 ">
            {{ ad.title }}
        </h1>
        <!-- Price - Large Blue Bold -->
        <div v-if="ad.price" class="mb-2 lg:mb-3">
            <div class="text-xlarge xxl:text-xxlarge   font-semibold text-blue-darker">
                {{ ad.price }}
            </div>
        </div>
        <!-- Location with Pink Icon -->
        <div class="flex justify-between  items-end  mb-3 ">
            <!-- Left side - Location -->
            <div class="flex items-center gap-2 ">
                <svg width="15" height="18" viewBox="0 0 15 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M15 14.375C15 16.25 11.6425 17.5 7.5 17.5C3.3575 17.5 0 16.25 0 14.375C0 12.5 3.3575 11.25 7.5 11.25C11.6425 11.25 15 12.5 15 14.375Z"
                        fill="url(#paint0_radial_481_142)" />
                    <path
                        d="M7.5 0C5.8424 0 4.25269 0.65848 3.08058 1.83058C1.90848 3.00269 1.25 4.5924 1.25 6.25C1.25 7.68 2.0625 9.1875 2.99125 10.465C3.9375 11.7687 5.0875 12.9475 5.92375 13.74C6.34808 14.146 6.91272 14.3726 7.5 14.3726C8.08728 14.3726 8.65192 14.146 9.07625 13.74C9.9125 12.9475 11.0625 11.7687 12.0088 10.465C12.9363 9.1875 13.75 7.68 13.75 6.25C13.75 5.42924 13.5883 4.61651 13.2742 3.85823C12.9602 3.09994 12.4998 2.41095 11.9194 1.83058C11.3391 1.25022 10.6501 0.789845 9.89177 0.475753C9.13349 0.161661 8.32076 0 7.5 0Z"
                        fill="url(#paint1_linear_481_142)" />
                    <path
                        d="M9.375 6.25C9.375 6.74728 9.17746 7.22419 8.82583 7.57583C8.47419 7.92746 7.99728 8.125 7.5 8.125C7.00272 8.125 6.52581 7.92746 6.17417 7.57583C5.82254 7.22419 5.625 6.74728 5.625 6.25C5.625 5.75272 5.82254 5.27581 6.17417 4.92417C6.52581 4.57254 7.00272 4.375 7.5 4.375C7.99728 4.375 8.47419 4.57254 8.82583 4.92417C9.17746 5.27581 9.375 5.75272 9.375 6.25Z"
                        fill="url(#paint2_linear_481_142)" />
                    <defs>
                        <radialGradient id="paint0_radial_481_142" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse"
                            gradientTransform="translate(6.9625 13.3325) rotate(-10.024) scale(11.9684 4.9956)">
                            <stop stop-color="#7B7BFF" />
                            <stop offset="0.502" stop-color="#A3A3FF" />
                            <stop offset="1" stop-color="#CEB0FF" />
                        </radialGradient>
                        <linearGradient id="paint1_linear_481_142" x1="-1.48375" y1="-4.10625" x2="8.71125" y2="12.1687"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#F97DBD" />
                            <stop offset="1" stop-color="#D7257D" />
                        </linearGradient>
                        <linearGradient id="paint2_linear_481_142" x1="5.8425" y1="6.41625" x2="7.795" y2="8.44625"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FDFDFD" />
                            <stop offset="1" stop-color="#FECBE6" />
                        </linearGradient>
                    </defs>
                </svg>

                <span class=" font-medium text-normal xxl:text-large text-black-light">{{ locationCity || ad.location }}</span>

            </div>

            <!-- Right side - Posted, Save, Share buttons -->
            <div class="flex   gap-3 md:gap-5 lg:gap-6 items-center  ">
                <button class="    text-black-light text-xsmall md:text-small xxl:text-normal ">
                    Posted: {{ ad.created_at ? formatDate(ad.created_at) : '' }}
                </button>


                <button
                    @click="toggleWishlist"
                    :disabled="isLoading"
                    class="text-black-light flex items-center gap-1 md:gap-2 hover:opacity-80 transition-opacity disabled:opacity-50 disabled:cursor-not-allowed">
                    <!-- Filled star icon (when wishlisted) -->
                    <svg v-if="isWishlisted" width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M7.50628 0.547045C7.07178 -0.182348 5.92822 -0.182348 5.49305 0.547045C4.92079 1.5075 4.44905 2.51619 4.08425 3.55941C4.06705 3.60022 4.03678 3.63522 3.99749 3.65975C3.9582 3.68427 3.91175 3.69715 3.86434 3.69667C2.88669 3.72014 1.91222 3.80983 0.948779 3.96504C0.0577847 4.10845 -0.334733 5.09575 0.342343 5.70696C0.427644 5.78411 0.513833 5.86084 0.600911 5.93717C1.2532 6.50765 1.94387 7.03949 2.66879 7.52952C2.70172 7.54971 2.72667 7.57923 2.73989 7.61364C2.75311 7.64804 2.75389 7.68548 2.7421 7.72033C2.37613 8.73452 2.11462 9.77836 1.96106 10.8379C1.83444 11.7144 2.83939 12.2524 3.62376 11.8806C4.57598 11.4299 5.48648 10.9076 6.34606 10.3191C6.39108 10.2897 6.44486 10.2739 6.5 10.2739C6.55514 10.2739 6.60893 10.2897 6.65394 10.3191C7.513 10.9083 8.42357 11.4306 9.37624 11.8806C10.1606 12.2524 11.1656 11.7144 11.0389 10.8379C10.8856 9.77838 10.6243 8.73454 10.2586 7.72033C10.2468 7.68548 10.2476 7.64804 10.2608 7.61364C10.274 7.57923 10.2989 7.54971 10.3319 7.52952C11.1532 6.97425 11.9305 6.36538 12.6577 5.70758C13.3347 5.09575 12.9422 4.10845 12.0512 3.96504C11.0876 3.8098 10.1129 3.72011 9.135 3.69667C9.08769 3.69702 9.04139 3.68409 9.00223 3.65957C8.96307 3.63506 8.93291 3.60012 8.91575 3.55941C8.5521 2.51579 8.07965 1.50699 7.50628 0.547045Z"
                            fill="#445F77" />
                    </svg>
                    <!-- Unfilled star icon (when not wishlisted) -->
                    <svg v-else width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M7.50628 0.547045C7.07178 -0.182348 5.92822 -0.182348 5.49305 0.547045C4.92079 1.5075 4.44905 2.51619 4.08425 3.55941C4.06705 3.60022 4.03678 3.63522 3.99749 3.65975C3.9582 3.68427 3.91175 3.69715 3.86434 3.69667C2.88669 3.72014 1.91222 3.80983 0.948779 3.96504C0.0577847 4.10845 -0.334733 5.09575 0.342343 5.70696C0.427644 5.78411 0.513833 5.86084 0.600911 5.93717C1.2532 6.50765 1.94387 7.03949 2.66879 7.52952C2.70172 7.54971 2.72667 7.57923 2.73989 7.61364C2.75311 7.64804 2.75389 7.68548 2.7421 7.72033C2.37613 8.73452 2.11462 9.77836 1.96106 10.8379C1.83444 11.7144 2.83939 12.2524 3.62376 11.8806C4.57598 11.4299 5.48648 10.9076 6.34606 10.3191C6.39108 10.2897 6.44486 10.2739 6.5 10.2739C6.55514 10.2739 6.60893 10.2897 6.65394 10.3191C7.513 10.9083 8.42357 11.4306 9.37624 11.8806C10.1606 12.2524 11.1656 11.7144 11.0389 10.8379C10.8856 9.77838 10.6243 8.73454 10.2586 7.72033C10.2468 7.68548 10.2476 7.64804 10.2608 7.61364C10.274 7.57923 10.2989 7.54971 10.3319 7.52952C11.1532 6.97425 11.9305 6.36538 12.6577 5.70758C13.3347 5.09575 12.9422 4.10845 12.0512 3.96504C11.0876 3.8098 10.1129 3.72011 9.135 3.69667C9.08769 3.69702 9.04139 3.68409 9.00223 3.65957C8.96307 3.63506 8.93291 3.60012 8.91575 3.55941C8.5521 2.51579 8.07965 1.50699 7.50628 0.547045Z"
                            fill="none"
                            stroke="#445F77"
                            stroke-width="0.5" />
                    </svg>

                    <p class="text-xsmall md:small xxl:text-normal text-black-light">
                        {{ isWishlisted ? 'Saved' : 'Save' }}
                    </p>
                </button>
                <button class="   text-black-light flex items-center gap-1 md:gap-2">
                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M9.16667 12C8.65741 12 8.22454 11.825 7.86806 11.475C7.51157 11.125 7.33333 10.7 7.33333 10.2C7.33333 10.14 7.34861 10 7.37917 9.78L3.08611 7.32C2.92315 7.47 2.73472 7.5876 2.52083 7.6728C2.30694 7.758 2.07778 7.8004 1.83333 7.8C1.32407 7.8 0.891204 7.625 0.534722 7.275C0.178241 6.925 0 6.5 0 6C0 5.5 0.178241 5.075 0.534722 4.725C0.891204 4.375 1.32407 4.2 1.83333 4.2C2.07778 4.2 2.30694 4.2426 2.52083 4.3278C2.73472 4.413 2.92315 4.5304 3.08611 4.68L7.37917 2.22C7.3588 2.15 7.34617 2.0826 7.34128 2.0178C7.33639 1.953 7.33374 1.8804 7.33333 1.8C7.33333 1.3 7.51157 0.875 7.86806 0.525C8.22454 0.175 8.65741 0 9.16667 0C9.67593 0 10.1088 0.175 10.4653 0.525C10.8218 0.875 11 1.3 11 1.8C11 2.3 10.8218 2.725 10.4653 3.075C10.1088 3.425 9.67593 3.6 9.16667 3.6C8.92222 3.6 8.69306 3.5574 8.47917 3.4722C8.26528 3.387 8.07685 3.2696 7.91389 3.12L3.62083 5.58C3.6412 5.65 3.65404 5.7176 3.65933 5.7828C3.66463 5.848 3.66707 5.9204 3.66667 6C3.66626 6.0796 3.66381 6.1522 3.65933 6.2178C3.65485 6.2834 3.64202 6.3508 3.62083 6.42L7.91389 8.88C8.07685 8.73 8.26528 8.6126 8.47917 8.5278C8.69306 8.443 8.92222 8.4004 9.16667 8.4C9.67593 8.4 10.1088 8.575 10.4653 8.925C10.8218 9.275 11 9.7 11 10.2C11 10.7 10.8218 11.125 10.4653 11.475C10.1088 11.825 9.67593 12 9.16667 12Z"
                            fill="#445F77" />
                    </svg>

                    <p class=" text-xsmall  md:text-small xxl:text-normal text-black-light ">Share</p>
                </button>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-lightest mb-3 "></div>



        <!-- Description Section -->
        <div class=" mb-3 md:mb-4">
            <h3 class="text-nlarge md:text-large xxl:text-xlarge font-medium text-black-light mb-3 ">Description</h3>
            <p class="text-black-light text-small xxl:text-large leading-relaxed whitespace-pre-line mb-4">
                {{ ad.description }}
            </p>
            <div v-if="ad.attributes && ad.attributes.mileage" class="text-black-light text-small xxl:text-large mb-2">
                Mileage: {{ formatAttributeValue(ad.attributes.mileage) }} kms
            </div>
            <div class="text-black-light text-small xxl:text-large mb-2">
                GCC Specs
            </div>
            <div class="mt-4 text-small xxl:text-large">
                <p class="text-black-light">Call / Whatsapp us:</p>
                <p class="text-black-light">+971528542444</p>
                <p class="text-black-light">+971529340555</p>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-lightest mb-3 "></div>


        <!-- Highlights: attributes with is_highlighted true from DB; value, label, icon from custom fields (DB) -->
        <div v-if="Object.keys(highlightAttributes).length > 0" class=" mb-4 ">
            <h3 class="text-nlarge xxl:text-xlarge font-medium text-black-light mb-2 md:mb-4">Highlights</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-y-3">
                <div v-for="(attrData, key) in highlightAttributes" :key="key" class="flex items-center gap-2">
                    <!-- Icon: from custom field (DB) only; default placeholder when not set -->
                    <div class="bg-gray-100 rounded-sm p-2.5">
                        <div v-if="getCustomFieldIcon(attrData)" class="w-5 h-5 [&>svg]:w-full [&>svg]:h-full [&>svg]:text-[#445F77]" v-html="getCustomFieldIcon(attrData)" />
                        <svg v-else class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <!-- Value -->
                    <div class="flex-1">
                        <div class="text-small xxl:text-normal text-gray-light">
                            {{ getAttributeLabel(key, attrData) }}
                        </div>
                        <div class="text-xsmall xxl:text-nlarge text-black-light">
                            {{ formatAttributeValue(
                                typeof attrData === 'object' && attrData !== null && 'value' in attrData
                                    ? attrData.value
                                    : attrData,
                                typeof attrData === 'object' && attrData !== null && 'type' in attrData
                                    ? attrData.type
                                    : undefined
                            ) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Divider -->
        <div class="border-t border-gray-200 mb-3"></div>

        <!-- More details: attributes with is_highlighted false; icons and labels from custom fields (DB) -->
        <div v-if="Object.keys(moreDetailsAttributes).length > 0" class="mb-4">
            <h3 class="text-nlarge xxl:text-xlarge font-medium text-black-light mb-2 md:mb-3">More details</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
                <div v-for="(attrData, key) in moreDetailsAttributes" :key="key" class="flex items-center gap-2">
                    <div class="shrink-0">
                        <div v-if="getCustomFieldIcon(attrData)" class="w-6 h-6 [&>svg]:w-full [&>svg]:h-full text-gray-700" v-html="getCustomFieldIcon(attrData)" />
                        <svg v-else class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <!-- Value -->
                    <div class="flex-1">
                        <div class="text-small xxl:text-normal text-gray-light">
                            {{ getAttributeLabel(key, attrData) }}
                        </div>
                        <div class="text-small xxl:text-nlarge font-medium text-black-light">
                            {{ formatAttributeValue(
                                typeof attrData === 'object' && attrData !== null && 'value' in attrData
                                    ? attrData.value
                                    : attrData,
                                typeof attrData === 'object' && attrData !== null && 'type' in attrData
                                    ? attrData.type
                                    : undefined
                            ) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ad ID and Actions -->
        <div class="flex items-center justify-between pt-2">
            <div class="text-small xxl:text-nlarge text-black-light">
                Ad ID: {{ ad.id || 'N/A' }}
            </div>
            <div class="flex items-center gap-10">
                <button class="text-small xxl:text-nlarge text-black-light flex items-center gap-1">
                    <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M1 11.4293C1.93464 10.5132 3.19124 10 4.5 10C5.80876 10 7.06536 10.5132 8 11.4293C8.93464 12.3454 10.1912 12.8586 11.5 12.8586C12.8088 12.8586 14.0654 12.3454 15 11.4293V2.42929C14.0654 3.34542 12.8088 3.85857 11.5 3.85857C10.1912 3.85857 8.93464 3.34542 8 2.42929C7.06536 1.51315 5.80876 1 4.5 1C3.19124 1 1.93464 1.51315 1 2.42929V11.4293ZM1 11.4293V18.4293"
                            stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Flag
                </button>
                <button class="text-small xxl:text-nlarge text-black-light  flex items-center gap-1">
                    <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M9.5 0C4.256 0 0 4.256 0 9.5C0 14.744 4.256 19 9.5 19C14.744 19 19 14.744 19 9.5C19 4.256 14.744 0 9.5 0ZM1.9 9.5C1.9 5.301 5.301 1.9 9.5 1.9C11.2575 1.9 12.8725 2.4985 14.155 3.5055L3.5055 14.155C2.46205 12.828 1.89642 11.1881 1.9 9.5ZM9.5 17.1C7.7425 17.1 6.1275 16.5015 4.845 15.4945L15.4945 4.845C16.538 6.17195 17.1036 7.81193 17.1 9.5C17.1 13.699 13.699 17.1 9.5 17.1Z"
                            fill="#445F77" />
                    </svg>
                    Block ad
                </button>
            </div>
        </div>
        <!-- Divider -->
        <div class="border-t border-gray-200 mt-4"></div>

        <!-- Related Searches Section -->
        <div class="my-5">
            <h3 class=" text-nlarge md:text-large xxl:text-xlarge font-medium text-black-light mb-2 ">Related Searches</h3>
            <div class="flex flex-wrap gap-3">
                <button v-for="search in relatedSearches" :key="search"
                    class="flex items-center gap-1 mt-2 px-3 py-2 bg-gray-200 rounded-4xl text-xsmall xxl:text-normal text-black-light hover:bg-gray-50 hover:border-gray-400 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M11.3651 10.2436C12.3545 8.96748 12.8208 7.3622 12.6691 5.75433C12.5175 4.14647 11.7592 2.6568 10.5486 1.58839C9.33795 0.519983 7.76594 -0.0469099 6.15235 0.00304145C4.53875 0.0529928 3.00478 0.716036 1.86252 1.85728C0.719253 2.99932 0.0543065 4.53449 0.00318192 6.14995C-0.0479427 7.76542 0.518602 9.3396 1.58736 10.5517C2.65613 11.7638 4.14667 12.5226 5.75525 12.6734C7.36382 12.8243 8.96937 12.3559 10.2447 11.3636L10.2788 11.3994L13.6447 14.7674C13.7184 14.8411 13.806 14.8996 13.9023 14.9395C13.9986 14.9795 14.1018 15 14.2061 15C14.3103 15 14.4136 14.9795 14.5099 14.9395C14.6062 14.8996 14.6937 14.8411 14.7675 14.7674C14.8412 14.6936 14.8997 14.6061 14.9396 14.5097C14.9795 14.4134 15 14.3101 15 14.2058C15 14.1015 14.9795 13.9982 14.9396 13.9018C14.8997 13.8055 14.8412 13.7179 14.7675 13.6442L11.4008 10.2769L11.3651 10.2436ZM9.71784 2.98049C10.1658 3.42142 10.5221 3.94672 10.7662 4.52609C11.0102 5.10546 11.1372 5.72744 11.1397 6.35615C11.1423 6.98485 11.0204 7.60784 10.7811 8.18918C10.5418 8.77052 10.1898 9.29871 9.74537 9.74328C9.30098 10.1878 8.773 10.54 8.19189 10.7794C7.61078 11.0188 6.98804 11.1408 6.35959 11.1382C5.73113 11.1356 5.1094 11.0086 4.53026 10.7645C3.95112 10.5203 3.42603 10.1639 2.98527 9.71574C2.10446 8.8201 1.61309 7.61256 1.61821 6.35615C1.62332 5.09973 2.1245 3.89623 3.01258 3.0078C3.90065 2.11937 5.10367 1.61799 6.35959 1.61288C7.6155 1.60776 8.82257 2.09932 9.71784 2.98049Z"
                            fill="#445F77" />
                    </svg>
                    {{ search }}
                </button>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 mt-4"></div>

    </div>
</template>
