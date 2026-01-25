<script setup lang="ts">
import { ref, watch } from 'vue';
import TwoFactorQRCode from './TwoFactorQRCode.vue';
import TwoFactorSecretKey from './TwoFactorSecretKey.vue';
import TwoFactorVerificationCode from './TwoFactorVerificationCode.vue';

interface Props {
    isOpen: boolean;
    qrCodeSvg?: string | null;
    secretKey?: string | null;
}

interface Emits {
    (e: 'update:isOpen', value: boolean): void;
    (e: 'confirm', code: string): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

const setupCode = ref('');

const confirm = () => {
    if (setupCode.value && setupCode.value.length === 6) {
        emit('confirm', setupCode.value);
    }
};

const close = () => {
    setupCode.value = '';
    emit('update:isOpen', false);
};

watch(() => props.isOpen, (newValue) => {
    if (!newValue) {
        setupCode.value = '';
    }
});
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click.self="close">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-black-light">Setup Two-Factor Authentication</h3>
                <button @click="close" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-4">
                <TwoFactorQRCode :qr-code-svg="qrCodeSvg" />
                <TwoFactorSecretKey :secret-key="secretKey" />
                <TwoFactorVerificationCode 
                    v-model="setupCode" 
                    @confirm="confirm" />

                <div class="flex gap-3">
                    <button 
                        @click="confirm" 
                        :disabled="!setupCode || setupCode.length !== 6"
                        class="flex-1 px-4 py-2 text-gray text-small border border-gray-normal rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        Confirm & Enable
                    </button>
                    <button 
                        @click="close"
                        class="px-4 py-2 border border-gray-normal text-gray-light text-small rounded-md hover:bg-gray-50 transition-colors">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

