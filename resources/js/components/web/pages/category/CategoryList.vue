<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

// Expanded categories state
const expandedCategories = ref<Set<string>>(new Set());
const expandedSubcategories = ref<Set<string>>(new Set());

// Categories with subcategories
const categories = [
    {
        name: 'All categories',
        icon: '📋',
        href: '/category',
        subcategories: [],
    },
    {
        name: 'Classes',
        icon: '🎓',
        href: '/category/classes',
        subcategories: [
            {
                name: 'Art, Music & Dance Classes',
                href: '/category/classes/art-music-dance',
                hasNested: true,
                nested: [
                    'Painting Classes',
                    'Music Classes',
                    'Dance Classes',
                    'Other Art Classes',
                ],
            },
            {
                name: 'Computer Classes',
                href: '/category/classes/computer',
                hasNested: true,
                nested: [
                    'ERP & SAP Classes',
                    'Graphic Classes',
                    'Office Classes',
                    'Programming Classes',
                    'Web Design Classes',
                    'Other Computer Classes',
                ],
            },
            {
                name: 'Continuing Education',
                href: '/category/classes/continuing-education',
                hasNested: false,
            },
            {
                name: 'Language Classes',
                href: '/category/classes/language',
                hasNested: false,
            },
            {
                name: 'Sports & Fitness Classes',
                href: '/category/classes/sports-fitness',
                hasNested: false,
            },
            {
                name: 'SSC Exam Coaching',
                href: '/category/classes/ssc-exam',
                hasNested: false,
            },
            {
                name: 'Other Classes',
                href: '/category/classes/other',
                hasNested: false,
            },
            {
                name: 'Tutoring & Learning Centres',
                href: '/category/classes/tutoring',
                hasNested: false,
            },
        ],
    },
    {
        name: 'Community',
        icon: '👥',
        href: '/category/community',
        subcategories: [
            { name: 'Events', href: '/category/community/events' },
            { name: 'Volunteers', href: '/category/community/volunteers' },
            { name: 'Lost & Found', href: '/category/community/lost-found' },
        ],
    },
    {
        name: 'For Sale',
        icon: '🛍️',
        href: '/category/for-sale',
        subcategories: [
            { name: 'Electronics', href: '/category/for-sale/electronics' },
            { name: 'Furniture', href: '/category/for-sale/furniture' },
            { name: 'Clothing', href: '/category/for-sale/clothing' },
        ],
    },
    {
        name: 'Jobs',
        icon: '💼',
        href: '/category/jobs',
        subcategories: [
            { name: 'Full-time', href: '/category/jobs/full-time' },
            { name: 'Part-time', href: '/category/jobs/part-time' },
            { name: 'Contract', href: '/category/jobs/contract' },
        ],
    },
    {
        name: 'Real Estate',
        icon: '🏠',
        href: '/category/real-estate',
        subcategories: [
            { name: 'For Rent', href: '/category/real-estate/for-rent' },
            { name: 'For Sale', href: '/category/real-estate/for-sale' },
            { name: 'Commercial', href: '/category/real-estate/commercial' },
        ],
    },
    {
        name: 'Services',
        icon: '🔧',
        href: '/category/services',
        subcategories: [
            { name: 'Home & Garden', href: '/category/services/home-garden' },
            { name: 'Automotive', href: '/category/services/automotive' },
            { name: 'Beauty & Health', href: '/category/services/beauty-health' },
        ],
    },
    {
        name: 'Vehicles',
        icon: '🚗',
        href: '/category/vehicles',
        subcategories: [
            { name: 'Cars', href: '/category/vehicles/cars' },
            { name: 'Motorcycles', href: '/category/vehicles/motorcycles' },
            { name: 'Auto Rickshaws', href: '/category/vehicles/auto-rickshaws' },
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

const toggleSubcategory = (subcategoryName: string) => {
    if (expandedSubcategories.value.has(subcategoryName)) {
        expandedSubcategories.value.delete(subcategoryName);
    } else {
        expandedSubcategories.value.add(subcategoryName);
    }
};
</script>

<template>
    <div class="bg-white border border-gray-200 rounded-[5px] ">
        <div class="p-4 ">
            <h2 class="text-lg font-bold ">Categories</h2>
        </div>
        <nav class="divide-y divide-gray-200">
            <div
                v-for="(category, index) in categories"
                :key="category.name"
                class="transition-colors"
                
            >
                <!-- Main Category -->
                <div
                    v-if="category.subcategories.length > 0"
                    class="flex items-center justify-between p-4 cursor-pointer hover:bg-gray-100 transition-colors"
                    @click="toggleCategory(category.name)"
                >
                    <Link
                        :href="category.href"
                        class="flex items-center space-x-3 flex-1"
                        @click.stop
                    >
                        <span class="font-medium text-gray-900">{{
                            category.name
                        }}</span>
                    </Link>
                    <svg
                        class="w-5 h-5 text-gray-500 transition-transform"
                        :class="{
                            'rotate-180': expandedCategories.has(
                                category.name,
                            ),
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
                    class="flex items-center space-x-3 p-4 hover:bg-gray-100 transition-colors"
                >
                    <span class="font-medium text-gray-900">{{
                        category.name
                    }}</span>
                </Link>

                <!-- Subcategories -->
                <div
                    v-if="
                        category.subcategories.length > 0 &&
                        expandedCategories.has(category.name)
                    "
                    class="bg-white"
                >
                    <div
                        v-for="(subcat, subIndex) in category.subcategories"
                        :key="subcat.name"
                        class="pl-12"
                        :class="subIndex % 2 === 0 ? 'bg-white' : 'bg-gray-50'"
                    >
                        <!-- Subcategory with nested items -->
                        <div
                            v-if="'hasNested' in subcat && subcat.hasNested"
                            class="py-2"
                        >
                            <div
                                class="flex items-center justify-between px-4 py-2 cursor-pointer hover:bg-gray-100 transition-colors"
                                @click="toggleSubcategory(subcat.name)"
                            >
                                <Link
                                    :href="subcat.href"
                                    class="flex-1 text-sm text-gray-700 hover:text-blue-600"
                                    @click.stop
                                >
                                    {{ subcat.name }}
                                </Link>
                                <svg
                                    class="w-4 h-4 text-gray-500 transition-transform"
                                    :class="{
                                        'rotate-180': expandedSubcategories.has(
                                            subcat.name,
                                        ),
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
                            <!-- Nested subcategories -->
                            <div
                                v-if="expandedSubcategories.has(subcat.name) && 'nested' in subcat && subcat.nested"
                                class="pl-6 bg-white"
                            >
                                <Link
                                    v-for="nested in subcat.nested"
                                    :key="nested"
                                    :href="`${subcat.href}/${nested.toLowerCase().replace(/\s+/g, '-')}`"
                                    class="block px-4 py-2 text-xs text-gray-600 hover:text-blue-600 hover:bg-gray-50 transition-colors"
                                >
                                    {{ nested }}
                                </Link>
                            </div>
                        </div>
                        <!-- Regular subcategory -->
                        <Link
                            v-else
                            :href="subcat.href"
                            class="block px-4 py-2 text-sm text-gray-700 hover:text-blue-600 hover:bg-gray-100 transition-colors"
                        >
                            {{ subcat.name }}
                        </Link>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</template>

