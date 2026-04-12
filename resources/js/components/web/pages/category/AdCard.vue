<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import WishlistButton from '@/components/web/WishlistButton.vue';
import WishlistStarButton from '@/components/web/WishlistStarButton.vue';
import { useRoute } from '@/composables/useRoute';
import { computed } from 'vue';
import { asset } from '@/lib/utils';

const { route } = useRoute();

interface Props {
    ad: FormattedAd;
}

const props = defineProps<Props>();



function formatAttributeName(key: string): string {
    return key
        .split('_')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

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

    if (value instanceof Date) {
        return value.toLocaleDateString();
    }

    return String(value);
}

/** Custom field icon from DB only (icon column). When set and looks like SVG, use it; else template shows default. */
function getCustomFieldIcon(attrData: unknown): string | null {
    if (attrData && typeof attrData === 'object' && 'icon' in attrData && typeof (attrData as { icon?: string }).icon === 'string') {
        const icon = (attrData as { icon: string }).icon.trim();
        return icon || null;
    }
    return null;
}

/** Single default placeholder when custom field has no icon (no static icon list in Vue). */
const DEFAULT_ATTRIBUTE_ICON_SVG = '<svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
/** Returns SVG for attribute: custom field icon column from DB only; otherwise default placeholder. */
function getAttributeIconSvg(_key: string, attrData?: unknown): string {
    const icon = getCustomFieldIcon(attrData);
    if (icon && icon.toLowerCase().includes('<svg')) return icon;
    return DEFAULT_ATTRIBUTE_ICON_SVG;
}

/** City only: backend sends `address, city` (see AdService formatAd). */
const locationCity = computed(() => {
    const raw = props.ad.location?.trim();
    if (!raw) return '';
    const parts = raw.split(',').map((p) => p.trim()).filter(Boolean);
    if (parts.length === 0) return '';
    return parts[parts.length - 1];
});

const MAX_CITY_LEN = 12;

/** City label: max 12 characters, then ellipsis. */
const locationCityDisplay = computed(() => {
    const city = locationCity.value;
    if (!city) return '';
    if (city.length <= MAX_CITY_LEN) return city;
    return `${city.slice(0, MAX_CITY_LEN)}...`;
});

// Generate tags from category and location
const tags = computed(() => {
    const tagList: string[] = [];
    if (props.ad.category) {
        tagList.push(props.ad.category);
    }
    if (locationCity.value && props.ad.category) {
        tagList.push(`${props.ad.category} ${locationCity.value}`);
    }
    return tagList;
});
</script>

<template>
    <Link v-if="props.ad" :href="route('ad.details', { slug: props.ad.slug || String(props.ad.id) })"
        class="block bg-[#F5F8FC] rounded-lg p-5 transition border-gray-200">
        <!-- Header Section -->
        <div class=" mb-0 md:mb-4">
            <!-- Image Count Badge and Title -->
            <div class="flex items-center justify-between">
            <div class="flex items-center gap-3 ">

                <!-- Image Count Badge -->
                <div v-if="props.ad.imageCount > 0" class="relative shrink-0">
                    <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div
                        class="absolute -top-2 -right-2 w-5 h-5 mx-auto bgc-blue rounded-full flex items-center justify-center text-white text-xsmall font-medium">
                        {{ props.ad.imageCount }}
                    </div>
                </div>
                <div class="flex items-center gap-4 md:w-md lg:w-xs xl:w-xl ">
                    <!-- Title -->
                    <h3 class="text-normal md:text-large xxl:text-xlarge font-medium text-black-light line-clamp-1">
                        {{ props.ad.title }}
                    </h3>
                </div>
                </div>

                <!-- Location with Pink Icon (city only) -->
                <div v-if="locationCity" class="flex items-center gap-2">
                    <svg width="15" height="18" viewBox="0 0 15 18" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                            <linearGradient id="paint2_linear_450_1586" x1="5.8425" y1="6.41625" x2="7.795" y2="8.44625"
                                gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FDFDFD" />
                                <stop offset="1" stop-color="#FECBE6" />
                            </linearGradient>
                        </defs>
                    </svg>

                    <span
                        class="text-small  xxl:text-normal text-gray-light"
                        :title="locationCity.length > MAX_CITY_LEN ? locationCity : undefined"
                    >{{ locationCityDisplay }}</span>
                </div>
            </div>

            <!-- Price - Large Bold -->
            <div v-if="props.ad.price" class="mb-2 md:mb-4 ">
                <div class="text-large lg:text-xxlarge mt-2 md:mt-4 font-semibold text-blue">
                    {{ props.ad.price }}
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="mb-3 md:mb-4">
            <p class=" max-w-4xl text-nsmall md:text-small lg:text-small xxl:text-large text-black-light leading-relaxed line-clamp-3">
                {{ props.ad.description }}
            </p>
        </div>

        <!-- Attributes Row with Icons -->
        <div class="  mb-4">
            <div class="flex flex-wrap gap-x-6 gap-y-4  ">
                <div v-for="(attrData, key) in (props.ad.attributes || { fuel: 'Petrol', year: '2022', transmission: 'Automatic', mileage: '15,000 km', color: 'Blue', type: 'Sedan' })"
                    :key="key" class="flex items-center gap-1">
                    <!-- Icon (dynamic: custom SVG, built-in type, or default) -->
                    <div class="shrink-0 w-5 h-5 [&>svg]:h-full [&>svg]:w-full [&>svg]:max-h-6 [&>svg]:max-w-6 [&>svg]:text-[#445F77]">
                        <div class="h-full w-full" v-html="getAttributeIconSvg(key, attrData)" />
                    </div>

                    <!-- Value -->
                    <div>
                        <span class="text-xsmall md:text-normal lg:text-small xxl:text-large text-black-light">
                            {{ formatAttributeValue(
                                typeof attrData === 'object' && attrData !== null && 'value' in attrData
                                    ? attrData.value
                                    : attrData,
                                typeof attrData === 'object' && attrData !== null && 'type' in attrData
                                    ? attrData.type
                                    : undefined
                            ) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tags at Bottom -->
        <div v-if="tags.length > 0" class="flex flex-wrap justify-between pt-2 md:pt-4">
            <div class="space-x-2">
                <span v-for="(tag, index) in tags" :key="index"
                    class=" px-1 md:px-3 lg:px-3  py-1.5  bg-white text-gray-light text-xsmall md:text-small xxl:text-normal rounded-full">
                    {{ tag }}
                </span>
            </div>
            <!-- Star Icon -->
            <div class="flex items-center justify-end" @click.stop>
                <WishlistStarButton :ad-id="props.ad.id" :is-wishlisted="props.ad.is_wishlisted || false" size="md" />
            </div>
        </div>
    </Link>
</template>

<style scoped>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
