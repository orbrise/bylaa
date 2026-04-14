<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import { useRoute } from '@/composables/useRoute';
import { ref, computed } from 'vue';
import { asset } from '@/lib/utils';
import PostAdBanner from '../../PostAdBanner.vue';
import CategoryDescription from '../../CategoryDescription.vue';
import LastViewedAds from '../ad/LastViewedAds.vue';
interface AdCardDetailsProps {
    ad: FormattedAd;
    priorityLcp?: boolean;
}

const props = withDefaults(defineProps<AdCardDetailsProps>(), {
    priorityLcp: false,
});
const { route } = useRoute();

const currentImageIndex = ref(0);

// Get all images from ad
const allImages = computed(() => {
    const images: string[] = [];

    // Prefer role-specific detail variants from the full images array.
    if (props.ad.images && Array.isArray(props.ad.images)) {
        const ordered = [...props.ad.images].sort((a, b) => Number(b.is_primary) - Number(a.is_primary));
        ordered.forEach((img) => {
            const imageUrl = typeof img === 'string'
                ? img
                : (
                    img.detail_image_url ||
                    img.image_url ||
                    (img.detail_image_path
                        ? `/storage/${img.detail_image_path}`
                        : (img.image_path ? `/storage/${img.image_path}` : null))
                );

            if (imageUrl && !images.includes(imageUrl)) {
                images.push(imageUrl);
            }
        });
    }

    // Keep backward compatibility with old payloads that only provide ad.image.
    if (props.ad.image && !images.includes(props.ad.image)) {
        images.push(props.ad.image);
    }

    return images.length > 0 ? images : ['https://via.placeholder.com/600x400?text=No+Image'];
});

const nextImage = (e: Event) => {
    e.preventDefault();
    e.stopPropagation();
    currentImageIndex.value = (currentImageIndex.value + 1) % allImages.value.length;
};

const prevImage = (e: Event) => {
    e.preventDefault();
    e.stopPropagation();
    currentImageIndex.value = currentImageIndex.value === 0
        ? allImages.value.length - 1
        : currentImageIndex.value - 1;
};

const PLACEHOLDER_IMG = 'https://via.placeholder.com/600x400?text=No+Image';

