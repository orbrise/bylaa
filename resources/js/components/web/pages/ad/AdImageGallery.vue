<script setup lang="ts">
import { ref, onMounted, onUnmounted, watch } from 'vue';

interface Props {
    images: string[];
}

const props = defineProps<Props>();

const currentImageIndex = ref(0);
const isFullscreen = ref(false);
const zoomLevel = ref(1);
const panX = ref(0);
const panY = ref(0);
const isDragging = ref(false);
const dragStart = ref({ x: 0, y: 0 });
const imageRef = ref<HTMLElement | null>(null);
const imageContainerRef = ref<HTMLElement | null>(null);

const ZOOM_STEP = 0.25;
const MIN_ZOOM = 1;
const MAX_ZOOM = 5;

const nextImage = () => {
    currentImageIndex.value =
        (currentImageIndex.value + 1) % props.images.length;
    resetZoom();
};

const prevImage = () => {
    currentImageIndex.value =
        currentImageIndex.value === 0
            ? props.images.length - 1
            : currentImageIndex.value - 1;
    resetZoom();
};

const goToImage = (index: number) => {
    currentImageIndex.value = index;
    resetZoom();
};

const toggleFullscreen = () => {
    isFullscreen.value = !isFullscreen.value;
    if (!isFullscreen.value) {
        resetZoom();
        // Re-enable body scroll
        document.body.style.overflow = '';
    } else {
        // Disable body scroll when fullscreen
        document.body.style.overflow = 'hidden';
    }
};

// Watch for fullscreen changes to handle body scroll
watch(isFullscreen, (newValue: boolean) => {
    if (newValue) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }
});

// Cleanup on unmount
onUnmounted(() => {
    document.body.style.overflow = '';
});

const zoomIn = () => {
    zoomLevel.value = Math.min(zoomLevel.value + ZOOM_STEP, MAX_ZOOM);
};

const zoomOut = () => {
    zoomLevel.value = Math.max(zoomLevel.value - ZOOM_STEP, MIN_ZOOM);
    if (zoomLevel.value === MIN_ZOOM) {
        resetPan();
    }
};

const resetZoom = () => {
    zoomLevel.value = MIN_ZOOM;
    resetPan();
};

const resetPan = () => {
    panX.value = 0;
    panY.value = 0;
};

const handleWheel = (event: WheelEvent) => {
    // Only zoom if Ctrl/Cmd key is pressed or in fullscreen mode
    if (!event.ctrlKey && !event.metaKey && !isFullscreen.value) return;
    
    event.preventDefault();
    const delta = event.deltaY > 0 ? -ZOOM_STEP : ZOOM_STEP;
    const newZoom = Math.max(MIN_ZOOM, Math.min(MAX_ZOOM, zoomLevel.value + delta));
    
    if (newZoom !== zoomLevel.value) {
        // Zoom towards mouse position
        const rect = (imageContainerRef.value || imageRef.value)?.getBoundingClientRect();
        if (rect) {
            const mouseX = event.clientX - rect.left;
            const mouseY = event.clientY - rect.top;
            
            const zoomChange = newZoom - zoomLevel.value;
            panX.value -= (mouseX - rect.width / 2) * zoomChange * 0.01;
            panY.value -= (mouseY - rect.height / 2) * zoomChange * 0.01;
        }
        
        zoomLevel.value = newZoom;
        
        if (zoomLevel.value === MIN_ZOOM) {
            resetPan();
        }
    }
};

const handleMouseDown = (event: MouseEvent) => {
    if (zoomLevel.value > MIN_ZOOM && isFullscreen.value) {
        isDragging.value = true;
        dragStart.value = { x: event.clientX - panX.value, y: event.clientY - panY.value };
    }
};

const handleMouseMove = (event: MouseEvent) => {
    if (isDragging.value && zoomLevel.value > MIN_ZOOM) {
        panX.value = event.clientX - dragStart.value.x;
        panY.value = event.clientY - dragStart.value.y;
    }
};

const handleMouseUp = () => {
    isDragging.value = false;
};

const handleTouchStart = (event: TouchEvent) => {
    if (event.touches.length === 1 && zoomLevel.value > MIN_ZOOM && isFullscreen.value) {
        isDragging.value = true;
        dragStart.value = { x: event.touches[0].clientX - panX.value, y: event.touches[0].clientY - panY.value };
    }
};

const handleTouchMove = (event: TouchEvent) => {
    if (isDragging.value && event.touches.length === 1 && zoomLevel.value > MIN_ZOOM) {
        panX.value = event.touches[0].clientX - dragStart.value.x;
        panY.value = event.touches[0].clientY - dragStart.value.y;
    }
};

const handleTouchEnd = () => {
    isDragging.value = false;
};

const handleKeyDown = (event: KeyboardEvent) => {
    if (!isFullscreen.value) return;
    
    if (event.key === '+' || event.key === '=') {
        event.preventDefault();
        zoomIn();
    } else if (event.key === '-' || event.key === '_') {
        event.preventDefault();
        zoomOut();
    } else if (event.key === '0') {
        event.preventDefault();
        resetZoom();
    } else if (event.key === 'Escape') {
        event.preventDefault();
        toggleFullscreen();
    } else if (event.key === 'ArrowLeft') {
        event.preventDefault();
        prevImage();
    } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        nextImage();
    }
};

onMounted(() => {
    window.addEventListener('wheel', handleWheel, { passive: false });
    window.addEventListener('mousemove', handleMouseMove);
    window.addEventListener('mouseup', handleMouseUp);
    window.addEventListener('touchmove', handleTouchMove);
    window.addEventListener('touchend', handleTouchEnd);
    window.addEventListener('keydown', handleKeyDown);
});

