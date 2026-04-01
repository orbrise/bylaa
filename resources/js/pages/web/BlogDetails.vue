<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import BlogSidebarPopularPosts from '@/components/web/pages/blog/BlogSidebarPopularPosts.vue';
import BlogSidebarUpdates from '@/components/web/pages/blog/BlogSidebarUpdates.vue';
import BlogShareIcons from '@/components/web/pages/blog/BlogShareIcons.vue';
import BlogCommentForm from '@/components/web/pages/blog/BlogCommentForm.vue';
import BlogCommentList from '@/components/web/pages/blog/BlogCommentList.vue';

interface BlogCategory {
    id: number;
    name: string;
    slug: string;
}

interface BlogPost {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    body: string | null;
    featured_image_url: string | null;
    published_at: string | null;
    category?: BlogCategory | null;
}

interface Props {
    post: BlogPost;
    relatedPosts: BlogPost[];
}

defineProps<Props>();
const { route } = useRoute();

const formatDate = (value: string | null): string => {
    if (!value) {
        return '';
    }

    return new Date(value).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const designComments = [
    {
        id: 1,
        author: 'Ahmed Al-Rashid',
        avatar: 'https://picsum.photos/seed/blog-comment-ahmed/120/120',
        text: 'Great article! Very helpful tips. I used these strategies when buying my apartment last year.',
        ago: '2 days ago',
    },
    {
        id: 2,
        author: 'Lisa Chen',
        avatar: 'https://picsum.photos/seed/blog-comment-lisa/120/120',
        text: 'Thanks for sharing these insights. The section about home inspection was particularly useful.',
        ago: '5 days ago',
    },
    {
        id: 3,
        author: 'Omar Hassan',
        avatar: 'https://picsum.photos/seed/blog-comment-omar/120/120',
        text: 'Excellent guide! Bookmarked for future reference. Do you have any tips for first-time sellers?',
        ago: '1 week ago',
    },
];
</script>

<template>
    <Head :title="post.title" />
    <WebLayout mainClass="bg-white">
        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <Link :href="route('blog.index')" class="mb-4 inline-block text-sm font-medium text-blue-600">
                ← Back to Blog
            </Link>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <article class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                        <img
                            :src="post.featured_image_url || 'https://picsum.photos/seed/blog-detail-' + post.id + '/1200/700'"
                            :alt="post.title"
                            class="h-72 w-full object-cover"
                        />
                        <div class="space-y-4 p-6">
                            <p class="text-sm text-gray-500">
                                {{ post.category?.name || 'General' }} · {{ formatDate(post.published_at) }}
                            </p>
                            <h1 class="text-3xl font-bold text-gray-900">{{ post.title }}</h1>
                            <p v-if="post.description" class="text-base leading-relaxed text-gray-700">{{ post.description }}</p>
                            <div class="prose max-w-none text-gray-800" v-html="post.body || ''" />
                        </div>
                    </article>

                    <section class="mt-8">
                        <BlogCommentForm :total-comments="designComments.length" />
                        <BlogCommentList :comments="designComments" />
                    </section>

                    <section v-if="relatedPosts.length > 0" class="mt-8">
                        <h2 class="mb-4 text-2xl font-medium text-gray-900">Related Articles</h2>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <Link
                                v-for="related in relatedPosts"
                                :key="related.id"
                                :href="route('blog.show', { slug: related.slug })"
                                class="overflow-hidden rounded-xl border border-gray-200 bg-white"
                            >
                                <img
                                    :src="related.featured_image_url || 'https://picsum.photos/seed/blog-related-' + related.id + '/700/420'"
                                    :alt="related.title"
                                    class="h-32 w-full object-cover"
                                />
                                <div class="p-3">
                                    <h3 class="line-clamp-2 text-sm font-semibold text-gray-900">{{ related.title }}</h3>
                                </div>
                            </Link>
                        </div>
                    </section>
                </div>

                <aside class="space-y-4 lg:col-span-4">
                    <BlogShareIcons :title="post.title" />
                    <BlogSidebarPopularPosts :posts="relatedPosts" />
                    <BlogSidebarUpdates
                        class="mt-4"
                        title="Get Updates"
                        description="Subscribe to receive the latest articles"
                    />
                </aside>
            </div>
        </div>
    </WebLayout>
</template>
