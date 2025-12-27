<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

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
    emit('google-login');
};
</script>

<template>
    <div>
        <!-- Google Sign-in Button -->
        <button
            @click="handleGoogleLogin"
            class=" w-[90%] mx-auto bgc-dark mb-2 text-white py-3 px-2 rounded-lg font-medium text-xs md:text-sm hover:bgc-darkest transition-colors flex items-center justify-center gap-2  "
        >
            <svg
                class="w-5 h-5"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                    fill="#4285F4"
                />
                <path
                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                    fill="#34A853"
                />
                <path
                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                    fill="#FBBC05"
                />
                <path
                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                    fill="#EA4335"
                />
            </svg>
            <span>Continue as iamdeveloper5490@gmail.com</span>
        </button>

      <!-- Separator -->
        <div class="py-3 flex items-center px-4 sm:px-6">
            <div class="flex-1 border-t border-gray-300"></div>

            <span class="mx-3 text-sm text-gray-700 bg-white">
                or
            </span>

            <div class="flex-1 border-t border-gray-300"></div>
        </div>

        <!-- Name Input Field -->
        <div class="mb-2 relative w-full sm:w-[88%] mx-auto">
            <input
                id="register-name"
                v-model="form.name"
                type="text"
                class="block w-full text-left pl-0 pr-0 pt-6 sm:pt-8 pb-0 leading-tight border-b-2 border-gray-300 focus:border-teal-500 outline-none transition-colors bg-transparent peer text-gray-700 appearance-none"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.name }"
                placeholder=" "
            />
            <label
                for="register-name"
                class="absolute left-0  text-sm text-gray-900 transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base  peer-focus:top-0 peer-focus:text-sm"
                :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.name }"
            >
                Name
            </label>
            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                {{ form.errors.name }}
            </p>
        </div>

        <!-- Email Input Field -->
        <div class="py-3 relative w-full sm:w-[88%] mx-auto">
            <input
                id="register-email"
                v-model="form.email"
                type="email"
                class="block w-full text-left pl-0 pr-0 pt-5 pb-0 leading-tight border-b-2 border-gray-300 focus:border-teal-600 outline-none transition-colors bg-transparent peer text-gray-700 appearance-none"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.email }"
                placeholder=" "
            />
            <label
                for="register-email"
                class="absolute left-0 top-0 text-sm text-gray-900 transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base  peer-focus:top-2 peer-focus:text-sm"
                :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.email }"
            >
                Email
            </label>
            <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">
                {{ form.errors.email }}
            </p>
        </div>

        <!-- Password Input Field -->
        <div class="pb-3 relative w-full sm:w-[88%] mx-auto">
            <input
                id="register-password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                class="block w-full text-left  pt-8 pb-0 leading-tight border-b-2 border-gray-300 focus:border-teal-600 outline-none transition-colors bg-transparent peer text-gray-700 appearance-none"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.password }"
                placeholder=" "
            />
            <label
                for="register-password"
                class="absolute left-0 top-0 text-sm text-gray-900 transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.password }"
            >
                Password
            </label>
            <button
                @click="showPassword = !showPassword"
                type="button"
                class="absolute right-0 top-5 text-gray-500 hover:text-gray-700 transition-colors"
            >
                <svg
                    v-if="!showPassword"
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                    />
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                    />
                </svg>
                <svg
                    v-else
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                    />
                </svg>
            </button>
            <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">
                {{ form.errors.password }}
            </p>
        </div>

        <!-- Password Confirmation Input Field -->
        <div class="mb-6 relative w-full sm:w-[88%] mx-auto">
            <input
                id="register-password-confirmation"
                v-model="form.password_confirmation"
                :type="showPasswordConfirmation ? 'text' : 'password'"
                class="block w-full text-left pl-0 pr-12 pt-8 pb-0 leading-tight border-b-2 border-gray-300 focus:border-teal-600 outline-none transition-colors bg-transparent peer text-gray-700 appearance-none"
                placeholder=" "
            />
            <label
                for="register-password-confirmation"
                class="absolute left-0 top-0 text-sm text-gray-900 transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm "
            >
                Confirm Password
            </label>
            <button
                @click="showPasswordConfirmation = !showPasswordConfirmation"
                type="button"
                class="absolute right-0 top-5 text-gray-500 hover:text-gray-700 transition-colors">
            
                <svg
                    v-if="!showPasswordConfirmation"
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                    />
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                    />
                </svg>
                <svg
                    v-else
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                    />
                </svg>
            </button>
        </div>

        <!-- Register Button -->
        <button
            @click="handleRegister"
            :disabled="form.processing"
            class="w-full sm:w-[88%] mx-auto bgc-dark text-white py-3 rounded-lg font-medium hover:bgc-darkest transition-colors mb-6 disabled:opacity-50 disabled:cursor-not-allowed"
        >
            <span v-if="form.processing">Registering...</span>
            <span v-else>Register now</span>
        </button>

        <!-- Login Link -->
        <div class="text-center">
            <p class="text-sm text-gray-700">
                Already have an account?
                <button
                    @click="emit('switch-to-login')"
                    class="text-teal-600 font-semibold hover:text-teal-700"
                >
                    Log in here
                </button>
            </p>
        </div>
    </div>
</template>