function onSliderImgError(e: Event) {
    const target = e.target as HTMLImageElement;
    if (target) target.src = PLACEHOLDER_IMG;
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

/** Custom field icon from DB only (icon column). When set and looks like SVG, use it; else default. */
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
    <Link :href="route('ad.details', { slug: ad.slug || String(ad.id) })"
        class="block bg-white rounded-lg overflow-hidden   border-gray-200">
        <!-- Image gallery: blurred fill + sharp centered image (match stacked / carousel mock) -->
        <div
            class="relative h-96 w-full overflow-hidden rounded-t-lg bg-neutral-950 "
        >
            <!-- Background: full-bleed blur (left/right strips stay equal width on every card) -->
            <img
                :src="allImages[currentImageIndex]"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 h-full w-full scale-110 object-cover object-center  blur-lg"
                :loading="priorityLcp && currentImageIndex === 0 ? 'eager' : 'lazy'"
                @error="onSliderImgError"
            />
            <!-- Foreground: exactly 80% width; 10% + 10% blur only if the sharp img fills this box (use cover, not contain — contain left empty side space inside 80% that looked like extra blur). -->
            <div class="relative z-[1] flex h-full w-full items-center justify-center">
                <div class="relative h-full w-4/6 min-w-0 overflow-hidden">
                    <img
                        :src="allImages[currentImageIndex]"
                        :alt="ad.title || 'Ad Image'"
                        class="h-full w-full object-cover object-center transition-opacity duration-300"
                        :loading="priorityLcp && currentImageIndex === 0 ? 'eager' : 'lazy'"
                        :fetchpriority="priorityLcp && currentImageIndex === 0 ? 'high' : 'low'"
                        width="600"
                        height="400"
                        @error="onSliderImgError"
                    />
                </div>
            </div>

            <!-- Navigation -->
            <button
                v-if="allImages.length > 1"
                type="button"
                aria-label="Previous image"
                class="absolute left-3 top-1/2 z-10 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-black/60 text-white backdrop-blur-[2px] transition-colors hover:bg-black/75"
                @click="prevImage"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <button
                v-if="allImages.length > 1"
                type="button"
                aria-label="Next image"
                class="absolute right-3 top-1/2 z-10 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-black/60 text-white backdrop-blur-[2px] transition-colors hover:bg-black/75"
                @click="nextImage"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <!-- Counter: pill, bottom-right -->
            <div
                v-if="allImages.length > 1"
                class="absolute bottom-3 right-3 z-10 rounded-full bg-black px-2.5 py-1 text-xs font-semibold tabular-nums text-white"
            >
                {{ currentImageIndex + 1 }}/{{ allImages.length }}
            </div>
        </div>

        <!-- Content Section (Bottom) -->
        <div class=" bgc-grey-light px-6 py-4 space-y-2 ">
            <div class="flex justify-between items-center ">
                <!-- Title -->
                <h3 class="text-normal md:text-large xxl:text-2xlarge uppercase font-medium text-black-light line-clamp-1 md:w-md lg:w-xs xl:w-2xl">
                    {{ ad.title }}
                </h3>

                <!-- Location with Pink Icon (city only) -->
                <div v-if="locationCity" class="flex items-center gap-2">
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
                            <radialGradient id="paint0_radial_481_142" cx="0" cy="0" r="1"
                                gradientUnits="userSpaceOnUse"
                                gradientTransform="translate(6.9625 13.3325) rotate(-10.024) scale(11.9684 4.9956)">
                                <stop stop-color="#7B7BFF" />
                                <stop offset="0.502" stop-color="#A3A3FF" />
                                <stop offset="1" stop-color="#CEB0FF" />
                            </radialGradient>
                            <linearGradient id="paint1_linear_481_142" x1="-1.48375" y1="-4.10625" x2="8.71125"
                                y2="12.1687" gradientUnits="userSpaceOnUse">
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

                    <span
                        class="text-small md:text-normal text-gray-light"
                        :title="locationCity.length > MAX_CITY_LEN ? locationCity : undefined"
                    >{{ locationCityDisplay }}</span>
                </div>
            </div>
            <!-- Price - Large Blue Bold -->
            <div v-if="ad.price" class="mb-3 ">
                <div class="text-large md:text-xxlarge font-semibold text-blue">
                    {{ ad.price }}
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <p class=" max-w-4xl text-nsmall md:text-small lg:text-nsmall xxl:text-normal text-black-light leading-relaxed line-clamp-2">
                    {{ ad.description }}
                </p>
            </div>

            <!-- Attributes Row: icons from custom field (database) -->
            <div v-if="ad.attributes && Object.keys(ad.attributes).length > 0" class="mb-4">
                <div class="flex flex-wrap gap-x-6 gap-y-4 lg:h-16 xl:h-16 line-clamp-2 ">
                    <div v-for="(attrData, key) in ad.attributes" :key="key" class="flex items-center gap-1">
                        <div class="shrink-0 w-5 h-5 [&>svg]:w-full [&>svg]:h-full [&>svg]:text-[#445F77]" v-html="getAttributeIconSvg(key, attrData)" />

                        <!-- Value -->
                        <div>
                            <span class="text-small xxl:text-nlarge text-black-light">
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
            <div v-if="tags.length > 0" class="flex flex-wrap gap-x-4 pt-4">
                <span v-for="(tag, index) in tags" :key="index"
                    class="px-4 py-1.5 bg-white text-gray-light text-nsmall xxl:text-normal rounded-full">
                    {{ tag }}
                </span>
            </div>
        </div>
    </Link>
    <!-- <div class="py-4">
        <PostAdBanner />
    </div> -->

    <!-- Divider -->
    <div class="  border-t border-gray-200 "></div>


</template>

<style scoped>
.line-clamp-4 {
    display: -webkit-box;
    -webkit-line-clamp: 4;
    line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
