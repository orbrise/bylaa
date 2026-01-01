<script setup lang="ts">
import type { AdDetails } from '@/types';
import WishlistButton from '@/components/web/WishlistButton.vue';
import { computed } from 'vue';
import { asset } from '@/lib/utils';

interface Props {
    ad: AdDetails;
    isWishlisted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isWishlisted: false,
});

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
    <div class=" py-6 bg-white">
        <!-- Title -->
        <h1 class="text-xlarge font-semibold text-slate-700 mb-3">
            {{ ad.title }}
        </h1>
        <!-- Price - Large Blue Bold -->
        <div v-if="ad.price" class="mb-3">
            <div class="text-2xlarge font-bold text-[#3771C8]">
                {{ ad.price }}
            </div>
        </div>
        <!-- Location with Pink Icon -->
        <div class="flex flex-col md:flex-row md:justify-between   items-center  mb-4 " >
            <!-- Left side - Location -->
            <div class="flex items-center gap-3">
                <img :src="asset('web/images/location.png')"/>
                <span class=" font-medium text-large text-slate-600">{{ locationCity || ad.location }}</span>
                 <button class="px-7 md:px-4  py-1  text-slate-600 text-normal font-medium">
                    Posted: {{ formatDate(ad.created_at) }}
                </button>
            </div>

            <!-- Right side - Posted, Save, Share buttons -->
            <div class="flex items-center mr-12 md:mr-0 ">

                <button class="px-2 text-gray-700 flex items-center gap-2">
                    <!-- Save icon (bookmark) -->
                    <img :src="asset('web/images/star.png')"/>
                    <p class="font-medium text-normal text-slate-600 ">Save</p>
                </button>
                <button class="px-20  md:px-6   text-gray-700 flex items-center gap-2">
                    <img :src="asset('web/images/share.png')"/>
                    <p class="font-medium text-normal text-slate-600 ">Share</p>
                </button>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 mb-6"></div>



        <!-- Description Section -->
        <div class="mb-6">
            <h3 class="text-xlarge font-semibold text-slate-700 mb-8">Description</h3>
            <p class="text-gray-700 font-medium text-large leading-relaxed whitespace-pre-line mb-4">
                {{ ad.description }}
            </p>
            <div v-if="ad.attributes && ad.attributes.mileage" class="text-gray-700 mb-2">
                Mileage: {{ formatAttributeValue(ad.attributes.mileage) }} kms
            </div>
            <div class="text-gray-700 mb-2">
                GCC Specs
            </div>
            <div class="mt-4">
                <p class="text-slate-600">Call / Whatsapp us:</p>
                <p class="text-slate-600">+971528542444</p>
                <p class="text-slate-600">+971529340555</p>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 mb-6"></div>


        <!-- Highlights Section -->
        <div v-if="ad.attributes && Object.keys(ad.attributes).length > 0" class="mb-8">
            <h3 class="text-xlarge font-semibold text-slate-700 mb-8">Highlights</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-x-6 gap-y-8">
                <div
                    v-for="(attrData, key) in getHighlightAttributes()"
                    :key="key"
                    class="flex items-center gap-3"
                >
                    <!-- Icon -->
                    <div class="flex-shrink-0">
                        <img
                            v-if="getAttributeIcon(key) === 'fuel'"
                            class="w-6 h-6 text-gray-700"
                            :src="asset('web/images/fuel.png')"
                        />
                        <img
                            v-else-if="getAttributeIcon(key) === 'calendar'"
                            class="w-6 h-6 text-gray-700"
                            :src="asset('web/images/calender.png')"
                        />
                        <img
                            v-else-if="getAttributeIcon(key) === 'gear'"
                            class="w-6 h-6 text-gray-700"
                            :src="asset('web/images/transmission.png')"
                        />
                        <!-- Car/Minivan Icon -->
                        <svg
                            v-else-if="getAttributeIcon(key) === 'car'"
                            class="w-6 h-6 text-gray-700"
                            fill="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"
                            />
                        </svg>
                        <svg
                            v-else-if="getAttributeIcon(key) === 'palette'"
                            class="w-6 h-6 text-gray-400"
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
                        <img
                            v-else-if="getAttributeIcon(key) === 'gauge'"
                            class="w-5 h-5 text-gray-700"
                            :src="asset('web/images/milage.png')"
                        />
                        <img
                            v-else
                            class="w-6 h-6 text-gray-700"
                            :src="asset('web/images/CAR.png')"
                            />
                    </div>

                    <!-- Value -->
                    <div class="flex-1">
                        <div class="text-normal font-medium text-slate-400">
                            {{ formatAttributeName(key) }}
                        </div>
                        <div class="text-normal font-medium text-slate-600">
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
        <div class="border-t border-gray-200 mb-6"></div>

        <!-- More details Section -->
        <div v-if="ad.attributes && Object.keys(getMoreDetailsAttributes()).length > 0" class="mb-10">
            <h3 class="text-xlarge font-semibold text-slate-700 mb-8">More details</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
                <div
                    v-for="(attrData, key) in getMoreDetailsAttributes()"
                    :key="key"
                    class="flex items-center gap-3"
                >
                    <!-- Icon -->
                    <div class="flex-shrink-0">
                        <svg
                            v-if="getAttributeIcon(key) === 'fuel'"
                            class="w-6 h-6 text-gray-700"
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
                            class="w-6 h-6 text-gray-700"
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
                            class="w-6 h-6 text-gray-700"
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
                        <!-- Car/Minivan Icon -->
                        <svg
                            v-else-if="getAttributeIcon(key) === 'car'"
                            class="w-6 h-6 text-gray-700"
                            fill="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"
                            />
                        </svg>
                        <svg
                            v-else-if="getAttributeIcon(key) === 'palette'"
                            class="w-6 h-6 text-gray-700"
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
                            class="w-6 h-6 text-gray-700"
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
                            class="w-6 h-6 text-gray-700"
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
                    <div class="flex-1">
                        <div class="text-normal font-medium text-slate-400">
                            {{ formatAttributeName(key) }}
                        </div>
                        <div class="text-large font-medium text-slate-600">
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
        <div class="flex items-center justify-between pt-4">
            <div class="text-large font-medium text-slate-600">
                Ad ID: {{ ad.id || 'N/A' }}
            </div>
            <div class="flex items-center gap-20">
                <button class="text-large font-medium text-slate-600 flex items-center gap-1">
                    <img class="h-5" :src="asset('assets/web/images/flag.png')" />
                    Flag
                </button>
                <button class="text-normal font-medium text-slate-600  flex items-center gap-1">
                    <img class="h-5" :src="asset('assets/web/images/block.png')" />
                    Block ad
                </button>
            </div>
        </div>
        <!-- Divider -->
        <div class="border-t border-gray-200 mt-4"></div>

        <!-- Related Searches Section -->
        <div class="mt-6 mb-8">
            <h3 class="text-xlarge font-semibold text-slate-700 mb-6">Related Searches</h3>
            <div class="flex flex-wrap gap-3">
                <button
                    v-for="search in relatedSearches"
                    :key="search"
                    class="flex items-center gap-2 px-4 py-2 bg-gray-200 rounded-4xl text-normal font-medium text-slate-600 hover:bg-gray-50 hover:border-gray-400 transition-colors"
                >
                    <img class="w-4 h-4" :src="asset('assets/web/images/Search.png')" />
                    {{ search }}
                </button>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 mt-4"></div>

    </div>
</template>
