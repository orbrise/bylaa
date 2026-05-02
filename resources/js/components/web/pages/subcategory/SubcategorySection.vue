<script setup lang="ts">
import { nextTick, onMounted, ref, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import PageLoader from '@/components/web/general/PageLoader.vue';

const thumbLoadedById = ref<Record<number, boolean>>({});
const sectionRoot = ref<HTMLElement | null>(null);

function markThumbLoaded(id: number) {
    const k = Number(id);
    thumbLoadedById.value = { ...thumbLoadedById.value, [k]: true };
}

function isThumbLoaded(id: number): boolean {
    return !!thumbLoadedById.value[Number(id)];
}

/** Prefer event target + data-thumb-id so each card is correct (same src / lazy quirks). */
function onThumbImgLoad(e: Event) {
    const el = e.currentTarget;
    if (!(el instanceof HTMLImageElement)) {
        return;
    }
    const raw = el.dataset.thumbId;
    if (raw == null || raw === '') {
        return;
    }
    markThumbLoaded(Number(raw));
}

/** Same URL on many cards: some browsers skip duplicate load events — mark any img already decoded. */
function flushAlreadyLoadedThumbs() {
    const root = sectionRoot.value;
    if (!root) {
        return;
    }
    root.querySelectorAll('img[data-thumb-id]').forEach((node: Element) => {
        const el = node as HTMLImageElement;
        if (el.complete && el.naturalWidth > 0) {
            const raw = el.dataset.thumbId;
            if (raw != null && raw !== '') {
                markThumbLoaded(Number(raw));
            }
        }
    });
}

interface Subcategory {
    id: number;
    name: string;
    slug: string;
    slug_for_url?: string;
    icon?: string | null;
    color?: string | null;
    description?: string | null;
    thumb_image?: string | null;
    ads_count?: number;
}

interface Props {
    subcategories?: Subcategory[];
    categoryName?: string;
    /** Fallback when a subcategory has no thumb_image */
    parentThumbImage?: string | null;
}

const props = withDefaults(defineProps<Props>(), {
    subcategories: () => [],
    categoryName: 'Categories',
    parentThumbImage: null,
});

const { route } = useRoute();

function slugForUrl(subcategory: Subcategory): string {
    return subcategory.slug_for_url ?? subcategory.slug;
}

function thumbUrl(subcategory: Subcategory): string | null {
    return subcategory.thumb_image ?? props.parentThumbImage ?? null;
}

function thumbSrc(subcategory: Subcategory): string {
    return thumbUrl(subcategory) ?? '';
}

onMounted(() => {
    nextTick(() => flushAlreadyLoadedThumbs());
});

watch(
    () => props.subcategories,
    () => {
        nextTick(() => flushAlreadyLoadedThumbs());
    },
    { deep: true },
);
</script>

<template>
    <div ref="sectionRoot" class="rounded-lg py-2">
        <!-- Desktop -->
        <div
            v-if="subcategories.length > 0"
            class="mb-8 hidden grid-cols-1 gap-3 pt-2 sm:grid-cols-2 md:grid lg:grid-cols-3"
        >
            <Link
                v-for="(subcategory, deskIdx) in subcategories"
                :key="subcategory.id"
                :href="route('listing', { slug: slugForUrl(subcategory) })"
                class="group overflow-hidden rounded-md bg-white transition-all"
            >
                <div class="relative h-48 overflow-hidden bg-gray-100 md:h-52 xl:h-72">
                    <!-- Real thumb (opaque); PageLoader on top until load / flush -->
                    <img
                        v-if="thumbUrl(subcategory)"
                        :key="`thumb-${subcategory.id}`"
                        :data-thumb-id="subcategory.id"
                        :src="thumbSrc(subcategory)"
                        :loading="deskIdx < 6 ? 'eager' : 'lazy'"
                        decoding="async"
                        :fetchpriority="deskIdx === 0 ? 'high' : 'low'"
                        class="absolute inset-0 z-0 h-full w-full object-cover "
                        alt=""
                        @load="onThumbImgLoad"
                    />
                    <div
                        v-if="thumbUrl(subcategory)"
                        class="pointer-events-none absolute inset-0 z-[1] flex h-full w-full items-center justify-center bg-gray-100 transition-opacity duration-300"
                        :class="isThumbLoaded(subcategory.id) ? 'opacity-0' : 'opacity-100'"
                    >
                        <PageLoader />
                    </div>
                    <div
                        v-else
                        class="pointer-events-none absolute inset-0 z-0 flex h-full w-full items-center justify-center bg-gray-100"
                    >
                        <PageLoader />
                    </div>

                    <div
                        class="absolute bottom-0 left-0 right-0 z-[2] flex items-center gap-1  bg-[#FFFFFF]/80  px-4 py-2  hover:text-orange"
                    >
                        <div class="flex h-6 w-8 shrink-0 items-center justify-center">
                            <div
                                v-if="subcategory.icon"
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-[#445F77]"
                            >
                                <div
                                    v-html="subcategory.icon"
                                    class="flex w-6 items-center justify-center [&>svg]:m-auto [&>svg]:block [&>svg]:h-7 [&>svg]:w-7"
                                />
                            </div>
                            <div v-else class="flex h-8 w-8 items-center justify-center rounded-full bg-[#445F77]">
                                <svg
                                    width="18"
                                    height="18"
                                    viewBox="0 0 41 41"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="block"
                                >
                                    <path
                                        d="M29.2486 20.9013C28.8495 20.9013 28.4594 21.0215 28.1275 21.2466C27.7957 21.4718 27.5371 21.7918 27.3844 22.1662C27.2316 22.5406 27.1917 22.9526 27.2695 23.35C27.3474 23.7475 27.5396 24.1126 27.8218 24.3992C28.104 24.6857 28.4635 24.8809 28.8549 24.9599C29.2463 25.039 29.6521 24.9984 30.0208 24.8433C30.3895 24.6882 30.7046 24.4256 30.9263 24.0887C31.1481 23.7517 31.2664 23.3555 31.2664 22.9503C31.2657 22.4071 31.0529 21.8863 30.6746 21.5022C30.2964 21.1181 29.7835 20.902 29.2486 20.9013ZM29.2486 24.569C28.9334 24.569 28.6254 24.4741 28.3634 24.2963C28.1013 24.1185 27.8971 23.8658 27.7765 23.5702C27.6559 23.2745 27.6244 22.9492 27.6858 22.6354C27.7473 22.3215 27.8991 22.0332 28.1219 21.8069C28.3447 21.5807 28.6286 21.4266 28.9377 21.3641C29.2468 21.3017 29.5671 21.3337 29.8583 21.4562C30.1494 21.5786 30.3983 21.786 30.5734 22.0521C30.7485 22.3181 30.8419 22.6309 30.8419 22.9509C30.842 23.1635 30.8009 23.3739 30.7208 23.5703C30.6408 23.7667 30.5234 23.9451 30.3755 24.0955C30.2275 24.2458 30.0518 24.365 29.8585 24.4464C29.6651 24.5277 29.4579 24.5696 29.2486 24.5696V24.569ZM29.7585 22.9509C29.7585 23.0533 29.7286 23.1535 29.6726 23.2386C29.6165 23.3238 29.5369 23.3901 29.4437 23.4293C29.3506 23.4685 29.248 23.4788 29.1491 23.4588C29.0502 23.4389 28.9594 23.3895 28.888 23.3171C28.8167 23.2447 28.7682 23.1525 28.7485 23.052C28.7288 22.9516 28.7389 22.8475 28.7775 22.7529C28.8161 22.6582 28.8814 22.5774 28.9653 22.5205C29.0491 22.4636 29.1477 22.4332 29.2486 22.4332C29.3838 22.4332 29.5135 22.4878 29.6091 22.5848C29.7047 22.6819 29.7585 22.8136 29.7585 22.9509ZM14.5042 22.9509C14.5042 22.5457 14.3858 22.1495 14.1641 21.8126C13.9423 21.4756 13.6272 21.213 13.2585 21.0579C12.8898 20.9029 12.4841 20.8623 12.0927 20.9414C11.7013 21.0204 11.3417 21.2156 11.0595 21.5021C10.7773 21.7887 10.5852 22.1538 10.5073 22.5512C10.4294 22.9487 10.4694 23.3607 10.6221 23.7351C10.7748 24.1095 11.0334 24.4295 11.3653 24.6547C11.6971 24.8798 12.0872 25 12.4863 25C13.0213 24.9993 13.5341 24.7832 13.9124 24.3991C14.2907 24.015 14.5035 23.4942 14.5042 22.9509ZM12.4863 24.569C12.1712 24.569 11.8631 24.4741 11.6011 24.2963C11.3391 24.1185 11.1349 23.8658 11.0143 23.5701C10.8937 23.2745 10.8621 22.9492 10.9236 22.6353C10.9851 22.3215 11.1368 22.0332 11.3597 21.8069C11.5825 21.5806 11.8664 21.4265 12.1755 21.3641C12.4846 21.3017 12.8049 21.3337 13.0961 21.4562C13.3872 21.5786 13.6361 21.786 13.8111 22.0521C13.9862 22.3181 14.0797 22.6309 14.0797 22.9509C14.0798 23.1635 14.0386 23.3739 13.9586 23.5703C13.8786 23.7667 13.7612 23.9452 13.6132 24.0955C13.4653 24.2458 13.2896 24.365 13.0962 24.4464C12.9028 24.5277 12.6956 24.5696 12.4863 24.5696V24.569ZM32.3314 23.2959C32.3813 22.8686 32.3444 22.4354 32.223 22.0231C32.1016 21.6107 31.8983 21.228 31.6257 20.8986C31.353 20.5691 31.0168 20.2999 30.6377 20.1076C30.2586 19.9152 29.8447 19.8037 29.4215 19.7801C28.9984 19.7564 28.5749 19.821 28.1773 19.97C27.7797 20.119 27.4164 20.3491 27.1098 20.6461C26.8031 20.9432 26.5597 21.3009 26.3945 21.6972C26.2293 22.0935 26.1458 22.52 26.1491 22.9503C26.1488 23.4276 26.2558 23.8987 26.4621 24.3276H15.2728C15.4862 23.883 15.5935 23.3935 15.586 22.899C15.5785 22.4044 15.4563 21.9186 15.2295 21.4809C15.0026 21.0432 14.6774 20.6659 14.2802 20.3796C13.8829 20.0933 13.4249 19.906 12.9431 19.8329C12.4614 19.7599 11.9695 19.8031 11.5072 19.959C11.0449 20.115 10.6254 20.3793 10.2824 20.7306C9.93953 21.0819 9.68293 21.5103 9.53342 21.981C9.38392 22.4518 9.34571 22.9517 9.4219 23.4402C7.95029 22.8124 7 21.7853 7 20.1608C7 18.4781 11.9904 16.1114 15.1645 16V17.9889C15.1645 18.373 15.3147 18.7414 15.5822 19.0131C15.8497 19.2847 16.2126 19.4373 16.5909 19.4373H19.3206C19.6576 19.4368 19.9836 19.3148 20.2404 19.093C20.4972 18.8713 20.6681 18.5642 20.7228 18.2264C20.7228 18.2264 20.6297 16.9624 20.3314 16.7378L20.5271 16.5896L21.9331 18.2277H27.339C31.0153 18.2264 34 19.5939 34 21.2766C34 22.0533 33.3696 22.7581 32.3314 23.2959ZM12.9962 22.9503C12.9962 23.0527 12.9663 23.1528 12.9102 23.238C12.8542 23.3231 12.7746 23.3895 12.6814 23.4287C12.5882 23.4678 12.4857 23.4781 12.3868 23.4581C12.2879 23.4381 12.197 23.3888 12.1257 23.3164C12.0544 23.244 12.0059 23.1517 11.9862 23.0513C11.9665 22.9509 11.9766 22.8468 12.0152 22.7521C12.0538 22.6575 12.1191 22.5767 12.203 22.5198C12.2869 22.4629 12.3854 22.4325 12.4863 22.4325C12.5533 22.4325 12.6197 22.4459 12.6816 22.472C12.7435 22.498 12.7997 22.5362 12.8471 22.5844C12.8944 22.6325 12.932 22.6897 12.9576 22.7526C12.9831 22.8155 12.9963 22.8829 12.9962 22.9509V22.9503Z"
                                        fill="white"
                                    />
                                </svg>
                            </div>
                        </div>

                        <h3
                            class="text-nsmall flex-1 text-black-dark hover:text-white lg:text-normal xxl:text-large"
                        >
                            {{ subcategory.name }}
                        </h3>
                    </div>
                </div>
            </Link>
        </div>

        <!-- Mobile -->
        <div v-if="subcategories.length > 0" class="mb-8 md:hidden">
            <template v-for="subcategory in subcategories" :key="subcategory.id">
                <Link
                    v-if="subcategory.name.toLowerCase() === 'cars'"
                    :href="route('listing', { slug: slugForUrl(subcategory) })"
                    class="relative mb-6 block h-48 overflow-hidden rounded-xl bg-gray-100"
                >
                    <img
                        v-if="thumbUrl(subcategory)"
                        :key="`thumb-${subcategory.id}`"
                        :data-thumb-id="subcategory.id"
                        :src="thumbSrc(subcategory)"
                        loading="eager"
                        decoding="async"
                        fetchpriority="low"
                        class="absolute inset-0 z-0 h-full w-full object-cover"
                        alt=""
                        @load="onThumbImgLoad"
                    />
                    <div
                        v-if="thumbUrl(subcategory)"
                        class="pointer-events-none absolute inset-0 z-[1] flex h-full w-full items-center justify-center bg-gray-100 transition-opacity duration-300"
                        :class="isThumbLoaded(subcategory.id) ? 'opacity-0' : 'opacity-100'"
                    >
                        <PageLoader />
                    </div>
                    <div
                        v-else
                        class="pointer-events-none absolute inset-0 z-0 flex h-full w-full items-center justify-center bg-gray-100"
                    >
                        <PageLoader />
                    </div>

                    <div
                        class="absolute inset-0 z-[2] bg-gradient-to-t from-black/20 via-black/20 to-transparent"
                    />

                    <div
                        class="absolute top-3 right-3 z-[3] flex items-center gap-1 rounded-full bgc-yellow-dark px-4 py-1"
                    >
                        <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.90759 0.600006H12.5999V4.29231"
                                stroke="#151515"
                                stroke-width="1.2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M12.6 0.600006L7.38459 5.81539C7.29832 5.89996 7.18232 5.94732 7.06151 5.94732C6.94071 5.94732 6.82471 5.89996 6.73844 5.81539L4.61536 3.69231C4.52909 3.60775 4.41309 3.56038 4.29228 3.56038C4.17147 3.56038 4.05548 3.60775 3.96921 3.69231L0.599976 7.06154"
                                stroke="#151515"
                                stroke-width="1.2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        <span class="text-center text-xs font-medium text-black"> Popular</span>
                    </div>

                    <div class="absolute bottom-0 left-2 z-[3] w-full p-4">
                        <h3 class="text-2xl font-semibold text-white">
                            {{ subcategory.name }}
                        </h3>
                        <p class="text-sm text-white">
                            {{ (subcategory.ads_count ?? 43230).toLocaleString() }} active listings
                        </p>
                    </div>
                </Link>
            </template>

            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-normal text-black-dark">All Categories</h2>
                <Link href="#" class="text-small text-blue"> View as list </Link>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <Link
                    v-for="(subcategory, index) in subcategories.filter((s) => s.name.toLowerCase() !== 'cars')"
                    :key="subcategory.id"
                    :href="route('listing', { slug: slugForUrl(subcategory) })"
                    :class="[
                        'group relative h-40 overflow-hidden rounded-xl transition-all',
                        (index + 1) % 3 === 0 ? 'col-span-2' : 'col-span-1',
                    ]"
                >
                    <div
                        class="absolute inset-0 z-[1] overflow-hidden transition-transform duration-500 group-hover:scale-105"
                    >
                        <img
                            v-if="thumbUrl(subcategory)"
                            :key="`thumb-${subcategory.id}`"
                            :data-thumb-id="subcategory.id"
                            :src="thumbSrc(subcategory)"
                            :loading="index < 4 ? 'eager' : 'lazy'"
                            decoding="async"
                            :fetchpriority="index === 0 ? 'high' : 'low'"
                            class="absolute inset-0 z-0 h-full w-full object-cover"
                            alt=""
                            @load="onThumbImgLoad"
                        />
                        <div
                            v-if="thumbUrl(subcategory)"
                            class="pointer-events-none absolute inset-0 z-[1] flex h-full w-full items-center justify-center bg-gray-100 transition-opacity duration-300"
                            :class="isThumbLoaded(subcategory.id) ? 'opacity-0' : 'opacity-100'"
                        >
                            <PageLoader />
                        </div>
                        <div
                            v-else
                            class="absolute inset-0 z-0 flex h-full w-full items-center justify-center bg-gray-100"
                        >
                            <PageLoader />
                        </div>
                    </div>

                    <div
                        class="absolute inset-x-0 bottom-0 z-[2] h-2/3 bg-gradient-to-t from-black/20 via-black/20 to-transparent"
                    />

                    <div class="absolute bottom-0 left-3 z-[3] w-full p-3">
                        <h3 class="mb-0.5 line-clamp-1 text-base font-medium text-white">
                            {{ subcategory.name }}
                        </h3>
                        <p class="text-xsmall text-white">{{ (subcategory.ads_count ?? 0).toLocaleString() }} ads</p>
                    </div>
                </Link>
            </div>
        </div>

        <div v-else class="mb-8 px-8 py-12 text-center">
            <p class="text-black-light">No subcategories available.</p>
        </div>
    </div>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

:deep([class*='rounded-full'] svg) {
    display: block;
    margin: 0 auto;
    width: 70%;
    height: 100%;
}
</style>
