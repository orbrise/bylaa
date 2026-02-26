<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import SellerProfile from '@/components/web/SellerProfile.vue';
import SellerProfileMobile from '@/components/web/SellerProfileMobile.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection();

interface Props {
    seller?: {
        id: string | number;
        name: string;
        location?: string;
        city?: string | null;
        country?: string | null;
        profilePicture?: string;
        profile_image?: string;
        profile_image_url?: string;
        followers?: number;
        following?: number;
        registered?: string;
        description?: string;
        company?: string;
        contactPerson?: string;
        address?: string;
        fullDescription?: string;
        imprint?: string;
    };
}

const props = defineProps<Props>();
</script>

<template>
    <WebLayout hide-search-on-mobile hide-mobile-header>
        <SellerProfileMobile v-if="isMobile" :user-data="props.seller" />
        <SellerProfile v-else :user-data="props.seller" />
    </WebLayout>
</template>

