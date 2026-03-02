<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useRoute } from '@/composables/useRoute';
import CategoryIcon from './CategoryIcon.vue';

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
</script>

<template>
    <section class="md:hidden bg-white mb-4">
        <div class="container mx-auto   py-3">
            <!-- Header -->
            <div class="flex items-center justify-between px-1 mb-4">
                <h2 class="text-normal  text-black-dark">Browse Categories</h2>
                <button v-if="hasMoreCategories" @click="toggleShowAll" class="text-small  text-blue transition-colors">
                    {{ showAllCategories ? 'Show less' : 'See all' }}
                </button>
            </div>
            <!-- Categories Grid -->
            <div class="grid grid-cols-4 gap-y-6 gap-x-6">
                <Link v-for="category in visibleCategories" :key="category.id" :href="route('listing', { slug: category.slug })"
                    class="flex flex-col items-center group">
                    <!-- Category Icon Component -->
                    <div class="transition-transform group-active:scale-95 mb-2">
                        <CategoryIcon
                            :icon="category.icon"
                            :color="category.color"
                            :name="category.name"
                            size="large"
                        />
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
