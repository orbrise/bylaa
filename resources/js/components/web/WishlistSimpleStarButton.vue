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
            viewBox="0 0 24 24"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >
            <!-- Simple star - no background, outline when not wishlisted, filled when wishlisted -->
            <path
                d="M11.9997 15.2152L9.09126 16.8969C8.96278 16.9753 8.82845 17.009 8.68829 16.9977C8.54812 16.9865 8.42548 16.9417 8.32035 16.8632C8.21523 16.7847 8.13347 16.6868 8.07506 16.5693C8.01666 16.4518 8.00498 16.3199 8.04002 16.1738L8.81093 12.9955L6.23539 10.8599C6.11859 10.759 6.0457 10.6439 6.01673 10.5148C5.98777 10.3856 5.99641 10.2596 6.04266 10.1368C6.08892 10.0139 6.159 9.913 6.25291 9.83408C6.34682 9.75515 6.47531 9.70471 6.63837 9.68273L10.0374 9.39686L11.3514 6.40359C11.4098 6.26906 11.5005 6.16816 11.6234 6.1009C11.7462 6.03363 11.8717 6 11.9997 6C12.1277 6 12.2532 6.03363 12.376 6.1009C12.4989 6.16816 12.5896 6.26906 12.648 6.40359L13.962 9.39686L17.361 9.68273C17.5246 9.70515 17.653 9.7556 17.7465 9.83408C17.8399 9.91255 17.91 10.0135 17.9567 10.1368C18.0035 10.2601 18.0123 10.3863 17.9834 10.5155C17.9544 10.6446 17.8813 10.7594 17.764 10.8599L15.1885 12.9955L15.9594 16.1738C15.9944 16.3195 15.9827 16.4513 15.9243 16.5693C15.8659 16.6872 15.7842 16.7852 15.679 16.8632C15.5739 16.9412 15.4513 16.9861 15.3111 16.9977C15.1709 17.0094 15.0366 16.9758 14.9081 16.8969L11.9997 15.2152Z"
                :fill="isWishlisted ? '#FFA500' : 'none'"
                :stroke="isWishlisted ? '#FFA500' : '#737373'"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </svg>
    </button>
</template>
