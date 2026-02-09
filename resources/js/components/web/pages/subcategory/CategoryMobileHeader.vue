<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { router } from '@inertiajs/vue3';

interface Props {
    categoryName: string;
}

const props = defineProps<Props>();
const { route } = useRoute();

const goBack = () => {
    router.visit(route('home'));
};
</script>

<template>
    <!-- Mobile Category Header - Only visible on mobile -->
    <div class="md:hidden fixed top-0 left-0 right-0 z-[1001] bg-white">
        <div class="flex h-12 items-center justify-between px-4">
            <!-- Left: Back Button -->
            <button @click="goBack" class="p-2 text-black-dark  transition-colors"
                aria-label="Go back">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Center: Category Name -->
            <h1 class="flex-1 text-center text-normal  text-black-dark">
                {{ categoryName }}
            </h1>



        </div>
    </div>
</template>

