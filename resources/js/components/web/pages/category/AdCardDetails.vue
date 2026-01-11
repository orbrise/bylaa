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
}

const props = defineProps<AdCardDetailsProps>();
const { route } = useRoute();

const currentImageIndex = ref(0);

// Get all images from ad
const allImages = computed(() => {
    const images: string[] = [];

    // Add primary image if available
    if (props.ad.image) {
        images.push(props.ad.image);
    }

    // Add other images from images array
    if (props.ad.images && Array.isArray(props.ad.images)) {
        props.ad.images.forEach((img) => {
            const imageUrl = typeof img === 'string'
                ? img
                : (img.image_url || (img.image_path ? `/storage/${img.image_path}` : null));

            if (imageUrl && !images.includes(imageUrl)) {
                images.push(imageUrl);
            }
        });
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
    if (key.includes('body') || key.includes('type')) {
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
    if (locationCity.value && props.ad.category) {
        tagList.push(`${props.ad.category} ${locationCity.value}`);
    }
    return tagList;
});
</script>

<template>
    <Link :href="route('ad.details', { slug: ad.slug || String(ad.id) })"
        class="block bg-white rounded-lg overflow-hidden hover:shadow-xl transition-shadow border border-gray-200">
        <!-- Image Slider Section (Top) -->
        <div class="relative w-full h-80 bg-gray-200 overflow-hidden">
            <!-- Image Container -->
            <div class="relative w-full h-full">
                <img :src="allImages[currentImageIndex]" :alt="ad.title || 'Ad Image'"
                    class="w-full h-full object-cover transition-opacity duration-300"
                    @error="(e) => { const target = e.target as HTMLImageElement; if (target) target.src = 'https://via.placeholder.com/600x400?text=No+Image'; }" />

                <!-- Navigation Arrows -->
                <button v-if="allImages.length > 1" @click="prevImage"
                    class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-70 hover:bg-opacity-90 text-white w-10 h-10 rounded-full flex items-center justify-center transition-opacity z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <button v-if="allImages.length > 1" @click="nextImage"
                    class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-70 hover:bg-opacity-90 text-white w-10 h-10 rounded-full flex items-center justify-center transition-opacity z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <!-- Image Counter -->
                <div v-if="allImages.length > 1"
                    class="absolute bottom-3 right-3 bg-black bg-opacity-80 text-white text-sm px-3 py-1.5 rounded-md font-medium">
                    {{ currentImageIndex + 1 }}/{{ allImages.length }}
                </div>
            </div>
        </div>

        <!-- Content Section (Bottom) -->

        <div class="p-6 bg-[#F5F8FC]">
            <div class="flex gap-6 items-center m-auto">
                <!-- Title -->
                <h3 class="text-normal md:text-large font-medium text-black-light">
                    {{ ad.title }}
                </h3>

                <!-- Location with Pink Icon -->
                <div class="flex items-center gap-2">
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

                    <span class="text-small md:text-normal  text-gray-light">{{ locationCity || ad.location }}</span>
                </div>
            </div>

            <!-- Price - Large Blue Bold -->
            <div v-if="ad.price" class="mb-4">
                <div class="text-large md:text-xlarge font-semibold text-blue">
                    {{ ad.price }}
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <p class="text-nsmall md:text-small lg:text-nsmall text-black-light leading-relaxed line-clamp-4">
                    {{ ad.description }}
                </p>
            </div>

            <!-- Attributes Row with Icons -->
            <div class="mb-4">
                <div class="flex flex-wrap gap-x-6 gap-y-4">
                    <div v-for="(attrData, key) in (ad.attributes || { fuel: 'Petrol', year: '2022', transmission: 'Automatic', mileage: '15,000 km', color: 'Blue', type: 'Sedan' })"
                        :key="key" class="flex items-center gap-1">
                        <!-- Icon -->
                        <div class="shrink-0">
                            <!-- Fuel Icon -->
                            <svg v-if="getAttributeIcon(key) === 'fuel'" width="16" height="16" viewBox="0 0 20 20"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M19.1152 5.17L19.1273 5.15778L14.6182 0.611111L13.3333 1.90667L15.8909 4.48556C14.7515 4.92556 13.9394 6.02556 13.9394 7.33333C13.9394 7.73459 14.0178 8.13193 14.1701 8.50264C14.3223 8.87336 14.5456 9.2102 14.8269 9.49394C15.3952 10.067 16.166 10.3889 16.9697 10.3889C17.4061 10.3889 17.8061 10.2911 18.1818 10.1322V18.9444C18.1818 19.2686 18.0541 19.5795 17.8268 19.8087C17.5995 20.0379 17.2912 20.1667 16.9697 20.1667C16.6482 20.1667 16.3399 20.0379 16.1126 19.8087C15.8853 19.5795 15.7576 19.2686 15.7576 18.9444V13.4444C15.7576 12.7961 15.5022 12.1744 15.0475 11.716C14.5929 11.2575 13.9763 11 13.3333 11H12.1212V2.44444C12.1212 1.79614 11.8658 1.17438 11.4112 0.715961C10.9565 0.257539 10.3399 0 9.69697 0H2.42424C1.78129 0 1.16468 0.257539 0.710044 0.715961C0.25541 1.17438 0 1.79614 0 2.44444V22H12.1212V12.8333H13.9394V18.9444C13.9394 19.7548 14.2587 20.532 14.8269 21.105C15.3952 21.6781 16.166 22 16.9697 22C17.3676 22 17.7617 21.921 18.1293 21.7674C18.497 21.6139 18.8311 21.3888 19.1124 21.105C19.3938 20.8213 19.617 20.4845 19.7693 20.1138C19.9216 19.743 20 19.3457 20 18.9444V7.33333C20 6.49 19.6606 5.72 19.1152 5.17ZM9.69697 12.8333V19.5556H2.42424V11H9.69697V12.8333ZM9.69697 8.55556H2.42424V2.44444H9.69697V8.55556ZM16.9697 8.55556C16.6482 8.55556 16.3399 8.42679 16.1126 8.19757C15.8853 7.96836 15.7576 7.65749 15.7576 7.33333C15.7576 7.00918 15.8853 6.6983 16.1126 6.46909C16.3399 6.23988 16.6482 6.11111 16.9697 6.11111C17.2912 6.11111 17.5995 6.23988 17.8268 6.46909C18.0541 6.6983 18.1818 7.00918 18.1818 7.33333C18.1818 7.65749 18.0541 7.96836 17.8268 8.19757C17.5995 8.42679 17.2912 8.55556 16.9697 8.55556Z"
                                    fill="#445F77" />
                            </svg>
                            <!-- Calendar Icon -->
                            <svg v-else-if="getAttributeIcon(key) === 'calendar'" width="16" height="16"
                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M18.7 2.2H16.5V1.1C16.5 0.808262 16.3841 0.528472 16.1778 0.322183C15.9715 0.115892 15.6917 0 15.4 0C15.1083 0 14.8285 0.115892 14.6222 0.322183C14.4159 0.528472 14.3 0.808262 14.3 1.1V2.2H7.7V1.1C7.7 0.808262 7.58411 0.528472 7.37782 0.322183C7.17153 0.115892 6.89174 0 6.6 0C6.30826 0 6.02847 0.115892 5.82218 0.322183C5.61589 0.528472 5.5 0.808262 5.5 1.1V2.2H3.3C2.42479 2.2 1.58542 2.54768 0.966548 3.16655C0.347678 3.78542 0 4.62479 0 5.5V18.7C0 19.5752 0.347678 20.4146 0.966548 21.0335C1.58542 21.6523 2.42479 22 3.3 22H18.7C19.5752 22 20.4146 21.6523 21.0335 21.0335C21.6523 20.4146 22 19.5752 22 18.7V5.5C22 4.62479 21.6523 3.78542 21.0335 3.16655C20.4146 2.54768 19.5752 2.2 18.7 2.2ZM19.8 18.7C19.8 18.9917 19.6841 19.2715 19.4778 19.4778C19.2715 19.6841 18.9917 19.8 18.7 19.8H3.3C3.00826 19.8 2.72847 19.6841 2.52218 19.4778C2.31589 19.2715 2.2 18.9917 2.2 18.7V11H19.8V18.7ZM19.8 8.8H2.2V5.5C2.2 5.20826 2.31589 4.92847 2.52218 4.72218C2.72847 4.51589 3.00826 4.4 3.3 4.4H5.5V5.5C5.5 5.79174 5.61589 6.07153 5.82218 6.27782C6.02847 6.48411 6.30826 6.6 6.6 6.6C6.89174 6.6 7.17153 6.48411 7.37782 6.27782C7.58411 6.07153 7.7 5.79174 7.7 5.5V4.4H14.3V5.5C14.3 5.79174 14.4159 6.07153 14.6222 6.27782C14.8285 6.48411 15.1083 6.6 15.4 6.6C15.6917 6.6 15.9715 6.48411 16.1778 6.27782C16.3841 6.07153 16.5 5.79174 16.5 5.5V4.4H18.7C18.9917 4.4 19.2715 4.51589 19.4778 4.72218C19.6841 4.92847 19.8 5.20826 19.8 5.5V8.8Z"
                                    fill="#445F77" />
                            </svg>
                            <!-- Gear Icon -->
                            <svg v-else-if="getAttributeIcon(key) === 'gear'" width="16" height="16" viewBox="0 0 22 22"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 5V11H3M11 5V17M3 5V17" stroke="#445F77" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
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
                            <svg v-else-if="getAttributeIcon(key) === 'palette'" width="18" height="18"
                                viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                            <svg v-else-if="getAttributeIcon(key) === 'gauge'" width="25" height="18"
                                viewBox="0 0 27 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M13.3209 0C11.5209 0 9.80416 0.35834 8.23746 1.00668L8.22413 1.01168L8.21747 1.01502C4.97922 2.36601 2.40004 4.93322 1.034 8.16515L1.00733 8.21515C0.998446 8.23959 0.991779 8.26348 0.987334 8.28682C-0.326221 11.5076 -0.329212 15.1141 0.979001 18.337C0.985668 18.3703 0.995112 18.4026 1.00733 18.4337C1.02289 18.4659 1.03956 18.4964 1.05734 18.5253C1.20567 18.872 1.36067 19.2137 1.53568 19.5437L1.62901 19.6854C1.76076 19.8432 1.94623 19.9468 2.14975 19.9762C2.35327 20.0056 2.56048 19.9587 2.73151 19.8446C2.90255 19.7304 3.02533 19.5571 3.07626 19.3578C3.12718 19.1586 3.10265 18.9476 3.00737 18.7653L2.90237 18.5487L5.16908 17.607C5.27508 17.5688 5.37224 17.5094 5.45467 17.4326C5.53709 17.3558 5.60308 17.263 5.64863 17.1599C5.69419 17.0569 5.71837 16.9456 5.71971 16.8329C5.72104 16.7203 5.69952 16.6085 5.65642 16.5044C5.61333 16.4002 5.54957 16.3059 5.46899 16.2272C5.38841 16.1484 5.2927 16.0868 5.18763 16.046C5.08256 16.0053 4.97032 15.9863 4.8577 15.9902C4.74508 15.9941 4.63441 16.0208 4.5324 16.0686L2.24902 17.012C1.45209 14.6208 1.45326 12.0356 2.25236 9.64517L4.53573 10.5885C4.73909 10.6685 4.96572 10.6654 5.16682 10.5799C5.36791 10.4944 5.52737 10.3333 5.61086 10.1314C5.69435 9.92944 5.69518 9.70279 5.61317 9.50024C5.53116 9.2977 5.37287 9.13547 5.17241 9.0485L2.9057 8.10681C4.03316 5.85819 5.85717 4.03417 8.1058 2.90672L9.04748 5.19009C9.13445 5.39056 9.29668 5.54884 9.49923 5.63085C9.70177 5.71286 9.92842 5.71203 10.1304 5.62855C10.3323 5.54506 10.4934 5.38559 10.5789 5.1845C10.6644 4.98341 10.6675 4.75677 10.5875 4.55342L9.64582 2.27004C12.037 1.47443 14.6215 1.47443 17.0126 2.27004L16.0659 4.55342C15.9815 4.75764 15.9817 4.98703 16.0664 5.19114C16.1511 5.39524 16.3134 5.55734 16.5176 5.64177C16.6187 5.68357 16.7271 5.70505 16.8365 5.70498C16.9459 5.7049 17.0543 5.68328 17.1553 5.64134C17.3594 5.55663 17.5215 5.39431 17.606 5.19009L18.5527 2.90672C20.8058 4.04145 22.6347 5.87029 23.7694 8.12348L21.486 9.0735C21.381 9.11256 21.285 9.1724 21.2036 9.24944C21.1222 9.32648 21.0573 9.41914 21.0125 9.52187C20.9678 9.62459 20.9442 9.73529 20.9433 9.84733C20.9423 9.95937 20.9639 10.0705 21.0069 10.1739C21.0498 10.2774 21.1132 10.3712 21.1932 10.4496C21.2732 10.5281 21.3682 10.5896 21.4725 10.6305C21.5769 10.6713 21.6884 10.6908 21.8004 10.6876C21.9124 10.6844 22.0226 10.6586 22.1244 10.6119L24.4078 9.66351C24.9349 11.2524 25.114 12.9361 24.9328 14.6003L26.4828 15.5553C26.605 14.8375 26.6661 14.0986 26.6661 13.3386C26.6661 5.97178 20.6994 0.00500013 13.3326 0.00500013L13.3209 0Z"
                                    fill="#445F77" />
                                <path
                                    d="M14.9016 10.3837C14.5148 10.1791 14.0913 10.0529 13.6556 10.0122C13.2199 9.97153 12.7805 10.0172 12.3624 10.1466C11.9444 10.2761 11.556 10.4867 11.2196 10.7665C10.8831 11.0463 10.6051 11.3897 10.4015 11.7771C10.1969 12.1639 10.0707 12.5873 10.03 13.023C9.98935 13.4587 10.035 13.8982 10.1645 14.3162C10.2939 14.7342 10.5045 15.1226 10.7843 15.4591C11.0641 15.7956 11.4075 16.0736 11.7949 16.2771C12.9566 16.8888 14.3116 16.7455 15.3116 16.0238L24.0618 19.9239C24.2553 20.0125 24.4755 20.0237 24.6771 19.9551C24.8787 19.8866 25.0463 19.7434 25.1457 19.5551C25.2451 19.3668 25.2686 19.1476 25.2115 18.9425C25.1543 18.7374 25.0209 18.562 24.8384 18.4522L16.6716 13.4187C16.6897 12.7964 16.5339 12.1813 16.2218 11.6426C15.9098 11.1038 15.4537 10.6627 14.9049 10.3687L14.9016 10.3837Z"
                                    fill="#445F77" />
                            </svg>
                            <svg v-else class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <!-- Value -->
                        <div>
                            <span class="text-small text-black-light">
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
            <div v-if="tags.length > 0" class="flex flex-wrap justify-between pt-4 ">
                <div class="space-x-4">
                    <span v-for="(tag, index) in tags" :key="index"
                        class="px-4 py-1.5 bg-white text-gray-light text-nsmall  rounded-full">

                        {{ tag }}
                    </span>
                </div>
                <!-- Star Icon -->
                <div class="flex items-center justify-end">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="12" fill="#E7E7E7" />
                        <path
                            d="M11.9997 15.2152L9.09126 16.8969C8.96278 16.9753 8.82845 17.009 8.68829 16.9977C8.54812 16.9865 8.42548 16.9417 8.32035 16.8632C8.21523 16.7847 8.13347 16.6868 8.07506 16.5693C8.01666 16.4518 8.00498 16.3199 8.04002 16.1738L8.81093 12.9955L6.23539 10.8599C6.11859 10.759 6.0457 10.6439 6.01673 10.5148C5.98777 10.3856 5.99641 10.2596 6.04266 10.1368C6.08892 10.0139 6.159 9.913 6.25291 9.83408C6.34682 9.75515 6.47531 9.70471 6.63837 9.68273L10.0374 9.39686L11.3514 6.40359C11.4098 6.26906 11.5005 6.16816 11.6234 6.1009C11.7462 6.03363 11.8717 6 11.9997 6C12.1277 6 12.2532 6.03363 12.376 6.1009C12.4989 6.16816 12.5896 6.26906 12.648 6.40359L13.962 9.39686L17.361 9.68273C17.5246 9.70515 17.653 9.7556 17.7465 9.83408C17.8399 9.91255 17.91 10.0135 17.9567 10.1368C18.0035 10.2601 18.0123 10.3863 17.9834 10.5155C17.9544 10.6446 17.8813 10.7594 17.764 10.8599L15.1885 12.9955L15.9594 16.1738C15.9944 16.3195 15.9827 16.4513 15.9243 16.5693C15.8659 16.6872 15.7842 16.7852 15.679 16.8632C15.5739 16.9412 15.4513 16.9861 15.3111 16.9977C15.1709 17.0094 15.0366 16.9758 14.9081 16.8969L11.9997 15.2152Z"
                            fill="#A7B6C3" />
                    </svg>
                </div>
            </div>
        </div>
    </Link>
    <PostAdBanner />

    <!-- Divider -->
    <div class="border-t border-gray-200 "></div>

    <!-- Post Free Ad Button -->
    <div class="justify-center items-center pt-6 w-60 mx-auto mb-15">
        <Link :href="route('post')"
            class=" bg-gray-100 border rounded-md border-gray-600/50 text-black-light font-medium text-small items-center gap-2 px-4 flex justify-center py-2">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M0 3.27273C0 2.40475 0.344804 1.57231 0.95856 0.95856C1.57231 0.344804 2.40475 0 3.27273 0H15.6364C16.5043 0 17.3368 0.344804 17.9505 0.95856C18.5643 1.57231 18.9091 2.40475 18.9091 3.27273V9.66691C18.3709 9.18469 17.7565 8.79494 17.0909 8.51346V3.27273C17.0909 2.88696 16.9377 2.51699 16.6649 2.24421C16.3921 1.97143 16.0221 1.81818 15.6364 1.81818H3.27273C2.88696 1.81818 2.51699 1.97143 2.24421 2.24421C1.97143 2.51699 1.81818 2.88696 1.81818 3.27273V15.6364C1.81818 16.0221 1.97143 16.3921 2.24421 16.6649C2.51699 16.9377 2.88696 17.0909 3.27273 17.0909H8.51346C8.79494 17.7565 9.18469 18.3709 9.66691 18.9091H3.27273C2.40475 18.9091 1.57231 18.5643 0.95856 17.9505C0.344804 17.3368 0 16.5043 0 15.6364V3.27273ZM14.5455 20C15.9921 20 17.3795 19.4253 18.4024 18.4024C19.4253 17.3795 20 15.9921 20 14.5455C20 13.0988 19.4253 11.7114 18.4024 10.6885C17.3795 9.66558 15.9921 9.09091 14.5455 9.09091C13.0988 9.09091 11.7114 9.66558 10.6885 10.6885C9.66558 11.7114 9.09091 13.0988 9.09091 14.5455C9.09091 15.9921 9.66558 17.3795 10.6885 18.4024C11.7114 19.4253 13.0988 20 14.5455 20ZM15.2727 11.0909V13.8182H18C18.1447 13.8182 18.2834 13.8756 18.3857 13.9779C18.488 14.0802 18.5455 14.219 18.5455 14.3636C18.5455 14.5083 18.488 14.647 18.3857 14.7493C18.2834 14.8516 18.1447 14.9091 18 14.9091H15.2727V17.6364C15.2727 17.781 15.2153 17.9198 15.113 18.0221C15.0107 18.1244 14.8719 18.1818 14.7273 18.1818C14.5826 18.1818 14.4439 18.1244 14.3416 18.0221C14.2393 17.9198 14.1818 17.781 14.1818 17.6364V14.9091H11.4545C11.3099 14.9091 11.1711 14.8516 11.0689 14.7493C10.9666 14.647 10.9091 14.5083 10.9091 14.3636C10.9091 14.219 10.9666 14.0802 11.0689 13.9779C11.1711 13.8756 11.3099 13.8182 11.4545 13.8182H14.1818V11.0909C14.1818 10.9462 14.2393 10.8075 14.3416 10.7052C14.4439 10.6029 14.5826 10.5455 14.7273 10.5455C14.8719 10.5455 15.0107 10.6029 15.113 10.7052C15.2153 10.8075 15.2727 10.9462 15.2727 11.0909Z"
                    fill="#445F77" />
            </svg>

            Post Free Ad
        </Link>
    </div>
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
