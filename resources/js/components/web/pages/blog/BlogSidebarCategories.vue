<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

interface BlogCategory {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    categories: BlogCategory[];
    activeCategory?: string;
    searchQuery?: string;
}

const props = defineProps<Props>();
const { route } = useRoute();

function indexQuery(categorySlug?: string): Record<string, string> {
    const q: Record<string, string> = {};
    if (categorySlug) {
        q.category = categorySlug;
    }
    const term = props.searchQuery?.trim();
    if (term) {
        q.search = term;
    }
    return q;
}
</script>

<template>
    <div class="rounded-lg border border-gray-normal bg-white p-4">
        <div class="flex items-center gap-2.5 mb-5">
        <svg width="20" height="20" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M22.3215 11.017L11.9715 0.667001C11.5403 0.239292 10.9574 -0.000483947 10.35 7.3337e-07H2.3C1.69 7.3337e-07 1.10499 0.242321 0.673655 0.673655C0.242321 1.10499 7.2212e-07 1.69 7.2212e-07 2.3V10.35C-0.000239765 10.6535 0.0595892 10.954 0.176039 11.2343C0.292489 11.5146 0.463257 11.769 0.678501 11.983L11.0285 22.333C11.4597 22.7607 12.0426 23.0005 12.65 23C13.259 22.9974 13.8421 22.7534 14.2715 22.3215L22.3215 14.2715C22.7534 13.8421 22.9974 13.259 23 12.65C23.0002 12.3465 22.9404 12.046 22.824 11.7657C22.7075 11.4854 22.5367 11.231 22.3215 11.017ZM12.65 20.7L2.3 10.35V2.3H10.35L20.7 12.65M5.175 3.45C5.51617 3.45 5.84968 3.55117 6.13336 3.74072C6.41703 3.93026 6.63813 4.19967 6.76869 4.51487C6.89925 4.83007 6.93341 5.17691 6.86685 5.51153C6.80029 5.84615 6.636 6.15351 6.39476 6.39476C6.15351 6.636 5.84615 6.80029 5.51153 6.86685C5.17691 6.93341 4.83007 6.89925 4.51487 6.76869C4.19967 6.63813 3.93026 6.41703 3.74072 6.13336C3.55117 5.84968 3.45 5.51617 3.45 5.175C3.45 4.7175 3.63174 4.27874 3.95524 3.95524C4.27874 3.63174 4.7175 3.45 5.175 3.45Z" fill="#1ABCFE"/>
</svg>

        <h3 class="  text-large xxl:text-xlarge  text-black-darker">Categories</h3>
        </div>
        <div class="space-y-4 ml-8 ">
            <Link
                :href="route('blog.index', indexQuery())"
                class="block text-normal xxl:text-large transition"
                :class="!activeCategory ? ' text-black-darker' : 'text-gray-500'"
            >
                All Posts
            </Link>
            <Link
                v-for="category in categories"
                :key="category.id"
                :href="route('blog.index', indexQuery(category.slug))"
                class="block text-normal xxl:text-large transition"
                :class="activeCategory === category.slug ? 'font-medium text-black-darker' : 'text-gray-500'"
            >
                {{ category.name }}
            </Link>
        </div>
    </div>
</template>
