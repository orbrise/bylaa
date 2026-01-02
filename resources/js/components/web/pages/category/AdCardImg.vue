<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import { useRoute } from '@/composables/useRoute';
import { computed } from 'vue';
import { asset } from '@/lib/utils';
import PostAdBanner from '../../PostAdBanner.vue';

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
        class="flex flex-col sm:flex-row gap-0 bg-[#F5F8FC] rounded-lg overflow-hidden hover:shadow-lg transition-shadow border border-gray-200"
    >
        <!-- Image Section - Full width on mobile, 30% on larger screens -->
        <div class="w-full sm:w-3/10 shrink-0 bg-gray-200 overflow-hidden">
            <img
                v-if="ad.image"
                :src="ad.image"
                :alt="ad.title"
                class="w-full h-48 sm:h-full object-cover"
                @error="(e) => { const target = e.target as HTMLImageElement; if (target) target.src = 'https://via.placeholder.com/400x300?text=No+Image'; }"
            />
            <div
                v-else
                class="w-full h-48 sm:h-full bg-gray-300 flex items-center justify-center"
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

        <!-- Text Section - Full width on mobile, 70% on larger screens -->
        <div class="w-full sm:w-7/10 p-4 sm:p-6 flex flex-col justify-between bg-[#F5F8FC]">
            <!-- Title and Location -->
            <div>
                <div class="flex gap-4 mb-3 items-center m-auto">
                    <h3 class="text-xl font-semibold text-slate-600 mb-2">
                        {{ ad.title }}
                    </h3>

                    <!-- Location with Pink Icon -->
                    <div class="flex items-center gap-2 mb-3">
                        <img class="h-6" :src="asset('web/images/location.png')" >
                        <span class="text-gray-600">{{ locationCity || ad.location }}</span>
                    </div>
                </div>

                <!-- Price - Large Blue Bold -->
                <div v-if="ad.price" class="mb-4">
                    <div class="text-2xl font-bold text-blue-500">
                        {{ ad.price }}
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <p class="text-lg font-medium text-slate-600 leading-relaxed break-words overflow-hidden line-clamp-4">
                    {{ ad.description }}
                </p>
            </div>

            <!-- Category Tag and Posted Date -->
            <!-- <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <span
                    v-if="ad.category"
                    class="inline-block px-6 py-2 text-xs font-medium text-gray-700 bg-white rounded-full"
                >
                    {{ ad.category }}
                </span>
                <span v-if="ad.postedDate" class="text-xs text-gray-500">
                    {{ ad.postedDate }}
                </span>
            </div> -->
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
