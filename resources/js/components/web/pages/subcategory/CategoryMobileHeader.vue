<script setup lang="ts">
import { useRoute } from '@/composables/useRoute';
import { router } from '@inertiajs/vue3';
import { onMounted, onUnmounted } from 'vue';

interface Props {
    categoryName: string;
}

defineProps<Props>();
const { route } = useRoute();

const goBack = () => {
    router.visit(route('home'));
};

// Add data attribute to body when component is mounted to signal fixed header presence
onMounted(() => {
    document.body.setAttribute('data-category-mobile-header', 'true');
});

onUnmounted(() => {
    document.body.removeAttribute('data-category-mobile-header');
});
</script>

<template>
    <!-- Mobile Category Header - Only visible on mobile -->
    <div class="md:hidden fixed top-0 right-0 left-0  z-[1000] bg-white">
        <div class="flex h-12 items-center justify-between px-4 ">
            <!-- Left: Back Button -->
            <button @click="goBack" class="  text-black-dark  transition-colors"
                aria-label="Go back">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

