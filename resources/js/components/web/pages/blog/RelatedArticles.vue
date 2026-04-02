<script setup lang="ts">
import { useRoute } from '@/composables/useRoute';
import { Link } from '@inertiajs/vue3';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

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
    reading_time_minutes?: number;
    category?: BlogCategory | null;
}

interface Props {
    posts: BlogPost[];
}

const props = defineProps<Props>();
const { route } = useRoute();

const scroller = ref<HTMLElement | null>(null);
const canScrollPrev = ref(false);
const canScrollNext = ref(true);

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

const readTimeLabel = (post: BlogPost): string => {
    const mins = post.reading_time_minutes ?? 1;
    return `${mins} min read`;
};

const showArrows = computed(() => props.posts.length > 1);

function updateScrollHints(): void {
    const el = scroller.value;
    if (!el) {
        return;
    }

    const max = el.scrollWidth - el.clientWidth;
    if (max <= 4) {
        canScrollPrev.value = false;
        canScrollNext.value = false;

        return;
    }

    canScrollPrev.value = el.scrollLeft > 4;
    canScrollNext.value = el.scrollLeft < max - 4;
}

function scrollStep(direction: 1 | -1): void {
    const el = scroller.value;
    if (!el) {
        return;
    }

    const firstCard = el.querySelector('article');
    const gap = 16;
    const step = firstCard
        ? firstCard.getBoundingClientRect().width + gap
        : el.clientWidth * 0.85;

    el.scrollBy({ left: direction * step, behavior: 'smooth' });
    window.setTimeout(updateScrollHints, 350);
}

function onScroll(): void {
    updateScrollHints();
}

watch(
    () => props.posts,
    () => {
        void nextTick(() => {
            if (scroller.value) {
                scroller.value.scrollLeft = 0;
            }
            updateScrollHints();
        });
    },
    { deep: true },
);

onMounted(() => {
    void nextTick(() => {
        updateScrollHints();
    });
    window.addEventListener('resize', updateScrollHints);
});

onUnmounted(() => {
    window.removeEventListener('resize', updateScrollHints);
});
</script>

<template>
    <section v-if="posts.length > 0" class="mt-8">
        <div class="mb-3 flex items-center gap-2">
            <svg
                width="26"
                height="15"
                viewBox="0 0 26 15"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true"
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

            <h2 class="text-large font-medium text-black-darker xxl:text-xlarge">
                Related Articles
            </h2>
        </div>

        <div class="relative">
            <div
                ref="scroller"
                class="scrollbar-hide flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-2 pr-2 [-webkit-overflow-scrolling:touch]"
                @scroll.passive="onScroll"
            >
                <article
                    v-for="post in posts"
                    :key="post.id"
                    class="w-[min(calc(100vw-3rem),280px)] shrink-0 snap-start overflow-hidden rounded-md bg-white sm:w-[260px] md:w-[272px]"
                >
                    <Link
                        :href="route('blog.show', { slug: post.slug })"
                        class="block h-full"
                    >
                        <img
                            :src="
                                post.featured_image_url ||
                                'https://picsum.photos/seed/blog-related-' +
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
                                    <span>{{ formatDate(post.published_at) }}</span>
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
                                    <span>{{ readTimeLabel(post) }}</span>
                                </div>
                            </div>

                            <h3
                                class="text-normal line-clamp-2 font-medium text-black-darker"
                            >
                                {{ post.title }}
                            </h3>
                            <p class="text-small text-pcity line-clamp-2">
                                {{ post.description || '' }}
                            </p>
                            <p
                                class="text-small flex items-center gap-2 font-medium text-light-purple"
                            >
                                Read Full Article
                                <span>
                                    <svg
                                        width="17"
                                        height="11"
                                        viewBox="0 0 17 11"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                        aria-hidden="true"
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
                </article>
            </div>

            <button
                v-if="showArrows && canScrollPrev"
                type="button"
                class="absolute top-1/2 left-0 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-gray-200 bg-white/95 shadow-sm transition hover:bg-white"
                aria-label="Show previous related articles"
                @click="scrollStep(-1)"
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
                v-if="showArrows && canScrollNext"
                type="button"
                class="absolute top-1/2 right-0 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-gray-200 bg-white/95 shadow-sm transition hover:bg-white"
                aria-label="Show next related articles"
                @click="scrollStep(1)"
            >
                <svg
                    width="16"
                    height="16"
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
        </div>
    </section>
</template>
