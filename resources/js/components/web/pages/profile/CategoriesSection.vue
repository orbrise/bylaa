<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

// Expanded categories state
const expandedCategories = ref<Set<string>>(new Set());

// Categories with subcategories (simplified for profile sidebar)
const categories = [
    {
        name: 'All categories',
        href: '/category',
        subcategories: [],
    },
    {
        name: 'Classes',
        href: '/category/classes',
        subcategories: [
            'Art, Music & Dance Classes',
            'Computer Classes',
            'Language Classes',
            'Sports & Fitness Classes',
        ],
    },
    {
        name: 'Community',
        href: '/category/community',
        subcategories: [
            'Events',
            'Volunteers',
            'Lost & Found',
        ],
    },
    {
        name: 'For Sale',
        href: '/category/for-sale',
        subcategories: [
            'Electronics',
            'Furniture',
            'Clothing',
        ],
    },
    {
        name: 'Jobs',
        href: '/category/jobs',
        subcategories: [
            'Full-time',
            'Part-time',
            'Contract',
        ],
    },
    {
        name: 'Real Estate',
        href: '/category/real-estate',
        subcategories: [
            'For Rent',
            'For Sale',
            'Commercial',
        ],
    },
    {
        name: 'Services',
        href: '/category/services',
        subcategories: [
            'Home & Garden',
            'Automotive',
            'Beauty & Health',
        ],
    },
    {
        name: 'Vehicles',
        href: '/category/vehicles',
        subcategories: [
            'Cars',
            'Motorcycles',
            'Auto Rickshaws',
        ],
    },
];

const toggleCategory = (categoryName: string) => {
    if (expandedCategories.value.has(categoryName)) {
        expandedCategories.value.delete(categoryName);
    } else {
        expandedCategories.value.add(categoryName);
    }
};
</script>

<template>
    <div class="bg-white border border-gray-200 rounded-lg">
        <!-- Header -->
        <div class="p-4 bgc-dark">
            <h2 class="text-lg font-bold text-white">Categories</h2>
        </div>

        <!-- Categories List -->
        <nav class="divide-y divide-gray-200">
            <div
                v-for="category in categories"
                :key="category.name"
            >
                <!-- Main Category -->
                <div
                    v-if="category.subcategories.length > 0"
                    class="flex items-center justify-between p-3 cursor-pointer hover:bg-gray-50 transition-colors"
                    @click="toggleCategory(category.name)"
                >
                    <Link
                        :href="category.href"
                        class="flex-1 text-sm font-medium text-gray-900 hover:text-blue-600"
                        @click.stop
                    >
                        {{ category.name }}
                    </Link>
                    <svg
                        class="w-4 h-4 text-gray-500 transition-transform"
                        :class="{
                            'rotate-180': expandedCategories.has(category.name),
                        }"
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
                <Link
                    v-else
                    :href="category.href"
                    class="flex items-center p-3 text-sm font-medium text-gray-900 hover:bg-gray-50 hover:text-blue-600 transition-colors"
                >
                    {{ category.name }}
                </Link>

                <!-- Subcategories -->
                <div
                    v-if="
                        category.subcategories.length > 0 &&
                        expandedCategories.has(category.name)
                    "
                    class="bg-gray-50"
                >
                    <Link
                        v-for="(subcat, index) in category.subcategories"
                        :key="subcat"
                        :href="`${category.href}/${subcat.toLowerCase().replace(/\s+/g, '-')}`"
                        class="block pl-6 pr-3 py-2 text-xs text-gray-700 hover:text-blue-600 hover:bg-gray-100 transition-colors"
                        :class="index % 2 === 0 ? 'bg-gray-50' : 'bg-white'"
                    >
                        {{ subcat }}
                    </Link>
                </div>
            </div>
        </nav>
    </div>
</template>

