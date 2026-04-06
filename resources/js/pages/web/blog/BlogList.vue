<script setup lang="ts">
import BlogSearchbar from '@/components/web/pages/blog/BlogSearchbar.vue';
import BlogSidebar from '@/components/web/pages/blog/BlogSidebar.vue';
import BlogSidebarUpdates from '@/components/web/pages/blog/BlogSidebarUpdates.vue';
import ContactSupport from '@/components/web/pages/blog/ContactSupport.vue';
import { useRoute } from '@/composables/useRoute';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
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
    author_name?: string | null;
    featured_image_url: string | null;
    published_at: string | null;
    is_featured: boolean;
    reading_time_minutes?: number;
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
        /** Total matching posts (paginator). */
        total?: number;
    };
    categories: BlogCategory[];
    filters?: {
        category?: string;
        search?: string;
    };
}

const props = defineProps<Props>();
const { route } = useRoute();

const articlesFoundLabel = computed(() => {
    const total = props.posts.total ?? props.posts.data.length;
    if (total === 0) {
        return 'No articles found';
    }
    if (total === 1) {
        return '1 article found';
    }
    return `${total} articles found`;
});

/** Laravel paginator: first link is Previous, last is Next, middle are page # / ellipsis. */
const paginatorPrev = computed(() => props.posts.links?.[0] ?? null);
const paginatorNext = computed(() => {
    const L = props.posts.links;
    return L && L.length > 0 ? L[L.length - 1] : null;
});
const paginatorPageLinks = computed(() => {
    const L = props.posts.links;
    if (!L || L.length <= 2) return [];
    return L.slice(1, -1);
});

function paginationLabelText(label: string): string {
    return label
        .replace(/&amp;/g, '&')
        .replace(/&hellip;/gi, '…')
        .replace(/&#8230;/g, '…')
        .replace(/<[^>]*>/g, '');
}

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

    featuredIndex.value =
        (featuredIndex.value + 1) % props.featuredPosts.length;
};

