<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';
import DeleteAccountButton from './DeleteAccountButton.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const page = usePage();
const { route } = useRoute();
const { toast } = useSweetAlert();

const { isMobile } = useDeviceDetection();

// Get user data from props or auth
const props = defineProps<{
    user?: {
        id?: number;
        name?: string;
        email?: string;
        username?: string;
        form_of_address?: string;
        birthday?: string;
        company_name?: string;
    };
}>();

const authUser = computed(() => page.props.auth?.user);
const userData = computed(() => props.user || authUser.value);

const formOfAddress = ref((userData.value as any)?.form_of_address || '');
const firstName = ref(userData.value?.name?.split(' ')[0] || '');
const lastName = ref(userData.value?.name?.split(' ').slice(1).join(' ') || '');
const username = ref((userData.value as any)?.username || '');
const isUsernameEditable = ref(false);
const birthday = ref((userData.value as any)?.birthday || '');
const email = ref(userData.value?.email || '');
const companyName = ref((userData.value as any)?.company_name || '');

// Computed max birthday date (user must be at least 16 years old)
const maxBirthday = computed(() => {
    const today = new Date();
    today.setFullYear(today.getFullYear() - 16);
    return today.toISOString().split('T')[0];
});

const isAtLeast16 = (dateString: string) => {
    const selected = new Date(dateString);
    if (isNaN(selected.getTime())) return false;

    const today = new Date();
    const sixteenYearsAgo = new Date(
        today.getFullYear() - 16,
        today.getMonth(),
        today.getDate()
    );

    return selected <= sixteenYearsAgo;
};

// Password fields
const isPasswordEditable = ref(false);
const currentPassword = ref('');
const newPassword = ref('');
const confirmPassword = ref('');
const isSavingAccount = ref(false);
const isSavingPassword = ref(false);

// Watch for prop changes (immediate: true so saved data shows on mount / after partial reload)
watch(() => props.user, (newUser) => {
    if (newUser) {
        formOfAddress.value = (newUser as any).form_of_address || '';
        const nameParts = (newUser.name || '').split(' ');
        firstName.value = nameParts[0] || '';
        lastName.value = nameParts.slice(1).join(' ') || '';
        username.value = (newUser as any).username || '';
        birthday.value = (newUser as any).birthday || '';
        email.value = newUser.email || '';
        companyName.value = (newUser as any).company_name || '';
    }
}, { deep: true, immediate: true });

const editUsername = () => {
    // Username cannot be changed - show message
    toast('Username cannot be changed', 'info');
};

const editPassword = () => {
    isPasswordEditable.value = true;
    currentPassword.value = '';
    newPassword.value = '';
    confirmPassword.value = '';
};

const cancelPasswordEdit = () => {
    isPasswordEditable.value = false;
    currentPassword.value = '';
    newPassword.value = '';
    confirmPassword.value = '';
};

const saveAccount = async () => {
    if (isSavingAccount.value) return;

    // Frontend validation: birthday must be at least 16 years ago
    if (birthday.value && !isAtLeast16(birthday.value)) {
        toast('You must be at least 16 years old.', 'error');
        return;
    }

    isSavingAccount.value = true;

    try {
        const response = await axios.post(route('my-account.settings.account'), {
            form_of_address: formOfAddress.value || null,
            first_name: firstName.value,
            last_name: lastName.value,
            birthday: birthday.value || null,
            company_name: companyName.value || null,
        });

        toast('Account information updated successfully', 'success');

        // Reload page to get updated data and refresh profile completion banner
        router.reload({ only: ['user', 'profileCompletion'] });
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to update account information';
        toast(errorMessage, 'error');
    } finally {
        isSavingAccount.value = false;
    }
};

