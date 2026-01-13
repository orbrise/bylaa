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

// Determine if card should have light blue or white background
const getCardBackground = (index: number): string => {
    // Alternate between light blue and white
    return index % 2 === 0 ? 'bg-blue-50' : 'bg-white';
};

// Get border color based on subcategory color
const getBorderColor = (subcategory: Subcategory): string => {
    return subcategory.color ? 'border-transparent' : 'border-transparent';
};
</script>

<template>
    <div class="rounded-lg py-2">
        <!-- Subcategories Grid Style -->
        <div v-if="subcategories.length > 0" class="mb-8 pt-2">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <Link
                    v-for="(subcategory, index) in subcategories"
                    :key="subcategory.id"
                    :href="route('categoryListing', { slug: subcategory.slug })"
                    :class="[
                        'group flex items-center justify-center rounded-lg border-2 px-4 py-6 text-center transition-all',
                        getCardBackground(index),
                        getBorderColor(subcategory),
                        'hover:border-blue-500 hover:shadow-md'
                    ]"
                    :style="{
                        borderColor: subcategory.color || 'transparent'
                    }"
                >
                    <!-- Icon with color -->
                    <div v-if="subcategory.icon" class="flex items-center justify-center mb-2">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-full"
                            :style="{
                                backgroundColor: subcategory.color
                                    ? `${subcategory.color}20`
                                    : '#e5e7eb',
                                color: subcategory.color || '#6b7280',
                            }"
                        >
                            <span class="text-lg">
                                {{ subcategory.icon }}
                            </span>
                        </div>
                    </div>
                    <span class="text-base font-medium" :style="{
                        color: subcategory.color || '#374151'
                    }">
                        {{ subcategory.name }}
                    </span>
                </Link>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else class="mb-8 px-8 py-12 text-center">
            <p class="text-gray-500">No subcategories available.</p>
        </div>
    </div>
</template>

