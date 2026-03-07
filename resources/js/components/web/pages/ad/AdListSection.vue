<script setup lang="ts">
import AdCardImg from '@/components/web/pages/category/AdCardImg.vue';
import type { FormattedAd } from '@/types';

interface AdListSectionProps {
    ads: FormattedAd[];
    title?: string;
}

const props = withDefaults(defineProps<AdListSectionProps>(), {
    title: 'Similar Ads',
});
</script>

<template>
    <div v-if="ads && ads.length > 0" class="mt-6  hidden md:block">
        <h2 class="text-normal md:text-large xxl:text-xlarge font-medium text-black-light mb-6 ">
            {{ title }}
        </h2>
        <div class="grid grid-cols-1 gap-6">
            <AdCardImg v-for="ad in ads" :key="ad.id" :ad="ad" />
        </div>
    </div>
</template>
