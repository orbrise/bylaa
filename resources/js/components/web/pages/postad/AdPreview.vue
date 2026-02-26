<script setup lang="ts">
import { computed, ref } from 'vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection();

interface CustomField {
    id: number;
    name: string;
    slug: string;
    type: string;
    options?: string[];
    is_required: boolean;
    help_text?: string;
}

interface PreviewData {
    title: string;
    categoryPath: string;
    description: string;
    uploadedImages: Array<{ path: string; url: string; name: string }>;
    price: string;
    phoneNumber: string;
    website: string;
    condition: string;
    canShip: boolean;
    shippingCost: string;
    address: string;
    city: string;
    postalCode: string;
    attributes: Record<string, any>;
    customFields: CustomField[];
}

interface Props {
    previewData: PreviewData;
}

const props = defineProps<Props>();

// Current image index for slider
const currentImageIndex = ref(0);

// Touch swipe state
const touchStartX = ref(0);
const touchStartY = ref(0);
const touchEndX = ref(0);
const touchEndY = ref(0);
const isDragging = ref(false);
const dragOffset = ref(0);

// Get all images
const images = computed(() => {
    return props.previewData.uploadedImages || [];
});

// Get total image count
const totalImages = computed(() => {
    return images.value.length;
});

// Calculate transform offset for slider
const sliderTransform = computed(() => {
    const baseOffset = -currentImageIndex.value * 100;
    const dragOffsetPercent = isDragging.value ? (dragOffset.value / (typeof window !== 'undefined' ? window.innerWidth : 1)) * 100 : 0;
    return baseOffset + dragOffsetPercent;
});

// Touch event handlers
const handleTouchStart = (e: TouchEvent) => {
    touchStartX.value = e.touches[0].clientX;
    touchStartY.value = e.touches[0].clientY;
    isDragging.value = true;
    dragOffset.value = 0;
};

const handleTouchMove = (e: TouchEvent) => {
    if (!isDragging.value) return;

    const currentX = e.touches[0].clientX;
    const currentY = e.touches[0].clientY;

    const deltaX = currentX - touchStartX.value;
    const deltaY = currentY - touchStartY.value;

    // Only allow horizontal swiping
    if (Math.abs(deltaX) > Math.abs(deltaY)) {
        e.preventDefault();
        dragOffset.value = deltaX;
    }
};

const handleTouchEnd = (e: TouchEvent) => {
    if (!isDragging.value) return;

    touchEndX.value = e.changedTouches[0].clientX;
    touchEndY.value = e.changedTouches[0].clientY;

    const deltaX = touchEndX.value - touchStartX.value;
    const swipeThreshold = 50; // Minimum distance for a swipe

    if (Math.abs(deltaX) > swipeThreshold) {
        if (deltaX > 0 && currentImageIndex.value > 0) {
            // Swipe right - go to previous image
            currentImageIndex.value--;
        } else if (deltaX < 0 && currentImageIndex.value < totalImages.value - 1) {
            // Swipe left - go to next image
            currentImageIndex.value++;
        }
    }

    isDragging.value = false;
    dragOffset.value = 0;
};

// Format price with AED prefix
const formattedPrice = computed(() => {
    if (!props.previewData.price) return '';
    const price = props.previewData.price.trim();
    return price.startsWith('AED') ? price : `AED ${price}`;
});

// Format full address
const fullAddress = computed(() => {
    const parts = [];
    if (props.previewData.address) parts.push(props.previewData.address);
    if (props.previewData.city) parts.push(props.previewData.city);
    return parts.join(', ') || '';
});

// Format phone number
const formattedPhone = computed(() => {
    return props.previewData.phoneNumber || '';
});

// Get details from attributes and custom fields
const detailsList = computed(() => {
    const details: Array<{ label: string; value: string }> = [];

    if (!props.previewData.customFields || !props.previewData.attributes) {
        return details;
    }

    // Map custom fields to their values
    props.previewData.customFields.forEach((field) => {
        const value = props.previewData.attributes[field.slug];

        if (value !== null && value !== undefined && value !== '') {
            let displayValue = '';

            if (field.type === 'boolean' || field.type === 'checkbox') {
                if (value === true) {
                    displayValue = 'Yes';
                } else {
                    return; // Skip false values
                }
            } else {
                displayValue = String(value);
            }

            details.push({
                label: field.name,
                value: displayValue
            });
        }
    });

    return details;
});
</script>

