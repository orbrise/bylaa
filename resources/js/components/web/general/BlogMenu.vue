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
            <span
                class="flex cursor-pointer select-none items-center lg:text-normal xxl:text-large  text-black-darker transition-colors hover:text-orange"
                role="button"
                tabindex="0"
                @keydown.enter.prevent="showMore = !showMore"
                @keydown.space.prevent="showMore = !showMore"
            >
                More
                <svg
                    class="ml-1 h-6 w-6 transition-transform"
                    :class="{ 'rotate-180': showMore }"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    viewBox="0 0 20 20"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M7 7l3-3 3 3"
                    />
                </svg>
            </span>
            <div
                v-if="showMore"
                class="absolute left-0 z-50 mt-2 min-w-[180px] rounded-md border border-gray-200 bg-white py-2 shadow-lg"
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
