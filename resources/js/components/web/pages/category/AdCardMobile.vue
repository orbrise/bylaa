<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import WishlistStarButton from '@/components/web/WishlistStarButton.vue';
import { useRoute } from '@/composables/useRoute';
import { computed } from 'vue';

const { route } = useRoute();

interface Props {
    ad: FormattedAd;
}

const props = defineProps<Props>();

function formatAttributeName(key: string): string {
    return key
        .split('_')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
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

function getAttributeIcon(attributeKey: string): string {
    const key = attributeKey.toLowerCase();
    if (key.includes('fuel')) {
        return 'fuel';
    }
    if (key.includes('year') || key.includes('make')) {
        return 'calendar';
    }
    if (key.includes('transmission')) {
        return 'gear';
    }
    if (key.includes('body') || key.includes('type') || key.includes('model')) {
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

// Extract brand from title (e.g., "Mercedes-Benz C-Class..." -> "Mercedes")
const brandName = computed(() => {
    const title = props.ad.title || '';
    if (title.includes('Mercedes')) return 'Mercedes';
    if (title.includes('BMW')) return 'BMW';
    if (title.includes('Audi')) return 'Audi';
    if (title.includes('Toyota')) return 'Toyota';
    // Extract first word as brand
    const firstWord = title.split(' ')[0];
    return firstWord || 'Car';
});

// Get first 6 attributes for display
const displayAttributes = computed(() => {
    const attrs = props.ad.attributes || {};
    const entries = Object.entries(attrs).slice(0, 6);
    return entries.map(([key, value]) => ({
        key,
        label: formatAttributeName(key),
        value: formatAttributeValue(
            typeof value === 'object' && value !== null && 'value' in value ? value.value : value,
            typeof value === 'object' && value !== null && 'type' in value ? value.type : undefined
        ),
        icon: getAttributeIcon(key),
    }));
});

// Generate feature tags based on ad properties
const featureTags = computed(() => {
    const tags: Array<{ label: string; color: string; icon: string }> = [];
    
    // Check for premium package
    if (props.ad.simple_packages && props.ad.simple_packages.length > 0) {
        tags.push({ label: 'Premium', color: 'purple', icon: 'diamond' });
    }
    
    // Check for low mileage (assuming mileage < 100000)
    const mileage = props.ad.attributes?.mileage || props.ad.attributes?.mileage_km;
    if (mileage) {
        const mileageValue = typeof mileage === 'object' && 'value' in mileage 
            ? mileage.value 
            : mileage;
        const mileageNum = typeof mileageValue === 'string' 
            ? parseInt(mileageValue.replace(/[^\d]/g, '')) 
            : Number(mileageValue);
        if (mileageNum < 100000) {
            tags.push({ label: 'Low Mileage', color: 'green', icon: 'check' });
        }
    }
    
    // Verified tag (you can add logic based on your verification system)
    tags.push({ label: 'Verified', color: 'red', icon: 'check' });
    
    return tags.slice(0, 3); // Max 3 tags
});
</script>

<template>
    <div v-if="props.ad" class="md:hidden bg-white rounded-lg border border-gray-200 p-4 mb-4">
        <!-- Top Section: Image Badge, Brand, Icons, Heart -->
        <div class="flex items-start justify-between mb-3">
            <div class="flex items-center gap-3 flex-1">
                <!-- Image Count Badge -->
                <div v-if="props.ad.imageCount > 0" class="relative shrink-0">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center border border-blue-200">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>
                    <div
                        class="absolute -bottom-1 -right-1 w-5 h-5 bg-blue-600 rounded-full flex items-center justify-center text-white text-xsmall font-medium border-2 border-white">
                        {{ props.ad.imageCount }}
                    </div>
                </div>

                <!-- Brand Name -->
                <div class="flex-1">
                    <h3 class="text-normal font-medium text-black-light">{{ brandName }}</h3>
                </div>

                <!-- Colored Icons (Placeholder - adjust based on your data) -->
                <div class="flex items-center gap-1">
                    <div class="w-6 h-6 rounded-full bg-green-500"></div>
                    <div class="w-6 h-6 rounded-full bg-orange-500"></div>
                    <div class="w-6 h-6 rounded-full bg-purple-500 flex items-center justify-center">
                        <span class="text-white text-xsmall font-medium">C</span>
                    </div>
                </div>
            </div>

            <!-- Heart Icon (Wishlist) -->
            <div class="ml-2" @click.stop>
                <WishlistStarButton :ad-id="props.ad.id" :is-wishlisted="props.ad.is_wishlisted || false" size="sm" />
            </div>
        </div>

        <!-- Model Name -->
        <h4 class="text-normal font-medium text-black-light mb-2">{{ props.ad.title }}</h4>

        <!-- Location and Time -->
        <div class="flex items-center gap-4 mb-3 text-small text-gray-600">
            <div class="flex items-center gap-1">
                <svg width="12" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M6 0C2.68629 0 0 2.68629 0 6C0 10.5 6 14 6 14C6 14 12 10.5 12 6C12 2.68629 9.31371 0 6 0ZM6 8C4.89543 8 4 7.10457 4 6C4 4.89543 4.89543 4 6 4C7.10457 4 8 4.89543 8 6C8 7.10457 7.10457 8 6 8Z"
                        fill="#6B7280"
                    />
                </svg>
                <span>{{ locationCity || props.ad.location }}</span>
            </div>
            <div class="flex items-center gap-1">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M6 0C2.68629 0 0 2.68629 0 6C0 9.31371 2.68629 12 6 12C9.31371 12 12 9.31371 12 6C12 2.68629 9.31371 0 6 0ZM6.5 6V3H5.5V6.5H9V5.5H6.5V6Z"
                        fill="#6B7280"
                    />
                </svg>
                <span>{{ props.ad.postedDate || '2 days ago' }}</span>
            </div>
        </div>

        <!-- Price -->
        <div v-if="props.ad.price" class="mb-4">
            <div class="text-large font-semibold text-blue-600">{{ props.ad.price }}</div>
        </div>

        <!-- Attributes Grid -->
        <div class="grid grid-cols-2 gap-3 mb-4">
            <div v-for="attr in displayAttributes" :key="attr.key" class="flex items-center gap-2">
                <!-- Icon -->
                <div class="shrink-0">
                    <!-- Fuel Icon -->
                    <svg v-if="attr.icon === 'fuel'" width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M19.1152 5.17L19.1273 5.15778L14.6182 0.611111L13.3333 1.90667L15.8909 4.48556C14.7515 4.92556 13.9394 6.02556 13.9394 7.33333C13.9394 7.73459 14.0178 8.13193 14.1701 8.50264C14.3223 8.87336 14.5456 9.2102 14.8269 9.49394C15.3952 10.067 16.166 10.3889 16.9697 10.3889C17.4061 10.3889 17.8061 10.2911 18.1818 10.1322V18.9444C18.1818 19.2686 18.0541 19.5795 17.8268 19.8087C17.5995 20.0379 17.2912 20.1667 16.9697 20.1667C16.6482 20.1667 16.3399 20.0379 16.1126 19.8087C15.8853 19.5795 15.7576 19.2686 15.7576 18.9444V13.4444C15.7576 12.7961 15.5022 12.1744 15.0475 11.716C14.5929 11.2575 13.9763 11 13.3333 11H12.1212V2.44444C12.1212 1.79614 11.8658 1.17438 11.4112 0.715961C10.9565 0.257539 10.3399 0 9.69697 0H2.42424C1.78129 0 1.16468 0.257539 0.710044 0.715961C0.25541 1.17438 0 1.79614 0 2.44444V22H12.1212V12.8333H13.9394V18.9444C13.9394 19.7548 14.2587 20.532 14.8269 21.105C15.3952 21.6781 16.166 22 16.9697 22C17.3676 22 17.7617 21.921 18.1293 21.7674C18.497 21.6139 18.8311 21.3888 19.1124 21.105C19.3938 20.8213 19.617 20.4845 19.7693 20.1138C19.9216 19.743 20 19.3457 20 18.9444V7.33333C20 6.49 19.6606 5.72 19.1152 5.17ZM9.69697 12.8333V19.5556H2.42424V11H9.69697V12.8333ZM9.69697 8.55556H2.42424V2.44444H9.69697V8.55556ZM16.9697 8.55556C16.6482 8.55556 16.3399 8.42679 16.1126 8.19757C15.8853 7.96836 15.7576 7.65749 15.7576 7.33333C15.7576 7.00918 15.8853 6.6983 16.1126 6.46909C16.3399 6.23988 16.6482 6.11111 16.9697 6.11111C17.2912 6.11111 17.5995 6.23988 17.8268 6.46909C18.0541 6.6983 18.1818 7.00918 18.1818 7.33333C18.1818 7.65749 18.0541 7.96836 17.8268 8.19757C17.5995 8.42679 17.2912 8.55556 16.9697 8.55556Z"
                            fill="#445F77"
                        />
                    </svg>
                    <!-- Calendar Icon -->
                    <svg v-else-if="attr.icon === 'calendar'" width="16" height="16" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M18.7 2.2H16.5V1.1C16.5 0.808262 16.3841 0.528472 16.1778 0.322183C15.9715 0.115892 15.6917 0 15.4 0C15.1083 0 14.8285 0.115892 14.6222 0.322183C14.4159 0.528472 14.3 0.808262 14.3 1.1V2.2H7.7V1.1C7.7 0.808262 7.58411 0.528472 7.37782 0.322183C7.17153 0.115892 6.89174 0 6.6 0C6.30826 0 6.02847 0.115892 5.82218 0.322183C5.61589 0.528472 5.5 0.808262 5.5 1.1V2.2H3.3C2.42479 2.2 1.58542 2.54768 0.966548 3.16655C0.347678 3.78542 0 4.62479 0 5.5V18.7C0 19.5752 0.347678 20.4146 0.966548 21.0335C1.58542 21.6523 2.42479 22 3.3 22H18.7C19.5752 22 20.4146 21.6523 21.0335 21.0335C21.6523 20.4146 22 19.5752 22 18.7V5.5C22 4.62479 21.6523 3.78542 21.0335 3.16655C20.4146 2.54768 19.5752 2.2 18.7 2.2ZM19.8 18.7C19.8 18.9917 19.6841 19.2715 19.4778 19.4778C19.2715 19.6841 18.9917 19.8 18.7 19.8H3.3C3.00826 19.8 2.72847 19.6841 2.52218 19.4778C2.31589 19.2715 2.2 18.9917 2.2 18.7V11H19.8V18.7ZM19.8 8.8H2.2V5.5C2.2 5.20826 2.31589 4.92847 2.52218 4.72218C2.72847 4.51589 3.00826 4.4 3.3 4.4H5.5V5.5C5.5 5.79174 5.61589 6.07153 5.82218 6.27782C6.02847 6.48411 6.30826 6.6 6.6 6.6C6.89174 6.6 7.17153 6.48411 7.37782 6.27782C7.58411 6.07153 7.7 5.79174 7.7 5.5V4.4H14.3V5.5C14.3 5.79174 14.4159 6.07153 14.6222 6.27782C14.8285 6.48411 15.1083 6.6 15.4 6.6C15.6917 6.6 15.9715 6.48411 16.1778 6.27782C16.3841 6.07153 16.5 5.79174 16.5 5.5V4.4H18.7C18.9917 4.4 19.2715 4.51589 19.4778 4.72218C19.6841 4.92847 19.8 5.20826 19.8 5.5V8.8Z"
                            fill="#445F77"
                        />
                    </svg>
                    <!-- Gear Icon -->
                    <svg v-else-if="attr.icon === 'gear'" width="16" height="16" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 5V11H3M11 5V17M3 5V17" stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M21 3C21 3.53043 20.7893 4.03914 20.4142 4.41421C20.0391 4.78929 19.5304 5 19 5C18.4696 5 17.9609 4.78929 17.5858 4.41421C17.2107 4.03914 17 3.53043 17 3C17 2.46957 17.2107 1.96086 17.5858 1.58579C17.9609 1.21071 18.4696 1 19 1C19.5304 1 20.0391 1.21071 20.4142 1.58579C20.7893 1.96086 21 2.46957 21 3ZM13 3C13 3.53043 12.7893 4.03914 12.4142 4.41421C12.0391 4.78929 11.5304 5 11 5C10.4696 5 9.96086 4.78929 9.58579 4.41421C9.21071 4.03914 9 3.53043 9 3C9 2.46957 9.21071 1.96086 9.58579 1.58579C9.96086 1.21071 10.4696 1 11 1C11.5304 1 12.0391 1.21071 12.4142 1.58579C12.7893 1.96086 13 2.46957 13 3ZM5 3C5 3.53043 4.78929 4.03914 4.41421 4.41421C4.03914 4.78929 3.53043 5 3 5C2.46957 5 1.96086 4.78929 1.58579 4.41421C1.21071 4.03914 1 3.53043 1 3C1 2.46957 1.21071 1.96086 1.58579 1.58579C1.96086 1.21071 2.46957 1 3 1C3.53043 1 4.03914 1.21071 4.41421 1.58579C4.78929 1.96086 5 2.46957 5 3ZM13 19C13 19.5304 12.7893 20.0391 12.4142 20.4142C12.0391 20.7893 11.5304 21 11 21C10.4696 21 9.96086 20.7893 9.58579 20.4142C9.21071 20.0391 9 19.5304 9 19C9 18.4696 9.21071 17.9609 9.58579 17.5858C9.96086 17.2107 10.4696 17 11 17C11.5304 17 12.0391 17.2107 12.4142 17.5858C12.7893 17.9609 13 18.4696 13 19ZM5 19C5 19.5304 4.78929 20.0391 4.41421 20.4142C4.03914 20.7893 3.53043 21 3 21C2.46957 21 1.96086 20.7893 1.58579 20.4142C1.21071 20.0391 1 19.5304 1 19C1 18.4696 1.21071 17.9609 1.58579 17.5858C1.96086 17.2107 2.46957 17 3 17C3.53043 17 4.03914 17.2107 4.41421 17.5858C4.78929 17.9609 5 18.4696 5 19ZM19 21C19.5304 21 20.0391 20.7893 20.4142 20.4142C20.7893 20.0391 21 19.5304 21 19C21 18.4696 20.7893 17.9609 20.4142 17.5858C20.0391 17.2107 19.5304 17 19 17C18.4696 17 17.9609 17.2107 17.5858 17.5858C17.2107 17.9609 17 18.4696 17 19C17 19.5304 17.2107 20.0391 17.5858 20.4142C17.9609 20.7893 18.4696 21 19 21Z"
                            stroke="#445F77"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                    <!-- Car Icon -->
                    <svg v-else-if="attr.icon === 'car'" width="16" height="16" viewBox="0 0 27 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M22.25 13.5H24.75C25.5 13.5 26 13 26 12.25V8.5C26 7.375 25.125 6.375 24.125 6.125C21.875 5.5 18.5 4.75 18.5 4.75C18.5 4.75 16.875 3 15.75 1.875C15.125 1.375 14.375 1 13.5 1H4.75C4 1 3.375 1.5 3 2.125L1.25 5.75C1.08447 6.23278 1 6.73963 1 7.25V12.25C1 13 1.5 13.5 2.25 13.5H4.75"
                            stroke="#445F77"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M7.25 16C8.63071 16 9.75 14.8807 9.75 13.5C9.75 12.1193 8.63071 11 7.25 11C5.86929 11 4.75 12.1193 4.75 13.5C4.75 14.8807 5.86929 16 7.25 16Z"
                            stroke="#445F77"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                        <path d="M9.75 13.5H17.25" stroke="#445F77" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M19.75 16C21.1307 16 22.25 14.8807 22.25 13.5C22.25 12.1193 21.1307 11 19.75 11C18.3693 11 17.25 12.1193 17.25 13.5C17.25 14.8807 18.3693 16 19.75 16Z"
                            stroke="#445F77"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                    <!-- Palette Icon -->
                    <svg v-else-if="attr.icon === 'palette'" width="16" height="16" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M2.46154 1H6.84615C7.23378 1 7.60553 1.15398 7.87962 1.42807C8.15371 1.70217 8.30769 2.07391 8.30769 2.46154V16.3462C8.30769 17.3152 7.92274 18.2446 7.23751 18.9298C6.55228 19.615 5.62291 20 4.65385 20C4.17402 20 3.69888 19.9055 3.25558 19.7219C2.81227 19.5382 2.40948 19.2691 2.07019 18.9298C1.38496 18.2446 1 17.3152 1 16.3462V2.46154C1 2.07391 1.15398 1.70217 1.42807 1.42807C1.70217 1.15398 2.07391 1 2.46154 1Z"
                            stroke="#445F77"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M8.3052 7.57694L13.4206 2.43233C13.6944 2.16012 14.0649 2.00732 14.451 2.00732C14.8371 2.00732 15.2075 2.16012 15.4814 2.43233L18.5652 5.53079C18.8374 5.80463 18.9902 6.17506 18.9902 6.56118C18.9902 6.94729 18.8374 7.31772 18.5652 7.59156L7.23828 18.9331"
                            stroke="#445F77"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                    <!-- Gauge Icon -->
                    <svg v-else-if="attr.icon === 'gauge'" width="16" height="16" viewBox="0 0 27 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M13.3209 0C11.5209 0 9.80416 0.35834 8.23746 1.00668L8.22413 1.01168L8.21747 1.01502C4.97922 2.36601 2.40004 4.93322 1.034 8.16515L1.00733 8.21515C0.998446 8.23959 0.991779 8.26348 0.987334 8.28682C-0.326221 11.5076 -0.329212 15.1141 0.979001 18.337C0.985668 18.3703 0.995112 18.4026 1.00733 18.4337C1.02289 18.4659 1.03956 18.4964 1.05734 18.5253C1.20567 18.872 1.36067 19.2137 1.53568 19.5437L1.62901 19.6854C1.76076 19.8432 1.94623 19.9468 2.14975 19.9762C2.35327 20.0056 2.56048 19.9587 2.73151 19.8446C2.90255 19.7304 3.02533 19.5571 3.07626 19.3578C3.12718 19.1586 3.10265 18.9476 3.00737 18.7653L2.90237 18.5487L5.16908 17.607C5.27508 17.5688 5.37224 17.5094 5.45467 17.4326C5.53709 17.3558 5.60308 17.263 5.64863 17.1599C5.69419 17.0569 5.71837 16.9456 5.71971 16.8329C5.72104 16.7203 5.69952 16.6085 5.65642 16.5044C5.61333 16.4002 5.54957 16.3059 5.46899 16.2272C5.38841 16.1484 5.2927 16.0868 5.18763 16.046C5.08256 16.0053 4.97032 15.9863 4.8577 15.9902C4.74508 15.9941 4.63441 16.0208 4.5324 16.0686L2.24902 17.012C1.45209 14.6208 1.45326 12.0356 2.25236 9.64517L4.53573 10.5885C4.73909 10.6685 4.96572 10.6654 5.16682 10.5799C5.36791 10.4944 5.52737 10.3333 5.61086 10.1314C5.69435 9.92944 5.69518 9.70279 5.61317 9.50024C5.53116 9.2977 5.37287 9.13547 5.17241 9.0485L2.9057 8.10681C4.03316 5.85819 5.85717 4.03417 8.1058 2.90672L9.04748 5.19009C9.13445 5.39056 9.29668 5.54884 9.49923 5.63085C9.70177 5.71286 9.92842 5.71203 10.1304 5.62855C10.3323 5.54506 10.4934 5.38559 10.5789 5.1845C10.6644 4.98341 10.6675 4.75677 10.5875 4.55342L9.64582 2.27004C12.037 1.47443 14.6215 1.47443 17.0126 2.27004L16.0659 4.55342C15.9815 4.75764 15.9817 4.98703 16.0664 5.19114C16.1511 5.39524 16.3134 5.55734 16.5176 5.64177C16.6187 5.68357 16.7271 5.70505 16.8365 5.70498C16.9459 5.7049 17.0543 5.68328 17.1553 5.64134C17.3594 5.55663 17.5215 5.39431 17.606 5.19009L18.5527 2.90672C20.8058 4.04145 22.6347 5.87029 23.7694 8.12348L21.486 9.0735C21.381 9.11256 21.285 9.1724 21.2036 9.24944C21.1222 9.32648 21.0573 9.41914 21.0125 9.52187C20.9678 9.62459 20.9442 9.73529 20.9433 9.84733C20.9423 9.95937 20.9639 10.0705 21.0069 10.1739C21.0498 10.2774 21.1132 10.3712 21.1932 10.4496C21.2732 10.5281 21.3682 10.5896 21.4725 10.6305C21.5769 10.6713 21.6884 10.6908 21.8004 10.6876C21.9124 10.6844 22.0226 10.6586 22.1244 10.6119L24.4078 9.66351C24.9349 11.2524 25.114 12.9361 24.9328 14.6003L26.4828 15.5553C26.605 14.8375 26.6661 14.0986 26.6661 13.3386C26.6661 5.97178 20.6994 0.00500013 13.3326 0.00500013L13.3209 0Z"
                            fill="#445F77"
                        />
                        <path
                            d="M14.9016 10.3837C14.5148 10.1791 14.0913 10.0529 13.6556 10.0122C13.2199 9.97153 12.7805 10.0172 12.3624 10.1466C11.9444 10.2761 11.556 10.4867 11.2196 10.7665C10.8831 11.0463 10.6051 11.3897 10.4015 11.7771C10.1969 12.1639 10.0707 12.5873 10.03 13.023C9.98935 13.4587 10.035 13.8982 10.1645 14.3162C10.2939 14.7342 10.5045 15.1226 10.7843 15.4591C11.0641 15.7956 11.4075 16.0736 11.7949 16.2771C12.9566 16.8888 14.3116 16.7455 15.3116 16.0238L24.0618 19.9239C24.2553 20.0125 24.4755 20.0237 24.6771 19.9551C24.8787 19.8866 25.0463 19.7434 25.1457 19.5551C25.2451 19.3668 25.2686 19.1476 25.2115 18.9425C25.1543 18.7374 25.0209 18.562 24.8384 18.4522L16.6716 13.4187C16.6897 12.7964 16.5339 12.1813 16.2218 11.6426C15.9098 11.1038 15.4537 10.6627 14.9049 10.3687L14.9016 10.3837Z"
                            fill="#445F77"
                        />
                    </svg>
                    <!-- Default Info Icon -->
                    <svg v-else class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                <!-- Label and Value -->
                <div class="flex-1 min-w-0">
                    <span class="text-xsmall text-gray-600">{{ attr.label }}</span>
                    <span class="text-xsmall text-black-light block truncate">{{ attr.value }}</span>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <p class="text-small text-black-light leading-relaxed line-clamp-2">
                {{ props.ad.description }}
            </p>
        </div>

        <!-- Feature Tags -->
        <div v-if="featureTags.length > 0" class="flex flex-wrap gap-2 mb-4">
            <span
                v-for="tag in featureTags"
                :key="tag.label"
                class="px-3 py-1 text-xsmall rounded-full border flex items-center gap-1"
                :class="{
                    'border-purple-300 text-purple-600': tag.color === 'purple',
                    'border-green-500 text-green-600': tag.color === 'green',
                    'border-red-500 text-red-600': tag.color === 'red',
                }"
            >
                <svg v-if="tag.icon === 'diamond'" width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 0L8 4L12 6L8 8L6 12L4 8L0 6L4 4L6 0Z" fill="currentColor" />
                </svg>
                <svg v-else-if="tag.icon === 'check'" width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 3L4.5 8.5L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span>{{ tag.label }}</span>
            </span>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-3 pt-3 border-t border-gray-200">
            <Link
                :href="route('ad.details', { slug: props.ad.slug || String(props.ad.id) })"
                class="flex items-center gap-2 px-4 py-2 text-small text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors flex-1 justify-center"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                </svg>
                <span>Share</span>
            </Link>
            <Link
                :href="route('ad.details', { slug: props.ad.slug || String(props.ad.id) })"
                class="flex items-center gap-2 px-4 py-2 text-small text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors flex-1 justify-center"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>View Details</span>
            </Link>
        </div>
    </div>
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

