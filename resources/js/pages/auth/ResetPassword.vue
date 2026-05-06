<script setup lang="ts">
import ResetPasswordModal from '@/components/web/general/ResetPasswordModal.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { login } from '@/routes/country';

defineProps<{
    token: string;
    email: string;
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
        <Head title="Reset password" />

        <ResetPasswordModal
            :show="true"
            :token="token"
            :email="email"
            @close="handleClose"
        />
    </WebLayout>
</template>
