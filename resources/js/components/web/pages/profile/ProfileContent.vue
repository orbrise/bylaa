<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const activeTab = ref<'profile' | 'favourites' | 'reviews'>('profile');

// Mock ads data - replace with actual data from backend
const ads = ref([
    {
        id: 1,
        title: 'Iphone Airpod pro',
        description:
            'Powered by the Apple-designed H2 chip, AirPods Pro 3 feature a completely redesigned acoustic architecture that brings breathtaking, all-around-you audio to everything you listen to — from your pump-up playlist to your weekly FaceTime call with family.',
        location: 'Boma',
        image: 'https://via.placeholder.com/150x150?text=AirPods',
        imageCount: 2,
        price: '₹300',
    },
    {
        id: 2,
        title: 'MacBook Pro 16 inch',
        description:
            'Latest MacBook Pro with M3 chip, 16GB RAM, and 512GB SSD. Perfect for professional work.',
        location: 'Mumbai',
        image: 'https://via.placeholder.com/150x150?text=MacBook',
        imageCount: 5,
        price: '₹1,50,000',
    },
    {
        id: 3,
        title: 'iPhone 15 Pro Max',
        description:
            'Brand new iPhone 15 Pro Max with 256GB storage. Unopened box with warranty.',
        location: 'Delhi',
        image: 'https://via.placeholder.com/150x150?text=iPhone',
        imageCount: 3,
        price: '₹1,20,000',
    },
]);
</script>

<template>
    <div>
        <!-- Tabs Navigation -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="flex space-x-8">
                <button
                    @click="activeTab = 'profile'"
                    class="py-4 px-1 border-b-2 font-medium text-sm transition-colors"
                    :class="
                        activeTab === 'profile'
                            ? 'border-blue-600 text-gray-900'
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                    "
                >
                    Profile
                </button>
                <button
                    @click="activeTab = 'favourites'"
                    class="py-4 px-1 border-b-2 font-medium text-sm transition-colors"
                    :class="
                        activeTab === 'favourites'
                            ? 'border-blue-600 text-gray-900'
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                    "
                >
                    Favourites
                </button>
                <button
                    @click="activeTab = 'reviews'"
                    class="py-4 px-1 border-b-2 font-medium text-sm transition-colors"
                    :class="
                        activeTab === 'reviews'
                            ? 'border-blue-600 text-gray-900'
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                    "
                >
                    Reviews
                </button>
            </nav>
        </div>

        <!-- Search Bar -->
        <div class="mb-6">
            <div class="flex gap-2">
                <input
                    type="text"
                    placeholder="Search for ads..."
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
                <button
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center"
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
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                        />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Tab Content -->
        <div>
            <!-- Profile Tab -->
            <div v-if="activeTab === 'profile'">
                <div class="space-y-4">
                    <Link
                        v-for="ad in ads"
                        :key="ad.id"
                        :href="`/ad/${ad.slug || ad.id}`"
                        class="flex gap-4 bg-white rounded-lg p-4 hover:shadow-md transition-shadow border border-gray-200"
                    >
                        <!-- Image Section -->
                        <div class="relative flex-shrink-0">
                            <div class="w-32 h-32 bg-gray-200 rounded-lg overflow-hidden">
                                <img
                                    :src="ad.image"
                                    :alt="ad.title"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                            <!-- Image Count Badge -->
                            <div
                                v-if="ad.imageCount > 0"
                                class="absolute bottom-2 right-2 bg-gray-800 bg-opacity-75 text-white text-xs px-2 py-1 rounded flex items-center gap-1"
                            >
                                <span>+{{ ad.imageCount }}</span>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="flex-1 min-w-0">
                            <!-- Title -->
                            <h3 class="text-lg font-bold text-gray-900 mb-2">
                                {{ ad.title }}
                            </h3>

                            <!-- Location -->
                            <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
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

                            <!-- Description -->
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                {{ ad.description }}
                            </p>

                            <!-- Price -->
                            <div class="text-lg font-bold text-blue-600">
                                {{ ad.price }}
                            </div>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Favourites Tab -->
            <div v-if="activeTab === 'favourites'">
                <div class="space-y-4">
                    <Link
                        v-for="ad in ads"
                        :key="ad.id"
                        :href="`/ad/${ad.slug || ad.id}`"
                        class="flex gap-4 bg-white rounded-lg p-4 hover:shadow-md transition-shadow border border-gray-200"
                    >
                        <!-- Image Section -->
                        <div class="relative flex-shrink-0">
                            <div class="w-32 h-32 bg-gray-200 rounded-lg overflow-hidden">
                                <img
                                    :src="ad.image"
                                    :alt="ad.title"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                            <!-- Image Count Badge -->
                            <div
                                v-if="ad.imageCount > 0"
                                class="absolute bottom-2 right-2 bg-gray-800 bg-opacity-75 text-white text-xs px-2 py-1 rounded flex items-center gap-1"
                            >
                                <span>+{{ ad.imageCount }}</span>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="flex-1 min-w-0">
                            <!-- Title -->
                            <h3 class="text-lg font-bold text-gray-900 mb-2">
                                {{ ad.title }}
                            </h3>

                            <!-- Location -->
                            <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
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

                            <!-- Description -->
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                {{ ad.description }}
                            </p>

                            <!-- Price -->
                            <div class="text-lg font-bold text-blue-600">
                                {{ ad.price }}
                            </div>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Reviews Tab -->
            <div v-if="activeTab === 'reviews'">
                <div class="space-y-4">
                    <Link
                        v-for="ad in ads"
                        :key="ad.id"
                        :href="`/ad/${ad.slug || ad.id}`"
                        class="flex gap-4 bg-white rounded-lg p-4 hover:shadow-md transition-shadow border border-gray-200"
                    >
                        <!-- Image Section -->
                        <div class="relative flex-shrink-0">
                            <div class="w-32 h-32 bg-gray-200 rounded-lg overflow-hidden">
                                <img
                                    :src="ad.image"
                                    :alt="ad.title"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                            <!-- Image Count Badge -->
                            <div
                                v-if="ad.imageCount > 0"
                                class="absolute bottom-2 right-2 bg-gray-800 bg-opacity-75 text-white text-xs px-2 py-1 rounded flex items-center gap-1"
                            >
                                <span>+{{ ad.imageCount }}</span>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="flex-1 min-w-0">
                            <!-- Title -->
                            <h3 class="text-lg font-bold text-gray-900 mb-2">
                                {{ ad.title }}
                            </h3>

                            <!-- Location -->
                            <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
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

                            <!-- Description -->
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                {{ ad.description }}
                            </p>

                            <!-- Price -->
                            <div class="text-lg font-bold text-blue-600">
                                {{ ad.price }}
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

