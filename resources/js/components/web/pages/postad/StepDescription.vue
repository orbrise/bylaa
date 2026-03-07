<script setup lang="ts">
import { computed } from 'vue';
import AdVisibilityScore from './AdVisibilityScore.vue';
import AdVisibilityScoreMobile from './AdVisibilityScoreMobile.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface Props {
    modelValue: string;
    title?: string;
    isCompleted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    title: '',
    isCompleted: false,
});

const { isMobile } = useDeviceDetection();

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const value = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val),
});

// Calculate visibility score based on description character length
const calculateScore = computed(() => {
    const length = value.value.trim().length;

    // Description scoring based on character length:
    // 250 = low, 500 = medium, 800 = high, 1000+ = very high

    if (length >= 1000) {
        return 100; // Max - bar fully filled at 1000+ chars (2000 max)
    } else if (length >= 800) {
        return 70; // High
    } else if (length >= 500) {
        return 50; // Medium
    } else if (length >= 250) {
        return 30; // Low
    } else if (length > 0) {
        return 10; // Very low
    }

    return 0;
});

// Mobile uses same score calculation as desktop - scales with description length
</script>

<template>
    <!-- Ad Visibility Score Mobile -->
        <AdVisibilityScoreMobile :score="calculateScore" />

    <div class="space-y-2">
        <div class="flex items-center gap-1">
            <svg v-if="isCompleted" class="h-6 w-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd" />
            </svg>
            <h2 class="text-nlarge xxl:text-xlarge font-medium text-black-light">Description</h2>
        </div>
        <div class="space-y-1">
            <div class="flex justify-start">
                <div class="text-xsmall xxl:text-small font-medium" :class="value.length > 0 ? 'text-green' : 'text-gray-light'">
                    Characters: {{ value.length }} / 2000
                </div>
            </div>
            <textarea v-model="value" maxlength="2000" placeholder="Enter detailed description"
                class="w-full h-40 md:h-80 text-small xxl:text-normal resize-none rounded-sm border border-gray-300 px-4 py-2 text-black-dark focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-200"></textarea>
        </div>

        <!-- Ad Visibility Score Desktop/Tablet -->
        <AdVisibilityScore v-if="!isMobile" :score="calculateScore" />
    </div>
</template>
