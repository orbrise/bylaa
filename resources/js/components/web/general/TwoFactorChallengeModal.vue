<script setup lang="ts">
import TwoFactorChallengeForm from './TwoFactorChallengeForm.vue';
import { watch } from 'vue';

const props = defineProps<{
    show: boolean;
}>();

const emit = defineEmits<{
    close: [];
    success: [];
}>();

const closeModal = () => {
    emit('close');
};

const handleClose = () => {
    closeModal();
};

const handleSuccess = () => {
    emit('success');
    closeModal();
};

// Debug: Watch for show prop changes
watch(() => props.show, (newValue) => {
    console.log('TwoFactorChallengeModal show prop changed:', newValue);
}, { immediate: true });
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
                v-show="show"
                class="fixed inset-0 z-[10001] bg-black/50 "
                @click.self="closeModal"
            >
                <!-- Centered Modal -->
                <div class="fixed inset-0 z-[10002] flex items-start sm:items-center justify-center p-4 pointer-events-none">
                    <Transition
                        enter-active-class="transition-all duration-200 ease-out"
                        enter-from-class="opacity-0 scale-95 translate-y-4"
                        enter-to-class="opacity-100 scale-100 translate-y-0"
                        leave-active-class="transition-all duration-200 ease-in"
                        leave-from-class="opacity-100 scale-100 translate-y-0"
                        leave-to-class="opacity-0 scale-95 translate-y-4"
                    >
                        <div
                            v-show="show"
                            class="bg-white rounded-4xl shadow-2xl w-full max-w-md relative overflow-y-auto pointer-events-auto max-h-[calc(100vh-32px)]"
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
                            <div class="px-6 py-6">
                                <!-- Two Factor Challenge Form -->
                                <TwoFactorChallengeForm
                                    @close="handleClose"
                                    @success="handleSuccess"
                                />
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

