<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { asset } from '@/lib/utils';
import WishlistHeartButton from '@/components/web/WishlistHeartButton.vue';
import { useSweetAlert } from '@/composables/useSweetAlert';

interface Props {
    images: string[];
    adId: number;
    isWishlisted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isWishlisted: false,
});

const { toast } = useSweetAlert();

const noImageUrl = asset('assets/images/no-image-available.jpg');

const displayImages = computed(() => {
    const list = props.images?.length ? props.images.filter((url) => url && String(url).trim() !== '') : [];
    return list.length ? list : [noImageUrl];
});

const currentImageIndex = ref(0);
const touchStartX = ref(0);
const touchEndX = ref(0);

watch(displayImages, (list) => {
    if (currentImageIndex.value >= list.length) {
        currentImageIndex.value = 0;
    }
}, { immediate: true });

const onImageError = (e: Event) => {
    const el = e.target as HTMLImageElement;
    if (el) el.src = noImageUrl;
};

const goToImage = (index: number) => {
    currentImageIndex.value = index;
};

const nextImage = () => {
    currentImageIndex.value = (currentImageIndex.value + 1) % displayImages.value.length;
};

const prevImage = () => {
    currentImageIndex.value = currentImageIndex.value === 0
        ? displayImages.value.length - 1
        : currentImageIndex.value - 1;
};

const handleTouchStart = (e: TouchEvent) => {
    touchStartX.value = e.touches[0].clientX;
};

const handleTouchEnd = (e: TouchEvent) => {
    touchEndX.value = e.changedTouches[0].clientX;
    const diff = touchStartX.value - touchEndX.value;
    const minSwipe = 50;
    if (Math.abs(diff) > minSwipe) {
        if (diff > 0) nextImage();
        else prevImage();
    }
};

const handleShare = async () => {
    try {
        if (navigator.share) {
            await navigator.share({
                title: document.title,
                url: window.location.href,
                text: document.title,
            });
            toast('Link shared!', 'success');
        } else {
            await navigator.clipboard.writeText(window.location.href);
            toast('Link copied to clipboard', 'success');
        }
    } catch (err: any) {
        if (err?.name !== 'AbortError') {
            try {
                await navigator.clipboard.writeText(window.location.href);
                toast('Link copied to clipboard', 'success');
            } catch {
                toast('Could not share', 'error');
            }
        }
    }
};
</script>

<template>
    <div class="relative md:hidden rounded-lg overflow-hidden mt-12 md:mt-0 bg-white">
        <!-- Main Image with Swipe -->
        <div
            class="relative aspect-[4/3] w-full bg-gray-100 overflow-hidden"
            @touchstart="handleTouchStart"
            @touchend="handleTouchEnd"
        >
            <img
                :src="displayImages[currentImageIndex]"
                :alt="`Image ${currentImageIndex + 1}`"
                class="w-full h-full object-cover "
                draggable="false"
                @error="onImageError"
            />

            <!-- Top Right: Wishlist + Share (stacked, circular white buttons) -->
            <div class="absolute right-3 top-3 z-10 flex flex-col gap-2">
                <div class="flex h-7 w-7 items-center justify-center rounded-full border border-gray-300 bg-white shadow-sm" @click.stop>
                    <WishlistHeartButton
                        :ad-id="adId"
                        :is-wishlisted="isWishlisted"
                        size="md"
                    />
                </div>
                <button
                    @click.stop="handleShare"
                    class="flex h-7 w-7 items-center justify-center rounded-full border border-gray-300 bg-white shadow-sm"
                >
                    <svg class="h-4.5 w-4.5 text-gray-normal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                    </svg>
                </button>
            </div>

            <!-- Bottom Center: Slider Dots + Image Count (above thumbnail strip) -->
            <div class="absolute bottom-21 left-0 right-0 flex items-center justify-center gap-2 z-20">
                <!-- Slider Dots (centered) -->
                <div v-if="displayImages.length > 1" class="absolute left-1/2 -translate-x-1/2 flex items-center gap-2">
                    <button
                        v-for="(_, idx) in displayImages"
                        :key="idx"
                        @click.stop="goToImage(idx)"
                        :class="[
                            'h-2 rounded-full transition-all',
                            idx === currentImageIndex ? 'w-5 bg-white' : 'w-2 border border-white bg-transparent'
                        ]"
                        :aria-label="`Go to image ${idx + 1}`"
                    />
                </div>
                <!-- Image Count Pill -->
                <span
                    v-if="displayImages.length > 1"
                    class="absolute right-3 rounded-lg bg-black/70 px-3 py-1 text-xsmall text-white"
                >
                    {{ currentImageIndex + 1 }}/{{ displayImages.length }}
                </span>
            </div>

            <!-- Thumbnail Strip (overlays bottom of main image) -->
            <div
                v-if="displayImages.length > 1"
                class="absolute bottom-0 left-0 right-0 flex gap-2 overflow-x-auto px-3 py-1.5 bg-linear-to-r from-black/60 to-black/40 z-10"
            >
                <button
                    v-for="(image, index) in displayImages"
                    :key="index"
                    @click.stop="goToImage(index)"
                    class="shrink-0 w-18 h-14 rounded-xl overflow-hidden transition-all"
                    :class="index === currentImageIndex ? 'border-2 border-white' : 'border-2 border-white/30'"
                >
                    <img
                        :src="image"
                        :alt="`Thumbnail ${index + 1}`"
                        class="w-full h-full object-cover"
                        @error="onImageError"
                    />
                </button>
            </div>
        </div>
    </div>
</template>
