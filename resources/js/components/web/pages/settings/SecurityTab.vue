<script setup lang="ts">
import { ref, watch, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import axios from 'axios';
import PasswordConfirmationModal from './PasswordConfirmationModal.vue';
import TwoFactorSetupModal from './TwoFactorSetupModal.vue';
import TwoFactorRecoveryCodes from './TwoFactorRecoveryCodes.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { toast, confirm: sweetConfirm } = useSweetAlert();
const { isMobile } = useDeviceDetection();
interface Props {
    user?: {
        two_factor_enabled?: boolean;
    };
}

const props = withDefaults(defineProps<Props>(), {
    user: () => ({}),
});

const twoFactorEnabled = ref(props.user?.two_factor_enabled || false);
const isProcessing = ref(false);
const showPasswordModal = ref(false);
const showPasswordModalForDisable = ref(false);
const showSetupModal = ref(false);
const qrCodeSvg = ref<string | null>(null);
const secretKey = ref<string | null>(null);
const recoveryCodes = ref<string[]>([]);
const setupCode = ref('');
const isConfirming = ref(false);

// Define fetchRecoveryCodes first so it can be used in watch
const fetchRecoveryCodes = async () => {
    try {
        const response = await axios.get('/user/two-factor-recovery-codes', {
            headers: { 'Accept': 'application/json' },
        });
        // Fortify returns recovery codes as an array
        recoveryCodes.value = Array.isArray(response.data) ? response.data : [];
    } catch (error: any) {
        // Recovery codes might not be available if 2FA is not fully enabled
        if (error.response?.status !== 404) {
            console.error('Error fetching recovery codes:', error);
        }
        recoveryCodes.value = [];
    }
};

const enableTwoFactor = async () => {
    if (isProcessing.value) return;

    // Show password confirmation modal first
    showPasswordModal.value = true;
};

const onPasswordConfirmed = async () => {
    // After password is confirmed, proceed with enabling 2FA
    isProcessing.value = true;

    try {
        // Enable 2FA - this generates the secret and QR code
        await axios.post('/user/two-factor-authentication', {}, {
            headers: {
                'Accept': 'application/json',
            },
        });

        // Fetch QR code and secret key
        await fetchSetupData();

        showSetupModal.value = true;
        toast('Two-factor authentication setup initiated. Please scan the QR code.', 'success');
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || 'Failed to enable two-factor authentication';
        toast(errorMessage, 'error');
    } finally {
        isProcessing.value = false;
    }
};

const fetchSetupData = async () => {
    try {
        // Fetch QR code
        const qrResponse = await axios.get('/user/two-factor-qr-code', {
            headers: { 'Accept': 'application/json' },
        });
        qrCodeSvg.value = qrResponse.data.svg;

        // Fetch secret key
        const secretResponse = await axios.get('/user/two-factor-secret-key', {
            headers: { 'Accept': 'application/json' },
        });
        secretKey.value = secretResponse.data.secretKey;
    } catch (error: any) {
        console.error('Error fetching setup data:', error);
        toast('Failed to fetch setup data. Please try again.', 'error');
    }
};

const confirmTwoFactor = async (code: string) => {
    if (!code || code.length !== 6 || isConfirming.value) return;

    isConfirming.value = true;

    try {
        await axios.post('/user/confirmed-two-factor-authentication', {
            code: code,
        }, {
            headers: {
                'Accept': 'application/json',
            },
        });

        // Fetch recovery codes
        await fetchRecoveryCodes();

        toast('Two-factor authentication enabled successfully!', 'success');
        showSetupModal.value = false;
        setupCode.value = '';
        qrCodeSvg.value = null;
        secretKey.value = null;

        // Reload page to get updated status
        setTimeout(() => {
           window.location.reload();
        }, 1000);
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || 'Invalid verification code';
        toast(errorMessage, 'error');
    } finally {
        isConfirming.value = false;
    }
};

const onRecoveryCodesRegenerated = (codes: string[]) => {
    recoveryCodes.value = codes;
};

const disableTwoFactor = async () => {
    if (isProcessing.value) return;

    // Use SweetAlert for confirmation first
    const result = await sweetConfirm(
        'Are you sure you want to disable two-factor authentication? This will make your account less secure.',
        'Disable Two-Factor Authentication?',
        {
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, disable it',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#ef4444',
        }
    );

    if (!result.isConfirmed) {
        return;
    }

    // Show password confirmation modal
    showPasswordModalForDisable.value = true;
};

const onPasswordConfirmedForDisable = async () => {
    // After password is confirmed, proceed with disabling 2FA
    isProcessing.value = true;

    try {
        await axios.delete('/user/two-factor-authentication', {
            headers: {
                'Accept': 'application/json',
            },
        });

        toast('Two-factor authentication disabled successfully', 'success');
        recoveryCodes.value = [];

        // Reload page to get updated status
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || 'Failed to disable two-factor authentication';
        toast(errorMessage, 'error');
    } finally {
        isProcessing.value = false;
        showPasswordModalForDisable.value = false;
    }
};

// Watch for prop changes - defined after all functions
watch(() => props.user?.two_factor_enabled, (newValue) => {
    if (newValue !== undefined) {
        twoFactorEnabled.value = newValue;
        // If 2FA is enabled, fetch recovery codes
        if (newValue) {
            fetchRecoveryCodes();
        }
    }
}, { immediate: true });

// Fetch recovery codes on mount if 2FA is already enabled
onMounted(() => {
    if (twoFactorEnabled.value) {
        fetchRecoveryCodes();
    }
});

</script>

<template>
    <div class="max-w-3xl  pb-16 md:pb-0 ">
        <!-- Two-factor Authentication Section -->
        <div class="md:border border-gray-normal rounded-md md:p-4 ">
            <div class=" mb-5">
                <div v-if="isMobile" class=" text-center mb-2">
                    <span class="  px-5 py-1 text-small  text-blue-darker bgc-lighter-gray rounded-sm">
                        Recommended
                    </span>
                    <h3 class=" mt-4 text-normal text-black-light">Two-factor authentication (2FA)</h3>

                </div>
                <div v-if="!isMobile" class=" flex items-center   gap-3 mb-2">
                    <h3 class="text-nsmall text-black-light">Two-factor authentication (2FA)</h3>
                    <span class="px-5 py-1 text-small text-blue-darker bg-light-blue rounded-full">
                        Recommended
                    </span>
                </div>
                <p class=" text-xsmall md:text-small  text-center md:text-left   text-gray-light mb-1">
                    Keep your account secure and add extra layers of confirmation when logging in, protecting your
                    account even further.
                </p>
            </div>

            <p class=" text-xsmall md:text-small   text-gray-light  mt-8 md:mt-0 mb-2">
                Turn on two-factor authentication (2FA) to add a secure second step to verify yourself when logging in.
            </p>

            <div class="flex items-center justify-between py-4 px-2 md:px-6 bg-gray-50">
                <div class="flex items-center gap-1.5 md:gap-3">
                    <span class=" text-xsmall md:text-small text-black-light">Two-factor authentication (2FA)</span>
                    <span class="px-3 py-1 text-xsmall font-medium rounded-full"
                        :class="twoFactorEnabled ? 'text-green-600 bg-green-50' : 'text-gray-lighter bg-gray-100'">
                        {{ twoFactorEnabled ? 'Enabled' : 'Disabled' }}
                    </span>
                        </div>
                <div v-if="twoFactorEnabled">
                    <button
                        @click="disableTwoFactor"
                        :disabled="isProcessing"
                        class="px-5 py-2.5 bg-white border-2 border-red-500 text-red-600 text-small font-medium rounded-md hover:bg-red-50 hover:border-red-600 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-white disabled:hover:border-red-500 transition-all shadow-sm">
                        {{ isProcessing ? 'Disabling...' : 'Disable 2FA' }}
                    </button>
                        </div>
                <div v-else>
                    <button
                        @click="enableTwoFactor"
                        :disabled="isProcessing"
                        class=" px-1 md:px-5  py-1 md:py-2 bg-orange text-blue-darker  border md:border-2 border-blue-darker text-xsmall md:text-small font-medium  rounded-sm hover:bg-orange-dark disabled:opacity-50 disabled:cursor-not-allowed transition-all ">
                        {{ isProcessing ? 'Enabling...' : 'Enable 2FA' }}
                    </button>
                    </div>
            </div>
        </div>

        <!-- Password Confirmation Modal for Enable -->
        <PasswordConfirmationModal
            v-model:is-open="showPasswordModal"
            @confirmed="onPasswordConfirmed" />

        <!-- Password Confirmation Modal for Disable -->
        <PasswordConfirmationModal
            v-model:is-open="showPasswordModalForDisable"
            @confirmed="onPasswordConfirmedForDisable" />

        <!-- Setup Modal -->
        <TwoFactorSetupModal
            v-model:is-open="showSetupModal"
            :qr-code-svg="qrCodeSvg"
            :secret-key="secretKey"
            @confirm="confirmTwoFactor" />

        <!-- Recovery Codes -->
        <TwoFactorRecoveryCodes
            :recovery-codes="recoveryCodes"
            :two-factor-enabled="twoFactorEnabled"
            @codes-regenerated="onRecoveryCodesRegenerated" />
    </div>
</template>
