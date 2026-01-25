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

// Get icon for attribute type
function getAttributeIcon(attributeKey: string): string {
    const key = attributeKey.toLowerCase();
    if (key.includes('fuel')) {
        return 'fuel'; // Petrol pump
    }
    if (key.includes('year')) {
        return 'calendar'; // Calendar
    }
    if (key.includes('transmission')) {
        return 'gear'; // Gear stick
    }
    if (key.includes('body') || key.includes('type')) {
        return 'car'; // Minivan/car
    }
    if (key.includes('color') || key.includes('colour')) {
        return 'palette'; // Paint palette
    }
    if (key.includes('mileage') || key.includes('miles')) {
        return 'gauge'; // Speedometer
    }
    return 'info';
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

// Separate attributes into Highlights and More details
const getHighlightAttributes = () => {
    if (!props.ad.attributes) return {};

    const highlightKeys = ['color', 'make', 'mileage', 'transmission', 'fuel', 'year', 'model'];
    const highlights: Record<string, any> = {};

    Object.entries(props.ad.attributes).forEach(([key, value]) => {
        const lowerKey = key.toLowerCase();
        if (highlightKeys.some(highlightKey => lowerKey.includes(highlightKey))) {
            highlights[key] = value;
        }
    });

    return highlights;
};

const getMoreDetailsAttributes = () => {
    if (!props.ad.attributes) return {};

    const highlightKeys = ['color', 'make', 'mileage', 'transmission', 'fuel', 'year', 'model'];
    const moreDetails: Record<string, any> = {};

    Object.entries(props.ad.attributes).forEach(([key, value]) => {
        const lowerKey = key.toLowerCase();
        if (!highlightKeys.some(highlightKey => lowerKey.includes(highlightKey))) {
            moreDetails[key] = value;
        }
    });

    return moreDetails;
};
</script>

<template>
    <div class=" pt-6 pb-2 bg-white">
        <!-- Title -->
        <h1 class="text-large md:text-nlarge font-semibold text-black-light mb-2 lg:mb-3">
            {{ ad.title }}
        </h1>
        <!-- Price - Large Blue Bold -->
        <div v-if="ad.price" class="mb-2 lg:mb-3">
            <div class="text-xlarge   font-bold text-blue-darker">
                {{ ad.price }}
            </div>
        </div>
        <!-- Location with Pink Icon -->
        <div class="flex justify-between  items-center  mb-3 ">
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

                <span class=" font-medium text-normal text-black-light">{{ locationCity || ad.location }}</span>

            </div>

            <!-- Right side - Posted, Save, Share buttons -->
            <div class="flex   gap-3 md:gap-5 lg:gap-6 items-center  ">
                <button class="    text-black-light text-xsmall md:text-small ">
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

                    <p class="text-xsmall md:small text-black-light">
                        {{ isWishlisted ? 'Saved' : 'Save' }}
                    </p>
                </button>
                <button class="   text-black-light flex items-center gap-1 md:gap-2">
                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M9.16667 12C8.65741 12 8.22454 11.825 7.86806 11.475C7.51157 11.125 7.33333 10.7 7.33333 10.2C7.33333 10.14 7.34861 10 7.37917 9.78L3.08611 7.32C2.92315 7.47 2.73472 7.5876 2.52083 7.6728C2.30694 7.758 2.07778 7.8004 1.83333 7.8C1.32407 7.8 0.891204 7.625 0.534722 7.275C0.178241 6.925 0 6.5 0 6C0 5.5 0.178241 5.075 0.534722 4.725C0.891204 4.375 1.32407 4.2 1.83333 4.2C2.07778 4.2 2.30694 4.2426 2.52083 4.3278C2.73472 4.413 2.92315 4.5304 3.08611 4.68L7.37917 2.22C7.3588 2.15 7.34617 2.0826 7.34128 2.0178C7.33639 1.953 7.33374 1.8804 7.33333 1.8C7.33333 1.3 7.51157 0.875 7.86806 0.525C8.22454 0.175 8.65741 0 9.16667 0C9.67593 0 10.1088 0.175 10.4653 0.525C10.8218 0.875 11 1.3 11 1.8C11 2.3 10.8218 2.725 10.4653 3.075C10.1088 3.425 9.67593 3.6 9.16667 3.6C8.92222 3.6 8.69306 3.5574 8.47917 3.4722C8.26528 3.387 8.07685 3.2696 7.91389 3.12L3.62083 5.58C3.6412 5.65 3.65404 5.7176 3.65933 5.7828C3.66463 5.848 3.66707 5.9204 3.66667 6C3.66626 6.0796 3.66381 6.1522 3.65933 6.2178C3.65485 6.2834 3.64202 6.3508 3.62083 6.42L7.91389 8.88C8.07685 8.73 8.26528 8.6126 8.47917 8.5278C8.69306 8.443 8.92222 8.4004 9.16667 8.4C9.67593 8.4 10.1088 8.575 10.4653 8.925C10.8218 9.275 11 9.7 11 10.2C11 10.7 10.8218 11.125 10.4653 11.475C10.1088 11.825 9.67593 12 9.16667 12Z"
                            fill="#445F77" />
                    </svg>

                    <p class=" text-xsmall  md:text-small text-black-light ">Share</p>
                </button>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-lightest mb-3 "></div>



        <!-- Description Section -->
        <div class=" mb-3 md:mb-4">
            <h3 class="text-nlarge md:text-large font-medium text-black-light mb-3 ">Description</h3>
            <p class="text-black-light text-small leading-relaxed whitespace-pre-line mb-2">
                {{ ad.description }}
            </p>
            <div v-if="ad.attributes && ad.attributes.mileage" class="text-black-light text-small mb-2">
                Mileage: {{ formatAttributeValue(ad.attributes.mileage) }} kms
            </div>
            <div class="text-black-light text-small mb-2">
                GCC Specs
            </div>
            <div class="mt-4 text-small">
                <p class="text-black-light">+971528542444</p>
                <p class="text-black-light">Call / Whatsapp us:</p>
                <p class="text-black-light">+971529340555</p>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-lightest mb-3 "></div>


        <!-- Highlights Section -->
        <div v-if="ad.attributes && Object.keys(ad.attributes).length > 0" class=" mb-4 ">
            <h3 class="text-nlarge font-medium text-black-light mb-2 md:mb-4">Highlights</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-y-3">
                <div v-for="(attrData, key) in getHighlightAttributes()" :key="key" class="flex items-center gap-2">
                    <!-- Icon -->
                    <div class="bg-gray-100 p-1.5 rounded-md">
                        <!-- Fuel Icon -->
                        <svg v-if="getAttributeIcon(key) === 'fuel'" width="16" height="18" viewBox="0 0 20 20"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19.1152 5.17L19.1273 5.15778L14.6182 0.611111L13.3333 1.90667L15.8909 4.48556C14.7515 4.92556 13.9394 6.02556 13.9394 7.33333C13.9394 7.73459 14.0178 8.13193 14.1701 8.50264C14.3223 8.87336 14.5456 9.2102 14.8269 9.49394C15.3952 10.067 16.166 10.3889 16.9697 10.3889C17.4061 10.3889 17.8061 10.2911 18.1818 10.1322V18.9444C18.1818 19.2686 18.0541 19.5795 17.8268 19.8087C17.5995 20.0379 17.2912 20.1667 16.9697 20.1667C16.6482 20.1667 16.3399 20.0379 16.1126 19.8087C15.8853 19.5795 15.7576 19.2686 15.7576 18.9444V13.4444C15.7576 12.7961 15.5022 12.1744 15.0475 11.716C14.5929 11.2575 13.9763 11 13.3333 11H12.1212V2.44444C12.1212 1.79614 11.8658 1.17438 11.4112 0.715961C10.9565 0.257539 10.3399 0 9.69697 0H2.42424C1.78129 0 1.16468 0.257539 0.710044 0.715961C0.25541 1.17438 0 1.79614 0 2.44444V22H12.1212V12.8333H13.9394V18.9444C13.9394 19.7548 14.2587 20.532 14.8269 21.105C15.3952 21.6781 16.166 22 16.9697 22C17.3676 22 17.7617 21.921 18.1293 21.7674C18.497 21.6139 18.8311 21.3888 19.1124 21.105C19.3938 20.8213 19.617 20.4845 19.7693 20.1138C19.9216 19.743 20 19.3457 20 18.9444V7.33333C20 6.49 19.6606 5.72 19.1152 5.17ZM9.69697 12.8333V19.5556H2.42424V11H9.69697V12.8333ZM9.69697 8.55556H2.42424V2.44444H9.69697V8.55556ZM16.9697 8.55556C16.6482 8.55556 16.3399 8.42679 16.1126 8.19757C15.8853 7.96836 15.7576 7.65749 15.7576 7.33333C15.7576 7.00918 15.8853 6.6983 16.1126 6.46909C16.3399 6.23988 16.6482 6.11111 16.9697 6.11111C17.2912 6.11111 17.5995 6.23988 17.8268 6.46909C18.0541 6.6983 18.1818 7.00918 18.1818 7.33333C18.1818 7.65749 18.0541 7.96836 17.8268 8.19757C17.5995 8.42679 17.2912 8.55556 16.9697 8.55556Z"
                                fill="#445F77" />
                        </svg>
                        <!-- Calendar Icon -->
                        <svg v-else-if="getAttributeIcon(key) === 'calendar'" width="16" height="16" viewBox="0 0 22 22"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M18.7 2.2H16.5V1.1C16.5 0.808262 16.3841 0.528472 16.1778 0.322183C15.9715 0.115892 15.6917 0 15.4 0C15.1083 0 14.8285 0.115892 14.6222 0.322183C14.4159 0.528472 14.3 0.808262 14.3 1.1V2.2H7.7V1.1C7.7 0.808262 7.58411 0.528472 7.37782 0.322183C7.17153 0.115892 6.89174 0 6.6 0C6.30826 0 6.02847 0.115892 5.82218 0.322183C5.61589 0.528472 5.5 0.808262 5.5 1.1V2.2H3.3C2.42479 2.2 1.58542 2.54768 0.966548 3.16655C0.347678 3.78542 0 4.62479 0 5.5V18.7C0 19.5752 0.347678 20.4146 0.966548 21.0335C1.58542 21.6523 2.42479 22 3.3 22H18.7C19.5752 22 20.4146 21.6523 21.0335 21.0335C21.6523 20.4146 22 19.5752 22 18.7V5.5C22 4.62479 21.6523 3.78542 21.0335 3.16655C20.4146 2.54768 19.5752 2.2 18.7 2.2ZM19.8 18.7C19.8 18.9917 19.6841 19.2715 19.4778 19.4778C19.2715 19.6841 18.9917 19.8 18.7 19.8H3.3C3.00826 19.8 2.72847 19.6841 2.52218 19.4778C2.31589 19.2715 2.2 18.9917 2.2 18.7V11H19.8V18.7ZM19.8 8.8H2.2V5.5C2.2 5.20826 2.31589 4.92847 2.52218 4.72218C2.72847 4.51589 3.00826 4.4 3.3 4.4H5.5V5.5C5.5 5.79174 5.61589 6.07153 5.82218 6.27782C6.02847 6.48411 6.30826 6.6 6.6 6.6C6.89174 6.6 7.17153 6.48411 7.37782 6.27782C7.58411 6.07153 7.7 5.79174 7.7 5.5V4.4H14.3V5.5C14.3 5.79174 14.4159 6.07153 14.6222 6.27782C14.8285 6.48411 15.1083 6.6 15.4 6.6C15.6917 6.6 15.9715 6.48411 16.1778 6.27782C16.3841 6.07153 16.5 5.79174 16.5 5.5V4.4H18.7C18.9917 4.4 19.2715 4.51589 19.4778 4.72218C19.6841 4.92847 19.8 5.20826 19.8 5.5V8.8Z"
                                fill="#445F77" />
                        </svg>
                        <!-- Gear Icon -->
                        <svg v-else-if="getAttributeIcon(key) === 'gear'" width="16" height="16" viewBox="0 0 22 22"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 5V11H3M11 5V17M3 5V17" stroke="#445F77" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M21 3C21 3.53043 20.7893 4.03914 20.4142 4.41421C20.0391 4.78929 19.5304 5 19 5C18.4696 5 17.9609 4.78929 17.5858 4.41421C17.2107 4.03914 17 3.53043 17 3C17 2.46957 17.2107 1.96086 17.5858 1.58579C17.9609 1.21071 18.4696 1 19 1C19.5304 1 20.0391 1.21071 20.4142 1.58579C20.7893 1.96086 21 2.46957 21 3ZM13 3C13 3.53043 12.7893 4.03914 12.4142 4.41421C12.0391 4.78929 11.5304 5 11 5C10.4696 5 9.96086 4.78929 9.58579 4.41421C9.21071 4.03914 9 3.53043 9 3C9 2.46957 9.21071 1.96086 9.58579 1.58579C9.96086 1.21071 10.4696 1 11 1C11.5304 1 12.0391 1.21071 12.4142 1.58579C12.7893 1.96086 13 2.46957 13 3ZM5 3C5 3.53043 4.78929 4.03914 4.41421 4.41421C4.03914 4.78929 3.53043 5 3 5C2.46957 5 1.96086 4.78929 1.58579 4.41421C1.21071 4.03914 1 3.53043 1 3C1 2.46957 1.21071 1.96086 1.58579 1.58579C1.96086 1.21071 2.46957 1 3 1C3.53043 1 4.03914 1.21071 4.41421 1.58579C4.78929 1.96086 5 2.46957 5 3ZM13 19C13 19.5304 12.7893 20.0391 12.4142 20.4142C12.0391 20.7893 11.5304 21 11 21C10.4696 21 9.96086 20.7893 9.58579 20.4142C9.21071 20.0391 9 19.5304 9 19C9 18.4696 9.21071 17.9609 9.58579 17.5858C9.96086 17.2107 10.4696 17 11 17C11.5304 17 12.0391 17.2107 12.4142 17.5858C12.7893 17.9609 13 18.4696 13 19ZM5 19C5 19.5304 4.78929 20.0391 4.41421 20.4142C4.03914 20.7893 3.53043 21 3 21C2.46957 21 1.96086 20.7893 1.58579 20.4142C1.21071 20.0391 1 19.5304 1 19C1 18.4696 1.21071 17.9609 1.58579 17.5858C1.96086 17.2107 2.46957 17 3 17C3.53043 17 4.03914 17.2107 4.41421 17.5858C4.78929 17.9609 5 18.4696 5 19ZM19 21C19.5304 21 20.0391 20.7893 20.4142 20.4142C20.7893 20.0391 21 19.5304 21 19C21 18.4696 20.7893 17.9609 20.4142 17.5858C20.0391 17.2107 19.5304 17 19 17C18.4696 17 17.9609 17.2107 17.5858 17.5858C17.2107 17.9609 17 18.4696 17 19C17 19.5304 17.2107 20.0391 17.5858 20.4142C17.9609 20.7893 18.4696 21 19 21Z"
                                stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <!-- Car Icon -->
                        <svg v-else-if="getAttributeIcon(key) === 'car'" width="25" height="16" viewBox="0 0 27 17"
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
                        <svg v-else-if="getAttributeIcon(key) === 'palette'" width="18" height="16" viewBox="0 0 21 21"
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
                        <svg v-else-if="getAttributeIcon(key) === 'gauge'" width="22" height="18" viewBox="0 0 27 20"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M13.3209 0C11.5209 0 9.80416 0.35834 8.23746 1.00668L8.22413 1.01168L8.21747 1.01502C4.97922 2.36601 2.40004 4.93322 1.034 8.16515L1.00733 8.21515C0.998446 8.23959 0.991779 8.26348 0.987334 8.28682C-0.326221 11.5076 -0.329212 15.1141 0.979001 18.337C0.985668 18.3703 0.995112 18.4026 1.00733 18.4337C1.02289 18.4659 1.03956 18.4964 1.05734 18.5253C1.20567 18.872 1.36067 19.2137 1.53568 19.5437L1.62901 19.6854C1.76076 19.8432 1.94623 19.9468 2.14975 19.9762C2.35327 20.0056 2.56048 19.9587 2.73151 19.8446C2.90255 19.7304 3.02533 19.5571 3.07626 19.3578C3.12718 19.1586 3.10265 18.9476 3.00737 18.7653L2.90237 18.5487L5.16908 17.607C5.27508 17.5688 5.37224 17.5094 5.45467 17.4326C5.53709 17.3558 5.60308 17.263 5.64863 17.1599C5.69419 17.0569 5.71837 16.9456 5.71971 16.8329C5.72104 16.7203 5.69952 16.6085 5.65642 16.5044C5.61333 16.4002 5.54957 16.3059 5.46899 16.2272C5.38841 16.1484 5.2927 16.0868 5.18763 16.046C5.08256 16.0053 4.97032 15.9863 4.8577 15.9902C4.74508 15.9941 4.63441 16.0208 4.5324 16.0686L2.24902 17.012C1.45209 14.6208 1.45326 12.0356 2.25236 9.64517L4.53573 10.5885C4.73909 10.6685 4.96572 10.6654 5.16682 10.5799C5.36791 10.4944 5.52737 10.3333 5.61086 10.1314C5.69435 9.92944 5.69518 9.70279 5.61317 9.50024C5.53116 9.2977 5.37287 9.13547 5.17241 9.0485L2.9057 8.10681C4.03316 5.85819 5.85717 4.03417 8.1058 2.90672L9.04748 5.19009C9.13445 5.39056 9.29668 5.54884 9.49923 5.63085C9.70177 5.71286 9.92842 5.71203 10.1304 5.62855C10.3323 5.54506 10.4934 5.38559 10.5789 5.1845C10.6644 4.98341 10.6675 4.75677 10.5875 4.55342L9.64582 2.27004C12.037 1.47443 14.6215 1.47443 17.0126 2.27004L16.0659 4.55342C15.9815 4.75764 15.9817 4.98703 16.0664 5.19114C16.1511 5.39524 16.3134 5.55734 16.5176 5.64177C16.6187 5.68357 16.7271 5.70505 16.8365 5.70498C16.9459 5.7049 17.0543 5.68328 17.1553 5.64134C17.3594 5.55663 17.5215 5.39431 17.606 5.19009L18.5527 2.90672C20.8058 4.04145 22.6347 5.87029 23.7694 8.12348L21.486 9.0735C21.381 9.11256 21.285 9.1724 21.2036 9.24944C21.1222 9.32648 21.0573 9.41914 21.0125 9.52187C20.9678 9.62459 20.9442 9.73529 20.9433 9.84733C20.9423 9.95937 20.9639 10.0705 21.0069 10.1739C21.0498 10.2774 21.1132 10.3712 21.1932 10.4496C21.2732 10.5281 21.3682 10.5896 21.4725 10.6305C21.5769 10.6713 21.6884 10.6908 21.8004 10.6876C21.9124 10.6844 22.0226 10.6586 22.1244 10.6119L24.4078 9.66351C24.9349 11.2524 25.114 12.9361 24.9328 14.6003L26.4828 15.5553C26.605 14.8375 26.6661 14.0986 26.6661 13.3386C26.6661 5.97178 20.6994 0.00500013 13.3326 0.00500013L13.3209 0Z"
                                fill="#445F77" />
                            <path
                                d="M14.9016 10.3837C14.5148 10.1791 14.0913 10.0529 13.6556 10.0122C13.2199 9.97153 12.7805 10.0172 12.3624 10.1466C11.9444 10.2761 11.556 10.4867 11.2196 10.7665C10.8831 11.0463 10.6051 11.3897 10.4015 11.7771C10.1969 12.1639 10.0707 12.5873 10.03 13.023C9.98935 13.4587 10.035 13.8982 10.1645 14.3162C10.2939 14.7342 10.5045 15.1226 10.7843 15.4591C11.0641 15.7956 11.4075 16.0736 11.7949 16.2771C12.9566 16.8888 14.3116 16.7455 15.3116 16.0238L24.0618 19.9239C24.2553 20.0125 24.4755 20.0237 24.6771 19.9551C24.8787 19.8866 25.0463 19.7434 25.1457 19.5551C25.2451 19.3668 25.2686 19.1476 25.2115 18.9425C25.1543 18.7374 25.0209 18.562 24.8384 18.4522L16.6716 13.4187C16.6897 12.7964 16.5339 12.1813 16.2218 11.6426C15.9098 11.1038 15.4537 10.6627 14.9049 10.3687L14.9016 10.3837Z"
                                fill="#445F77" />
                        </svg>
                        <svg v-else class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <!-- Value -->
                    <div class="flex-1">
                        <div class="text-small text-gray-light">
                            {{ formatAttributeName(key) }}
                        </div>
                        <div class="text-xsmall text-black-light">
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

        <!-- More details Section -->
        <div v-if="ad.attributes && Object.keys(getMoreDetailsAttributes()).length > 0" class="mb-4">
            <h3 class="text-nlarge  font-medium text-black-light mb-2 md:mb-3">More details</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
                <div v-for="(attrData, key) in getMoreDetailsAttributes()" :key="key" class="flex items-center gap-2">
                    <!-- Icon -->
                    <div class="flex-shrink-0">
                        <svg v-if="getAttributeIcon(key) === 'fuel'" class="w-6 h-6 text-gray-700" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <svg v-else-if="getAttributeIcon(key) === 'calendar'" class="w-6 h-6 text-gray-700" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <svg v-else-if="getAttributeIcon(key) === 'gear'" class="w-6 h-6 text-gray-700" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <!-- Car/Minivan Icon -->
                        <svg v-else-if="getAttributeIcon(key) === 'car'" class="w-6 h-6 text-gray-700"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z" />
                        </svg>
                        <svg v-else-if="getAttributeIcon(key) === 'palette'" class="w-6 h-6 text-gray-700" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                        <svg v-else-if="getAttributeIcon(key) === 'gauge'" class="w-6 h-6 text-gray-700" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <svg v-else class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <!-- Value -->
                    <div class="flex-1">
                        <div class="text-small text-gray-light">
                            {{ formatAttributeName(key) }}
                        </div>
                        <div class="text-small font-medium text-black-light">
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
            <div class="text-small text-black-light">
                Ad ID: {{ ad.id || 'N/A' }}
            </div>
            <div class="flex items-center gap-10">
                <button class="text-small text-black-light flex items-center gap-1">
                    <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M1 11.4293C1.93464 10.5132 3.19124 10 4.5 10C5.80876 10 7.06536 10.5132 8 11.4293C8.93464 12.3454 10.1912 12.8586 11.5 12.8586C12.8088 12.8586 14.0654 12.3454 15 11.4293V2.42929C14.0654 3.34542 12.8088 3.85857 11.5 3.85857C10.1912 3.85857 8.93464 3.34542 8 2.42929C7.06536 1.51315 5.80876 1 4.5 1C3.19124 1 1.93464 1.51315 1 2.42929V11.4293ZM1 11.4293V18.4293"
                            stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Flag
                </button>
                <button class="text-small text-black-light  flex items-center gap-1">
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
        <div class="my-2">
            <h3 class=" text-nlarge md:text-large font-medium text-black-light mb-2 ">Related Searches</h3>
            <div class="flex flex-wrap gap-3">
                <button v-for="search in relatedSearches" :key="search"
                    class="flex items-center gap-1 px-3 py-2 bg-gray-200 rounded-4xl text-xsmall text-black-light hover:bg-gray-50 hover:border-gray-400 transition-colors">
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
