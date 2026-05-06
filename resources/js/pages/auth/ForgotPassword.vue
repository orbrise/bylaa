<script setup lang="ts">
import ForgotPasswordModal from '@/components/web/general/ForgotPasswordModal.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { login } from '@/routes/country';

defineProps<{
    status?: string;
}>();

const handleClose = () => {
    router.visit(login.url());
};
</script>

<template>
    <WebLayout
        :show-search="false"
        :box="false"
        :hide-mobile-navigation="true"
        :show-navbar="false"
        main-class="min-h-[50vh]"
    >
        <Head title="Forgot password" />

        <ForgotPasswordModal :show="true" :status="status" @close="handleClose" />
    </WebLayout>
</template>
