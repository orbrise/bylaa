<script setup lang="ts">
import type { BlogMenuItemLink } from '@/types';
import { computed, onMounted, onUnmounted, ref } from 'vue';

/** Below Tailwind `xl` (1280px): tablet/laptop show 4 inline; xl+ shows 5. */
const xlMinMedia = '(min-width: 1280px)';

const props = withDefaults(
    defineProps<{
        items?: BlogMenuItemLink[];
    }>(),
    {
        items: () => [],
    },
);

const showMore = ref(false);

const primaryVisibleCount = ref(4);

const syncPrimaryVisibleCount = () => {
    if (typeof window === 'undefined') {
        return;
    }
    primaryVisibleCount.value = window.matchMedia(xlMinMedia).matches ? 5 : 4;
};

let xlMq: MediaQueryList | null = null;

onMounted(() => {
    syncPrimaryVisibleCount();
    xlMq = window.matchMedia(xlMinMedia);
    xlMq.addEventListener('change', syncPrimaryVisibleCount);
});

onUnmounted(() => {
    xlMq?.removeEventListener('change', syncPrimaryVisibleCount);
    xlMq = null;
});

const primaryItems = computed(() => props.items.slice(0, primaryVisibleCount.value));
const moreItems = computed(() => props.items.slice(primaryVisibleCount.value));
</script>

<template>
    <nav
        v-if="items.length > 0"
        class="relative flex items-center md:space-x-6 lg:space-x-10 xl:space-x-14 "
        aria-label="Blog menu"
    >
        <a
            v-for="item in primaryItems"
            :key="item.id"
            :href="item.link"
            class="lg:text-normal xxl:text-large text-black-darker transition-colors hover:text-orange"
        >
            {{ item.title }}
        </a>

        <div
            v-if="moreItems.length > 0"
            class="relative"
            @mouseenter="showMore = true"
            @mouseleave="showMore = false"
        >
            <button
                type="button"
                class=" group  flex  gap-1.5  cursor-pointer select-none items-center border-0 bg-transparent p-0 lg:text-normal xxl:text-large text-black-darker transition-colors hover:text-orange"
                :aria-expanded="showMore"
                aria-haspopup="true"
                @click.stop="showMore = !showMore"
                @keydown.enter.prevent="showMore = !showMore"
                @keydown.space.prevent="showMore = !showMore"
            >
                More
                <svg
                :class="{ 'rotate-180': showMore }"
                class="transition-transform duration-200 group-hover:text-orange"
    width="16"
    height="16"
    viewBox="0 0 20 20"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
>
    <path
        d="M5 7L10 12L15 7"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
    />
</svg>
            </button>
            <div
                v-if="showMore"
                class="absolute left-0 top-full z-50 min-w-[180px] rounded-md border border-gray-200 bg-white py-2 pt-3 shadow-lg"
            >
                <a
                    v-for="item in moreItems"
                    :key="item.id"
                    :href="item.link"
                    class="block px-4 py-2 lg:text-normal xxl:text-large text-black-darker hover:text-orange"
                >
                    {{ item.title }}
                </a>
            </div>
        </div>
    </nav>
</template>
