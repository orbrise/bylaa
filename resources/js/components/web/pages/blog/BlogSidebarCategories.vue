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
}

defineProps<Props>();
const { route } = useRoute();
</script>

<template>
    <div class="rounded-xl border border-gray-200 bg-white p-5">
        <h3 class="mb-4 text-3xl font-semibold text-gray-700">Categories</h3>
        <div class="space-y-3">
            <Link
                :href="route('blog.index')"
                class="block text-2xl transition"
                :class="!activeCategory ? 'font-semibold text-gray-700' : 'text-gray-500 hover:text-gray-700'"
            >
                All Posts
            </Link>
            <Link
                v-for="category in categories"
                :key="category.id"
                :href="route('blog.index', { category: category.slug })"
                class="block text-2xl transition"
                :class="activeCategory === category.slug ? 'font-semibold text-gray-700' : 'text-gray-500 hover:text-gray-700'"
            >
                {{ category.name }}
            </Link>
        </div>
    </div>
</template>
