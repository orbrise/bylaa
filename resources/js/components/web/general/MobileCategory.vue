<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface CategoryItem {
    id: number;
    name: string;
    slug: string;
    icon: string;
    color: string;
}

const page = usePage();
const showAllCategories = ref(false);

const allCategories = computed(() => {
    return (page.props.headerCategories as CategoryItem[] ?? []);
});

const visibleCategories = computed(() => {
    if (showAllCategories.value) {
        return allCategories.value;
    }
    return allCategories.value.slice(0, 8);
});

const hasMoreCategories = computed(() => {
    return allCategories.value.length > 8;
});

const toggleShowAll = () => {
    showAllCategories.value = !showAllCategories.value;
};

// Helper to convert color to rgba with opacity for light background variant
const colorToRgba = (color: string, opacity: number = 0.12): string => {
    if (!color) return `rgba(100, 100, 100, ${opacity})`;

    // Handle hex colors (with or without #)
    const hexMatch = color.match(/^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i);
    if (hexMatch) {
        const r = parseInt(hexMatch[1], 16);
        const g = parseInt(hexMatch[2], 16);
        const b = parseInt(hexMatch[3], 16);
        return `rgba(${r}, ${g}, ${b}, ${opacity})`;
    }

    // Handle short hex colors (#abc -> #aabbcc)
    const shortHexMatch = color.match(/^#?([a-f\d])([a-f\d])([a-f\d])$/i);
    if (shortHexMatch) {
        const r = parseInt(shortHexMatch[1] + shortHexMatch[1], 16);
        const g = parseInt(shortHexMatch[2] + shortHexMatch[2], 16);
        const b = parseInt(shortHexMatch[3] + shortHexMatch[3], 16);
        return `rgba(${r}, ${g}, ${b}, ${opacity})`;
    }

    // Handle rgb/rgba colors - extract rgb values
    const rgbMatch = color.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*[\d.]+)?\)/i);
    if (rgbMatch) {
        const r = parseInt(rgbMatch[1]);
        const g = parseInt(rgbMatch[2]);
        const b = parseInt(rgbMatch[3]);
        return `rgba(${r}, ${g}, ${b}, ${opacity})`;
    }

    // Fallback: if color format is not recognized
    return `rgba(100, 100, 100, ${opacity})`;
};

// Helper for soft background colors - creates a very light variant
const getSoftColor = (color: string) => {
    return colorToRgba(color, 0.12);
};
</script>

<template>
    <section class="md:hidden bg-white mb-4">
        <div class="container mx-auto   py-3">
            <!-- Header -->
            <div class="flex items-center justify-between  mb-4">
                <h2 class="text-normal  text-black-dark">Browse Categories</h2>
                <button v-if="hasMoreCategories" @click="toggleShowAll" class="text-small  text-blue transition-colors">
                    {{ showAllCategories ? 'Show less' : 'See all' }}
                </button>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-4 gap-y-6 gap-x-6">
                <Link v-for="category in visibleCategories" :key="category.id" :href="route('listing', { slug: category.slug })"
                    class="flex flex-col items-center group">
                    <!-- Icon Container with layered backgrounds -->
                    <div class="w-17 h-17 rounded-2xl flex items-center justify-center transition-transform group-active:scale-95 mb-2 relative"
                        :style="{ backgroundColor: getSoftColor(category.color) }">
                        <!-- Inner vibrant color background -->
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center [&>svg]:w-5 [&>svg]:h-5 relative z-10"
                            :style="{ backgroundColor: category.color }">
                            <div class="w-9 h-9 flex items-center justify-center [&>svg]:w-5 [&>svg]:h-5"
                                v-html="category.icon" :style="{ color: '#ffffff' }"></div>
                        </div>
                    </div>
                    <!-- Label -->
                    <span class="text-xsmall font-medium  text-black-dark text-center leading-tight mt-1">
                        {{ category.name }}
                    </span>
                </Link>
            </div>
        </div>
    </section>
</template>

<style scoped>
/* Optional: Handle multi-line names */
span {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
