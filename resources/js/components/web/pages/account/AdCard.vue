<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import type { FormattedAd } from '@/types';

interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
}

interface Props {
    ad: FormattedAd;
    showPackages?: boolean;
    packages?: SimplePackage[];
}

const props = withDefaults(defineProps<Props>(), {
    showPackages: false,
    packages: () => [],
});

const showDetails = ref(false);

// Fallback colors if ribbon_color is not available
const fallbackColors = [
    '#f97316', // orange-500
    '#60a5fa', // blue-400
    '#a855f7', // purple-500
    '#4ade80', // green-400
];

const getPackageBorderColor = (pkg: SimplePackage, index: number): string => {
    return pkg.ribbon_color || fallbackColors[index % fallbackColors.length];
};

const getPackageButtonStyle = (pkg: SimplePackage, index: number) => {
    const borderColor = getPackageBorderColor(pkg, index);
    return {
        borderColor: borderColor,
    };
};

const getPackageIconStyle = (pkg: SimplePackage, index: number) => {
    const backgroundColor = getPackageBorderColor(pkg, index);
    return {
        backgroundColor: backgroundColor,
        color: '#ffffff', // White icon color
    };
};

const handlePackageClick = (pkg: SimplePackage) => {
    // Navigate to packages page with the ad ID
    window.location.href = `/packages?adId=${props.ad.id}&package=${pkg.slug}`;
};
</script>

<template>
    <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Image Section -->
            <div class="relative shrink-0">
                <div class="w-full lg:w-48 h-48 bg-gray-100 rounded-lg overflow-hidden">
                    <img
                        :src="ad.image"
                        :alt="ad.title"
                        class="w-full h-full object-cover"
                        onerror="this.src='https://via.placeholder.com/200'"
                    />
                </div>
                <!-- Image Count Badge -->
                <div
                    class="absolute bottom-2 right-2 bg-gray-800 bg-opacity-75 text-white text-xs px-2 py-1 rounded-full flex items-center space-x-1"
                >
                    <svg
                        class="w-4 h-4"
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
                    <span>{{ ad.imageCount }}</span>
                </div>
            </div>

            <!-- Content Section -->
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between mb-2">
                    <Link
                        :href="`/ad/${ad.slug || ad.id}`"
                        class="text-xl font-bold text-gray-900 hover:text-blue-600 transition-colors"
                    >
                        {{ ad.title }}
                    </Link>
                    <button
                        @click="showDetails = !showDetails"
                        class="text-blue-600 hover:text-blue-700 font-medium flex items-center space-x-1 shrink-0 ml-4"
                    >
                        <span>Details</span>
                        <svg
                            class="w-4 h-4 transition-transform"
                            :class="{ 'rotate-180': showDetails }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7"
                            />
                        </svg>
                    </button>
                </div>

                <p class="text-gray-600 mb-3 line-clamp-2">
                    {{ ad.description }}
                </p>

                <div class="space-y-2 mb-4">
                    <div class="text-sm text-gray-600">
                        Category: {{ ad.category }}
                    </div>
                    <div class="flex items-center space-x-1 text-sm text-gray-600">
                        <svg
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                            />
                        </svg>
                        <span>{{ ad.location }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 mb-4">
                    <span
                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium"
                    >
                        Visibility: {{ ad.visibility }}
                    </span>
                    <span
                        class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium"
                    >
                        Status: {{ ad.status }}
                    </span>
                </div>

                <!-- Statistics -->
                <div class="flex items-center space-x-6 pt-4 border-t border-gray-200">
                    <div class="flex items-center space-x-2 text-gray-600">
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
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                            />
                        </svg>
                        <span class="text-sm">{{ ad.views }}</span>
                    </div>
                    <div class="flex items-center space-x-2 text-gray-600">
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
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                            />
                        </svg>
                        <span class="text-sm">{{ ad.messages }}</span>
                    </div>
                    <div class="flex items-center space-x-2 text-gray-600">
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
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                            />
                        </svg>
                        <span class="text-sm">{{ ad.favorites }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Premium Features Banner -->
        <div v-if="showPackages" class="mt-6 relative overflow-hidden rounded-xl" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);">
            <!-- Floating Icons (Top Right) -->
            <div v-if="packages.length > 0" class="absolute top-3 right-3 flex items-center gap-2">
                <div
                    v-for="(pkg, index) in packages.slice(0, 5)"
                    :key="`floating-${pkg.id}`"
                    class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center"
                >
                    <div 
                        v-if="pkg.icon" 
                        class="w-4 h-4 text-white flex items-center justify-center [&>svg]:w-full [&>svg]:h-full [&>svg]:fill-white [&>svg]:stroke-white"
                        v-html="pkg.icon"
                    ></div>
                    <svg 
                        v-else 
                        class="w-4 h-4 text-white" 
                        fill="none" 
                        stroke="currentColor" 
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                </div>
            </div>

            <!-- Content -->
            <div class="relative p-6">
                <!-- Header -->
                <div class="mb-3 flex items-center gap-2">
                    <h3 class="text-xl font-bold text-white">Get more views</h3>
                    <div class="flex h-5 w-5 items-center justify-center rounded-full bg-white/20">
                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                
                <!-- Subtitle -->
                <p class="mb-4 text-sm text-white/90">
                    Add a Premium Feature to stand out in the search results!
                </p>

                <!-- Feature Buttons -->
                <div v-if="packages.length > 0" class="flex flex-wrap gap-3">
                    <button
                        v-for="(pkg, index) in packages"
                        :key="pkg.id"
                        class="group flex items-center gap-2 rounded-lg border-2 bg-white px-4 py-2.5 transition-all hover:bg-gray-50"
                        :style="getPackageButtonStyle(pkg, index)"
                        @click="handlePackageClick(pkg)"
                    >
                        <!-- Icon from package data or fallback SVG -->
                        <div 
                            v-if="pkg.icon" 
                            class="h-8 w-8 rounded flex items-center justify-center [&>svg]:w-5 [&>svg]:h-5 [&>svg]:fill-white [&>svg]:stroke-white"
                            :style="getPackageIconStyle(pkg, index)"
                            v-html="pkg.icon"
                        ></div>
                        <div 
                            v-else 
                            class="h-8 w-8 rounded flex items-center justify-center"
                            :style="getPackageIconStyle(pkg, index)"
                        >
                            <svg 
                                class="h-5 w-5" 
                                fill="none" 
                                stroke="white" 
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">{{ pkg.title }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

