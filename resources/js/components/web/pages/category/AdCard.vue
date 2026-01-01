<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import WishlistButton from '@/components/web/WishlistButton.vue';
import { useRoute } from '@/composables/useRoute';
import { computed } from 'vue';
import { asset } from '@/lib/utils';

const { route } = useRoute();

interface Props {
    ad: FormattedAd;
    isWishlisted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isWishlisted: false,
});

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
        class="block bg-[#F5F8FC] rounded-lg p-6 hover:shadow-lg transition-shadow border border-gray-200"
    >
        <!-- Header Section -->
        <div class="mb-4">
            <!-- Image Count Badge and Title -->
            <div class="flex items-start gap-3 mb-2">
                <!-- Image Count Badge -->
                <div
                    v-if="ad.imageCount > 0"
                    class="relative shrink-0"
                >
                    <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                        <svg
                            class="w-6 h-6 text-gray-500"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>
                    </div>
                    <div class="absolute -top-1 -right-1 w-5 h-5 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                        {{ ad.imageCount }}
                    </div>
                </div>
              <div class="flex items-center gap-4">
                  <!-- Title -->
                  <h3 class="text-xl semi-bold text-slate-600 flex-1">
                      {{ ad.title }}
                  </h3>
              </div>

              <!-- Location with Pink Icon -->
              <div class="flex items-center gap-2 mb-3">
                  <img class="h-6" :src="asset('web/images/location.png')" >
                  <span class="text-gray-600">{{ locationCity || ad.location }}</span>
              </div>
              </div>

            <!-- Price - Large Bold -->
            <div v-if="ad.price" class="mb-4">
                <div class="text-2xl mt-4 font-bold text-blue-500">
                    {{ ad.price }}
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <p class="text-lg font-medium text-slate-600 leading-relaxed line-clamp-3">
                {{ ad.description }}
            </p>
        </div>

        <!-- Attributes Row with Icons -->
        <div class="mb-4">
                <div class="flex flex-wrap gap-x-16 gap-y-4  ">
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
        <div v-if="tags.length > 0" class="flex flex-wrap gap-2 pt-4">
            <span
                v-for="(tag, index) in tags"
                :key="index"
                class="px-6 py-2 bg-white text-gray-700 text-sm font-medium rounded-full"
            >
                {{ tag }}
            </span>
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
