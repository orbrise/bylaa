<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

interface Subcategory {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
    description?: string | null;
    children?: Subcategory[];
}

interface Props {
    subcategories?: Subcategory[];
    categoryName?: string;
}

const props = withDefaults(defineProps<Props>(), {
    subcategories: () => [],
    categoryName: 'Categories',
});

const { route } = useRoute();

// Default colors for cards if no color is provided
const defaultColors = [
    '#22c55e', // green
    '#a855f7', // purple
    '#ec4899', // pink
    '#3b82f6', // blue
    '#f59e0b', // amber
    '#ef4444', // red
];

const getCardColor = (index: number, subcategory: Subcategory): string => {
    return subcategory.color || defaultColors[index % defaultColors.length];
};
</script>

<template>
    <div class="rounded-lg py-2">
        <!-- Subcategories Grid - Card Style -->
        <div v-if="subcategories.length > 0" class="mb-8 grid grid-cols-1 gap-6 pt-2 sm:grid-cols-2 lg:grid-cols-3">
            <div
                v-for="(subcategory, index) in subcategories"
                :key="subcategory.id"
                class="group flex flex-col overflow-hidden rounded-lg bg-white shadow-sm transition-all hover:shadow-lg"
            >
                <!-- Colored Header -->
                <div
                    class="flex items-center gap-3 px-4 py-4 text-white"
                    :style="{
                        backgroundColor: getCardColor(index, subcategory),
                    }"
                >
                    <!-- Icon -->
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center">
                        <span v-if="subcategory.icon" class="text-2xl">
                            {{ subcategory.icon }}
                        </span>
                        <svg
                            v-else
                            class="h-6 w-6"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                            />
                        </svg>
                    </div>
                    <!-- Title -->
                    <h3 class="flex-1 text-lg font-semibold">
                        {{ subcategory.name }} - {{  subcategory.children?.length }}
                    </h3>
                </div>

                <!-- White Body -->
                <div class="flex-1 bg-white px-4 py-4">
                    <!-- Show child subcategories if available -->
                    <div v-if="subcategory.children && subcategory.children.length > 0" class="space-y-2">
                        <Link
                            v-for="child in subcategory.children.slice(0, 4)"
                            :key="child.id"
                            :href="route('categoryListing', { slug: child.slug })"
                            class="block text-sm text-gray-700 transition-colors hover:text-orange-500"
                        >
                            {{ child.name }}
                        </Link>
                    </div>
                    <!-- Show description or placeholder if no children -->
                    <div v-else-if="subcategory.description" class="text-sm text-gray-600">
                        {{ subcategory.description }}
                    </div>
                    <div v-else class="text-sm text-gray-500 italic">
                        No items available
                    </div>
                </div>

                <!-- More Button -->
                <div class="border-t border-gray-200 bg-white px-4 py-3">
                    <Link
                        :href="route('categoryListing', { slug: subcategory.slug })"
                        class="block w-full rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-orange-500"
                    >
                        More
                    </Link>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else class="mb-8 px-8 py-12 text-center">
            <p class="text-gray-500">No subcategories available.</p>
        </div>
    </div>
</template>

<style scoped>
/* Additional styles if needed */
</style>