const previousFeatured = (): void => {
    if (props.featuredPosts.length <= 1) {
        return;
    }

    featuredIndex.value =
        (featuredIndex.value - 1 + props.featuredPosts.length) %
        props.featuredPosts.length;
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

/** Preserve active search when using category chips. */
const blogIndexParams = (categorySlug?: string): Record<string, string> => {
    const q: Record<string, string> = {};
    if (categorySlug) {
        q.category = categorySlug;
    }
    const term = props.filters?.search?.trim();
    if (term) {
        q.search = term;
    }
    return q;
};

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

const featuredAuthorDisplayName = (post: BlogPost): string => {
    const n = post.author_name?.trim();
    return n || 'Bylaa Team';
};

const featuredAuthorInitials = (post: BlogPost): string => {
    const name = featuredAuthorDisplayName(post);
    const parts = name.split(/\s+/).filter(Boolean);
    if (parts.length >= 2) {
        return (parts[0][0] + parts[1][0]).toUpperCase();
    }
    return name.slice(0, 2).toUpperCase() || 'B';
};

const featuredReadTimeLabel = (post: BlogPost): string => {
    const mins = post.reading_time_minutes ?? 1;
    return `${mins} min read`;
};
</script>

<template>
    <Head title="Blog" />
    <WebLayout mainClass="bg-white" :show-blog-menu="true" :show-navbar="false" :show-search="false" >
        <div class="max-w-8xl mx-auto w-full py-6">
            <section v-if="featuredPosts.length > 0" class="mb-8">
                <div class="mb-1 flex items-center gap-2">
                    <svg
                        width="26"
                        height="15"
                        viewBox="0 0 26 15"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M17.6152 1H24.9998V8.38462"
                            stroke="#1ABCFE"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M25 1L14.5692 11.4308C14.3967 11.5999 14.1647 11.6946 13.9231 11.6946C13.6815 11.6946 13.4495 11.5999 13.2769 11.4308L9.03077 7.18462C8.85822 7.01548 8.62623 6.92075 8.38462 6.92075C8.143 6.92075 7.91101 7.01548 7.73846 7.18462L1 13.9231"
                            stroke="#1ABCFE"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>

                    <h2
                        class="text-large xxl:text-xlarge text-black-darker font-medium"
                    >
                        Featured Articles
                    </h2>
                </div>
                <p class="text-pcity text-nsmall mb-3">
                    Handpicked articles to help you succeed on Bylaa
                </p>
                <div
                    class="border-gray-normal relative overflow-hidden rounded-xl border bg-white"
                    @mouseenter="stopAutoplay"
                    @mouseleave="startAutoplay"
                >
                    <Link
                        v-if="currentFeaturedPost"
                        :href="
                            route('blog.show', {
                                slug: currentFeaturedPost.slug,
                            })
                        "
                        class="grid grid-cols-1 md:grid-cols-12 md:h-[280px] lg:h-[360px]"
                    >
                        <div
                            class="relative min-h-[200px] overflow-hidden md:col-span-5  md:min-h-0 md:h-full md:max-h-full"
                        >
                            <img
                                :src="
                                    currentFeaturedPost.featured_image_url ||
                                    'https://picsum.photos/seed/blog-featured-' +
                                        currentFeaturedPost.id +
                                        '/1000/600'
                                "
                                :alt="currentFeaturedPost.title"
                                class="h-full w-full object-cover md:absolute md:inset-0 md:h-full md:w-full"
                            />
                            <span
                                class="bgc-lightest-green pointer-events-none absolute top-3 left-3 z-10 inline-flex max-w-[calc(100%-1.5rem)] items-center rounded-full px-2.5 py-1 text-xs font-medium text-white"
                            >
                                {{
                                    currentFeaturedPost.category?.name ||
                                    'General'
                                }}
                            </span>
                        </div>
                        <div
                            class="flex   flex-col gap-4 overflow-hidden p-2 md:p-3 lg:p-5 md:col-span-7"
                        >
                            <h3
                                class="  text-xlarge xxl:text-2xlarge text-black-darker line-clamp-1 h-[1.5rem] lg:h-[2rem] shrink-0 font-medium leading-tight"
                            >
                                {{ currentFeaturedPost.title }}
                            </h3>
                            <p
                                class=" pe-2 text-nsmal text-pcity mb-0 md:h-22 lg:h-34 shrink-0 overflow-hidden leading-snug  md:line-clamp-4 line-clamp-6 "
                            >
                                {{ currentFeaturedPost.description || '' }}
                            </p>
                            <div
                                class=" flex h-[4.4rem] shrink-0 flex-wrap items-center gap-x-5 lg:gap-x-6 gap-y-2 overflow-hidden"
                            >
                                <div
                                    class="flex max-w-full min-w-0 items-center gap-3"
                                >
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-800"
                                        aria-hidden="true"
                                    >
                                        {{
                                            featuredAuthorInitials(
                                                currentFeaturedPost,
                                            )
                                        }}
                                    </div>
                                    <div class="min-w-0">
                                        <p
                                            class="text-nsmall text-black-light font-medium"
                                        >
                                            {{
                                                featuredAuthorDisplayName(
                                                    currentFeaturedPost,
                                                )
                                            }}
                                        </p>
                                        <p class="text-xsmall text-pcity">
                                            Author
                                        </p>
                                    </div>
                                </div>

                                <div
                                    v-if="currentFeaturedPost.published_at"
                                    class="text-small text-gray-dark flex items-start gap-1.5"
                                >
                                    <svg
                                        width="18"
                                        height="17"
                                        viewBox="0 0 21 20"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M14.7002 0.0996094C14.9535 0.0996589 15.1953 0.19608 15.373 0.365234C15.5507 0.534435 15.6504 0.762923 15.6504 1V2.09961H17.8496C18.6601 2.09961 19.4371 2.40674 20.0088 2.95117C20.5801 3.49542 20.9004 4.23259 20.9004 5V17L20.8848 17.2861C20.8157 17.9487 20.5087 18.5726 20.0088 19.0488C19.4371 19.5933 18.6601 19.9004 17.8496 19.9004H3.15039C2.33995 19.9004 1.56286 19.5933 0.991211 19.0488C0.419869 18.5046 0.0996094 17.7674 0.0996094 17V5C0.0996094 4.23259 0.419869 3.49542 0.991211 2.95117C1.56286 2.40674 2.33995 2.09961 3.15039 2.09961H5.34961V1C5.34961 0.762923 5.44929 0.534436 5.62695 0.365234C5.80471 0.19608 6.04652 0.0996585 6.2998 0.0996094C6.55329 0.0996094 6.79581 0.195875 6.97363 0.365234C7.15127 0.534432 7.25 0.762939 7.25 1V2.09961H13.75V1C13.75 0.762939 13.8487 0.534432 14.0264 0.365234C14.2042 0.195875 14.4467 0.0996094 14.7002 0.0996094ZM2 17C2 17.2934 2.1227 17.5734 2.33887 17.7793C2.55486 17.985 2.84694 18.0996 3.15039 18.0996H17.8496C18.1531 18.0996 18.4451 17.985 18.6611 17.7793C18.8773 17.5734 19 17.2934 19 17V9.90039H2V17ZM3.15039 3.90039C2.84694 3.90039 2.55486 4.01502 2.33887 4.2207C2.1227 4.42657 2 4.70664 2 5V8.09961H19V5C19 4.70664 18.8773 4.42657 18.6611 4.2207C18.4451 4.01502 18.1531 3.90039 17.8496 3.90039H15.6504V5C15.6504 5.23708 15.5507 5.46556 15.373 5.63477C15.1953 5.80392 14.9535 5.90034 14.7002 5.90039C14.4467 5.90039 14.2042 5.80412 14.0264 5.63477C13.8487 5.46557 13.75 5.23706 13.75 5V3.90039H7.25V5C7.25 5.23706 7.15127 5.46557 6.97363 5.63477C6.79581 5.80412 6.55329 5.90039 6.2998 5.90039C6.04652 5.90034 5.80471 5.80392 5.62695 5.63477C5.44929 5.46556 5.34961 5.23708 5.34961 5V3.90039H3.15039Z"
                                            fill="#999999"
                                            stroke="white"
                                            stroke-width="0.2"
                                        />
                                    </svg>

                                    <span>{{
                                        formatDate(
                                            currentFeaturedPost.published_at,
                                        )
                                    }}</span>
                                </div>

                                <div
                                    class="text-gray-dark flex items-center gap-1 text-sm  mt-1 md:mt-0  ml-1 md:ml-0"
                                >
                                    <svg
                                        width="18"
                                        height="20"
                                        viewBox="0 0 21 23"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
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
                                    <span>{{
                                        featuredReadTimeLabel(
                                            currentFeaturedPost,
                                        )
                                    }}</span>
                                </div>
                            </div>
                            <p
                                class="text-light-purple flex shrink-0 items-center gap-2 mt-1 text-nsmall font-medium"
                            >
                                Read Full Article
                                <span
                                    ><svg
                                        width="17"
                                        height="11"
                                        viewBox="0 0 17 11"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M16.0996 5.5L10.4996 -2.44784e-07L9.49961 1L13.1996 4.8L-0.000391216 4.8L-0.000391282 6.3L13.1996 6.3L9.49961 10L10.4996 11L16.0996 5.5Z"
                                            fill="#7B7BFF"
                                        />
                                    </svg>
                                </span>
                            </p>
                        </div>
                    </Link>

                    <!-- <button
                        v-if="featuredPosts.length > 1"
                        type="button"
                        class="absolute top-1/2 left-3 hidden h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-gray-200 bg-white/90 shadow-sm transition hover:bg-white lg:flex"
                        aria-label="Previous featured article"
                        @click="previousFeatured"
                    >
                        <svg
                            class="block aspect-[11/20] w-auto shrink-0 origin-center scale-x-[-1]"
                            width="17"
                            height="17"
                            stroke-width="1.5"
                            viewBox="0 0 11 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >
                            <path
                                fill-rule="evenodd"
                                clip-rule="evenodd"
                                d="M10.5626 11.1109L2.11223 20L0 17.7781L7.39429 10L0 2.22187L2.11223 0L10.5626 8.88906C10.8427 9.18373 11 9.58334 11 10C11 10.4167 10.8427 10.8163 10.5626 11.1109Z"
                                fill="#434343"
                            />
                        </svg>
                    </button>
                    <button
                        v-if="featuredPosts.length > 1"
                        type="button"
                        class="absolute top-1/2 right-2 hidden h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-gray-200 bg-white/90 shadow-sm transition hover:bg-white lg:flex"
                        aria-label="Next featured article"
                        @click="nextFeatured"
                    >
                        <svg
                            width="16"
                            height="16"
                            viewBox="0 0 11 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                fill-rule="evenodd"
                                clip-rule="evenodd"
                                d="M10.5626 11.1109L2.11223 20L0 17.7781L7.39429 10L0 2.22187L2.11223 0L10.5626 8.88906C10.8427 9.18373 11 9.58334 11 10C11 10.4167 10.8427 10.8163 10.5626 11.1109Z"
                                fill="#434343"
                            />
                        </svg>
                    </button> -->

                <div
                    v-if="featuredPosts.length > 1"
                    class="pointer-events-auto absolute top-1/2 right-2 z-20 flex -translate-y-1/2 flex-col items-center gap-2.5 md:right-2"
                    role="tablist"
                    aria-label="Featured articles"
                >
                    <button
                        v-for="(post, index) in featuredPosts"
                        :key="post.id"
                        type="button"
                        class="h-2.5 w-2.5 shrink-0 rounded-full transition focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400 focus-visible:ring-offset-2"
                        :class="
                            featuredIndex === index
                                ? 'bgc-orange h-3.5 w-3.5'
                                : 'bg-gray-300 hover:bg-gray-400'
                        "
                        :aria-label="`Go to slide ${index + 1}`"
                        :aria-selected="featuredIndex === index"
                        role="tab"
                        @click.stop="goToFeatured(index)"
                    />
                </div>
                </div>
            </section>

            <section
                class="mb-3 flex flex-col items-start justify-between lg:flex-row lg:items-center"
            >
                <div class="mb-3 flex flex-wrap items-center gap-2 lg:mb-0">
                    <Link
                        :href="route('blog.index', blogIndexParams())"
                        :class="[
                            'text-small rounded-full px-5 py-2 font-medium transition',
                            !filters?.category
                                ? 'bgc-light-blue text-white'
                                : 'bgc-gray-light border-graylightest text-black-darker border',
                        ]"
                    >
                        All Posts
                    </Link>
                    <Link
                        v-for="category in categories"
                        :key="category.id"
                        :href="
                            route('blog.index', blogIndexParams(category.slug))
                        "
                        :class="[
                            'text-small rounded-full px-5 py-2 font-medium transition',
                            filters?.category === category.slug
                                ? 'bgc-light-blue text-white'
                                : 'bgc-gray-light border-graylightest text-black-darker border',
                        ]"
                    >
                        {{ category.name }}
                    </Link>
                </div>
                <div>
                    <BlogSearchbar
                        :search-query="filters?.search"
                        :active-category="filters?.category"
                    />
                </div>
            </section>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <section class="lg:col-span-9">
                    <h2 class="text-xxlarge text-black-darker mb-1 font-medium">
                        Latest Articles
                    </h2>
                    <p class="text-normal text-pcity mb-3">
                        {{ articlesFoundLabel }}
                    </p>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 md:grid-cols-2 lg:grid-cols-3 ">
                        <article
                            v-for="post in posts.data"
                            :key="post.id"
                            class="overflow-hidden rounded-md bg-white"
                        >
                            <img
                                :src="
                                    post.featured_image_url ||
                                    'https://picsum.photos/seed/blog-' +
                                        post.id +
                                        '/700/420'
                                "
                                :alt="post.title"
                                class="h-52 w-full rounded-md object-cover"
                            />
                            <div class="space-y-2 py-3">
                                <div
                                    class="flex flex-wrap items-center gap-x-10 gap-y-1"
                                >
                                    <div
                                        v-if="post.published_at"
                                        class="text-xsmall text-gray-dark flex items-center gap-1.5"
                                    >
                                        <svg
                                            width="13"
                                            height="12"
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
                                        <span>{{
                                            formatDate(post.published_at)
                                        }}</span>
                                    </div>
                                    <div
                                        class="text-xsmall text-gray-dark flex items-center gap-1"
                                    >
                                        <svg
                                            width="13"
                                            height="15"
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
                                        <span>{{
                                            featuredReadTimeLabel(post)
                                        }}</span>
                                    </div>
                                </div>

                                <h3
                                    class="text-normal text-black-darker line-clamp-2 font-medium"
                                >
                                    {{ post.title }}
                                </h3>
                                <p class="text-small text-pcity line-clamp-2">
                                    {{ post.description || '' }}
                                </p>
                                <Link
                                    :href="
                                        route('blog.show', { slug: post.slug })
                                    "
                                    class="text-small text-light-purple flex items-center gap-2 font-medium"
                                >
                                    Read Full Article
                                    <span
                                        ><svg
                                            width="17"
                                            height="11"
                                            viewBox="0 0 17 11"
                                            fill="none"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                            <path
                                                d="M16.0996 5.5L10.4996 -2.44784e-07L9.49961 1L13.1996 4.8L-0.000391216 4.8L-0.000391282 6.3L13.1996 6.3L9.49961 10L10.4996 11L16.0996 5.5Z"
                                                fill="#7B7BFF"
                                            />
                                        </svg>
                                    </span>
                                </Link>
                            </div>
                        </article>
                    </div>

                    <div
                        v-if="posts.links.length > 0"
                        class="flex justify-center pt-4 md:py-10"
                    >
                        <nav
                            class="border-gray-normal flex w-full max-w-lg items-stretch overflow-hidden rounded-md border bg-white"
                            aria-label="Pagination"
                        >
                            <Link
                                v-if="paginatorPrev?.url"
                                :href="paginatorPrev.url"
                                class="text-light-purple flex flex-1 items-center justify-center gap-2 border-r border-gray-200 px-4 py-3 text-sm font-semibold tracking-wide uppercase transition-colors hover:bg-sky-50/60"
                            >
                                <span
                                    ><svg
                                        width="16"
                                        height="12"
                                        viewBox="0 0 18 14"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M1 7L7 1M1 7L7 13M1 7H11.5M17 7H14.5"
                                            stroke="#7B7BFF"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>
                                PREV
                            </Link>
                            <span
                                v-else
                                class="flex flex-1 cursor-default items-center justify-center gap-2 border-r border-gray-200 px-4 py-3 text-sm font-semibold tracking-wide text-gray-400 uppercase select-none"
                            >
                                <span
                                    ><svg
                                        width="16"
                                        height="12"
                                        viewBox="0 0 18 14"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M1 7L7 1M1 7L7 13M1 7H11.5M17 7H14.5"
                                            stroke="#BABABA"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>
                                PREV
                            </span>

                            <div
                                class="flex flex-[1.6] flex-wrap items-center justify-center gap-x-2 gap-y-2 border-r border-gray-200 px-2 py-3 md:gap-x-4 md:px-4"
                            >
                                <template
                                    v-for="(link, idx) in paginatorPageLinks"
                                    :key="`p-${idx}-${link.label}-${link.url || ''}`"
                                >
                                    <Link
                                        v-if="link.url"
                                        :href="link.url"
                                        class="min-w-[1.25rem] text-center text-small transition-colors"
                                        :class="
                                            link.active
                                                ? ' font-semibold text-light-purple'
                                                : 'text-gray-light hover:text-light-purple'
                                        "
                                    >
                                        {{ paginationLabelText(link.label) }}
                                    </Link>
                                    <span
                                        v-else
                                        class="min-w-[1.25rem] px-0.5 text-center text-sm font-semibold text-gray-500"
                                    >
                                        {{ paginationLabelText(link.label) }}
                                    </span>
                                </template>
                            </div>

                            <Link
                                v-if="paginatorNext?.url"
                                :href="paginatorNext.url"
                                class="text-light-purple flex flex-1 items-center justify-center gap-2 px-4 py-3 text-sm font-semibold tracking-wide uppercase transition-colors hover:bg-sky-50/60"
                            >
                                NEXT
                                <span>
                                    <svg
                                        width="16"
                                        height="12"
                                        viewBox="0 0 18 14"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M17 7L11 1M17 7L11 13M17 7H6.5M1 7H3.5"
                                            stroke="#7B7BFF"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>
                            </Link>
                            <span
                                v-else
                                class="flex flex-1 cursor-default items-center justify-center gap-2 px-4 py-3 text-sm font-semibold tracking-wide text-gray-400 uppercase select-none"
                            >
                                NEXT
                                <span
                                    ><svg
                                        width="16"
                                        height="12"
                                        viewBox="0 0 18 14"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M17 7L11 1M17 7L11 13M17 7H6.5M1 7H3.5"
                                            stroke="#BABABA"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>
                            </span>
                        </nav>
                    </div>
                </section>

                <div class="lg:col-span-3">
                    <BlogSidebar
                        :categories="categories"
                        :active-category="filters?.category"
                        :search-query="filters?.search"
                        :tags="sidebarTags"
                    />
                    <BlogSidebarUpdates
                        class="mt-4"
                        title="Never Miss an Update"
                        description="Get the latest tips and guides delivered to your inbox."
                    />
                    <ContactSupport class="mt-4 mb-10" />
                </div>
            </div>
        </div>
    </WebLayout>
</template>
