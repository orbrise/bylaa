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
}

const props = withDefaults(defineProps<Props>(), {
    isWishlisted: false,
});

const emit = defineEmits<{
    'wishlist-changed': [adId: number, isWishlisted: boolean];
}>();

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

            // Emit event when wishlist status changes
            emit('wishlist-changed', props.adId, response.data.is_wishlisted);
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
</script>

<template>
    <button @click="toggleWishlist" :disabled="isLoading"
        class="flex items-center justify-center transition-opacity disabled:opacity-50 disabled:cursor-not-allowed hover:opacity-80"
        :title="isWishlisted ? 'Remove from wishlist' : 'Add to wishlist'">
        <svg v-if="isLoading" width="18" height="18" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M6.74928 10.75L1.73761 6.12765C1.40387 5.81626 1.14318 5.43777 0.973527 5.0183C0.803873 4.59883 0.729292 4.14836 0.75493 3.69797C0.780567 3.24758 0.905813 2.80799 1.12203 2.40953C1.33824 2.01106 1.64027 1.6632 2.00729 1.38995C2.37432 1.11669 2.79759 0.924548 3.24791 0.826766C3.69823 0.728983 4.16489 0.727892 4.61568 0.823566C5.06648 0.91924 5.49068 1.1094 5.85904 1.38094C6.22739 1.65247 6.53112 1.99891 6.74928 2.39636C6.96557 2.00142 7.26634 1.65669 7.63111 1.38562C7.99588 1.11455 8.41609 0.92352 8.86314 0.825523C9.31019 0.727527 9.77359 0.724867 10.2218 0.817726C10.67 0.910584 11.0925 1.09678 11.4605 1.36364C11.8285 1.6305 12.1333 1.97176 12.3544 2.36419C12.5754 2.75663 12.7073 3.19102 12.7412 3.6378C12.7752 4.08458 12.7103 4.53326 12.5509 4.9533C12.3916 5.37334 12.1416 5.75489 11.8179 6.07196L6.74928 10.75Z"
                stroke="#FF7262" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>

        <svg v-else width="18" height="18" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M6.74928 10.75L1.73761 6.12765C1.40387 5.81626 1.14318 5.43777 0.973527 5.0183C0.803873 4.59883 0.729292 4.14836 0.75493 3.69797C0.780567 3.24758 0.905813 2.80799 1.12203 2.40953C1.33824 2.01106 1.64027 1.6632 2.00729 1.38995C2.37432 1.11669 2.79759 0.924548 3.24791 0.826766C3.69823 0.728983 4.16489 0.727892 4.61568 0.823566C5.06648 0.91924 5.49068 1.1094 5.85904 1.38094C6.22739 1.65247 6.53112 1.99891 6.74928 2.39636C6.96557 2.00142 7.26634 1.65669 7.63111 1.38562C7.99588 1.11455 8.41609 0.92352 8.86314 0.825523C9.31019 0.727527 9.77359 0.724867 10.2218 0.817726C10.67 0.910584 11.0925 1.09678 11.4605 1.36364C11.8285 1.6305 12.1333 1.97176 12.3544 2.36419C12.5754 2.75663 12.7073 3.19102 12.7412 3.6378C12.7752 4.08458 12.7103 4.53326 12.5509 4.9533C12.3916 5.37334 12.1416 5.75489 11.8179 6.07196L6.74928 10.75Z"
                :fill="isWishlisted ? '#FF7262' : 'none'"
                :stroke="isWishlisted ? '#FF7262' : '#737373'"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>

    </button>
</template>
