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
    <Link :href="route('ad.details', { slug: ad.slug || String(ad.id) })"
        class="flex flex-col sm:flex-row gap-0 bg-[#F5F8FC] rounded-lg overflow-hidden hover:shadow-lg transition-shadow border border-gray-200">
        <!-- Image Section - Full width on mobile, 30% on larger screens -->
        <div class="w-full sm:w-3/10 shrink-0 bg-gray-200 overflow-hidden">
            <img v-if="ad.image" :src="ad.image" :alt="ad.title" class="w-full h-48 sm:h-full object-cover"
                @error="(e) => { const target = e.target as HTMLImageElement; if (target) target.src = 'https://via.placeholder.com/400x300?text=No+Image'; }" />
            <div v-else class="w-full h-48 sm:h-full bg-gray-light flex items-center justify-center">
                <svg class="w-24 h-24 text-gray-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        </div>

        <!-- Text Section - Full width on mobile, 70% on larger screens -->
        <div class="w-full sm:w-7/10 py-2 px-4 sm:p-6 flex flex-col justify-between bg-[#F5F8FC]">
            <!-- Title and Location -->
            <div>
                <div class="flex gap-4 items-center m-auto">
                    <h3 class="text-small md:text-normal font-medium text-black-light">
                        {{ ad.title }}
                    </h3>

                    <!-- Location with Pink Icon -->
                    <div class="flex items-center gap-2">
                        <svg width="15" height="17" viewBox="0 0 15 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M15 14.375C15 16.25 11.6425 17.5 7.5 17.5C3.3575 17.5 0 16.25 0 14.375C0 12.5 3.3575 11.25 7.5 11.25C11.6425 11.25 15 12.5 15 14.375Z"
                                fill="url(#paint0_radial_450_1586)" />
                            <path
                                d="M7.5 0C5.8424 0 4.25269 0.65848 3.08058 1.83058C1.90848 3.00269 1.25 4.5924 1.25 6.25C1.25 7.68 2.0625 9.1875 2.99125 10.465C3.9375 11.7687 5.0875 12.9475 5.92375 13.74C6.34808 14.146 6.91272 14.3726 7.5 14.3726C8.08728 14.3726 8.65192 14.146 9.07625 13.74C9.9125 12.9475 11.0625 11.7687 12.0088 10.465C12.9363 9.1875 13.75 7.68 13.75 6.25C13.75 5.42924 13.5883 4.61651 13.2742 3.85823C12.9602 3.09994 12.4998 2.41095 11.9194 1.83058C11.3391 1.25022 10.6501 0.789845 9.89177 0.475753C9.13349 0.161661 8.32076 0 7.5 0Z"
                                fill="url(#paint1_linear_450_1586)" />
                            <path
                                d="M9.375 6.25C9.375 6.74728 9.17746 7.22419 8.82583 7.57583C8.47419 7.92746 7.99728 8.125 7.5 8.125C7.00272 8.125 6.52581 7.92746 6.17417 7.57583C5.82254 7.22419 5.625 6.74728 5.625 6.25C5.625 5.75272 5.82254 5.27581 6.17417 4.92417C6.52581 4.57254 7.00272 4.375 7.5 4.375C7.99728 4.375 8.47419 4.57254 8.82583 4.92417C9.17746 5.27581 9.375 5.75272 9.375 6.25Z"
                                fill="url(#paint2_linear_450_1586)" />
                            <defs>
                                <radialGradient id="paint0_radial_450_1586" cx="0" cy="0" r="1"
                                    gradientUnits="userSpaceOnUse"
                                    gradientTransform="translate(6.9625 13.3325) rotate(-10.024) scale(11.9684 4.9956)">
                                    <stop stop-color="#7B7BFF" />
                                    <stop offset="0.502" stop-color="#A3A3FF" />
                                    <stop offset="1" stop-color="#CEB0FF" />
                                </radialGradient>
                                <linearGradient id="paint1_linear_450_1586" x1="-1.48375" y1="-4.10625" x2="8.71125"
                                    y2="12.1687" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#F97DBD" />
                                    <stop offset="1" stop-color="#D7257D" />
                                </linearGradient>
                                <linearGradient id="paint2_linear_450_1586" x1="5.8425" y1="6.41625" x2="7.795"
                                    y2="8.44625" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FDFDFD" />
                                    <stop offset="1" stop-color="#FECBE6" />
                                </linearGradient>
                            </defs>
                        </svg>
                        <span class="text-gray-light text-xsmall md:text-small">{{ locationCity || ad.location }}</span>
                    </div>
                </div>

                <!-- Price - Large Blue Bold -->
                <div v-if="ad.price" class="my-1">
                    <div class="text-large md:text-large font-semibold text-blue">
                        {{ ad.price }}
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <p
                    class="text-xsmall md:text-small lg:text-nsmall text-black-light leading-relaxed break-words overflow-hidden line-clamp-4">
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
         <!-- Star Icon -->
             <div class="flex items-end justify-end p-2">
                 <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <circle cx="12" cy="12" r="12" fill="#E7E7E7" />
                     <path
                         d="M11.9997 15.2152L9.09126 16.8969C8.96278 16.9753 8.82845 17.009 8.68829 16.9977C8.54812 16.9865 8.42548 16.9417 8.32035 16.8632C8.21523 16.7847 8.13347 16.6868 8.07506 16.5693C8.01666 16.4518 8.00498 16.3199 8.04002 16.1738L8.81093 12.9955L6.23539 10.8599C6.11859 10.759 6.0457 10.6439 6.01673 10.5148C5.98777 10.3856 5.99641 10.2596 6.04266 10.1368C6.08892 10.0139 6.159 9.913 6.25291 9.83408C6.34682 9.75515 6.47531 9.70471 6.63837 9.68273L10.0374 9.39686L11.3514 6.40359C11.4098 6.26906 11.5005 6.16816 11.6234 6.1009C11.7462 6.03363 11.8717 6 11.9997 6C12.1277 6 12.2532 6.03363 12.376 6.1009C12.4989 6.16816 12.5896 6.26906 12.648 6.40359L13.962 9.39686L17.361 9.68273C17.5246 9.70515 17.653 9.7556 17.7465 9.83408C17.8399 9.91255 17.91 10.0135 17.9567 10.1368C18.0035 10.2601 18.0123 10.3863 17.9834 10.5155C17.9544 10.6446 17.8813 10.7594 17.764 10.8599L15.1885 12.9955L15.9594 16.1738C15.9944 16.3195 15.9827 16.4513 15.9243 16.5693C15.8659 16.6872 15.7842 16.7852 15.679 16.8632C15.5739 16.9412 15.4513 16.9861 15.3111 16.9977C15.1709 17.0094 15.0366 16.9758 14.9081 16.8969L11.9997 15.2152Z"
                         fill="#A7B6C3" />
                 </svg>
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
