<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import WebLayout from '@/layouts/WebLayout.vue';
import RegisterForm from '@/components/web/general/RegisterForm.vue';

const handleClose = () => {
    router.visit('/', { preserveState: false });
};

const handleSwitchToLogin = () => {
    router.visit('/login');
};
</script>

<template>
    <WebLayout :show-navbar="true" :show-search="true">
        <Head title="Register" />

        <div class="min-h-[60vh] flex items-center justify-center py-12 px-4">
            <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-6 sm:p-8">
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-semibold text-black-light">Create an account</h1>
                    <p class="text-base text-black-light mt-1">Join for free</p>
                </div>

                <RegisterForm
                    @close="handleClose"
                    @google-login="() => {}"
                    @switch-to-login="handleSwitchToLogin"
                />
            </div>
        </div>
    </WebLayout>
</template>
