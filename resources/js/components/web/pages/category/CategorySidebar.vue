<script setup lang="ts">
import CategoryList from './CategoryList.vue';
import LocationList from './LocationList.vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
    children?: Category[];
}

interface Props {
    categories?: Category[];
    currentSlug?: string;
}

const props = withDefaults(defineProps<Props>(), {
    categories: () => [],
    currentSlug: undefined,
});
</script>

<template>
    <div class="space-y-6 py-4">
        <!-- Section 1: Categories List -->
        <CategoryList :categories="categories" :current-slug="currentSlug" />

        <!-- Section 2: Location List -->
        <LocationList />
    </div>
</template>