<template>
    <div v-if="isMobile" class="w-full bg-white rounded-lg border border-gray-normal overflow-hidden">
        <!-- Image Slider -->
        <div class="relative w-full aspect-[4/3] bg-gray-100 overflow-hidden">
            <!-- Image Container with Swipe Support -->
            <div
                class="relative w-full h-full flex"
                :class="{ 'transition-transform duration-300 ease-out': !isDragging }"
                :style="{ transform: `translateX(${sliderTransform}%)` }"
                @touchstart="handleTouchStart"
                @touchmove="handleTouchMove"
                @touchend="handleTouchEnd"
            >
                <!-- Images -->
                <div
                    v-for="(image, index) in images"
                    :key="index"
                    class="min-w-full h-full  relative overflow-hidden "
                >
                    <img
                        :src="image.url"
                        :alt="previewData.title || 'Ad image'"
                        class="w-full h-full  object-center bg-cover "
                    />
                </div>

                <!-- Placeholder when no images -->
                <div v-if="images.length === 0" class="min-w-full h-full flex items-center justify-center bg-gray-200">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>

            <!-- Image Counter -->
            <div v-if="totalImages > 0"
                class="absolute bottom-2 right-2 bg-gray-800 bg-opacity-75 text-white text-xs px-2 py-1 rounded">
                {{ currentImageIndex + 1 }}/{{ totalImages }}
            </div>
        </div>

        <!-- Content Section -->
        <div class="p-4 space-y-5">
            <!-- Title and Price -->
            <div class="space-y-2">
                <h1 class="text-nlarge font-medium text-black-dark leading-tight">
                    {{ previewData.title || 'Untitled Ad' }}
                </h1>

                <p class="text-large font-medium text-blue">
                    {{ formattedPrice }}
                </p>

                <!-- Category Tag -->
                <span v-if="previewData.categoryPath"
                    class="bg-gray-100 text-black-light text-xsmall px-2 py-1 rounded-sm">
                    {{ previewData.categoryPath }}
                </span>
            </div>

            <!-- Description Section -->
            <div v-if="previewData.description" class="space-y-2">
                <h2 class="text-normal font-medium text-black-dark">Description</h2>
                <p class=" mb-3 text-small text-gray-500 leading-relaxed">
                    {{ previewData.description }}
                </p>
            </div>

            <!-- Details Section -->
            <div v-if="detailsList.length > 0 || previewData.condition" class="space-y-6">
                <h2 class="text-base font-medium text-black-dark">Details</h2>
                <div class="grid grid-cols-3  gap-4">
                    <!-- Condition -->
                    <div v-if="previewData.condition" class="flex flex-col">
                        <span class="text-xs text-gray-500 uppercase mb-0.5">Condition</span>
                        <span class="text-sm text-gray-900 font-medium">{{ previewData.condition }}</span>
                    </div>

                    <!-- Custom Fields Details -->
                    <div v-for="detail in detailsList" :key="detail.label" class="flex flex-col">
                        <span class="text-xs text-gray-500 uppercase mb-0.5">{{ detail.label }}</span>
                        <span class="text-sm text-black-dark">{{ detail.value }}</span>
                    </div>
                </div>
            </div>

            <!-- Location and Contact -->
            <div class="space-y-3 pt-4 border-t border-gray-normal">
                <!-- Location -->
                <div v-if="fullAddress" class="flex items-center gap-2">
                    <svg width="11" height="13" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M4.80029 0.800293C5.86097 0.800396 6.87837 1.2212 7.62842 1.97119C8.37856 2.72134 8.80029 3.73943 8.80029 4.80029C8.80013 6.43269 7.78685 7.98668 6.70459 9.17041C6.17054 9.75452 5.63503 10.2321 5.23291 10.563C5.06015 10.7051 4.91087 10.8176 4.79932 10.9019C4.68782 10.8177 4.53912 10.7049 4.3667 10.563C3.96458 10.2321 3.42907 9.75452 2.89502 9.17041C1.8128 7.98669 0.800454 6.43265 0.800293 4.80029C0.800293 3.73943 1.22105 2.72134 1.97119 1.97119C2.72134 1.22105 3.73943 0.800293 4.80029 0.800293ZM4.80029 2.74951C4.2566 2.74951 3.73455 2.96565 3.3501 3.3501C2.96565 3.73455 2.74951 4.2566 2.74951 4.80029C2.74962 5.3438 2.9658 5.86516 3.3501 6.24951C3.73455 6.63396 4.2566 6.8501 4.80029 6.8501C5.34385 6.84999 5.86515 6.63387 6.24951 6.24951C6.63387 5.86515 6.84999 5.34385 6.8501 4.80029C6.8501 4.2566 6.63396 3.73455 6.24951 3.3501C5.86516 2.9658 5.3438 2.74962 4.80029 2.74951Z"
                            stroke="#FF7262" stroke-width="0.8" />
                        <path
                            d="M9.1999 4.7999C9.1999 8.3749 4.7999 11.3999 4.7999 11.3999C4.7999 11.3999 0.399902 8.3749 0.399902 4.7999C0.399902 3.63295 0.863473 2.51379 1.68863 1.68863C2.51379 0.863473 3.63295 0.399902 4.7999 0.399902C5.96686 0.399902 7.08601 0.863473 7.91117 1.68863C8.73633 2.51379 9.1999 3.63295 9.1999 4.7999Z"
                            stroke="#FF7262" stroke-width="0.8" />
                        <path
                            d="M6.4499 4.7999C6.4499 5.23751 6.27606 5.65719 5.96663 5.96663C5.65719 6.27606 5.23751 6.4499 4.7999 6.4499C4.3623 6.4499 3.94261 6.27606 3.63318 5.96663C3.32374 5.65719 3.1499 5.23751 3.1499 4.7999C3.1499 4.3623 3.32374 3.94261 3.63318 3.63318C3.94261 3.32374 4.3623 3.1499 4.7999 3.1499C5.23751 3.1499 5.65719 3.32374 5.96663 3.63318C6.27606 3.94261 6.4499 4.3623 6.4499 4.7999Z"
                            stroke="#FF7262" stroke-width="0.8" />
                    </svg>

                    <span class="text-sm text-gray-700">{{ fullAddress }}</span>
                </div>

                <!-- Phone -->
                <div v-if="formattedPhone" class="flex items-center gap-2">
                    <svg width="13" height="13" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M3.07134 7.12935C2.02513 6.08111 1.22055 4.81696 0.713875 3.42532C0.435124 2.66447 0.690524 1.8287 1.26359 1.25563L1.61823 0.901475C1.71358 0.80594 1.82683 0.730145 1.9515 0.678431C2.07617 0.626717 2.20982 0.600098 2.34479 0.600098C2.47976 0.600098 2.6134 0.626717 2.73808 0.678431C2.86275 0.730145 2.976 0.80594 3.07134 0.901475L3.90175 1.73189C3.99729 1.82723 4.07308 1.94048 4.1248 2.06515C4.17651 2.18983 4.20313 2.32347 4.20313 2.45844C4.20313 2.59342 4.17651 2.72706 4.1248 2.85173C4.07308 2.97641 3.99729 3.08965 3.90175 3.185L3.69743 3.38932C3.61565 3.47108 3.55077 3.56816 3.50651 3.675C3.46225 3.78185 3.43947 3.89636 3.43947 4.01201C3.43947 4.12766 3.46225 4.24217 3.50651 4.34901C3.55077 4.45586 3.61565 4.55293 3.69743 4.6347L5.5655 6.50326C5.64727 6.58504 5.74435 6.64992 5.85119 6.69418C5.95803 6.73844 6.07255 6.76122 6.18819 6.76122C6.30384 6.76122 6.41836 6.73844 6.5252 6.69418C6.63204 6.64992 6.72912 6.58504 6.81088 6.50326L7.01569 6.29894C7.11103 6.2034 7.22428 6.12761 7.34895 6.07589C7.47362 6.02418 7.60727 5.99756 7.74224 5.99756C7.87721 5.99756 8.01086 6.02418 8.13553 6.07589C8.2602 6.12761 8.37345 6.2034 8.46879 6.29894L9.29921 7.12935C9.39474 7.2247 9.47054 7.33794 9.52225 7.46262C9.57397 7.58729 9.60059 7.72093 9.60059 7.85591C9.60059 7.99088 9.57397 8.12452 9.52225 8.2492C9.47054 8.37387 9.39474 8.48712 9.29921 8.58246L8.94505 8.93661C8.37198 9.51017 7.53622 9.76557 6.77537 9.48682C5.38373 8.98015 4.11958 8.17557 3.07134 7.12935Z"
                            stroke="#17B782" stroke-width="1.2" stroke-linejoin="round" />
                    </svg>

                    <span class="text-sm text-gray-700">{{ formattedPhone }}</span>
                </div>
            </div>
        </div>
    </div>
</template>
