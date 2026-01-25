<script setup lang="ts">
import { ref } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';
import Swal from 'sweetalert2';

const { route } = useRoute();
const { toast } = useSweetAlert();

const isDeletingAccount = ref(false);

const deleteAccount = async () => {
    if (isDeletingAccount.value) return;
    
    // Use SweetAlert for confirmation first
    const { confirm: sweetConfirm } = useSweetAlert();
    const result = await sweetConfirm(
        'Are you sure you want to delete your account? This action cannot be undone. All your data will be permanently deleted.',
        'Delete Account?',
        {
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete my account',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#ef4444',
        }
    );
    
    if (!result.isConfirmed) {
        return;
    }
    
    // Show password input using SweetAlert
    const passwordResult = await Swal.fire({
        title: 'Confirm Password',
        text: 'Please enter your password to confirm account deletion',
        input: 'password',
        inputPlaceholder: 'Enter your password',
        inputAttributes: {
            autocapitalize: 'off',
            autocorrect: 'off',
        },
        showCancelButton: true,
        confirmButtonText: 'Delete Account',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        inputValidator: (value) => {
            if (!value) {
                return 'Password is required';
            }
        },
        allowOutsideClick: false,
        allowEscapeKey: true,
    });
    
    if (!passwordResult.isConfirmed || !passwordResult.value) {
        return;
    }
    
    const password = passwordResult.value;
    isDeletingAccount.value = true;
    
    try {
        const response = await axios.delete(route('my-account.settings.delete'), {
            data: {
                password: password
            },
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        
        // Check if response has redirect_url or success message
        const redirectUrl = response.data?.redirect_url || '/';
        
        toast('Your account has been deleted successfully', 'success');
        
        // Redirect to home page immediately (backend already logged out the user)
        // Use replace instead of href to prevent back button navigation
        setTimeout(() => {
            window.location.replace(redirectUrl);
        }, 1000);
    } catch (error: any) {
        // If it's a redirect (302/303), that's expected - just redirect manually
        if (error.response && (error.response.status === 302 || error.response.status === 303)) {
            toast('Your account has been deleted successfully', 'success');
            setTimeout(() => {
                window.location.replace('/');
            }, 1000);
            return;
        }
        
        // If response has data with redirect_url, use it
        if (error.response?.data?.redirect_url) {
            toast('Your account has been deleted successfully', 'success');
            setTimeout(() => {
                window.location.replace(error.response.data.redirect_url);
            }, 1000);
            return;
        }
        
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to delete account';
        toast(errorMessage, 'error');
        isDeletingAccount.value = false;
    }
};
</script>

<template>
    <div class="pt-6">
        <button 
            type="button"
            @click="deleteAccount"
            :disabled="isDeletingAccount"
            class="w-52 md:w-64 lg:w-64 mx-auto flex items-center justify-center space-x-2 py-2 border-2 border-gray  text-gray-normal font-medium rounded-sm hover:bg-orange hover:text-orange hover:border-orange  transition-colors">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            <span>{{ isDeletingAccount ? 'Deleting...' : 'Delete account' }}</span>
        </button>
    </div>
</template>

