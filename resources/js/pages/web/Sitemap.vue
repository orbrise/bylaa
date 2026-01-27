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
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="container mx-auto px-4 py-8">
            <!-- Page Header -->
            <div class="text-center mb-8">
                <h1 class="text-2xlarge  font-medium text-black-dark mb-2">Site Map</h1>
                <p class="text-black-dark text-nlarge">List of Categories and Sub-categories</p>
            </div>

            <!-- Categories Grid -->
            <div
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4  mb-12 border border-dashed border-gray-normal p-6">
                <div v-for="category in categories" :key="category.id" class="">
                    <!-- Category Header -->
                    <div
                        class="flex items-center gap-2 mb-4 border border-grey-lightest px-2 py-1 rounded-sm cursor-pointer ">
                        <div v-if="getCategoryIcon(category)" class="w-7 h-7  flex items-center justify-center  "
                            :style="{ color: category.color || '#6366f1' }" v-html="getCategoryIcon(category)"></div>
                        <div v-else
                            class="w-7 h-7 rounded-full flex items-center justify-center text-white text-normal  "
                            :style="{ backgroundColor: category.color || '#6366f1' }">
                            {{ category.name.charAt(0).toUpperCase() }}
                        </div>
                        <div class="flex-1">
                            <h2 class="text-normal  text-black-light">{{ category.name }}</h2>
                            <p v-if="category.description" class="text-sm mt-1">
                                {{ category.description }}
                            </p>
                        </div>
                    </div>

                    <!-- Subcategories List -->
                    <div class="space-y-3 mb-4 ">
                        <div v-for="subcategory in category.subcategories.slice(0, 4)" :key="subcategory.id"
                            class="flex items-center   px-4 text-black-light  transition-colors">

                            <Link
                                :href="route('categoryListing', { slug: category.slug, subcategory: subcategory.slug })"
                                class="text-small">
                                {{ subcategory.name }}
                            </Link>
                        </div>

                        <!-- Nested Subcategories -->
                        <div v-for="subcategory in category.subcategories" :key="subcategory.id"
                            class="ml-4 space-y-2 ">
                            <div v-for="nestedSubcategory in subcategory.subcategories?.slice(0, 3) || []"
                                :key="nestedSubcategory.id"
                                class="flex items-center    px-4 text-black-light  transition-colors text-small">

                                <Link
                                    :href="route('categoryListing', { slug: category.slug, subcategory: nestedSubcategory.slug })"
                                    class="">
                                    {{ nestedSubcategory.name }}
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- View More Link -->
                    <Link v-if="category.subcategories.length >= 3" :href="route('category', { slug: category.slug })"
                        class="text-small px-4 text-light-blue   inline-flex items-center gap-1">
                        View more

                    </Link>
                </div>
            </div>

            <!-- Pages Section -->
            <h2 class="text-xxlarge text-center  text-black-dark mb-6 ">Other Pages</h2>
            <div class="pb-10">
                <div v-if="pages && pages.length > 0"
                    class="bg-white rounded-lg border border-dashed border-gray-normal p-6  ">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4   ">
                        <Link v-for="page in pages" :key="page.id" :href="route('page.show', { slug: page.slug })"
                            class=" text-small text-black-light  transition-colors">
                            {{ page.title }}
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>

<style scoped>
/* Additional styles if needed */
</style>
