<script setup lang="ts">
import { ref, watch } from 'vue';
import axios from 'axios';
import { useSweetAlert } from '@/composables/useSweetAlert';

const { toast } = useSweetAlert();

interface Props {
    isOpen: boolean;
}

interface Emits {
    (e: 'update:isOpen', value: boolean): void;
    (e: 'confirmed'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

const password = ref('');
const isConfirming = ref(false);
const error = ref('');

const confirmPassword = async () => {
    if (!password.value || isConfirming.value) return;
    
    error.value = '';
    isConfirming.value = true;
    
    try {
        await axios.post('/user/confirm-password', {
            password: password.value,
        }, {
            headers: {
                'Accept': 'application/json',
            },
        });
        
        password.value = '';
        emit('confirmed');
        emit('update:isOpen', false);
    } catch (err: any) {
        error.value = err.response?.data?.message || 'Invalid password. Please try again.';
        toast(error.value, 'error');
    } finally {
        isConfirming.value = false;
    }
};

const close = () => {
    password.value = '';
    error.value = '';
    emit('update:isOpen', false);
};

// Reset when modal opens
watch(() => props.isOpen, (newValue) => {
    if (newValue) {
        password.value = '';
        error.value = '';
    }
});
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="close">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-black-light">Confirm Password</h3>
                <button @click="close" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-4">
                <p class="text-small text-gray-light">
                    For your security, please confirm your password to continue with enabling two-factor authentication.
                </p>

                <div>
                    <label class="block text-small font-medium text-black-light mb-2">
                        Password
                    </label>
                    <input 
                        v-model="password" 
                        type="password" 
                        placeholder="Enter your password"
                        class="w-full px-4 py-2.5 border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent"
                        @keyup.enter="confirmPassword"
                        autofocus />
                    <p v-if="error" class="mt-1 text-xsmall text-red-500">{{ error }}</p>
                </div>

                <div class="flex gap-3">
                    <button 
                        @click="confirmPassword" 
                        :disabled="!password || isConfirming"
                        class="flex-1 px-4  py-2 text-black-light text-small rounded-lg border border-gray-normal font-medium hover:border-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        {{ isConfirming ? 'Confirming...' : 'Confirm' }}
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

