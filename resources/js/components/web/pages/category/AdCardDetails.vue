<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import { useRoute } from '@/composables/useRoute';
import { ref, computed } from 'vue';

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
    <Link
        :href="route('ad.details', { slug: ad.slug || String(ad.id) })"
        class="block bg-white rounded-lg overflow-hidden hover:shadow-xl transition-shadow border border-gray-200"
    >
        <!-- Image Slider Section (Top) -->
        <div class="relative w-full h-80 bg-gray-200 overflow-hidden">
            <!-- Image Container -->
            <div class="relative w-full h-full">
                <img
                    :src="allImages[currentImageIndex]"
                    :alt="ad.title || 'Ad Image'"
                    class="w-full h-full object-cover transition-opacity duration-300"
                    @error="(e) => { const target = e.target as HTMLImageElement; if (target) target.src = 'https://via.placeholder.com/600x400?text=No+Image'; }"
                />
                
                <!-- Navigation Arrows -->
                <button
                    v-if="allImages.length > 1"
                    @click="prevImage"
                    class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-70 hover:bg-opacity-90 text-white w-10 h-10 rounded-full flex items-center justify-center transition-opacity z-10"
                >
                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 19l-7-7 7-7"
                        />
                    </svg>
                </button>

                <button
                    v-if="allImages.length > 1"
                    @click="nextImage"
                    class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-70 hover:bg-opacity-90 text-white w-10 h-10 rounded-full flex items-center justify-center transition-opacity z-10"
                >
                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 5l7 7-7 7"
                        />
                    </svg>
                </button>

                <!-- Image Counter -->
                <div
                    v-if="allImages.length > 1"
                    class="absolute bottom-3 right-3 bg-black bg-opacity-80 text-white text-sm px-3 py-1.5 rounded-md font-medium"
                >
                    {{ currentImageIndex + 1 }}/{{ allImages.length }}
                </div>
            </div>
        </div>

        <!-- Content Section (Bottom) -->
        <div class="p-6 bg-[#F5F8FC]">
            <!-- Title -->
            <h3 class="text-xl font-bold text-gray-900 mb-2">
                {{ ad.title }}
            </h3>

            <!-- Location with Pink Icon -->
            <div class="flex items-center gap-2 mb-3">
                <svg
                    class="w-5 h-5 text-pink-500"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                >
                    <path
                        fill-rule="evenodd"
                        d="M5.05 2.636a7 7 0 119.9 9.9L10 17.485l-4.95-4.95a7 7 0 010-9.9zM10 9a2 2 0 100-4 2 2 0 000 4z"
                        clip-rule="evenodd"
                    />
                </svg>
                <span class="text-gray-600">{{ locationCity || ad.location }}</span>
            </div>

            <!-- Price - Large Blue Bold -->
            <div v-if="ad.price" class="mb-4">
                <div class="text-3xl font-bold text-[#3771C8]">
                    {{ ad.price }}
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <p class="text-sm text-gray-700 leading-relaxed line-clamp-4">
                    {{ ad.description }}
                </p>
            </div>

            <!-- Attributes Row with Icons -->
            <div v-if="ad.attributes && Object.keys(ad.attributes).length > 0" class="mb-4">
                <div class="flex flex-wrap gap-4">
                    <div
                        v-for="(attrData, key) in ad.attributes"
                        :key="key"
                        class="flex items-center gap-2"
                    >
                        <!-- Icon -->
                        <div class="shrink-0">
                            <svg
                                v-if="getAttributeIcon(key) === 'fuel'"
                                class="w-5 h-5 text-gray-700"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"
                                />
                            </svg>
                            <svg
                                v-else-if="getAttributeIcon(key) === 'calendar'"
                                class="w-5 h-5 text-gray-700"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                />
                            </svg>
                            <svg
                                v-else-if="getAttributeIcon(key) === 'gear'"
                                class="w-5 h-5 text-gray-700"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                />
                            </svg>
                            <svg
                                v-else-if="getAttributeIcon(key) === 'car'"
                                class="w-5 h-5 text-gray-700"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"
                                />
                            </svg>
                            <svg
                                v-else-if="getAttributeIcon(key) === 'palette'"
                                class="w-5 h-5 text-gray-700"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"
                                />
                            </svg>
                            <svg
                                v-else-if="getAttributeIcon(key) === 'gauge'"
                                class="w-5 h-5 text-gray-700"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                                />
                            </svg>
                            <svg
                                v-else
                                class="w-5 h-5 text-gray-700"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </div>

                        <!-- Value -->
                        <div>
                            <span class="text-sm text-gray-700">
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
            <div v-if="tags.length > 0" class="flex flex-wrap gap-2 pt-4 border-t border-gray-200">
                <span
                    v-for="(tag, index) in tags"
                    :key="index"
                    class="px-3 py-1 bg-gray-100 text-gray-700 text-sm font-medium rounded-full"
                >
                    {{ tag }}
                </span>
            </div>
        </div>
    </Link>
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
