<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

interface Category {
    name: string;
    icon: string;
    iconColor?: string;
    subcategories: string[];
    moreLink?: string;
}

interface Props {
    categories: string[];
    seeAllCategories: {
        left: Category[];
        right: Category[];
    };
}

const props = defineProps<Props>();

const isSeeAllMenuOpen = ref(false);
const seeAllMenuRef = ref<HTMLElement | null>(null);

const handleClickOutside = (event: MouseEvent) => {
    const target = event.target as HTMLElement;
    
    // Don't interfere with Inertia Link clicks - check if clicked element is a link or inside a link
    if (target.closest('a[href]')) {
        return;
    }
    
    if (
        seeAllMenuRef.value &&
        !seeAllMenuRef.value.contains(event.target as Node)
    ) {
        isSeeAllMenuOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>
<template>
    <!-- Navigation Bar -->
    <nav
        class="relative z-[100]"
        style="background-color: var(--background)"
    >
        <div class="container mx-auto px-6">
            <!-- CATEGORY ROW -->
            <div
                class="scrollbar-hide flex flex-nowrap py-2
                       overflow-x-auto overflow-y-hidden
                       cursor-grab active:cursor-grabbing
                       justify-start
                       lg:justify-between lg:gap-4
                       lg:cursor-default lg:active:cursor-default"
            >
                <!-- See All -->
                <div class="relative shrink-0" ref="seeAllMenuRef">
                    <button
                        @click.stop="isSeeAllMenuOpen = !isSeeAllMenuOpen"
                        class="text-md flex items-center rounded-lg p-2
                               text-white transition-colors
                               hover:bgc-darkest"
                    >
                        See all
                        <svg
                            class="ml-1 h-4 w-4 transition-transform"
                            :class="{ 'rotate-180': isSeeAllMenuOpen }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7"
                            />
                        </svg>
                    </button>
                </div>

                <!-- Categories -->
                <Link
                    v-for="category in categories.filter(c => c !== 'See all')"
                    :key="category"
                    :href="`/category/${category.toLowerCase().replace(/[#\s]/g, '-')}`"
                    class="text-md flex shrink-0 items-center
                           rounded-lg p-2 font-medium
                           text-white transition-colors
                           hover:bgc-darkest"
                >
                    {{ category }}
                </Link>
            </div>
        </div>

        <!-- Mobile Footer Text -->
        <div class="lg:border-t border-gray-100/30 pb-4 xl:hidden">
            <p class="text-center text-white font-bold tracking-wide">
                Free Classified Pakistan
            </p>
        </div>

        <!-- SEE ALL DROPDOWN -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 translate-y-1"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 translate-y-1"
        >
            <div
                v-if="isSeeAllMenuOpen"
                class="absolute top-full left-1/2 -translate-x-1/2
                       z-[1000] mt-2
                       w-[95vw] max-w-[800px]
                       max-h-[600px] overflow-y-auto
                       rounded-lg border border-gray-200
                       bg-white shadow-2xl"
            >
                <div class="p-6">
                    <h3 class="mb-4 text-lg font-bold text-gray-900">
                        Free Classifieds
                    </h3>

                    <div class="grid grid-cols-2 gap-6">
                        <!-- Left -->
                        <div class="space-y-6">
                            <div
                                v-for="cat in seeAllCategories.left"
                                :key="cat.name"
                                class="space-y-2"
                            >
                                <div class="flex items-center space-x-2">
                                    <span class="text-2xl">{{ cat.icon }}</span>
                                    <Link
                                        :href="`/category/${cat.name.toLowerCase().replace(/[&,\s]/g, '-')}`"
                                        @click="isSeeAllMenuOpen = false"
                                        class="font-semibold text-gray-900 hover:text-teal-700"
                                    >
                                        {{ cat.name }}
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- Right -->
                        <div class="space-y-6">
                            <div
                                v-for="cat in seeAllCategories.right"
                                :key="cat.name"
                                class="space-y-2"
                            >
                                <div class="flex items-center space-x-2">
                                    <span class="text-2xl">{{ cat.icon }}</span>
                                    <Link
                                        :href="`/category/${cat.name.toLowerCase().replace(/[&,\s]/g, '-')}`"
                                        @click="isSeeAllMenuOpen = false"
                                        class="font-semibold text-gray-900 hover:text-teal-700"
                                    >
                                        {{ cat.name }}
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </nav>
</template>
