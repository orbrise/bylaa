<script setup lang="ts">
import { computed, ref } from 'vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface Props {
    // Direct score prop (takes precedence)
    score?: number;
    // Or use individual props for calculation
    title?: string;
    description?: string;
    imagesCount?: number;
    price?: string;
    phoneNumber?: string;
    address?: string;
}

const props = withDefaults(defineProps<Props>(), {
    score: undefined,
    title: '',
    description: '',
    imagesCount: 0,
    price: undefined,
    phoneNumber: undefined,
    address: undefined,
});

const { isMobile } = useDeviceDetection();

const isProTipOpen = ref(false);

// Calculate visibility score based on multiple factors
const visibilityScore = computed(() => {
    // If score is provided directly, use it
    if (props.score !== undefined) {
        return Math.min(100, Math.max(0, props.score));
    }

    // Otherwise, calculate from individual props
    let score = 0;

    // Title scoring (max 30 points)
    if (props.title) {
        const titleLength = props.title.trim().length;
        if (titleLength >= 30 && titleLength <= 60) {
            score += 20; // Optimal length
        } else if (titleLength >= 10 && titleLength < 30) {
            score += 15; // Good length
        } else if (titleLength > 0) {
            score += 10; // Minimum
        }

        // Check for descriptive words
        const descriptiveWords = props.title.match(/\b(rent|sale|buy|new|used|best|top|free|urgent|available|location|price|contact)\b/gi);
        if (descriptiveWords && descriptiveWords.length >= 2) {
            score += 10;
        } else if (descriptiveWords && descriptiveWords.length === 1) {
            score += 5;
        }
    }

    // Description scoring (max 30 points)
    if (props.description) {
        const descLength = props.description.trim().length;
        if (descLength >= 200) {
            score += 20; // Very detailed
        } else if (descLength >= 100) {
            score += 15; // Good detail
        } else if (descLength >= 50) {
            score += 10; // Basic detail
        } else if (descLength > 0) {
            score += 5;
        }

        // Check for structured content
        const hasStructure = /(price|contact|location|details|features|description)/gi.test(props.description);
        if (hasStructure) {
            score += 10;
        }
    }

    // Images scoring (max 20 points)
    if (props.imagesCount && props.imagesCount >= 5) {
        score += 20;
    } else if (props.imagesCount && props.imagesCount >= 3) {
        score += 15;
    } else if (props.imagesCount && props.imagesCount >= 1) {
        score += 10;
    }

    // Additional details scoring (max 20 points)
    if (props.price && props.price.trim().length > 0) {
        score += 5;
    }
    if (props.phoneNumber && props.phoneNumber.trim().length > 0) {
        score += 5;
    }
    if (props.address && props.address.trim().length > 0) {
        score += 10;
    }

    return Math.min(100, Math.max(0, score));
});

// Get score level and text - same logic as AdVisibilityScore.vue
const scoreLevel = computed(() => {
    const score = visibilityScore.value;

    if (score >= 80) {
        return { level: 'good', text: 'Good', color: '#22c55e' }; // green
    } else if (score >= 60) {
        return { level: 'high', text: 'High', color: '#3b82f6' }; // blue
    } else if (score >= 40) {
        return { level: 'medium', text: 'Medium', color: '#f59e0b' }; // amber
    } else if (score >= 20) {
        return { level: 'low', text: 'Low', color: '#eab308' }; // yellow
    } else {
        return { level: 'low', text: 'Low', color: '#ef4444' }; // red
    }
});

const progressPercentage = computed(() => {
    return visibilityScore.value;
});

const toggleProTip = () => {
    isProTipOpen.value = !isProTipOpen.value;
};
</script>

<template>
    <div v-if="isMobile" class="mb-4 rounded-md bgc-lighter-gray p-2 ">
        <!-- Header with Icon and Label -->
        <div class="mb-1 flex items-center gap-1">
            <svg class="h-5 w-5 text-gray-600" fill="none" stroke="#8E8D8D" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-small font-medium text-black-dark">Ad Visibility Score</h3>
        </div>

        <!-- Progress Bar Row -->
        <div class=" flex items-center gap-3 ps-6 pe-3">
            <!-- Progress Bar -->
            <div class="flex-1 h-1 overflow-hidden bgc-gray-normal">
                <div
                    class="h-full transition-all duration-300 ease-out"
                    :style="{
                        width: `${progressPercentage}%`,
                        backgroundColor: scoreLevel.color
                    }"
                ></div>
            </div>

            <!-- Score Text -->
            <span
                class="text-small whitespace-nowrap"
                :style="{ color: scoreLevel.color }"
            >
                {{ scoreLevel.text }}
            </span>
        </div>

        <!-- Pro Tip Section -->
        <div>
            <button
                @click="toggleProTip"
                class="flex w-full  items-center px-6 gap-1 text-left transition-colors hover:text-green-600"
            >
                <span class="text-small   text-dark-green">Pro tip</span>
                <svg
                    class="h-4 w-4 text-dark-green transition-transform"
                    :class="{ 'rotate-180': isProTipOpen }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Pro Tip Content -->
            <Transition
                enter-active-class="transition-all duration-200 ease-out"
                enter-from-class="opacity-0 max-h-0"
                enter-to-class="opacity-100 max-h-96"
                leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="opacity-100 max-h-96"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-if="isProTipOpen" class="mt-1 px-5 overflow-hidden">
                    <p class="text-xsmall leading-relaxed text-gray-normal">
                        Add more details, clear images, and a descriptive title to improve your ad's visibility and reach more potential buyers.
                    </p>
                </div>
            </Transition>
        </div>
    </div>
</template>

