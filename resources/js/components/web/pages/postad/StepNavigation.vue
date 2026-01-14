<script setup lang="ts">
interface Props {
    currentStep: number;
    totalSteps: number;
    isValid: boolean;
}

const props = defineProps<Props>();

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
    <div class="mt-8 flex justify-between">
        <button
            v-if="currentStep > 1"
            @click="handlePrevious"
            class="rounded-md border border-gray-300 bg-white px-6 py-2 text-gray-700 hover:bg-gray-50"
        >
            Previous
        </button>
        <div v-else></div>
        <button
            v-if="currentStep < totalSteps"
            @click="handleNext"
            :disabled="!isValid"
            :class="[
                'rounded-md px-6 py-2 font-medium text-white transition-colors',
                isValid
                    ? 'bg-green-600 hover:bg-green-700'
                    : 'cursor-not-allowed bg-gray-400',
            ]"
        >
            Next
        </button>
        <button
            v-else
            @click="handleSubmit"
            :disabled="!isValid"
            :class="[
                'rounded-md px-6 py-2 font-medium text-white transition-colors',
                isValid
                    ? 'bg-green-600 hover:bg-green-700'
                    : 'cursor-not-allowed bg-gray-400',
            ]"
        >
            Submit
        </button>
    </div>
</template>

