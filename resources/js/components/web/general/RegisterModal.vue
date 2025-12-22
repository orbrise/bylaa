<script setup lang="ts">
import RegisterForm from './RegisterForm.vue';

defineProps<{
    show: boolean;
}>();

const emit = defineEmits<{
    close: [];
    'switch-to-login': [];
}>();

const closeModal = () => {
    emit('close');
};

const handleClose = () => {
    closeModal();
};

const handleGoogleLogin = () => {
    // TODO: Implement Google login
    console.log('Google login');
};
</script>

<template>
    <Transition
        enter-active-class="transition-opacity duration-300"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-300"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="show"
            class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-30"
            @click.self="closeModal"
        >
            <Transition
                enter-active-class="transition-all duration-300"
                enter-from-class="opacity-0 scale-95 translate-y-4"
                enter-to-class="opacity-100 scale-100 translate-y-0"
                leave-active-class="transition-all duration-300"
                leave-from-class="opacity-100 scale-100 translate-y-0"
                leave-to-class="opacity-0 scale-95 translate-y-4"
            >
                <div
                    v-if="show"
                    class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 relative max-h-[90vh] overflow-y-auto"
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
                                Welcome to Locanto!
                            </h2>
                            <p class="text-gray-600">
                                Register for free
                            </p>
                        </div>

                        <!-- Register Form -->
                        <RegisterForm
                            @close="handleClose"
                            @google-login="handleGoogleLogin"
                            @switch-to-login="() => emit('switch-to-login')"
                        />
                    </div>
                </div>
            </Transition>
        </div>
    </Transition>
</template>

