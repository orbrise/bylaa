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
    <!-- Mobile Category Navbar - Only visible on mobile; z-index + top bleed cover stray WebSearch pixels under fixed header -->
    <div class="relative z-[1001] md:hidden">
        <div
            class="pointer-events-none absolute -top-2 left-0 right-0 z-0 h-3 bg-white"
            aria-hidden="true"
        />
        <div class="relative z-[1] bg-white py-2">
            <!-- Horizontal Scrollable Category List -->
            <div class="flex  gap-2 overflow-x-auto scrollbar-hide">
                <Link v-for="category in categories" :key="category.id"
                    :href="route('listing', { slug: category.slug })"
                    class="shrink-0  px-3 py-2 rounded-lg border border-gray-darker text-sm  text-[#737373] font-medium bg-white transition-all duration-200 hover:bg-orange hover:text-white hover:border-orange whitespace-nowrap"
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
