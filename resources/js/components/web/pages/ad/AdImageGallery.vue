<script setup lang="ts">
import { ref } from 'vue';

interface Props {
    images: string[];
}

const props = defineProps<Props>();

const currentImageIndex = ref(0);
const isFullscreen = ref(false);

const nextImage = () => {
    currentImageIndex.value =
        (currentImageIndex.value + 1) % props.images.length;
};

const prevImage = () => {
    currentImageIndex.value =
        currentImageIndex.value === 0
            ? props.images.length - 1
            : currentImageIndex.value - 1;
};

const goToImage = (index: number) => {
    currentImageIndex.value = index;
};

const toggleFullscreen = () => {
    isFullscreen.value = !isFullscreen.value;
};
</script>

<template>
    <div class="relative">
        <!-- Main Image -->
        <div class="relative bg-white border border-gray-200 rounded-lg overflow-hidden">
            <div class="aspect-square bg-gray-100 relative">
                <img
                    :src="images[currentImageIndex]"
                    :alt="`Image ${currentImageIndex + 1}`"
                    class="w-full h-full object-cover"
                    onerror="this.src='https://via.placeholder.com/600'"
                />

                <!-- Navigation Arrows -->
                <button
                    v-if="images.length > 1"
                    @click="prevImage"
                    class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-70 text-white p-2 rounded-full transition-opacity"
                >
                    <svg
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 19l-7-7 7-7"
                        />
                    </svg>
                </button>

                <button
                    v-if="images.length > 1"
                    @click="nextImage"
                    class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-70 text-white p-2 rounded-full transition-opacity"
                >
                    <svg
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 5l7 7-7 7"
                        />
                    </svg>
                </button>

                <!-- Fullscreen Button -->
                <button
                    @click="toggleFullscreen"
                    class="absolute top-2 right-2 bg-black bg-opacity-50 hover:bg-opacity-70 text-white p-2 rounded transition-opacity"
                >
                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"
                        />
                    </svg>
                </button>

                <!-- Image Counter -->
                <div
                    v-if="images.length > 1"
                    class="absolute bottom-2 right-2 bg-black bg-opacity-75 text-white text-sm px-3 py-1 rounded-full"
                >
                    {{ currentImageIndex + 1 }}/{{ images.length }}
                </div>
            </div>
        </div>

        <!-- Thumbnail Navigation -->
        <div
            v-if="images.length > 1"
            class="flex space-x-2 mt-4 overflow-x-auto"
        >
            <button
                v-for="(image, index) in images"
                :key="index"
                @click="goToImage(index)"
                class="shrink-0 w-20 h-20 border-2 rounded-lg overflow-hidden transition-all"
                :class="
                    index === currentImageIndex
                        ? 'border-blue-600'
                        : 'border-gray-200 hover:border-gray-300'
                "
            >
                <img
                    :src="image"
                    :alt="`Thumbnail ${index + 1}`"
                    class="w-full h-full object-cover"
                    onerror="this.src='https://via.placeholder.com/80'"
                />
            </button>
        </div>

        <!-- Fullscreen Modal -->
        <div
            v-if="isFullscreen"
            class="fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center"
            @click="toggleFullscreen"
        >
            <div class="relative max-w-7xl max-h-full p-4">
                <img
                    :src="images[currentImageIndex]"
                    :alt="`Image ${currentImageIndex + 1}`"
                    class="max-w-full max-h-[90vh] object-contain"
                    @click.stop
                />
                <button
                    @click="toggleFullscreen"
                    class="absolute top-4 right-4 text-white hover:text-gray-300"
                >
                    <svg
                        class="w-8 h-8"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
                <button
                    v-if="images.length > 1"
                    @click.stop="prevImage"
                    class="absolute left-4 top-1/2 transform -translate-y-1/2 text-white hover:text-gray-300"
                >
                    <svg
                        class="w-8 h-8"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 19l-7-7 7-7"
                        />
                    </svg>
                </button>
                <button
                    v-if="images.length > 1"
                    @click.stop="nextImage"
                    class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white hover:text-gray-300"
                >
                    <svg
                        class="w-8 h-8"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 5l7 7-7 7"
                        />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>

