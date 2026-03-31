<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

interface BlogPost {
    id: number;
    title: string;
    slug: string;
    featured_image_url: string | null;
}

interface Props {
    posts: BlogPost[];
}

defineProps<Props>();
const { route } = useRoute();
</script>

<template>
    <div class="rounded-xl border border-gray-200 bg-white p-5">
        <h3 class="mb-4 text-3xl font-semibold text-gray-700">Popular Posts</h3>
        <div class="space-y-3">
            <Link
                v-for="post in posts"
                :key="post.id"
                :href="route('blog.show', { slug: post.slug })"
                class="flex items-start gap-3"
            >
                <img
                    :src="post.featured_image_url || 'https://picsum.photos/seed/blog-popular-' + post.id + '/220/220'"
                    :alt="post.title"
                    class="h-20 w-20 rounded-xl object-cover"
                />
                <div class="min-w-0">
                    <h4 class="line-clamp-2 text-2xl font-medium leading-tight text-gray-700">
                        {{ post.title }}
                    </h4>
                    <p class="mt-1 text-lg text-gray-400">8 min read</p>
                </div>
            </Link>
        </div>
    </div>
</template>
