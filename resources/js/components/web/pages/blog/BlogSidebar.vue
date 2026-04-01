<script setup lang="ts">
import BlogSidebarCategories from '@/components/web/pages/blog/BlogSidebarCategories.vue';
import BlogSidebarTags from '@/components/web/pages/blog/BlogSidebarTags.vue';

interface BlogCategory {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    categories: BlogCategory[];
    activeCategory?: string;
    searchQuery?: string;
    tags: string[];
}

defineProps<Props>();
</script>

<template>
    <aside class="space-y-4">
        <BlogSidebarCategories
            :categories="categories"
            :active-category="activeCategory"
            :search-query="searchQuery"
        />
        <BlogSidebarTags :tags="tags" />
    </aside>
</template>
