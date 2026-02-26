<script setup lang="ts">
import { useRoute } from '@/composables/useRoute';
import { router } from '@inertiajs/vue3';
import { onMounted, onUnmounted } from 'vue';

interface Props {
    categoryName: string;
    /** Optional: when provided, back button navigates here instead of home */
    backHref?: string;
    /** When true, back button uses browser history back instead of backHref/home */
    useHistoryBack?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    backHref: undefined,
    useHistoryBack: false,
});

const { route } = useRoute();

const goBack = () => {
    if (props.useHistoryBack && window.history.length > 1) {
        window.history.back();
    } else if (props.backHref) {
        router.visit(props.backHref);
    } else {
        router.visit(route('home'));
    }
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
    <div class="md:hidden fixed top-0 right-0 left-0 z-[1000] bg-white">
        <div class="flex h-12 items-center justify-between px-3">
            <!-- Left: Back Button -->
            <button @click="goBack" class="text-black-dark transition-colors" aria-label="Go back">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Center: Category Path (truncate on overflow for long paths) -->
            <h1 class="flex-1 text-center font-medium text-normal text-black-dark truncate px-2 min-w-0">
                {{ categoryName }}
            </h1>

            <!-- Right: Empty space for symmetry -->
            <div class="w-5"></div>
        </div>
    </div>
</template>
