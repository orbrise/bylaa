<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import BlogSidebar from '@/components/web/pages/blog/BlogSidebar.vue';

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
    featured_image_url: string | null;
    published_at: string | null;
    is_featured: boolean;
    category?: BlogCategory | null;
}

interface PaginationLink {
    label: string;
    url: string | null;
    active: boolean;
}

interface Props {
    featuredPosts: BlogPost[];
    posts: {
        data: BlogPost[];
        links: PaginationLink[];
    };
    categories: BlogCategory[];
    filters?: {
        category?: string;
    };
}

const props = defineProps<Props>();
const { route } = useRoute();
const featuredIndex = ref(0);
let autoplayTimer: number | null = null;
const sidebarTags = [
    'Quick Selling',
    'Price Guide',
    'Photography',
    'Safety',
    'Negotiation',
    'Vehicles',
    'Real Estate',
    'Electronics',
];

const currentFeaturedPost = computed<BlogPost | null>(() => {
    if (props.featuredPosts.length === 0) {
        return null;
    }

    return props.featuredPosts[featuredIndex.value] ?? props.featuredPosts[0];
});

const nextFeatured = (): void => {
    if (props.featuredPosts.length <= 1) {
        return;
    }

    featuredIndex.value = (featuredIndex.value + 1) % props.featuredPosts.length;
};

const previousFeatured = (): void => {
    if (props.featuredPosts.length <= 1) {
        return;
    }

    featuredIndex.value = (featuredIndex.value - 1 + props.featuredPosts.length) % props.featuredPosts.length;
};

const goToFeatured = (index: number): void => {
    featuredIndex.value = index;
};

const startAutoplay = (): void => {
    if (props.featuredPosts.length <= 1) {
        return;
    }

    autoplayTimer = window.setInterval(() => {
        nextFeatured();
    }, 4500);
};

const stopAutoplay = (): void => {
    if (autoplayTimer !== null) {
        window.clearInterval(autoplayTimer);
        autoplayTimer = null;
    }
};

onMounted(() => {
    startAutoplay();
});

onUnmounted(() => {
    stopAutoplay();
});

const formatDate = (value: string | null): string => {
    if (!value) {
        return '';
    }

    return new Date(value).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};
</script>

<template>
    <Head title="Blog" />
    <WebLayout mainClass="bg-white">
        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <section v-if="featuredPosts.length > 0" class="mb-8">
                <h2 class="mb-3 text-2xl font-semibold text-gray-900">Featured Articles</h2>
                <div
                    class="relative overflow-hidden rounded-2xl border border-gray-200 bg-white"
                    @mouseenter="stopAutoplay"
                    @mouseleave="startAutoplay"
                >
                    <Link
                        v-if="currentFeaturedPost"
                        :href="route('blog.show', { slug: currentFeaturedPost.slug })"
                        class="grid grid-cols-1 md:grid-cols-12"
                    >
                        <img
                            :src="currentFeaturedPost.featured_image_url || 'https://picsum.photos/seed/blog-featured-' + currentFeaturedPost.id + '/1000/600'"
                            :alt="currentFeaturedPost.title"
                            class="h-56 w-full object-cover md:col-span-5 md:h-full"
                        />
                        <div class="space-y-3 p-5 md:col-span-7">
                            <p class="text-xs font-medium text-blue-600">
                                {{ currentFeaturedPost.category?.name || 'General' }}
                            </p>
                            <h3 class="line-clamp-2 text-2xl font-semibold text-gray-900">{{ currentFeaturedPost.title }}</h3>
                            <p class="line-clamp-3 text-sm text-gray-600">{{ currentFeaturedPost.description || '' }}</p>
                            <p class="pt-2 text-sm font-medium text-blue-600">Read Full Article →</p>
                        </div>
                    </Link>

                    <button
                        v-if="featuredPosts.length > 1"
                        type="button"
                        class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full border border-gray-200 bg-white/90 p-2 text-gray-700 shadow-sm transition hover:bg-white"
                        aria-label="Previous featured article"
                        @click="previousFeatured"
                    >
                        ‹
                    </button>
                    <button
                        v-if="featuredPosts.length > 1"
                        type="button"
                        class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full border border-gray-200 bg-white/90 p-2 text-gray-700 shadow-sm transition hover:bg-white"
                        aria-label="Next featured article"
                        @click="nextFeatured"
                    >
                        ›
                    </button>
                </div>

                <div v-if="featuredPosts.length > 1" class="mt-3 flex items-center justify-center gap-2">
                    <button
                        v-for="(post, index) in featuredPosts"
                        :key="post.id"
                        type="button"
                        class="h-2.5 w-2.5 rounded-full transition"
                        :class="featuredIndex === index ? 'bg-sky-500' : 'bg-gray-300 hover:bg-gray-400'"
                        :aria-label="`Go to slide ${index + 1}`"
                        @click="goToFeatured(index)"
                    />
                </div>
            </section>

            <section class="mb-5 flex flex-wrap items-center gap-2">
                <Link
                    :href="route('blog.index')"
                    :class="[
                        'rounded-full px-4 py-2 text-sm font-medium transition',
                        !filters?.category ? 'bg-sky-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                    ]"
                >
                    All Posts
                </Link>
                <Link
                    v-for="category in categories"
                    :key="category.id"
                    :href="route('blog.index', { category: category.slug })"
                    :class="[
                        'rounded-full px-4 py-2 text-sm font-medium transition',
                        filters?.category === category.slug ? 'bg-sky-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                    ]"
                >
                    {{ category.name }}
                </Link>
            </section>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <section class="lg:col-span-8">
                    <h2 class="mb-4 text-2xl font-semibold text-gray-900">Latest Articles</h2>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <article
                            v-for="post in posts.data"
                            :key="post.id"
                            class="overflow-hidden rounded-xl border border-gray-200 bg-white"
                        >
                            <img
                                :src="post.featured_image_url || 'https://picsum.photos/seed/blog-' + post.id + '/700/420'"
                                :alt="post.title"
                                class="h-44 w-full object-cover"
                            />
                            <div class="space-y-2 p-4">
                                <p class="text-xs text-gray-500">{{ formatDate(post.published_at) }}</p>
                                <h3 class="line-clamp-2 text-base font-semibold text-gray-900">{{ post.title }}</h3>
                                <p class="line-clamp-2 text-sm text-gray-600">{{ post.description || '' }}</p>
                                <Link :href="route('blog.show', { slug: post.slug })" class="inline-block text-sm font-medium text-blue-600">
                                    Read Full Article
                                </Link>
                            </div>
                        </article>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <Link
                            v-for="link in posts.links"
                            :key="`${link.label}-${link.url || ''}`"
                            :href="link.url || '#'"
                            :class="[
                                'rounded-md border px-3 py-1.5 text-sm',
                                link.active ? 'border-sky-500 bg-sky-500 text-white' : 'border-gray-300 text-gray-700',
                                !link.url ? 'pointer-events-none opacity-50' : '',
                            ]"
                            v-html="link.label"
                        />
                    </div>
                </section>

                <div class="lg:col-span-4">
                    <BlogSidebar
                        :categories="categories"
                        :active-category="filters?.category"
                        :tags="sidebarTags"
                    />
                </div>
            </div>
        </div>
    </WebLayout>
</template>
