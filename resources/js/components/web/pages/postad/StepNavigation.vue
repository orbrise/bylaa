<script setup lang="ts">
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface Props {
    currentStep: number;
    totalSteps: number;
    isValid: boolean;
    loading?: boolean;
}

defineProps<Props>();

const emit = defineEmits<{
    previous: [];
    next: [];
    submit: [];
}>();

const { isMobile } = useDeviceDetection();

const handlePrevious = () => {
    emit('previous');
};

const handleNext = () => {
    emit('next');
};

const handleSubmit = () => {
    emit('submit');
};
</script>

<template>
    <div class="my-8 flex" :class="currentStep == 1 ? 'justify-center' : 'justify-between md:justify-center'">
        <button v-if="currentStep > 1" @click="handlePrevious"
            class="mr-4 rounded-md border border-gray-300 bg-white px-6 py-2 text-gray-700 hover:bg-gray-50">
            Previous
        </button>
        <button v-if="currentStep < totalSteps" @click="handleNext" :disabled="!isValid || loading" :class="[
            'w-50 rounded-sm px-8 py-2 text-normal font-medium transition-colors flex items-center justify-center gap-2',
            isValid
                ? isMobile ? 'bgc-orange hover:bgc-orange text-white' : 'bgc-lavender hover:bgc-lavender text-white'
                : 'cursor-not-allowed bg-gray-200 text-gray-light',
        ]">
            <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.6);" />
            <span>{{ loading ? 'Next...' : 'Next' }}</span>
        </button>
        <button v-else @click="handleSubmit" :disabled="!isValid || loading" :class="[
            ' w-50 rounded-sm px-8 py-2 text-large font-bold text-white transition-colors flex items-center justify-center gap-2',
            isValid
                ? 'bgc-lavender hover:bgc-lavender'
                : 'cursor-not-allowed bg-gray-400',
        ]">
            <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.7);" />
            <span>{{ loading ? 'Posting...' : 'Post your ad' }}</span>
        </button>
    </div>
</template>
