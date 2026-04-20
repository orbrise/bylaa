<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const emit = defineEmits<{
    close: [];
    'google-login': [];
    'switch-to-login': [];
    /** Fired before full-page Google redirect so the auth modal can close. */
    'oauth-redirect': [];
}>();

const handleRegister = () => {
    form.post('/register', {
        preserveScroll: true,
        onSuccess: () => {
            emit('close');
            form.reset();
        },
        onError: (errors) => {
            console.log('Register errors:', errors);
        },
    });
};

const handleGoogleLogin = () => {
    emit('oauth-redirect');
    window.location.href = route('auth.google');
};
</script>

<template>
    <div class="w-full mx-auto">

        <!-- Google Sign-in Button -->
        <button @click="handleGoogleLogin"
            class=" w-80 md:w-90 mx-auto  border border-gray-lightest text-black-light py-2 rounded-sm  text-normal transition-colors flex items-center justify-center gap-2.5">
            <img :src="asset('assets/web/images/Google.png')" class=" h-4.5 w-4.5 " alt="Google" />
            <span class=" text-center">Continue with Google</span>
        </button>

        <!-- Separator -->
        <div class="pt-5 pb-3 flex items-center w-80 md:w-90 mx-auto">
            <div class="flex-1 border-t border-gray-darkest"></div>

            <span class="mx-3 text-small text-black-light bg-white">
                or
            </span>

            <div class="flex-1 border-t border-gray-darkest"></div>
        </div>

        <!-- Name Input Field -->
        <div class="mb-2 relative w-80 md:w-90 mx-auto">
            <input id="register-name" v-model="form.name" type="text"
                class="block w-full text-left pl-0 pr-0 pt-8  leading-tight border-b-2  border-gray-lightest indent-1.5 focus:border-blue-500 outline-none transition-colors bg-transparent peer text-black-light appearance-none"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.name }" placeholder=" " />
            <label for="register-name"
                class="absolute left-0 top-0 text-small text-grey-lighter transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.name }">
                Name
            </label>
            <p v-if="form.errors.name" class="mt-1 text-small text-red-600">
                {{ form.errors.name }}
            </p>
        </div>

        <!-- Email Input Field -->
        <div class="pt-3 pb-3 relative w-80 md:w-90 mx-auto">
            <input id="register-email" v-model="form.email" type="email"
                class="block w-full text-left pl-0 pr-0 pt-5 pb-0 leading-tight border-b-2 border-gray-lightest indent-1.5 focus:border-blue-500 outline-none transition-colors bg-transparent peer text-black-light appearance-none"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.email }" placeholder=" " />
            <label for="register-email"
                class="absolute left-0 top-0 text-small text-grey-lighter transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base  peer-focus:top-2 peer-focus:text-sm"
                :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.email }">
                Email
            </label>
            <p v-if="form.errors.email" class="mt-1 text-small text-red-600">
                {{ form.errors.email }}
            </p>
        </div>

        <!-- Password Input Field -->
        <div class="pb-3 relative w-80 md:w-90 mx-auto">
            <input id="register-password" v-model="form.password" :type="showPassword ? 'text' : 'password'"
                class="block w-full text-left  pt-8 pb-0 leading-tight border-b-2 border-gray-lightest indent-1.5 focus:border-blue-500 outline-none transition-colors bg-transparent peer text-black-light appearance-none"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.password }" placeholder=" " />
            <label for="register-password"
                class="absolute left-0 top-0 text-small text-grey-lighter transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base  peer-focus:top-2 peer-focus:text-sm"
                :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.password }">
                Password
            </label>
            <button @click="showPassword = !showPassword" type="button"
                class="absolute right-1.5 top-6 text-gray-500 hover:text-gray-700 transition-colors">
                <svg v-if="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                </svg>
            </button>
            <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">
                {{ form.errors.password }}
            </p>
        </div>

        <!-- Password Confirmation Input Field -->
        <div class="mb-6 relative w-80 md:w-90 mx-auto">
            <input id="register-password-confirmation" v-model="form.password_confirmation"
                :type="showPasswordConfirmation ? 'text' : 'password'"
                class="block w-full text-left pl-0 pr-12 pt-8 pb-0 leading-tight border-b-2 border-gray-lightest indent-1.5 focus:border-blue-500 outline-none transition-colors bg-transparent peer text-black-light appearance-none"
                placeholder=" " />
            <label for="register-password-confirmation"
                class="absolute left-0 top-0 text-small text-grey-lighter transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base  peer-focus:top-2 peer-focus:text-sm ">
                Confirm Password
            </label>
            <button @click="showPasswordConfirmation = !showPasswordConfirmation" type="button"
                class="absolute right-1.5 top-6 text-gray-500 hover:text-gray-700 transition-colors">

                <svg v-if="!showPasswordConfirmation" class="w-5 h-5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                </svg>
            </button>
        </div>

        <!-- Register Button -->
        <button @click="handleRegister" :disabled="form.processing"
            class="w-64 md:w-90 mx-auto flex items-center justify-center gap-2 text-normal bgc-aed-btn text-white py-2 rounded-sm font-medium hover:bgc-aed-btn transition-colors mb-6 disabled:opacity-50 disabled:cursor-not-allowed">
            <ButtonLoader v-if="form.processing" class="shrink-0" />
            <span>{{ form.processing ? 'Registering...' : 'Register now' }}</span>
        </button>

        <!-- Login Link -->
        <div class="text-center">
            <p class="text-nsmall font-medium text-black-light">
                Already have an account?
            </p>
            <div class="text-center py-1 ">
                <button @click="emit('switch-to-login')" class=" text-nsmall text-blue font-medium ">
                    Log in here
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Override browser autofill background (yellow/amber) when selecting from suggestion box */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 30px transparent inset !important;
    box-shadow: 0 0 0 30px transparent inset !important;
    transition: background-color 5000s ease-in-out 0s;
}
</style>
