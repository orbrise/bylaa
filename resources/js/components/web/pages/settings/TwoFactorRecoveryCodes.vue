<script setup lang="ts">
import { ref } from 'vue';
import axios from 'axios';
import { useSweetAlert } from '@/composables/useSweetAlert';

const { toast } = useSweetAlert();

interface Props {
    recoveryCodes: string[];
    twoFactorEnabled: boolean;
}

const props = defineProps<Props>();

const isRegenerating = ref(false);

const regenerateCodes = async () => {
    if (isRegenerating.value) return;
    
    isRegenerating.value = true;
    
    try {
        const response = await axios.post('/user/two-factor-recovery-codes', {}, {
            headers: { 'Accept': 'application/json' },
        });
        
        const newCodes = Array.isArray(response.data) ? response.data : [];
        emit('codes-regenerated', newCodes);
        toast('Recovery codes regenerated successfully. Please save them in a safe place.', 'success');
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || 'Failed to regenerate recovery codes';
        toast(errorMessage, 'error');
    } finally {
        isRegenerating.value = false;
    }
};

interface Emits {
    (e: 'codes-regenerated', codes: string[]): void;
}

const emit = defineEmits<Emits>();
</script>

<template>
    <div v-if="recoveryCodes.length > 0 && twoFactorEnabled" class="mt-4 border border-gray-normal rounded-md p-4">
        <div class="flex justify-between items-center mb-3">
            <h4 class="text-small font-medium text-black-light">Recovery Codes</h4>
            <button 
                @click="regenerateCodes"
                :disabled="isRegenerating"
                class="text-small text-orange hover:text-orange-dark disabled:opacity-50 disabled:cursor-not-allowed">
                {{ isRegenerating ? 'Regenerating...' : 'Regenerate' }}
            </button>
        </div>
        <p class="text-xsmall text-gray-light mb-3">
            Save these recovery codes in a safe place. You can use them to access your account if you lose your device.
        </p>
        <div class="grid grid-cols-2 gap-2">
            <div v-for="(code, index) in recoveryCodes" :key="index" 
                class="bg-gray-50 p-2 rounded text-xsmall font-mono text-black-light text-center">
                {{ code }}
            </div>
        </div>
    </div>
</template>

