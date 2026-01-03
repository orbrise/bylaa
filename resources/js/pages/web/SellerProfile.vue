<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import SellerProfile from '@/components/web/SellerProfile.vue';

interface Props {
    seller?: {
        id: string | number;
        name: string;
        location?: string;
        profilePicture?: string;
        followers?: number;
        following?: number;
        registered?: string;
        description?: string;
        company?: string;
        contactPerson?: string;
        address?: string;
        fullDescription?: string;
    };
}

const props = defineProps<Props>();
</script>

<template>
    <WebLayout>
        <SellerProfile :user-data="props.seller" />
    </WebLayout>
</template>

