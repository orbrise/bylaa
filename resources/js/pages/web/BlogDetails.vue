<script setup lang="ts">
import { computed } from 'vue';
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

interface BlogTag {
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
    author_name?: string | null;
    reading_time_minutes?: number;
    category?: BlogCategory | null;
    tags?: BlogTag[];
}

interface Props {
    post: BlogPost;
    relatedPosts: BlogPost[];
}

const props = defineProps<Props>();
const { route } = useRoute();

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

const authorDisplayName = (): string => {
    const n = props.post.author_name?.trim();
    return n || 'Bylaa Team';
};

const authorInitials = (): string => {
    const name = authorDisplayName();
    const parts = name.split(/\s+/).filter(Boolean);
    if (parts.length >= 2) {
        return (parts[0][0] + parts[1][0]).toUpperCase();
    }
    return name.slice(0, 2).toUpperCase() || 'B';
};

const readTimeLabel = (): string => {
    const mins = props.post.reading_time_minutes ?? 1;
    return `${mins} min read`;
};

const postTags = computed(() => props.post.tags ?? []);

const tagPillLabel = (name: string): string => {
    const t = name.trim();
    if (!t) {
        return '#';
    }
    const base = t.startsWith('#') ? t.slice(1).trim() : t;
    return base ? `#${base}` : '#';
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
        <div class="mx-auto w-full max-w-8xl  py-6 ">
            <Link :href="route('blog.index')" class="mb-4  flex items-center gap-2  text-normal font-medium text-black-darker hover:text-light-purple">
                <svg width="17" height="11" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M2.40413e-07 5.5L5.6 -2.44784e-07L6.6 1L2.9 4.8L16.1 4.8L16.1 6.3L2.9 6.3L6.6 10L5.6 11L2.40413e-07 5.5Z" fill="#4E4F50"/>
</svg>

                 Back to Blog
            </Link>

            <div class="mb-4 overflow-hidden rounded-lg bg-gray-100">
                <img
                    :src="post.featured_image_url || 'https://picsum.photos/seed/blog-detail-' + post.id + '/1200/700'"
                    :alt="post.title"
                    class="h-80 w-full object-cover "
                />
            </div>
            <p class="text-nsmall text-black-dark text-center font-medium bgc-sky-blue rounded-full px-4 py-1 w-fit mb-4">
                                {{ post.category?.name || 'General' }}
                            </p>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <article class="overflow-hidden rounded-lg bg-white">
                        <div class="space-y-4 py-2 ">

                            <h1 class="text-3xlarge font-medium text-black-darker">{{ post.title }}</h1>

                            <div
                                class="mt-3 flex flex-wrap items-center gap-6  pb-4"
                            >
                                <div class="flex max-w-full min-w-0 items-center gap-3">
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full bg-indigo-100 text-sm font-semibold text-indigo-800"
                                        aria-hidden="true"
                                    >
                                        {{ authorInitials() }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-nsmall font-medium text-black-light">
                                            {{ authorDisplayName() }}
                                        </p>
                                        <p class="text-xsmall text-pcity">Author</p>
                                    </div>
                                </div>

                                <div
                                    v-if="post.published_at"
                                    class="flex items-center gap-1 text-small text-gray-dark"
                                >
                                    <svg
                                    class="mb-0.5"
                                        width="14"
                                        height="14"
                                        viewBox="0 0 21 20"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M14.7002 0.0996094C14.9535 0.0996589 15.1953 0.19608 15.373 0.365234C15.5507 0.534435 15.6504 0.762923 15.6504 1V2.09961H17.8496C18.6601 2.09961 19.4371 2.40674 20.0088 2.95117C20.5801 3.49542 20.9004 4.23259 20.9004 5V17L20.8848 17.2861C20.8157 17.9487 20.5087 18.5726 20.0088 19.0488C19.4371 19.5933 18.6601 19.9004 17.8496 19.9004H3.15039C2.33995 19.9004 1.56286 19.5933 0.991211 19.0488C0.419869 18.5046 0.0996094 17.7674 0.0996094 17V5C0.0996094 4.23259 0.419869 3.49542 0.991211 2.95117C1.56286 2.40674 2.33995 2.09961 3.15039 2.09961H5.34961V1C5.34961 0.762923 5.44929 0.534436 5.62695 0.365234C5.80471 0.19608 6.04652 0.0996585 6.2998 0.0996094C6.55329 0.0996094 6.79581 0.195875 6.97363 0.365234C7.15127 0.534432 7.25 0.762939 7.25 1V2.09961H13.75V1C13.75 0.762939 13.8487 0.534432 14.0264 0.365234C14.2042 0.195875 14.4467 0.0996094 14.7002 0.0996094ZM2 17C2 17.2934 2.1227 17.5734 2.33887 17.7793C2.55486 17.985 2.84694 18.0996 3.15039 18.0996H17.8496C18.1531 18.0996 18.4451 17.985 18.6611 17.7793C18.8773 17.5734 19 17.2934 19 17V9.90039H2V17ZM3.15039 3.90039C2.84694 3.90039 2.55486 4.01502 2.33887 4.2207C2.1227 4.42657 2 4.70664 2 5V8.09961H19V5C19 4.70664 18.8773 4.42657 18.6611 4.2207C18.4451 4.01502 18.1531 3.90039 17.8496 3.90039H15.6504V5C15.6504 5.23708 15.5507 5.46556 15.373 5.63477C15.1953 5.80392 14.9535 5.90034 14.7002 5.90039C14.4467 5.90039 14.2042 5.80412 14.0264 5.63477C13.8487 5.46557 13.75 5.23706 13.75 5V3.90039H7.25V5C7.25 5.23706 7.15127 5.46557 6.97363 5.63477C6.79581 5.80412 6.55329 5.90039 6.2998 5.90039C6.04652 5.90034 5.80471 5.80392 5.62695 5.63477C5.44929 5.46556 5.34961 5.23708 5.34961 5V3.90039H3.15039Z"
                                            fill="#999999"
                                            stroke="white"
                                            stroke-width="0.2"
                                        />
                                    </svg>
                                    <span>{{ formatDate(post.published_at) }}</span>
                                </div>

                                <div class="flex items-center gap-1 text-small text-gray-dark">
                                    <svg
                                        width="15"
                                        height="17"
                                        viewBox="0 0 21 23"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M10.7328 21.5412L10.7217 21.5432L10.6497 21.5787L10.6295 21.5827L10.6153 21.5787L10.5434 21.5432C10.5325 21.5398 10.5244 21.5415 10.519 21.5483L10.515 21.5584L10.4978 21.9921L10.5028 22.0123L10.513 22.0255L10.6183 22.1005L10.6335 22.1045L10.6457 22.1005L10.7511 22.0255L10.7632 22.0093L10.7673 21.9921L10.75 21.5594C10.7473 21.5486 10.7416 21.5425 10.7328 21.5412ZM11.0013 21.4267L10.9882 21.4287L10.8007 21.5229L10.7906 21.5331L10.7875 21.5442L10.8058 21.9799L10.8108 21.9921L10.819 21.9992L11.0226 22.0934C11.0354 22.0968 11.0452 22.0941 11.052 22.0853L11.056 22.0711L11.0216 21.449C11.0182 21.4368 11.0115 21.4294 11.0013 21.4267ZM10.2769 21.4287C10.2724 21.426 10.2671 21.4251 10.262 21.4263C10.2569 21.4274 10.2524 21.4305 10.2495 21.4348L10.2434 21.449L10.209 22.0711C10.2097 22.0833 10.2154 22.0914 10.2262 22.0954L10.2414 22.0934L10.4451 21.9992L10.4552 21.9911L10.4593 21.9799L10.4765 21.5442L10.4734 21.5321L10.4633 21.5219L10.2769 21.4287Z"
                                            fill="#999999"
                                        />
                                        <path
                                            d="M10.1323 0C15.7284 0 20.2646 4.53624 20.2646 10.1323C20.2646 15.7284 15.7284 20.2646 10.1323 20.2646C4.53624 20.2646 0 15.7284 0 10.1323C0 4.53624 4.53624 0 10.1323 0ZM10.1323 2.02646C7.98252 2.02646 5.92076 2.88047 4.40062 4.40062C2.88047 5.92076 2.02646 7.98252 2.02646 10.1323C2.02646 12.2821 2.88047 14.3439 4.40062 15.864C5.92076 17.3842 7.98252 18.2382 10.1323 18.2382C12.2821 18.2382 14.3439 17.3842 15.864 15.864C17.3842 14.3439 18.2382 12.2821 18.2382 10.1323C18.2382 7.98252 17.3842 5.92076 15.864 4.40062C14.3439 2.88047 12.2821 2.02646 10.1323 2.02646ZM10.1323 4.05293C10.3805 4.05296 10.62 4.14408 10.8055 4.30899C10.9909 4.4739 11.1094 4.70114 11.1385 4.94761L11.1456 5.06616V9.71285L13.8884 12.4557C14.0701 12.638 14.1756 12.8827 14.1835 13.14C14.1913 13.3973 14.1009 13.6479 13.9307 13.841C13.7604 14.0341 13.5231 14.1552 13.2668 14.1796C13.0105 14.204 12.7546 14.1299 12.5509 13.9725L12.4557 13.8884L9.41597 10.8487C9.25849 10.6911 9.15735 10.4859 9.12821 10.2651L9.11909 10.1323V5.06616C9.11909 4.79744 9.22584 4.53972 9.41586 4.3497C9.60588 4.15968 9.8636 4.05293 10.1323 4.05293Z"
                                            fill="#999999"
                                        />
                                    </svg>
                                    <span>{{ readTimeLabel() }}</span>
                                </div>
                            </div>

                            <p v-if="post.description" class="text-base leading-relaxed text-gray-700">{{ post.description }}</p>

                            <div v-if="postTags.length > 0" class="mt-4">
                                <h2 class="mb-3 text-lg font-bold text-black-darker">
                                    Tags
                                </h2>
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="tag in postTags"
                                        :key="tag.id"
                                        class="rounded-full border border-gray-normal bg-white px-4 py-1.5 text-nsmall text-gray-500"
                                    >
                                        {{ tagPillLabel(tag.name) }}
                                    </span>
                                </div>
                            </div>

                            <div class="prose max-w-none text-gray-800" v-html="post.body || ''" />
                        </div>
                    </article>

                    <section class="mt-8">
                        <!-- <BlogCommentForm :total-comments="designComments.length" /> -->
                        <BlogShareIcons :title="post.title" />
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
