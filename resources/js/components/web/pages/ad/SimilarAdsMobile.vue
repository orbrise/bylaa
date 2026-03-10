<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import { computed, ref } from 'vue';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';

interface SimilarAdsMobileProps {
    ads: FormattedAd[];
    title?: string;
}

const props = withDefaults(defineProps<SimilarAdsMobileProps>(), {
    title: 'You might also be interested in the following Locanto ads',
});

const { route } = useRoute();

const allAds = computed(() => props.ads || []);

// Load more: show 6 initially, +5 per click
const INITIAL_COUNT = 6;
const LOAD_MORE_COUNT = 5;
const visibleCount = ref(INITIAL_COUNT);

const visibleAds = computed(() => allAds.value.slice(0, visibleCount.value));
const hasMore = computed(() => visibleCount.value < allAds.value.length);
const loadMore = () => {
    visibleCount.value = Math.min(visibleCount.value + LOAD_MORE_COUNT, allAds.value.length);
};

// Slider state (for visible ads)
const currentIndex = ref(0);
const touchStartX = ref(0);
const touchEndX = ref(0);
const isDragging = ref(false);

// 2 cards per slide
const slidesCount = computed(() => {
    return Math.max(1, Math.ceil(visibleAds.value.length / 2));
});

const canGoNext = computed(() => currentIndex.value < slidesCount.value - 1);
const canGoPrev = computed(() => currentIndex.value > 0);

const handleTouchStart = (e: TouchEvent) => {
    touchStartX.value = e.touches[0].clientX;
    isDragging.value = true;
};

const handleTouchMove = (e: TouchEvent) => {
    if (!isDragging.value) return;
    touchEndX.value = e.touches[0].clientX;
};

const handleTouchEnd = () => {
    if (!isDragging.value) return;
    isDragging.value = false;

    const swipeDistance = touchStartX.value - touchEndX.value;
    const minSwipeDistance = 50;

    if (Math.abs(swipeDistance) > minSwipeDistance) {
        if (swipeDistance > 0 && canGoNext.value) {
            currentIndex.value++;
        } else if (swipeDistance < 0 && canGoPrev.value) {
            currentIndex.value--;
        }
    }

    touchStartX.value = 0;
    touchEndX.value = 0;
};

const handleImageError = (e: Event) => {
    const target = e.target;
    if (target && target instanceof HTMLImageElement) {
        target.src = asset('assets/images/no-image-available.jpg');
    }
};
</script>

<template>
    <section v-if="allAds && allAds.length > 0" class="md:hidden mt-4 pt-4 pb-1">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-normal font-medium text-black-dark">
                {{ title }}
            </h2>
        </div>

        <!-- Slider view -->
        <div
            class="relative overflow-hidden"
            @touchstart="handleTouchStart"
            @touchmove="handleTouchMove"
            @touchend="handleTouchEnd"
        >
            <div
                class="flex transition-transform duration-300 ease-out"
                :style="{ transform: `translateX(-${currentIndex * 100}%)` }"
            >
                <div
                    v-for="(slide, slideIndex) in slidesCount"
                    :key="slideIndex"
                    class="flex gap-3 min-w-full"
                >
                    <Link
                        v-for="ad in visibleAds.slice(slideIndex * 2, slideIndex * 2 + 2)"
                        :key="ad.id"
                        :href="route('ad.details', { slug: ad.slug || String(ad.id) })"
                        class="flex-1  bg-white rounded-lg border border-gray-normal overflow-hidden "
                    >
                        <!-- Image -->
                        <div class="relative w-full h-30 aspect-[4/3] bg-gray-100 shrink-0">
                            <img
                                :src="ad.image"
                                :alt="ad.title"
                                class="w-full h-full object-cover"
                                @error="handleImageError"
                            />
                        </div>
                        <div class="p-3 flex-1 flex flex-col justify-between">
        <!-- Title -->
        <h3 class="text-small font-medium text-black-dark line-clamp-1 leading-tight overflow-hidden">
            {{ ad.title }}
        </h3>

        <!-- Price -->
        <div v-if="ad.price" class="mt-1 text-small font-semibold text-blue">
            {{ ad.price }}
        </div>
    </div>
                    </Link>
                </div>
            </div>

            <!-- Pagination Dots -->
            <div v-if="slidesCount > 1" class="flex justify-center gap-2 mt-4">
                <button
                    v-for="(slide, index) in slidesCount"
                    :key="index"
                    @click="currentIndex = index"
                    :class="[
                        'h-2 rounded-full transition-all',
                        currentIndex === index ? 'w-5 bgc-blue' : 'w-2 bg-gray-300'
                    ]"
                    :aria-label="`Go to slide ${index + 1}`"
                />
            </div>
        </div>

        <!-- Load more button -->
        <button
                v-if="hasMore"
                type="button"
                class="w-full py-3 mt-4 rounded-lg border border-gray-normal text-small font-medium text-black-dark transition-colors"
                @click="loadMore"
            >
                Load more
            </button>
    </section>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.overflow-hidden {
    user-select: none;
    -webkit-user-select: none;
}
</style>
