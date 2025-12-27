<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

interface Props {
    adId: number;
    isWishlisted?: boolean;
    size?: 'sm' | 'md' | 'lg';
}

const props = withDefaults(defineProps<Props>(), {
    isWishlisted: false,
    size: 'md',
});

const page = usePage();
const { route } = useRoute();
const isAuthenticated = ref(!!page.props.auth?.user);
const isWishlisted = ref(props.isWishlisted);
const isLoading = ref(false);

const sizeClasses = {
    sm: 'w-4 h-4',
    md: 'w-5 h-5',
    lg: 'w-6 h-6',
};

const toggleWishlist = async () => {
    if (!isAuthenticated.value) {
        // Redirect to login or show login modal
        router.visit(route('login'));
        return;
    }

    isLoading.value = true;
    
    try {
        const wishlistUrl = route('wishlist.toggle', { ad: props.adId });
        const response = await fetch(wishlistUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            credentials: 'same-origin',
        });

        const data = await response.json();
        
        if (data.success) {
            isWishlisted.value = data.is_wishlisted;
        }
    } catch (error) {
        console.error('Error toggling wishlist:', error);
    } finally {
        isLoading.value = false;
    }
};

onMounted(() => {
    isWishlisted.value = props.isWishlisted;
});
</script>

<template>
    <button
        @click.stop.prevent="toggleWishlist"
        :disabled="isLoading"
        class="p-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
        :class="
            isWishlisted
                ? 'text-yellow-500 hover:text-yellow-600'
                : 'text-gray-400 hover:text-yellow-500'
        "
        :title="isWishlisted ? 'Remove from wishlist' : 'Add to wishlist'"
    >
        <svg
            v-if="isLoading"
            class="animate-spin"
            :class="sizeClasses[size]"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
            />
        </svg>
        <svg
            v-else
            :class="[sizeClasses[size], { 'fill-current': isWishlisted }]"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
            />
        </svg>
    </button>
</template>