onUnmounted(() => {
    window.removeEventListener('wheel', handleWheel);
    window.removeEventListener('mousemove', handleMouseMove);
    window.removeEventListener('mouseup', handleMouseUp);
    window.removeEventListener('touchmove', handleTouchMove);
    window.removeEventListener('touchend', handleTouchEnd);
    window.removeEventListener('keydown', handleKeyDown);
});
</script>

<template>
    <div class="relative">
        <!-- Main Image -->
        <div class="relative bg-white border border-gray-200 rounded-lg overflow-hidden">
            <div class="aspect-square bg-gray-100 relative overflow-hidden">
                <div
                    ref="imageContainerRef"
                    class="w-full h-full relative"
                    :style="{
                        transform: `scale(${zoomLevel}) translate(${panX / zoomLevel}px, ${panY / zoomLevel}px)`,
                        transformOrigin: 'center center',
                        transition: isDragging ? 'none' : 'transform 0.1s ease-out',
                        cursor: zoomLevel > MIN_ZOOM ? (isDragging ? 'grabbing' : 'grab') : 'default'
                    }"
                    @mousedown="handleMouseDown"
                    @touchstart="handleTouchStart"
                >
                    <img
                        :src="images[currentImageIndex]"
                        :alt="`Image ${currentImageIndex + 1}`"
                        class="w-full h-full object-contain"
                        draggable="false"
                        onerror="this.src='https://via.placeholder.com/600'"
                    />
                </div>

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

                <!-- Zoom Controls -->
                <div class="absolute top-2 right-2 flex flex-col gap-2">
                    <button
                        @click.stop="zoomIn"
                        :disabled="zoomLevel >= MAX_ZOOM"
                        class="bg-black bg-opacity-50 hover:bg-opacity-70 disabled:opacity-30 disabled:cursor-not-allowed text-white p-2 rounded transition-opacity"
                        title="Zoom In"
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
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"
                            />
                        </svg>
                    </button>
                    <button
                        @click.stop="zoomOut"
                        :disabled="zoomLevel <= MIN_ZOOM"
                        class="bg-black bg-opacity-50 hover:bg-opacity-70 disabled:opacity-30 disabled:cursor-not-allowed text-white p-2 rounded transition-opacity"
                        title="Zoom Out"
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
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"
                            />
                        </svg>
                    </button>
                    <button
                        v-if="zoomLevel > MIN_ZOOM"
                        @click.stop="resetZoom"
                        class="bg-black bg-opacity-50 hover:bg-opacity-70 text-white p-2 rounded transition-opacity"
                        title="Reset Zoom"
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
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                            />
                        </svg>
                    </button>
                    <button
                        @click.stop="toggleFullscreen"
                        class="bg-black bg-opacity-50 hover:bg-opacity-70 text-white p-2 rounded transition-opacity"
                        title="Fullscreen"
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
                </div>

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
        <Teleport to="body">
            <div
                v-if="isFullscreen"
                class="fixed inset-0 bg-black bg-opacity-95 z-[9999] flex items-center justify-center overflow-hidden"
                @click="toggleFullscreen"
            >
            <div
                class="relative w-full h-full flex items-center justify-center p-4"
                @mousedown="handleMouseDown"
                @touchstart="handleTouchStart"
            >
                <div
                    ref="imageRef"
                    class="relative max-w-full max-h-full"
                    :style="{
                        transform: `scale(${zoomLevel}) translate(${panX / zoomLevel}px, ${panY / zoomLevel}px)`,
                        transformOrigin: 'center center',
                        transition: isDragging ? 'none' : 'transform 0.1s ease-out',
                        cursor: zoomLevel > MIN_ZOOM ? (isDragging ? 'grabbing' : 'grab') : 'default'
                    }"
                    @click.stop
                >
                    <img
                        :src="images[currentImageIndex]"
                        :alt="`Image ${currentImageIndex + 1}`"
                        class="max-w-full max-h-[90vh] object-contain"
                        draggable="false"
                        onerror="this.src='https://via.placeholder.com/600'"
                    />
                </div>
                <!-- Zoom Controls in Fullscreen -->
                <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
                    <button
                        @click.stop="zoomIn"
                        :disabled="zoomLevel >= MAX_ZOOM"
                        class="bg-black bg-opacity-70 hover:bg-opacity-90 disabled:opacity-30 disabled:cursor-not-allowed text-white p-3 rounded-full transition-opacity"
                        title="Zoom In"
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
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"
                            />
                        </svg>
                    </button>
                    <button
                        @click.stop="zoomOut"
                        :disabled="zoomLevel <= MIN_ZOOM"
                        class="bg-black bg-opacity-70 hover:bg-opacity-90 disabled:opacity-30 disabled:cursor-not-allowed text-white p-3 rounded-full transition-opacity"
                        title="Zoom Out"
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
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"
                            />
                        </svg>
                    </button>
                    <button
                        v-if="zoomLevel > MIN_ZOOM"
                        @click.stop="resetZoom"
                        class="bg-black bg-opacity-70 hover:bg-opacity-90 text-white p-3 rounded-full transition-opacity"
                        title="Reset Zoom"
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
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                            />
                        </svg>
                    </button>
                    <button
                        @click.stop="toggleFullscreen"
                        class="bg-black bg-opacity-70 hover:bg-opacity-90 text-white p-3 rounded-full transition-opacity"
                        title="Close Fullscreen"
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
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>
                
                <!-- Zoom Level Indicator -->
                <div
                    v-if="zoomLevel > MIN_ZOOM"
                    class="absolute top-4 left-4 bg-black bg-opacity-70 text-white px-4 py-2 rounded-full text-sm z-10"
                >
                    {{ Math.round(zoomLevel * 100) }}%
                </div>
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
        </Teleport>
    </div>
</template>

