<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface Step {
    id: number;
    name: string;
    key: string;
}

interface Props {
    currentStep: number;
    steps: Step[];
    onBack?: () => void | Promise<void>;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    (e: 'save-draft'): void;
    (e: 'go-back'): void;
}>();

// Get current step title
const currentStepTitle = computed(() => {
    try {
        if (!props.steps || !Array.isArray(props.steps) || props.steps.length === 0) {
            return 'Post Free Ad';
        }
        const step = props.steps.find((s: Step) => s.id === props.currentStep);
        return step?.name || 'Post Free Ad';
    } catch (error) {
        console.error('Error computing step title:', error);
        return 'Post Free Ad';
    }
});

// Handle back navigation
const goBack = async () => {
    // If on step 1, go to home
    if (props.currentStep === 1) {
        router.visit(route('home'));
    } else {
        // Otherwise, go to previous step
        if (props.onBack) {
            await props.onBack();
        } else {
            emit('go-back');
        }
    }
};

const handleSaveDraft = () => {
    emit('save-draft');
};
</script>

<template>
    <div class="relative flex h-12 items-center bg-white">
        <!-- Left: Back Icon -->
        <div class="flex flex-1 items-center">
            <button @click="goBack" class="text-gray-700 hover:text-gray-900 transition-colors" aria-label="Go back">
                <svg width="8" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M0.318083 6.22234L6.46383 -1.34296e-07L8 1.55531L2.62233 7L8 12.4447L6.46383 14L0.318082 7.77766C0.114414 7.57139 -3.67213e-07 7.29166 -3.41715e-07 7C-3.16217e-07 6.70834 0.114414 6.42861 0.318083 6.22234Z"
                        fill="#737373" />
                </svg>
            </button>
        </div>

        <!-- Center: Title - Absolutely centered -->
        <h1 class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-normal font-medium text-black-dark">
            {{ currentStepTitle }}
        </h1>

        <!-- Right: Save Draft Button -->
        <div class="flex flex-1 items-center justify-end">
            <div class="bgc-lighter-gray rounded-sm px-2">
                <button @click="handleSaveDraft" class="text-xsmall text-pcity transition-colors rounded-sm px-2 py-1">
                    Save Draft
                </button>
            </div>
        </div>
    </div>
</template>
