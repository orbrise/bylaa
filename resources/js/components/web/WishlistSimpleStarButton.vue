<script setup lang="ts">
import { ref, watch } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';

const { route } = useRoute();
const { toast } = useSweetAlert();

interface Props {
    adId: number;
    isWishlisted?: boolean;
    size?: 'sm' | 'md' | 'lg';
}

const props = withDefaults(defineProps<Props>(), {
    isWishlisted: false,
    size: 'md',
});

// Local reactive state for wishlist status
const isWishlisted = ref(props.isWishlisted);
const isLoading = ref(false);

// Watch for prop changes and update local state
watch(() => props.isWishlisted, (newValue) => {
    isWishlisted.value = newValue;
});

// Toggle wishlist
const toggleWishlist = async (e: Event) => {
    e.preventDefault();
    e.stopPropagation();

    if (isLoading.value || !props.adId) return;

    isLoading.value = true;

    try {
        const response = await axios.post(route('wishlist.toggle', { ad: props.adId }));

        if (response.data.success) {
            isWishlisted.value = response.data.is_wishlisted;
            toast(response.data.message, 'success');
        } else {
            toast(response.data.message || 'Failed to update wishlist', 'error');
        }
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || 'Failed to update wishlist';
        toast(errorMessage, 'error');
    } finally {
        isLoading.value = false;
    }
};

const sizeMap = {
    sm: 16,
    md: 18,
    lg: 20,
};
</script>

<template>
    <button
        @click="toggleWishlist"
        :disabled="isLoading"
        class="flex items-center justify-center transition-opacity disabled:opacity-50 disabled:cursor-not-allowed hover:opacity-80"
        :title="isWishlisted ? 'Remove from wishlist' : 'Add to wishlist'"
    >
        <svg
            v-if="isLoading"
            :width="sizeMap[size]"
            :height="sizeMap[size]"
            class="animate-spin"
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
            :width="sizeMap[size]"
            :height="sizeMap[size]"
            viewBox="0 0 11 11"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >
            <path
                d="M5.5035 8.79148L2.41318 10.5L3.0035 6.8813L0.5 4.31878L3.95484 3.79227L5.5 0.5L7.04516 3.79227L10.5 4.31878L7.99649 6.8813L8.58682 10.5L5.5035 8.79148Z"
                :fill="isWishlisted ? '#FFA500' : 'none'"
                :stroke="isWishlisted ? '#FFA500' : '#999999'"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </svg>
    </button>
</template>
