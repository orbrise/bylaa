<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
const isOpen = ref(false);

const categories = [
    {
        name: 'For Sale',
        slug: 'for-sale',
        icon: '🛍️',
        subcategories: [
            'Electronics',
            'Furniture',
            'Clothing',
            'Books',
            'Vehicles',
            'Other',
        ],
    },
    {
        name: 'Services',
        slug: 'services',
        icon: '🔧',
        subcategories: [
            'Home & Garden',
            'Automotive',
            'Beauty & Health',
            'Legal',
            'Computer',
            'Other',
        ],
    },
    {
        name: 'Jobs',
        slug: 'jobs',
        icon: '💼',
        subcategories: [
            'Full-time',
            'Part-time',
            'Contract',
            'Freelance',
            'Internship',
            'Other',
        ],
    },
    {
        name: 'Real Estate',
        slug: 'real-estate',
        icon: '🏠',
        subcategories: [
            'For Rent',
            'For Sale',
            'Commercial',
            'Rooms & Shares',
            'Storage',
            'Other',
        ],
    },
    {
        name: 'Community',
        slug: 'community',
        icon: '👥',
        subcategories: [
            'Events',
            'Volunteers',
            'Lost & Found',
            'Musicians',
            'Rideshare',
            'Other',
        ],
    },
    {
        name: 'Personals',
        slug: 'personals',
        icon: '💕',
        subcategories: ['Men Seeking Women', 'Women Seeking Men', 'Men Seeking Men', 'Women Seeking Women', 'Friendship', 'Other'],
    },
];

const expandedCategories = ref<Set<string>>(new Set());
const toggleCategory = (categoryName: string) => {
    if (expandedCategories.value.has(categoryName)) {
        expandedCategories.value.delete(categoryName);
    } else {
        expandedCategories.value.add(categoryName);
    }
};
</script>

<template>
    <!-- Desktop Sidebar -->
    <aside class="hidden lg:block w-64 bg-white border-r border-gray-200">
        <div class="sticky top-16 h-[calc(100vh-4rem)] overflow-y-auto p-4">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Categories</h2>
            <nav class="space-y-1">
                <div v-for="category in categories" :key="category.slug">
                    <div
                        class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors"
                        @click="toggleCategory(category.name)"
                    >
                        <Link :href="route('listing', { slug: category.slug })" class="flex items-center space-x-3 flex-1">
                            <span class="text-xl">{{ category.icon }}</span>
                            <span class="font-medium text-gray-700">{{ category.name }}</span>
                        </Link>
                        <svg
                            class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': expandedCategories.has(category.name) }"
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
                    </div>
                    <div
                        v-if="expandedCategories.has(category.name)"
                        class="ml-8 mt-1 space-y-1"
                    >
                        <Link
                            v-for="subcat in category.subcategories"
                            :key="subcat"
                            :href="route('listing', { slug: subcat.toLowerCase().replace(/\s+/g, '-') })"
                            class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded transition-colors"
                        >
                            {{ subcat }}
                        </Link>
                    </div>
                </div>
            </nav>
        </div>
    </aside>

    <!-- Mobile Sidebar Toggle -->
    <button
        @click="isOpen = true"
        class="lg:hidden fixed bottom-4 right-4 bg-blue-600 text-white p-4 rounded-full shadow-lg hover:bg-blue-700 transition-colors z-40"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
            />
        </svg>
    </button>

    <!-- Mobile Sidebar Overlay -->
    <div
        v-if="isOpen"
        class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-50"
        @click="isOpen = false"
    ></div>

    <!-- Mobile Sidebar -->
    <aside
        :class="[
            'lg:hidden fixed top-0 left-0 h-full w-64 bg-white shadow-xl z-50 transform transition-transform duration-300 overflow-y-auto',
            isOpen ? 'translate-x-0' : '-translate-x-full',
        ]"
    >
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">Categories</h2>
            <button
                @click="isOpen = false"
                class="p-2 text-gray-500 hover:text-gray-700"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>
            </button>
        </div>
        <div class="p-4">
            <nav class="space-y-1">
                <div v-for="category in categories" :key="category.slug">
                    <div
                        class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors"
                        @click="toggleCategory(category.name)"
                    >
                        <Link
                            :href="route('listing', { slug: category.slug })"
                            class="flex items-center space-x-3 flex-1"
                            @click="isOpen = false"
                        >
                            <span class="text-xl">{{ category.icon }}</span>
                            <span class="font-medium text-gray-700">{{ category.name }}</span>
                        </Link>
                        <svg
                            class="w-5 h-5 text-gray-500 transition-transform"
                            :class="{ 'rotate-180': expandedCategories.has(category.name) }"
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
                    </div>
                    <div
                        v-if="expandedCategories.has(category.name)"
                        class="ml-8 mt-1 space-y-1"
                    >
                        <Link
                            v-for="subcat in category.subcategories"
                            :key="subcat"
                            :href="route('listing', { slug: subcat.toLowerCase().replace(/\s+/g, '-') })"
                            class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded transition-colors"
                            @click="isOpen = false"
                        >
                            {{ subcat }}
                        </Link>
                    </div>
                </div>
            </nav>
        </div>
    </aside>
</template>

