<script setup lang="ts">
import CategoryList from './CategoryList.vue';
import LocationList from './LocationList.vue';

interface Props {
    currentSlug?: string;
    categorySlugForUrl?: string;
    locationSlugForUrl?: string;
}

const props = withDefaults(defineProps<Props>(), {
    currentSlug: undefined,
    categorySlugForUrl: undefined,
    locationSlugForUrl: undefined,
});
</script>

<template>
    <div class="space-y-6 py-4">
        <!-- Section 1: Categories List (loads via API) -->
        <CategoryList
            :current-slug="currentSlug"
            :current-location-slug="locationSlugForUrl ?? undefined"
        />

        <!-- Section 2: Location List -->
        <LocationList
            :current-category-slug="categorySlugForUrl"
            :current-location-slug="locationSlugForUrl ?? undefined"
        />
    </div>
</template>
