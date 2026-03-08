<script setup lang="ts">
import { asset } from '@/lib/utils';
import { computed } from 'vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface Props {
    score: number;
}

const props = defineProps<Props>();
const { isMobile } = useDeviceDetection();

// Use the score prop directly
const visibilityScore = computed(() => {
    return Math.min(100, Math.max(0, props.score));
});

// Get score level based on score value
const scoreLevel = computed(() => {
    const score = visibilityScore.value;
    let level: string;

    if (score >= 80) {
        level = 'very-high';
    } else if (score >= 60) {
        level = 'high';
    } else if (score >= 40) {
        level = 'medium';
    } else if (score >= 20) {
        level = 'low';
    } else {
        level = 'very-low';
    }

    // Console log for debugging
    console.log('[AdVisibilityScore] Score:', score, 'Level:', level);

    return level;
});
</script>

<template>
    <div v-if="!isMobile" class="mt-5 flex justify-center   ">
        <div class="w-full max-w-md rounded-sm bg-white p-6"
            style="box-shadow: 0 0px 1px 2.5px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06), 0 1px 3px 0 rgba(0, 0, 0, 0.04);">
            <div class="flex flex-col items-center">
                <!-- Gauge Title -->
                <div class="relative mb-4 flex items-center gap-1">
                    <div class=" w-8">
                        <img :src="asset('web/images/Gauge.png')" alt="Bylaa">
                    </div>
                    <h3 class="text-large  font-medium    text-black-dark">Ad visibility score</h3>
                    <div class="absolute -right-1 -top-4">
                        <span
                            class="rounded-full bgc-dark-red px-2 py-0.5 text-[8px] uppercase font-black text-white">New</span>
                    </div>
                </div>

                <!-- Score Icons -->
                <div class="flex w-full items-center justify-center gap-5 px-2 ">
                    <!-- Very Low -->
                    <div class="flex flex-col items-end ">
                        <div class="rounded-full p-1 transition-colors"
                            :class="scoreLevel === 'very-low' ? 'border-orange-500 bg-orange-50' : 'border-gray-200'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                                :class="scoreLevel === 'very-low' ? 'text-orange-500' : 'text-gray-400'"
                                class="bi bi-emoji-frown" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                <path
                                    d="M4.285 12.433a.5.5 0 0 0 .683-.183A3.5 3.5 0 0 1 8 10.5c1.295 0 2.426.703 3.032 1.75a.5.5 0 0 0 .866-.5A4.5 4.5 0 0 0 8 9.5a4.5 4.5 0 0 0-3.898 2.25.5.5 0 0 0 .183.683M7 6.5C7 7.328 6.552 8 6 8s-1-.672-1-1.5S5.448 5 6 5s1 .672 1 1.5m4 0c0 .828-.448 1.5-1 1.5s-1-.672-1-1.5S9.448 5 10 5s1 .672 1 1.5" />
                            </svg>

                        </div>
                        <!-- <span class="text-[11px] font-medium text-gray-light">very low</span> -->
                    </div>
                    <!-- Low -->
                    <div class="flex flex-col items-center gap-2">
                        <div class="rounded-full p-1 transition-colors"
                            :class="scoreLevel === 'low' ? 'border-yellow-400 bg-orange-50' : 'border-gray-200'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                                :class="scoreLevel === 'low' ? 'text-yellow-400' : 'text-gray-400'"
                                class="bi bi-emoji-expressionless" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                <path
                                    d="M4 10.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m5 0a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5" />
                            </svg>
                        </div>
                    </div>
                    <!-- Medium/High -->
                    <div class="flex flex-col items-center gap-2">
                        <div class="rounded-full p-1 transition-colors"
                            :class="scoreLevel === 'medium' ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">

                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                                :class="scoreLevel === 'medium' ? 'text-blue-500' : 'text-gray-400'"
                                class="bi bi-emoji-smile" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                <path
                                    d="M4.285 9.567a.5.5 0 0 1 .683.183A3.5 3.5 0 0 0 8 11.5a3.5 3.5 0 0 0 3.032-1.75.5.5 0 1 1 .866.5A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1-3.898-2.25.5.5 0 0 1 .183-.683M7 6.5C7 7.328 6.552 8 6 8s-1-.672-1-1.5S5.448 5 6 5s1 .672 1 1.5m4 0c0 .828-.448 1.5-1 1.5s-1-.672-1-1.5S9.448 5 10 5s1 .672 1 1.5" />
                            </svg>

                        </div>
                    </div>
                    <!-- High/Very High -->
                    <div class="flex flex-col items-center gap-2">
                        <div class="rounded-full p-1 transition-colors"
                            :class="scoreLevel === 'high' || scoreLevel === 'very-high' ? 'border-green-500 bg-green-50' : 'border-gray-200'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                                :class="scoreLevel === 'high' || scoreLevel === 'very-high' ? 'text-green-500' : 'text-gray-400'"
                                class="bi bi-emoji-heart-eyes" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                <path
                                    d="M11.315 10.014a.5.5 0 0 1 .548.736A4.5 4.5 0 0 1 7.965 13a4.5 4.5 0 0 1-3.898-2.25.5.5 0 0 1 .548-.736h.005l.017.005.067.015.252.055c.215.046.515.108.857.169.693.124 1.522.242 2.152.242s1.46-.118 2.152-.242a27 27 0 0 0 1.109-.224l.067-.015.017-.004.005-.002zM4.756 4.566c.763-1.424 4.02-.12.952 3.434-4.496-1.596-2.35-4.298-.952-3.434m6.488 0c1.398-.864 3.544 1.838-.952 3.434-3.067-3.554.19-4.858.952-3.434" />
                            </svg>
                        </div>
                        <!-- <span class="text-[11px] font-medium text-gray-light">very high</span> -->
                    </div>
                </div>
                <div class="flex items-center  justify-between w-[57%] mx-auto mb-3">
                    <span class="text-[11px] xxl:text-xsmall font-medium text-gray-light">very low</span>
                    <span class="text-[11px] xxl:text-xsmall font-medium text-gray-light ">very high</span>
                </div>

                <!-- Info Box -->
                <div class="flex gap-1 items-start">
                    <div class="h-3 w-7">
                        <img :src="asset('web/images/Onbulb.png')" alt="Bylaa">
                    </div>

                    <div class="flex w-full items-end pt-1.5">
                        <p class="text-xsmall xxl:text-small leading-tight text-gray-normal">
                            Your score affects your predicted position in the search results.
                        </p>
                    </div>
                </div>

                <!-- Pro Tip Box -->
                <div class="w-full pl-9 pt-3">
                    <p class="text-xsmall xxl:text-small leading-snug">
                        <span class="font-semibold text-black-dark">Pro tip:</span>
                        <span class=" text-gray-normal"> Descriptive, specific ads will be shown
                            higher up
                            and
                            seen by more people than short, vague ads.</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
