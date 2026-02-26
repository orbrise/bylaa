<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import WebLayout from '@/layouts/WebLayout.vue';
import LoginForm from '@/components/web/general/LoginForm.vue';
import TwoFactorChallengeModal from '@/components/web/general/TwoFactorChallengeModal.vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
const page = usePage();
const showTwoFactorModal = ref(false);

interface PageContent {
    title?: string | null;
    description?: string | null;
    keywords?: string | null;
}

const props = withDefaults(
    defineProps<{
        pageContent?: PageContent | null;
    }>(),
    { pageContent: null }
);

const flashError = computed(() => (page.props.flash as { error?: string })?.error);
const pageTitle = computed(() => props.pageContent?.title?.trim() || 'Log in - Bylaa');
const pageDescription = computed(() => props.pageContent?.description?.trim() || undefined);
const pageKeywords = computed(() => props.pageContent?.keywords?.trim() || undefined);

const handleClose = () => {
    router.visit('/', { preserveState: false });
};

const handleSwitchToRegister = () => {
    router.visit('/register');
};

const handleLoginWithoutPassword = () => {
    // TODO: Implement passwordless login
};

const handleTwoFactorRequired = () => {
    showTwoFactorModal.value = true;
};

const handleTwoFactorSuccess = () => {
    showTwoFactorModal.value = false;
    router.visit('/', { preserveState: false });
    setTimeout(() => window.location.reload(), 300);
};
</script>

<template>
    <Head :title="pageTitle">
        <meta v-if="pageDescription" name="description" :content="pageDescription" />
        <meta v-if="pageKeywords" name="keywords" :content="pageKeywords" />
    </Head>
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="min-h-[60vh] flex items-center justify-center pt-6 pb-18 md:px-4">
            <div class="w-full max-w-md bg-white rounded-3xl md:p-6 ">
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-semibold text-black-light">{{ pageTitle }}</h1>
                    <p class="text-base text-black-light mt-1">{{ pageDescription || 'Log in to your account' }}</p>
                </div>

                <div v-if="flashError" class="mb-4 p-3 text-sm text-red-600 bg-red-50 rounded-lg">
                    {{ flashError }}
                </div>

                <LoginForm @close="handleClose" @login-without-password="handleLoginWithoutPassword"
                    @google-login="() => { }" @switch-to-register="handleSwitchToRegister"
                    @two-factor-required="handleTwoFactorRequired" />
            </div>
        </div>

        <TwoFactorChallengeModal :show="showTwoFactorModal" @close="showTwoFactorModal = false"
            @success="handleTwoFactorSuccess" />
    </WebLayout>
</template>
