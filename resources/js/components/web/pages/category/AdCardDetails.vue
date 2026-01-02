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
            <div class="flex gap-6 items-center m-auto">
                <!-- Title -->
                <h3 class="text-xl font-semibold text-slate-600 mb-2">
                    {{ ad.title }}
                </h3>

                <!-- Location with Pink Icon -->
                <div class="flex items-center gap-2 mb-3">
                    <img class="h-6" :src="asset('web/images/location.png')" >
                    <span class="text-gray-600">{{ locationCity || ad.location }}</span>
                </div>
            </div>

            <!-- Price - Large Blue Bold -->
            <div v-if="ad.price" class="mb-4">
                <div class="text-2xl font-bold text-blue-500">
                    {{ ad.price }}
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <p class="text-lg font-medium text-slate-600 leading-relaxed line-clamp-4">
                    {{ ad.description }}
                </p>
            </div>

            <!-- Attributes Row with Icons -->
            <div class="mb-4">
                <div class="flex flex-wrap gap-x-16 gap-y-4">
                    <div
                        v-for="(attrData, key) in (ad.attributes || { fuel: 'Petrol', year: '2022', transmission: 'Automatic', mileage: '15,000 km', color: 'Blue', type: 'Sedan' })"
                        :key="key"
                        class="flex items-center gap-2"
                    >
                        <!-- Icon -->
                        <div class="shrink-0">
                            <img
                                v-if="getAttributeIcon(key) === 'fuel'"
                                :src="asset('web/images/fuel.png')"
                            >
                            <img
                                v-else-if="getAttributeIcon(key) === 'calendar'"
                                :src="asset('web/images/calender.png')"
                            >
                            <img
                                v-else-if="getAttributeIcon(key) === 'gear'"
                                :src="asset('web/images/transmission.png')"
                            >
                            <img
                                v-else-if="getAttributeIcon(key) === 'car'"
                                :src="asset('web/images/type.png')"
                            >
                            <img
                                v-else-if="getAttributeIcon(key) === 'palette'"
                                :src="asset('web/images/Color.png')"
                            >
                            <img
                                v-else-if="getAttributeIcon(key) === 'gauge'"
                                :src="asset('web/images/mileage.png')"
                            >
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
                            <span class="text-lg font-medium text-slate-600">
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
            <div v-if="tags.length > 0" class="flex flex-wrap gap-4 pt-4 ">
                <span
                    v-for="(tag, index) in tags"
                    :key="index"

                    class="px-3 py-1 bg-gray-100 text-gray-700 text-md font-medium rounded-full"
                >
                    {{ tag }}
                </span>
            </div>
        </div>
    </Link>
    <PostAdBanner/>

    <!-- Divider -->
        <div class="border-t border-gray-200 "></div>

    <!-- Post Free Ad Button -->
         <div class="justify-center items-center pt-6 w-60 mx-auto mb-15">
             <Link
                 :href="route('post')"
                 class=" bg-gray-100 border rounded-md border-gray-600/50 text-slate-600 font-semibold text-xlarge items-center gap-2 px-6 flex justify-center py-3"
             >
                  <img class="h-5" :src="asset('web/images/post.png')" >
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
