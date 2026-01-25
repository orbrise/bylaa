<script setup lang="ts">
import LoginForm from './LoginForm.vue';
import TwoFactorChallengeModal from './TwoFactorChallengeModal.vue';
import { onMounted, onUnmounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps<{
    show: boolean;
}>();

const emit = defineEmits<{
    close: [];
    'switch-to-register': [];
}>();

const activeTab = ref<'login' | 'register'>('login');
const showTwoFactorModal = ref(false);

// Listen for custom event to show 2FA modal (from TwoFactorChallenge page)
const handleShowTwoFactorModal = (event: CustomEvent) => {
    console.log('Received show-two-factor-modal event:', event.detail);
    showTwoFactorModal.value = true;
    // If we're on the 2FA challenge page, go back
    if (window.location.pathname.includes('two-factor-challenge')) {
        window.history.replaceState({}, '', '/');
    }
};

onMounted(() => {
    window.addEventListener('show-two-factor-modal', handleShowTwoFactorModal as EventListener);
});

onUnmounted(() => {
    window.removeEventListener('show-two-factor-modal', handleShowTwoFactorModal as EventListener);
});

const closeModal = () => {
    emit('close');
};

const handleClose = () => {
    closeModal();
};

const handleLoginWithoutPassword = () => {
    // TODO: Implement passwordless login
    console.log('Login without password');
};

const handleGoogleLogin = () => {
    // TODO: Implement Google login
    console.log('Google login');
};

const switchToRegister = () => {
    emit('switch-to-register');
};

const handleTwoFactorRequired = () => {
    // Show 2FA modal popup
    console.log('=== handleTwoFactorRequired CALLED ===');
    console.log('Current showTwoFactorModal:', showTwoFactorModal.value);
    console.log('Current pathname:', window.location.pathname);
    
    // Prevent navigation if we're on the 2FA challenge page
    if (window.location.pathname.includes('two-factor-challenge')) {
        // Replace the URL without navigating - go back to home
        window.history.replaceState({}, '', '/');
        console.log('Replaced URL to prevent 2FA page navigation');
    }
    
    // Set modal to show immediately
    showTwoFactorModal.value = true;
    console.log('After setting, showTwoFactorModal:', showTwoFactorModal.value);
    
    // Force prevent any Inertia navigation that might be pending
    try {
        router.cancel();
        console.log('Router cancelled');
    } catch (e) {
        console.log('Could not cancel router:', e);
    }
    
    // Double check after a short delay
    setTimeout(() => {
        console.log('After timeout, showTwoFactorModal:', showTwoFactorModal.value);
        if (!showTwoFactorModal.value) {
            console.log('Modal still false, forcing to true');
            showTwoFactorModal.value = true;
        }
    }, 100);
};

const handleTwoFactorSuccess = () => {
    showTwoFactorModal.value = false;
    emit('close');
    // Reload to get authenticated state
    setTimeout(() => {
        window.location.reload();
    }, 500);
};
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition-opacity duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <!-- Backdrop with opacity -->
            <div
                v-if="show"
                class="fixed inset-0 z-[9999] bg-black/50 "
                @click.self="closeModal"
            >
                <!-- Centered Modal -->
                <div class="fixed inset-0 z-[10000] flex items-start sm:items-center justify-center p-4 pointer-events-none">
                    <Transition
                        enter-active-class="transition-all duration-200 ease-out"
                        enter-from-class="opacity-0 scale-95 translate-y-4"
                        enter-to-class="opacity-100 scale-100 translate-y-0"
                        leave-active-class="transition-all duration-200 ease-in"
                        leave-from-class="opacity-100 scale-100 translate-y-0"
                        leave-to-class="opacity-0 scale-95 translate-y-4"
                    >
                        <div
                            v-if="show"
                            class="bg-white rounded-4xl  shadow-2xl w-full max-w-md relative overflow-y-auto pointer-events-auto max-h-[calc(100vh-32px)]"
                            @click.stop
                        >
                            <!-- Close Button -->
                            <button
                                @click="closeModal"
                                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors z-10"
                            >
                                <svg
                                    class="w-6 h-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>

                            <!-- Modal Content -->
                            <div class=" px-6 py-6">
                                <!-- Header -->
                                <div class=" text-center mb-6  ">
                                    <h2 class="text-2xlarge font-semibold text-slate-600">
                                        Welcome back!
                                    </h2>
                                    <p class=" text-2xlarge font-semibold  text-slate-600">
                                        Log in to your account
                                    </p>
                                </div>

                                <!-- Tabs -->
                                <div class="flex px-6 mb-6 items-center">
                                    <button
                                        @click="activeTab = 'login'"
                                        class="flex-1 pb-3 text-2xlarge  font-medium transition-colors relative text-center"
                                        :class="
                                            activeTab === 'login'
                                                ? 'text-blue-600'
                                                : 'text-gray-500 hover:text-gray-700'
                                        "
                                    >
                                        Login
                                        <span
                                            v-if="activeTab === 'login'"
                                            class="absolute bottom-0 left-0 w-24 mx-auto right-0 h-1 bgc-dark"
                                        ></span>
                                    </button>

                                    <!-- Vertical divider -->
                                    <div class="w-px h-7 bg-black mx-6 mb-3"></div>

                                    <button
                                        @click="switchToRegister"
                                        class="flex-1 pb-3 text-lg font-medium transition-colors relative text-center"
                                        :class="
                                            activeTab === 'register'
                                                ? 'text-teal-600'
                                                : 'text-gray-500 hover:text-gray-700'
                                        "
                                    >
                                        Register
                                        <span
                                            v-if="activeTab === 'register'"
                                            class="absolute bottom-0 left-0 w-24 mx-auto right-0 h-1 bgc-dark"
                                        ></span>
                                    </button>
                                </div>

                                <LoginForm
                                    @close="handleClose"
                                    @login-without-password="handleLoginWithoutPassword"
                                    @google-login="handleGoogleLogin"
                                    @switch-to-register="switchToRegister"
                                    @two-factor-required="handleTwoFactorRequired"
                                />
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Transition>
    </Teleport>

    <!-- Two Factor Challenge Modal -->
    <TwoFactorChallengeModal
        :show="showTwoFactorModal"
        @close="showTwoFactorModal = false"
        @success="handleTwoFactorSuccess"
    />
</template>
