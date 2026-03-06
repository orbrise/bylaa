<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection(768);

interface Subcategory {
    id: number;
    name: string;
    slug: string;
    /** Direct slug for URL (no parent prefix) – appurl/categoryslug */
    slug_for_url?: string;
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

/** URL slug: use slug_for_url from backend (no parent) so appurl/categoryslug */
function slugForUrl(subcategory: Subcategory): string {
    return subcategory.slug_for_url ?? subcategory.slug;
}

// Determine if card should have light blue or white background based on row (desktop: 3 cols)
const getCardBackground = (index: number): string => {
    const rowNumber = Math.floor(index / 3);
    return rowNumber % 2 === 0 ? 'bgc-gray-light' : 'bg-white ';
};

// Get item classes: mobile (1 col, alternating) vs desktop (3 cols, alternating rows)
const getItemClasses = (index: number): string[] => {
    const base = 'group flex items-center justify-center px-4 py-2.5 text-center transition-all';

    if (isMobile.value) {
        // Mobile: grid-cols-1, 1st row (even index) = bg + no border, 2nd row (odd) = border + no bg
        const isEvenRow = index % 2 === 0;
        return [
            base,
            isEvenRow ? 'bgc-gray-light border-0' : 'bg-white border border-gray-normal hover:border-gray-400 hover:bg-gray-50',
        ];
    }

    // Desktop/tablet: grid-cols-3, alternating rows
    return [
        base,
        getCardBackground(index),
        Math.floor(index / 3) % 2 === 1
            ? 'border border-gray-normal hover:border-white hover:bg-[#F5F8FC]'
            : 'border hover:border-gray-300/80 border-white hover:bg-white',
    ];
};

</script>

<template>
    <div class="rounded-lg py-2">
        <!-- Subcategories Grid Style -->
        <div v-if="subcategories.length > 0" class="mb-8 md:pt-2">
            <div class="grid gap-3" :class="isMobile ? 'grid-cols-1' : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3'">
                <Link
                    v-for="(subcategory, index) in subcategories"
                    :key="subcategory.id"
                    :href="route('listing', { slug: slugForUrl(subcategory) })"
                    :class="getItemClasses(index)"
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
                            <div v-html="subcategory.icon" class="flex items-center justify-center [&>svg]:h-6 [&>svg]:w-6"></div>
                        </div>
                    </div>
                    <span class="text-small xxl:text-large text-black-light ">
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

