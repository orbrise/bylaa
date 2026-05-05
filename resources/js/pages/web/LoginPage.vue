<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import WebLayout from '@/layouts/WebLayout.vue';
import LoginForm from '@/components/web/general/LoginForm.vue';
import LoginWithoutPassword from '@/components/web/general/LoginWithoutPassword.vue';
import TwoFactorChallengeModal from '@/components/web/general/TwoFactorChallengeModal.vue';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';

const { route } = useRoute();
const page = usePage();
const showTwoFactorModal = ref(false);
const showPasswordless = ref(false);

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
    router.visit(route('home'), { preserveState: false });
};

const handleSwitchToRegister = () => {
    router.visit(route('register'));
};

const handleLoginWithoutPassword = () => {
    showPasswordless.value = true;
};

const handlePasswordlessBack = () => {
    showPasswordless.value = false;
};

const handlePasswordlessSwitchToRegister = () => {
    showPasswordless.value = false;
    router.visit(route('register'));
};

const handleTwoFactorRequired = () => {
    showTwoFactorModal.value = true;
};

const handleTwoFactorSuccess = () => {
    showTwoFactorModal.value = false;
    router.visit(route('home'), { preserveState: false });
    setTimeout(() => window.location.reload(), 300);
};

const handleGoogleLogin = () => {
    window.location.href = route('auth.google');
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
                <template v-if="!showPasswordless">
                    <div class="text-center mb-6">
                        <h1 class="text-2xl font-semibold text-black-light mb-4">{{ pageTitle }}</h1>
                        <button
                            type="button"
                            class=" w-80 mx-auto mb-4 flex items-center justify-center gap-2 rounded-sm border border-gray-lightest bgc-white py-2 text-nsmall text-black-light transition-colors"
                            @click="handleGoogleLogin"
                        >
                            <img :src="asset('assets/web/images/Google.png')" class="h-4.5 w-4.5" alt="Google" />
                            <span class="text-center">Continue with Google</span>
                        </button>

                        <!-- Separator -->
                        <div class="py-2 flex items-center  w-80 mx-auto ">
                            <div class="flex-1 border-t-2 border-gray-lightest"></div>

                            <span class="mx-3 text-small text-black-light bg-white">
                                or
                            </span>

                            <div class="flex-1 border-t-2 border-gray-lightest"></div>
                        </div>

                        <p class="text-base text-black-light mt-1">{{ pageDescription || 'Log in to your account' }}</p>
                    </div>

                    <div v-if="flashError" class="mb-4 p-3 text-sm text-red-600 bg-red-50 rounded-lg">
                        {{ flashError }}
                    </div>

                    <LoginForm
                        hide-google-login
                        @close="handleClose"
                        @login-without-password="handleLoginWithoutPassword"
                        @google-login="() => {}"
                        @switch-to-register="handleSwitchToRegister"
                        @two-factor-required="handleTwoFactorRequired"
                    />
                </template>
                <LoginWithoutPassword
                    v-else
                    @back="handlePasswordlessBack"
                    @switch-to-register="handlePasswordlessSwitchToRegister"
                />
            </div>
        </div>

        <TwoFactorChallengeModal :show="showTwoFactorModal" @close="showTwoFactorModal = false"
            @success="handleTwoFactorSuccess" />
    </WebLayout>
</template>