const savePassword = async () => {
    if (isSavingPassword.value) return;

    // Validate passwords
    if (!currentPassword.value || !newPassword.value || !confirmPassword.value) {
        toast('Please fill in all password fields', 'error');
        return;
    }

    if (newPassword.value !== confirmPassword.value) {
        toast('New password and confirm password do not match', 'error');
        return;
    }

    if (newPassword.value.length < 8) {
        toast('New password must be at least 8 characters long', 'error');
        return;
    }

    isSavingPassword.value = true;

    try {
        const response = await axios.post(route('my-account.settings.password'), {
            current_password: currentPassword.value,
            new_password: newPassword.value,
            new_password_confirmation: confirmPassword.value,
        });

        toast('Password updated successfully', 'success');

        // Reset password fields
        cancelPasswordEdit();
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to update password';
        toast(errorMessage, 'error');
    } finally {
        isSavingPassword.value = false;
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <form class="space-y-5">
            <!-- Form of address -->
            <div>
                <label class="block text-normal  font-medium text-black-light mb-2">Form of address</label>
                <div class="flex space-x-4">
                    <button type="button" @click="formOfAddress = 'Mr'" :class="[
                        'px-3 py-2 border-2 rounded-md text-small font-medium transition-colors',
                        formOfAddress === 'Mr'
                            ? 'border-orange text-orange bg-red-50'
                            : 'border-gray-normal text-black-light',
                    ]">
                        Mr
                    </button>
                    <button type="button" @click="formOfAddress = 'Mrs'" :class="[
                        'px-3 py-2 border-2 rounded-md text-small font-medium transition-colors',
                        formOfAddress === 'Mrs'
                            ? 'border-orange text-orange bg-red-50'
                            : 'border-gray-normal text-black-light',
                    ]">
                        Mrs
                    </button>
                    <button type="button" @click="formOfAddress = 'Ms'" :class="[
                        'px-3 py-2 border-2 rounded-md text-small font-medium transition-colors',
                        formOfAddress === 'Ms'
                            ? 'border-orange text-orange bg-red-50'
                            : 'border-gray-normal text-black-light',
                    ]">
                        Ms
                    </button>
                </div>
            </div>

            <!-- First name and Last name -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="firstName" class="block text-small font-medium text-black-dark mb-2">First name</label>
                    <input id="firstName" v-model="firstName" type="text"
                        class="w-full indent-2 py-1.5  border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                </div>
                <div>
                    <label for="lastName" class="block text-small font-medium text-black-dark mb-2">Last name</label>
                    <input id="lastName" v-model="lastName" type="text"
                        class="w-full indent-2 py-1.5  border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                </div>
            </div>

            <!-- Username and Birthday -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="birthday" class="block text-small font-medium text-black-dark mb-2">Birthday</label>
                    <div class="relative">
                        <input id="birthday" v-model="birthday" type="date" :max="maxBirthday"
                            class="w-full px-2 py-1.5   border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />

                    </div>
                </div>
                    <!-- Company name -->
            <div>
                <label for="companyName" class="block text-small font-medium text-black-dark mb-2">Company name</label>
                <input id="companyName" v-model="companyName" type="text"
                    class="w-full indent-2 py-1.5 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
            </div>
            </div>

            <!-- Email and Password -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="email" class="block text-small font-medium text-black-dark mb-2">Email</label>
                    <div class="relative">
                        <input id="email" v-model="email" type="email" disabled
                            class="w-full px-2 py-1.5  pl-8 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent disabled:bg-gray-100" />
                        <svg class="absolute left-2 top-1/2 transform -translate-y-1/2 h-5 w-5 text-black-light"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <p class="mt-1 text-xsmall text-black-light">Your email address isn't visible to other users</p>
                </div>
                <div>
                    <div class="flex items-center justify-between ">
                        <label for="password" class="block text-small font-medium text-black-dark mb-2">Password</label>

                    </div>

                    <div v-if="!isPasswordEditable" class="relative">
                        <input id="password" type="password" value="••••••••" disabled
                            placeholder="Create password"
                            class="w-full px-2 py-1.5  pl-8 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent disabled:bg-gray-100" />
                        <svg class="absolute left-2 top-1/2 transform -translate-y-1/2 h-5 w-5 text-black-light"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <button type="button" @click="editPassword"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-black-light">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>
                    </div>

                    <!-- Password Edit Fields -->
                    <div v-else class="space-y-3">
                        <div class="relative">
                            <label for="currentPassword" class="block text-xsmall font-medium text-black-dark mb-1">Current Password</label>
                            <input id="currentPassword" v-model="currentPassword" type="password"
                                placeholder="Enter current password"
                                class="w-full px-2 py-1.5  pl-6 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                            <svg class="absolute left-1 top-10 transform -translate-y-1/2 h-5 w-5 text-black-light"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div class="relative">
                            <label for="newPassword" class="block text-xsmall font-medium text-black-dark mb-1">New Password</label>
                            <input id="newPassword" v-model="newPassword" type="password"
                                placeholder="Enter new password"
                                class="w-full px-2 py-1.5  pl-6 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                            <svg class="absolute left-1 top-10 transform -translate-y-1/2 h-5 w-5 text-black-light"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div class="relative">
                            <label for="confirmPassword" class="block text-xsmall font-medium text-black-dark mb-1">Confirm Password</label>
                            <input id="confirmPassword" v-model="confirmPassword" type="password"
                                placeholder="Confirm new password"
                                class="w-full px-2 py-1.5  pl-6 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                            <svg class="absolute left-1 top-10 transform -translate-y-1/2 h-5 w-5 text-black-light"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" @click="savePassword" :disabled="isSavingPassword"
                                class="px-4 py-2 text-gray-normal text-small rounded-lg border border-gray-normal font-medium hover:border-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                {{ isSavingPassword ? 'Saving...' : 'Update Password' }}
                            </button>
                            <button type="button" @click="cancelPasswordEdit" :disabled="isSavingPassword"
                                class="px-4 py-2 bg-gray-normal text-black-light text-small font-medium rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Save Button -->
            <div class="pt-4">
                <button type="button" @click="saveAccount" :disabled="isSavingAccount"
                    class="w-full md:w-auto px-6 py-2 text-black-light text-small rounded-lg border border-gray-normal font-medium hover:border-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    {{ isSavingAccount ? 'Saving...' : 'Save Changes' }}
                </button>
            </div>
            <!-- <div v-if="isMobile">
            <DeleteAccountButton />
        </div> -->
        <!-- Delete Account Button -->
        <DeleteAccountButton />
        </form>

    </div>
</template>
