<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import { useRoute } from '@/composables/useRoute';
import { computed } from 'vue';

interface AdCardImgProps {
    ad: FormattedAd;
}

const props = defineProps<AdCardImgProps>();
const { route } = useRoute();

// Get location (city) from location string
const locationCity = computed(() => {
    if (!props.ad.location) return '';
    const parts = props.ad.location.split(',');
    return parts[parts.length - 1].trim();
});
</script>

<template>
    <Link
        :href="route('ad.details', { slug: ad.slug || String(ad.id) })"
        class="flex gap-0 bg-[#F5F8FC] rounded-lg overflow-hidden hover:shadow-lg transition-shadow border border-gray-200"
    >
        <!-- Left Section - Car Image (40% width) -->
        <div class="relative w-2/5 shrink-0 bg-gray-200 overflow-hidden">
            <img
                v-if="ad.image"
                :src="ad.image"
                :alt="ad.title"
                class="w-full h-full object-cover"
                @error="(e) => { const target = e.target as HTMLImageElement; if (target) target.src = 'https://via.placeholder.com/400x300?text=No+Image'; }"
            />
            <div
                v-else
                class="w-full h-full bg-gray-300 flex items-center justify-center"
            >
                <svg
                    class="w-24 h-24 text-gray-500"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                </svg>
            </div>
        </div>

        <!-- Right Section - Text Content (60% width) -->
        <div class="flex-1 min-w-0 p-6 flex flex-col justify-between bg-[#F5F8FC]">
            <!-- Title and Location -->
            <div class="mb-4">
                <!-- Title -->
                <h3 class="text-lg font-bold text-gray-900 mb-2">
                    {{ ad.title }}
                </h3>

                <!-- Location with Pink Icon -->
                <div class="flex items-center gap-2 mb-3">
                    <svg
                        class="w-5 h-5 text-pink-500"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M5.05 2.636a7 7 0 119.9 9.9L10 17.485l-4.95-4.95a7 7 0 010-9.9zM10 9a2 2 0 100-4 2 2 0 000 4z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <span class="text-gray-600">{{ locationCity || ad.location }}</span>
                </div>

                <!-- Price - Large Blue Bold -->
                <div v-if="ad.price" class="mb-4">
                    <div class="text-3xl font-bold text-[#3771C8]">
                        {{ ad.price }}
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4 flex-1">
                <p class="text-sm text-gray-700 leading-relaxed line-clamp-4">
                    {{ ad.description }}
                </p>
            </div>

            <!-- Category Tag and Posted Date -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <span
                    v-if="ad.category"
                    class="inline-block px-3 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded-full"
                >
                    {{ ad.category }}
                </span>
                <span v-if="ad.postedDate" class="text-xs text-gray-500">
                    {{ ad.postedDate }}
                </span>
            </div>
        </div>
    </Link>
</template>

<style scoped>
.line-clamp-4 {
    display: -webkit-box;
    -webkit-line-clamp: 4;
    line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
