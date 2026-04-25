<script setup lang="ts">
import { computed, ref } from 'vue';
import { asset } from '@/lib/utils';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection();
interface Props {
    title?: string;
    description?: string;
    imageScore?: number;
}

const props = withDefaults(defineProps<Props>(), {
    title: '',
    description: '',
    imageScore: 0,
});

// Image Comparison State
const goodImage = [asset('/assets/web/images/ferrari.png'), asset('/assets/web/images/ferrari.png'), asset('/assets/example3.webp'), asset('/assets/example4.webp')];
const exmapletext = ['Take a picture of your item in front of a neutral background and bring it in focus. This is the best way to showcase your item.', 'Make sure your item is easy to make out. Sharp photos are more appealing.', 'Be sure to use ample lighting and avoid flash. Over- and underexposed photos usually distort the colour and size.', 'Position your item so that the photo captures all of it in one frame. Other perspectives or close-ups can be shown in additional photos.'];
const isBadImageCrossed = ref(false);
const isGoodImageTicked = ref(false);

// Slider state
const currentImageIndex = ref(0);

// Navigation functions
const nextImage = () => {
    if (currentImageIndex.value < goodImage.length - 1) {
        currentImageIndex.value++;
    } else {
        currentImageIndex.value = 0; // Loop back to first
    }
};

const previousImage = () => {
    if (currentImageIndex.value > 0) {
        currentImageIndex.value--;
    } else {
        currentImageIndex.value = goodImage.length - 1; // Loop to last
    }
};

const goToImage = (index: number) => {
    if (index >= 0 && index < goodImage.length) {
        currentImageIndex.value = index;
    }
};

// Computed properties for current image and text
const currentImage = computed(() => goodImage[currentImageIndex.value]);
const currentText = computed(() => exmapletext[currentImageIndex.value]);

const toggleBadImage = () => {
    isBadImageCrossed.value = !isBadImageCrossed.value;
};

const toggleGoodImage = () => {
    isGoodImageTicked.value = !isGoodImageTicked.value;
};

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

// Get score level based on image score
const scoreLevel = computed(() => {
    const score = props.imageScore || 0;
    if (score >= 80) return 'very-high';
    if (score >= 60) return 'high';
    if (score >= 40) return 'medium';
    if (score >= 20) return 'low';
    return 'very-low';
});

// Calculate rotation for the gauge needle
const rotation = computed(() => {
    // 0 score = -90deg, 100 score = 90deg
    return (visibilityScore.value / 100) * 180 - 90;
});

const tips = [
    {
        icon: 'stack',
        text: 'The more images, the more attention your ad will get. Upload up to 20 images. Max. size per file: 20 MB'
    },
    {
        icon: 'flashlight',
        text: 'Select any photo as the main image'
    },
    {
        icon: 'drag',
        text: 'Drag and drop the images to reorder them'
    },
    {
        icon: 'gear',
        text: 'Check these photo tips to get more views and replies:'
    }
];

const showTipsList = ref(false);

const toggleTipsList = () => {
    showTipsList.value = !showTipsList.value;
};
</script>

