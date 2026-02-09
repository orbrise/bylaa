<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useRoute } from '@/composables/useRoute';

interface Category {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
}

interface Props {
    currentCategorySlug?: string;
}

const props = withDefaults(defineProps<Props>(), {
    currentCategorySlug: '',
});

const page = usePage();
const { route } = useRoute();

const categories = computed(() => {
    const cats = page.props.headerCategories as Category[] | undefined;
    return cats ?? [];
});
</script>

<template>
    <!-- Mobile Category Navbar - Only visible on mobile -->
    <div class="md:hidden bg-white border-b border-gray-200  top-[60px] z-[999]">
        <div class="px-4 py-3">
            <!-- Horizontal Scrollable Category List -->
            <div class="flex gap-2 overflow-x-auto scrollbar-hide -mx-4 px-4">
                <Link v-for="category in categories" :key="category.id"
                    :href="route('category', { slug: category.slug })"
                    class="flex-shrink-0 px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 bg-white transition-all duration-200 hover:bg-orange hover:text-white hover:border-orange whitespace-nowrap"
                    :class="{
                        'bgc-orange text-white border-none': props.currentCategorySlug === category.slug,
                    }">
                    {{ category.name }}
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
</style>
