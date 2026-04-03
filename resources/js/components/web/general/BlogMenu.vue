<script setup lang="ts">
import type { BlogMenuItemLink } from '@/types';
import { computed, ref } from 'vue';

const PRIMARY_VISIBLE = 5;

const props = withDefaults(
    defineProps<{
        items?: BlogMenuItemLink[];
    }>(),
    {
        items: () => [],
    },
);

const showMore = ref(false);

const primaryItems = computed(() => props.items.slice(0, PRIMARY_VISIBLE));
const moreItems = computed(() => props.items.slice(PRIMARY_VISIBLE));
</script>

<template>
    <nav
        v-if="items.length > 0"
        class="relative flex items-center space-x-8"
        aria-label="Blog menu"
    >
        <a
            v-for="item in primaryItems"
            :key="item.id"
            :href="item.link"
            class="text-[15px] font-medium text-gray-600 transition-colors hover:text-[#ff7262]"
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
                class="flex cursor-pointer select-none items-center text-[15px] font-medium text-gray-600 transition-colors hover:text-[#ff7262]"
                role="button"
                tabindex="0"
                @keydown.enter.prevent="showMore = !showMore"
                @keydown.space.prevent="showMore = !showMore"
            >
                More
                <svg
                    class="ml-1 h-4 w-4 transition-transform"
                    :class="{ 'rotate-180': showMore }"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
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
                    class="block px-4 py-2 text-[15px] text-gray-700 hover:text-[#ff7262]"
                >
                    {{ item.title }}
                </a>
            </div>
        </div>
    </nav>
</template>
