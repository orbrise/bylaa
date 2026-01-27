<script setup lang="ts">
import { computed } from 'vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

interface Subcategory {
    id: number;
    name: string;
    slug: string;
    icon?: string;
    color?: string;
    description?: string;
    subcategories?: Subcategory[];
}

interface Category {
    id: number;
    name: string;
    slug: string;
    icon?: string;
    color?: string;
    description?: string;
    subcategories: Subcategory[];
}

interface Page {
    id: number;
    title: string;
    slug: string;
}

interface Props {
    categories: Category[];
    pages: Page[];
}

const props = defineProps<Props>();
const { route } = useRoute();

// Helper to render SVG icon
const renderIcon = (icon: string | undefined) => {
    if (!icon) return null;
    // If icon is SVG code, render it directly
    if (icon.includes('<svg')) {
        return { __html: icon };
    }
    return null;
};

// Get category icon component or default
const getCategoryIcon = (category: Category) => {
    if (category.icon && category.icon.includes('<svg')) {
        return category.icon;
    }
    // Default icon based on category name or color
    return null;
};
</script>

<template>
    <Head title="Site Map - List of Categories and Sub-categories" />
    <WebLayout>
        <div class="container mx-auto px-4 py-8">
            <!-- Page Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Site Map</h1>
                <p class="text-gray-600 text-lg">List of Categories and Sub-categories</p>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                <div
                    v-for="category in categories"
                    :key="category.id"
                    class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-lg transition-shadow"
                >
                    <!-- Category Header -->
                    <div class="flex items-center gap-4 mb-4">
                        <div
                            v-if="getCategoryIcon(category)"
                            class="w-12 h-12 flex-shrink-0 flex items-center justify-center"
                            :style="{ color: category.color || '#6366f1' }"
                            v-html="getCategoryIcon(category)"
                        ></div>
                        <div
                            v-else
                            class="w-12 h-12 rounded-full flex items-center justify-center text-white text-xl font-bold"
                            :style="{ backgroundColor: category.color || '#6366f1' }"
                        >
                            {{ category.name.charAt(0).toUpperCase() }}
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-semibold text-gray-900">{{ category.name }}</h2>
                            <p v-if="category.description" class="text-sm text-gray-500 mt-1">
                                {{ category.description }}
                            </p>
                        </div>
                    </div>

                    <!-- Subcategories List -->
                    <div class="space-y-2 mb-4">
                        <div
                            v-for="subcategory in category.subcategories.slice(0, 4)"
                            :key="subcategory.id"
                            class="flex items-center gap-2 text-gray-700 hover:text-blue-600 transition-colors"
                        >
                            <svg
                                class="w-4 h-4 text-gray-400"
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
                            <Link
                                :href="route('categoryListing', { slug: category.slug, subcategory: subcategory.slug })"
                                class="text-sm hover:underline"
                            >
                                {{ subcategory.name }}
                            </Link>
                        </div>

                        <!-- Nested Subcategories -->
                        <div
                            v-for="subcategory in category.subcategories"
                            :key="subcategory.id"
                            class="ml-4"
                        >
                            <div
                                v-for="nestedSubcategory in subcategory.subcategories?.slice(0, 3) || []"
                                :key="nestedSubcategory.id"
                                class="flex items-center gap-2 text-gray-600 hover:text-blue-600 transition-colors text-sm"
                            >
                                <svg
                                    class="w-3 h-3 text-gray-400"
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
                                <Link
                                    :href="route('categoryListing', { slug: category.slug, subcategory: nestedSubcategory.slug })"
                                    class="hover:underline"
                                >
                                    {{ nestedSubcategory.name }}
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- View More Link -->
                    <Link
                        v-if="category.subcategories.length > 4"
                        :href="route('category', { slug: category.slug })"
                        class="text-sm text-blue-600 hover:text-blue-800 font-medium inline-flex items-center gap-1"
                    >
                        View more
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
                                d="M9 5l7 7-7 7"
                            />
                        </svg>
                    </Link>
                </div>
            </div>

            <!-- Pages Section -->
            <div v-if="pages && pages.length > 0" class="bg-white rounded-lg border border-gray-200 p-6">
                <h2 class="text-2xl font-semibold text-gray-900 mb-4">Other Pages</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <Link
                        v-for="page in pages"
                        :key="page.id"
                        :href="route('page.show', { slug: page.slug })"
                        class="text-gray-700 hover:text-blue-600 hover:underline transition-colors"
                    >
                        {{ page.title }}
                    </Link>
                </div>
            </div>
        </div>
    </WebLayout>
</template>

<style scoped>
/* Additional styles if needed */
</style>

