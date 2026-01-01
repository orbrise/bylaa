<script setup lang="ts">
import AdCardImg from '@/components/web/pages/category/AdCardImg.vue';
import type { FormattedAd } from '@/types';
import { computed } from 'vue';

interface LastViewedAdsProps {
    ads: FormattedAd[];
    title?: string;
    limit?: number;
}

const props = withDefaults(defineProps<LastViewedAdsProps>(), {
    title: 'Last Viewed Items',
    limit: 4,
});

// Limit ads to specified number (default 4)
const limitedAds = computed(() => {
    return props.ads ? props.ads.slice(0, props.limit) : [];
});
</script>

<template>
    <div v-if="limitedAds && limitedAds.length > 0" class="mt-8">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6">
            {{ title }}
        </h2>
        <div class="grid grid-cols-1 gap-6">
            <AdCardImg
                v-for="ad in limitedAds"
                :key="ad.id"
                :ad="ad"
            />
        </div>
    </div>
</template>