<template>
    <div class="rounded-sm md:border border-gray-normal bg-white md:p-4 sm:p-6 lg:py-8 lg:px-6">
        <div class="grid grid-cols-1 gap-10 lg:gap-8 lg:grid-cols-2">
            <!-- Left Column: Visibility Score and Tips -->
            <div class="space-y-5">
                <!-- Score Header -->
                <div v-if="!isMobile" class="flex items-center justify-center gap-2">
                    <!-- Gauge Icon -->
                    <div class="relative ">
                        <div class=" w-8">
                            <img :src="asset('web/images/Gauge.png')" alt="Bylaa">
                        </div>
                    </div>
                    <div class="relative">
                        <h3 class="text-medium text-large  font-medium text-black-dark">Ad visibility score</h3>
                        <span
                            class="absolute -right-1 -top-4 rounded-full bgc-dark-red px-2 py-0.5 text-[10px] font-bold text-white">New</span>
                    </div>
                </div>

                <!-- Score Emojis/Icons -->
                <div v-if="!isMobile" class="flex items-center justify-center gap-6 sm:gap-10 ">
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
                <div v-if="!isMobile" class="flex items-center justify-between  w-[52%] mx-auto mb-3 ">
                    <span class="text-[11px] xxl:text-xsmall font-medium text-gray-light">very low</span>
                    <span class="text-[11px] xxl:text-xsmall font-medium text-gray-light">very high</span>
                </div>

                <p v-if="!isMobile" class="md:max-w-md max-w-sm mx-auto text-small  text-gray-500 text-start">
                    Your score affects your predicted position in the search results! To improve it, check the tips
                    below.
                </p>

                 <!--Helper Info Button-->
        <div v-if="isMobile" class="mb-3">
            <button @click="toggleTipsList" class="w-full flex items-center justify-between bgc-lighter-gray rounded-lg px-2 py-3 text-small text-gray-500 hover:bg-gray-100 transition-colors">
                <span>Helper Info</span>
                <svg
                    class="h-4 w-4 text-gray-500 transition-transform"
                    :class="{ 'rotate-180': showTipsList }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>

                <!-- Tips List -->
                <Transition
                    enter-active-class="transition-all duration-200 ease-out"
                    enter-from-class="opacity-0 max-h-0"
                    enter-to-class="opacity-100 max-h-96"
                    leave-active-class="transition-all duration-200 ease-in"
                    leave-from-class="opacity-100 max-h-96"
                    leave-to-class="opacity-0 max-h-0"
                >
                    <ul v-if="showTipsList || !isMobile" class="space-y-4 pt-2">
                    <li v-for="(tip, index) in tips" :key="index" class="flex gap-2 items-start">
                        <div class=" pt-0.5">
                            <svg v-if="tip.icon === 'stack'" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="14" height="14" rx="2" ry="2" />
                                <path d="M7 21h14V7" />
                            </svg>
                            <svg v-else-if="tip.icon === 'flashlight'" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M18 6l-2 2M22 2l-6 6M6 18l2-2M2 22l6-6" />
                                <circle cx="13" cy="11" r="3" />
                            </svg>
                            <svg v-else-if="tip.icon === 'drag'" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="5 9 2 12 5 15" />
                                <polyline points="9 5 12 2 15 5" />
                                <polyline points="15 19 12 22 9 19" />
                                <polyline points="19 9 22 12 19 15" />
                                <line x1="2" y1="12" x2="22" y2="12" />
                                <line x1="12" y1="2" x2="12" y2="22" />
                            </svg>
                            <svg v-else-if="tip.icon === 'gear'" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                            </svg>
                        </div>
                        <p class="text-[13px] xxl:text-small text-gray-normal leading-tight">{{ tip.text }}</p>
                    </li>
                    </ul>
                </Transition>
            </div>

            <!-- Right Column: Neutral Background Advice -->
            <div v-if="!isMobile" class="flex flex-col items-center justify-between pb-4">
                <div class="w-full flex flex-col items-center gap-6">
                    <div class="relative inline-block px-4 ">
                        <h3 class="text-medium text-large  font-medium text-black-dark text-center ">
                            Neutral Background
                        </h3>
                    </div>

                    <!-- Image Comparison -->
                    <div class=" flex gap-6 pt-4">

                        <!-- Good Example -->
                        <div class="relative w-full">
                            <div class="flex justify-center gap-4">

                                <!-- Bad Image (Interactive) -->
                                <div
                                    class="relative w-64 cursor-pointer rounded-sm bg-gray-100"
                                    :class="{ 'opacity-50': isBadImageCrossed }"
                                    @click="toggleBadImage"
                                >
                                    <div class="overflow-hidden rounded-sm">
                                        <img :src="currentImage" alt="Bad Example" class="w-full object-cover" />
                                    </div>
                                    <button
                                        type="button"
                                        class="absolute -top-2.5 -right-2.5 z-10 flex shrink-0 hover:scale-110 transition-transform focus:outline-none"
                                        aria-label="Mark as bad example"
                                        @click.stop="toggleBadImage"
                                    >
                                        <svg width="26" height="26" viewBox="0 0 35 35" fill="none"
                                            xmlns="http://www.w3.org/2000/svg" class="block">
                                            <circle cx="17.5" cy="17.5" r="17.5" fill="#FF7262" />
                                            <path
                                                d="M25 11.8536L23.1464 10L17.5 15.6464L11.8536 10L10 11.8536L15.6464 17.5L10 23.1464L11.8536 25L17.5 19.3536L23.1464 25L25 23.1464L19.3536 17.5L25 11.8536Z"
                                                fill="white" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Good Image (Interactive) -->
                                <div
                                    class="relative w-64 cursor-pointer rounded-sm bg-gray-100 transition-all duration-300"
                                    :class="{ 'ring-4 ring-green-500': isGoodImageTicked }"
                                    @click="toggleGoodImage"
                                >
                                    <div class="overflow-hidden rounded-sm">
                                        <img :src="currentImage" alt="Good Example" class="w-full object-cover" />
                                    </div>
                                    <button
                                        type="button"
                                        class="absolute -top-2.5 -right-2.5 z-10 flex shrink-0 hover:scale-110 transition-transform focus:outline-none"
                                        aria-label="Mark as good example"
                                        @click.stop="toggleGoodImage"
                                    >
                                        <svg width="26" height="26" viewBox="0 0 35 35" fill="none"
                                            xmlns="http://www.w3.org/2000/svg" class="block">
                                            <circle cx="16.5" cy="17.5" r="17.5" fill="#22C55E" />
                                            <path d="M10 17.5L15 22.5L25 12.5" stroke="white" stroke-width="4"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="w-full mt-4">
                                <p class="text-small  text-black-light leading-relaxed text-center text-justify-center">
                                    {{ currentText }}
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Advice Text -->

                </div>

                <!-- Pagination Dots -->
                <div class="flex gap-2.5 pt-15 justify-center">
                    <button v-for="(image, index) in goodImage" :key="index" @click="goToImage(index)" :class="[
                        'h-2 w-2 rounded-full transition-all cursor-pointer',
                        currentImageIndex === index ? 'bg-blue-500 w-6' : 'bg-gray-200 hover:bg-gray-300'
                    ]" :aria-label="`Go to slide ${index + 1}`"></button>
                </div>
            </div>
        </div>
    </div>
</template>
