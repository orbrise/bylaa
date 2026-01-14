<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    title?: string;
    description?: string;
}

const props = withDefaults(defineProps<Props>(), {
    title: '',
    description: '',
});

// Calculate visibility score based on title and description
const visibilityScore = computed(() => {
    let score = 0;
    
    // Title scoring (max 40 points)
    if (props.title) {
        const titleLength = props.title.trim().length;
        if (titleLength >= 30 && titleLength <= 60) {
            score += 20; // Optimal length
        } else if (titleLength > 10 && titleLength < 30) {
            score += 15; // Good length
        } else if (titleLength > 0) {
            score += 10; // Minimum
        }
        
        // Check for descriptive words (keywords)
        const descriptiveWords = props.title.match(/\b(rent|sale|buy|new|used|best|top|free|urgent|available|location|price|contact)\b/gi);
        if (descriptiveWords && descriptiveWords.length >= 2) {
            score += 20; // Has descriptive keywords
        } else if (descriptiveWords && descriptiveWords.length === 1) {
            score += 10;
        }
    }
    
    // Description scoring (max 60 points)
    if (props.description) {
        const descLength = props.description.trim().length;
        if (descLength >= 200) {
            score += 30; // Very detailed
        } else if (descLength >= 100) {
            score += 20; // Good detail
        } else if (descLength >= 50) {
            score += 10; // Basic detail
        }
        
        // Check for structured content
        const hasStructure = /(price|contact|location|details|features|description)/gi.test(props.description);
        if (hasStructure) {
            score += 20;
        }
        
        // Check for specific details
        const hasDetails = /(\d+|AED|USD|phone|email|address|city)/gi.test(props.description);
        if (hasDetails) {
            score += 10;
        }
    }
    
    return Math.min(100, Math.max(0, score));
});

// Get score level
const scoreLevel = computed(() => {
    if (visibilityScore.value >= 80) return 'very-high';
    if (visibilityScore.value >= 60) return 'high';
    if (visibilityScore.value >= 40) return 'medium';
    if (visibilityScore.value >= 20) return 'low';
    return 'very-low';
});

// Get score color
const scoreColor = computed(() => {
    switch (scoreLevel.value) {
        case 'very-high': return 'text-green-600';
        case 'high': return 'text-blue-600';
        case 'medium': return 'text-yellow-600';
        case 'low': return 'text-orange-600';
        default: return 'text-red-600';
    }
});

// Get gauge rotation (for SVG, 0 is right, 90 is bottom, 180 is left)
const gaugeRotation = computed(() => {
    // Map score 0-100 to rotation -90 to 90 degrees (for a 180-degree gauge)
    // Score 0 = -90° (left), Score 50 = 0° (center), Score 100 = 90° (right)
    return (visibilityScore.value / 100) * 180 - 90;
});
</script>

<template>
    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
                <!-- Gauge Icon -->
                <div class="relative h-12 w-12">
                    <svg
                        class="h-12 w-12"
                        viewBox="0 0 100 100"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <!-- Gauge background -->
                        <path
                            d="M 20 80 A 40 40 0 0 1 80 80"
                            stroke="#e5e7eb"
                            stroke-width="8"
                            fill="none"
                            stroke-linecap="round"
                        />
                        <!-- Red segment -->
                        <path
                            d="M 20 80 A 40 40 0 0 1 35 50"
                            stroke="#ef4444"
                            stroke-width="8"
                            fill="none"
                            stroke-linecap="round"
                        />
                        <!-- Orange segment -->
                        <path
                            d="M 35 50 A 40 40 0 0 1 50 30"
                            stroke="#f97316"
                            stroke-width="8"
                            fill="none"
                            stroke-linecap="round"
                        />
                        <!-- Yellow segment -->
                        <path
                            d="M 50 30 A 40 40 0 0 1 65 50"
                            stroke="#eab308"
                            stroke-width="8"
                            fill="none"
                            stroke-linecap="round"
                        />
                        <!-- Green segment -->
                        <path
                            d="M 65 50 A 40 40 0 0 1 80 80"
                            stroke="#22c55e"
                            stroke-width="8"
                            fill="none"
                            stroke-linecap="round"
                        />
                        <!-- Needle -->
                        <line
                            x1="50"
                            y1="50"
                            :x2="50 + 35 * Math.cos((gaugeRotation * Math.PI) / 180)"
                            :y2="50 + 35 * Math.sin((gaugeRotation * Math.PI) / 180)"
                            stroke="#ef4444"
                            stroke-width="3"
                            stroke-linecap="round"
                        />
                        <!-- Center dot -->
                        <circle cx="50" cy="50" r="4" fill="#ef4444" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Ad visibility score</h3>
            </div>
            <span class="rounded-md bg-red-500 px-2 py-1 text-xs font-medium text-white">New</span>
        </div>

        <!-- Score faces -->
        <div class="mb-4 flex items-center justify-between px-2">
            <div class="flex flex-col items-center gap-1">
                <span class="text-2xl" :class="scoreLevel === 'very-low' ? 'opacity-100' : 'opacity-30'">😞</span>
                <span class="text-xs text-gray-500">very low</span>
            </div>
            <div class="flex flex-col items-center gap-1">
                <span class="text-2xl" :class="scoreLevel === 'low' ? 'opacity-100' : 'opacity-30'">😐</span>
            </div>
            <div class="flex flex-col items-center gap-1">
                <span class="text-2xl" :class="scoreLevel === 'medium' ? 'opacity-100' : 'opacity-30'">🙂</span>
            </div>
            <div class="flex flex-col items-center gap-1">
                <span class="text-2xl" :class="scoreLevel === 'high' || scoreLevel === 'very-high' ? 'opacity-100' : 'opacity-30'">😍</span>
                <span class="text-xs text-gray-500">very high</span>
            </div>
        </div>

        <!-- Info section -->
        <div class="mb-4 flex items-start gap-2 rounded-lg bg-yellow-50 p-3">
            <svg
                class="h-5 w-5 shrink-0 text-yellow-600"
                fill="currentColor"
                viewBox="0 0 20 20"
            >
                <path
                    fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                    clip-rule="evenodd"
                />
            </svg>
            <p class="text-sm text-gray-700">
                Your score affects your predicted position in the search results.
            </p>
        </div>

        <!-- Pro tip -->
        <div class="rounded-lg bg-gray-50 p-3">
            <p class="text-sm font-semibold text-gray-900">Pro tip:</p>
            <p class="mt-1 text-sm text-gray-600">
                Descriptive, specific ads will be shown higher up and seen by more people than short, vague ads.
            </p>
        </div>
    </div>
</template>

