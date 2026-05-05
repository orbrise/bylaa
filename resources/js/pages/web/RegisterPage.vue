<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import WebLayout from '@/layouts/WebLayout.vue';
import RegisterForm from '@/components/web/general/RegisterForm.vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

const handleClose = () => {
    router.visit(route('home'), { preserveState: false });
};

const handleSwitchToLogin = () => {
    router.visit(route('login'));
};
</script>

<template>
    <WebLayout :show-navbar="false" :show-search="false">

        <Head title="Register" />

        <div class="min-h-[60vh] flex items-center justify-center pt-6 pb-18 md:px-4">
            <div class="w-full max-w-md bg-white rounded-3xl md:p-6 ">
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-semibold text-black-light">Create an account</h1>
                    <p class="text-base text-black-light mt-1">Join for free</p>
                </div>

                <RegisterForm @close="handleClose" @google-login="() => { }" @switch-to-login="handleSwitchToLogin" />
            </div>
        </div>
    </WebLayout>
</template>
