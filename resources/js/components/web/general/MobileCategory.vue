<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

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

// Helper for soft background colors
const getSoftColor = (color: string) => {
    if (!color) return 'rgba(100, 100, 100, 0.1)';
    // If it's hex, add some opacity or use a soft version
    return `${color}1A`; // 10% opacity
};
</script>

<template>
    <section class="md:hidden bg-white mb-4">
        <div class="container mx-auto px-5 py-2">
            <!-- Header -->
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-normal font-medium text-black-light">Browse Categories</h2>
                <button
                    v-if="hasMoreCategories"
                    @click="toggleShowAll"
                    class="text-sm font-medium text-blue-600 hover:text-blue-700 transition-colors">
                    {{ showAllCategories ? 'Show less' : 'See all' }}
                </button>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-4 gap-y-6 gap-x-6">
                <Link v-for="category in visibleCategories" :key="category.id" :href="`/category/${category.slug}`"
                    class="flex flex-col items-center group">
                    <!-- Icon Container -->
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-transform group-active:scale-95 mb-2"
                        :style="{ backgroundColor: getSoftColor(category.color) }">
                        <div class="w-8 h-8 flex items-center justify-center [&>svg]:w-full [&>svg]:h-full"
                            v-html="category.icon" :style="{ color: category.color }"></div>
                    </div>
                    <!-- Label -->
                    <span class="text-[11px] font-medium text-gray-700 text-center leading-tight">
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
