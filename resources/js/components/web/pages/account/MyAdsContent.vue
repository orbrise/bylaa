<script setup lang="ts">
import { ref } from 'vue';
import AdCard from './AdCard.vue';
import PremiumFeatures from './PremiumFeatures.vue';

const activeTab = ref('all');
const searchQuery = ref('');
const sortBy = ref('default');

const tabs = [
    { id: 'all', label: 'All ads' },
    { id: 'active', label: 'Active' },
    { id: 'expiring', label: 'Expiring' },
    { id: 'expired', label: 'Expired' },
    { id: 'inactive', label: 'Inactive' },
];

// Sample ad data - in real app, this would come from props/API
const ads = [
    {
        id: 1,
        title: 'Iphone Airpod pro',
        description:
            'Powered by the Apple-designed H2 chip, AirPods Pro 3 feature a completely redesigned acoustic architecture that brings breathtaking, all-around-you audio to everything you listen to — from your pump-up playlist to your weekly FaceTime c...',
        category: 'Audio & Headphones',
        location: 'Boma',
        image: '/images/airpods.jpg',
        imageCount: 2,
        visibility: 'High',
        status: 'Active',
        views: 0,
        messages: 0,
        favorites: 42,
    },
];

const totalAds = ads.length;
</script>

<template>
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="bg-blue-600 rounded-lg p-6 text-white">
            <div class="flex items-center space-x-3 mb-2">
                <svg
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"
                    />
                </svg>
                <h1 class="text-2xl font-bold">My Ads</h1>
            </div>
            <p class="text-blue-100 text-sm">
                Manage all of your ads in one place, renew expiring or expired
                ads or add Premium Features.
            </p>
        </div>

        <!-- Navigation Tabs -->
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8">
                <button
                    v-for="tab in tabs"
                    :key="tab.id"
                    @click="activeTab = tab.id"
                    class="px-4 py-3 font-medium text-sm border-b-2 transition-colors"
                    :class="
                        activeTab === tab.id
                            ? 'border-blue-600 text-blue-600'
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                    "
                >
                    {{ tab.label }}
                </button>
            </nav>
        </div>

        <!-- Search and Sort Bar -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="text-gray-700 font-medium">
                {{ totalAds }} Total ads
            </div>
            <div class="flex items-center space-x-3 w-full sm:w-auto">
                <!-- Search Bar -->
                <div class="relative flex-1 sm:flex-initial">
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search"
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full sm:w-64"
                    />
                    <svg
                        class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2"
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
                </div>

                <!-- Sort By -->
                <button
                    class="flex items-center space-x-2 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                >
                    <svg
                        class="w-5 h-5 text-gray-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"
                        />
                    </svg>
                    <span class="text-sm text-gray-700">
                        Sort by default (oldest first)
                    </span>
                </button>
            </div>
        </div>

        <!-- Ad Listing -->
        <div class="space-y-4">
            <AdCard
                v-for="ad in ads"
                :key="ad.id"
                :ad="ad"
            />
        </div>

        <!-- Premium Features Section -->
        <PremiumFeatures />
    </div>
</template>

