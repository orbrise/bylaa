<script setup lang="ts">
interface Props {
    currentStep: number;
    totalSteps: number;
    isValid: boolean;
}

defineProps<Props>();

const emit = defineEmits<{
    previous: [];
    next: [];
    submit: [];
}>();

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
    <div class="mt-8 flex justify-center">
        <!-- <button v-if="currentStep > 1" @click="handlePrevious"
            class="mr-4 rounded-md border border-gray-300 bg-white px-6 py-2 text-gray-700 hover:bg-gray-50">
            Previous
        </button> -->
        <button v-if="currentStep < totalSteps" @click="handleNext" :disabled="!isValid" :class="[
            'w-50 rounded-sm px-8 py-2 text-small font-medium  transition-colors',
            isValid
                ? 'bgc-lavender hover:bgc-lavender text-white'
                : 'cursor-not-allowed bgc-gray-dark text-gray-light',
        ]">
            Next
        </button>
        <button v-else @click="handleSubmit" :disabled="!isValid" :class="[
            ' w-50 rounded-sm px-8 py-2 text-large font-bold text-white transition-colors',
            isValid
                ? 'bgc-lavender hover:bgc-lavender'
                : 'cursor-not-allowed bg-gray-400',
        ]">
            Post your ad
        </button>
    </div>
</template>
