<script setup lang="ts">
import LoginForm from './LoginForm.vue';
import { ref } from 'vue';

const props = defineProps<{
    show: boolean;
}>();

const emit = defineEmits<{
    close: [];
    'switch-to-register': [];
}>();

const activeTab = ref<'login' | 'register'>('login');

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
                class="fixed inset-0 z-[9999] bg-opacity-50 backdrop-blur-sm"
                @click.self="closeModal"
            >
                <!-- Centered Modal -->
                <div class="fixed inset-0 z-[10000] flex items-center justify-center p-4 pointer-events-none">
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
                            class="bg-white rounded-lg shadow-2xl w-full max-w-md relative max-h-[90vh] overflow-y-auto pointer-events-auto"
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
                            <div class="p-8 py-6">
                                <!-- Header -->
                                <div class="mb-6">
                                    <h2 class="text-2xl font-bold text-blue-700 mb-2">
                                        Welcome back!
                                    </h2>
                                    <p class="text-gray-600">
                                        Log in to your account
                                    </p>
                                </div>

                                <!-- Tabs -->
                                <div class="flex border-b border-gray-200 mb-6">
                                    <button
                                        @click="activeTab = 'login'"
                                        class="flex-1 pb-3 text-sm font-medium transition-colors relative"
                                        :class="
                                            activeTab === 'login'
                                                ? 'text-gray-900'
                                                : 'text-gray-500 hover:text-gray-700'
                                        "
                                    >
                                        Login
                                        <span
                                            v-if="activeTab === 'login'"
                                            class="absolute bottom-0 left-0 right-0 h-0.5 bgc-dark"
                                        ></span>
                                    </button>
                                    <button
                                        @click="switchToRegister"
                                        class="flex-1 pb-3 text-sm font-medium transition-colors relative"
                                        :class="
                                            activeTab === 'register'
                                                ? 'text-gray-900'
                                                : 'text-gray-500 hover:text-gray-700'
                                        "
                                    >
                                        Register
                                        <span
                                            v-if="activeTab === 'register'"
                                            class="absolute bottom-0 left-0 right-0 h-0.5 bgc-dark"
                                        ></span>
                                    </button>
                                </div>

                                <!-- Login Form -->
                                <LoginForm
                                    @close="handleClose"
                                    @login-without-password="handleLoginWithoutPassword"
                                    @google-login="handleGoogleLogin"
                                    @switch-to-register="switchToRegister"
                                />
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
