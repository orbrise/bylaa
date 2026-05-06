<script setup lang="ts">
import { computed } from 'vue';
import AdCard from './AdCard.vue';
import AdCardMobile from './AdCardMobile.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import type { FormattedAd } from '@/types';

interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
}

interface Props {
    ad: FormattedAd & {
        simple_packages?: SimplePackage[];
    };
    showPackages?: boolean;
    packages?: SimplePackage[];
    /** Wishlist icon: 'star' (with bg), 'simpleStar' (no bg), or 'heart'. Passed to AdCard/AdCardMobile */
    wishlistIcon?: 'star' | 'simpleStar' | 'heart';
    /** Above-the-fold LCP candidate; loads thumb image eagerly with high fetch priority */
    eagerImage?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    eagerImage: false,
});

// Use device detection composable
const { isMobile } = useDeviceDetection(768); // 768px breakpoint (md in Tailwind)

// Computed to determine which component to render
const componentToRender = computed(() => {
    return isMobile.value ? AdCardMobile : AdCard;
});
</script>

<template>
    <component :is="componentToRender" v-bind="props" />
</template>

