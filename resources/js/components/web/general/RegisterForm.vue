<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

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
            class="w-full bg-purple-600 text-white py-3 rounded-lg font-medium hover:bg-purple-700 transition-colors flex items-center justify-center space-x-2 mb-6"
        >
            <svg
                class="w-5 h-5"
                fill="currentColor"
                viewBox="0 0 20 20"
            >
                <path
                    fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                    clip-rule="evenodd"
                />
            </svg>
            <span>Continue as iamdeveloper5490@gmail.com</span>
            <svg
                class="w-5 h-5 ml-auto"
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
        </button>

        <!-- Separator -->
        <div class="relative mb-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-white text-gray-500">or</span>
            </div>
        </div>

        <!-- Name Input Field -->
        <div class="mb-6 relative">
            <input
                id="register-name"
                v-model="form.name"
                type="text"
                class="w-full px-4 pt-6 pb-2 border-b-2 border-gray-300 focus:border-purple-600 outline-none transition-colors bg-transparent peer text-gray-700"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.name }"
                placeholder=" "
            />
            <label
                for="register-name"
                class="absolute left-4 top-2 text-sm text-gray-500 transition-all duration-200 pointer-events-none peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm peer-focus:text-purple-600"
                :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.name }"
            >
                Name
            </label>
            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                {{ form.errors.name }}
            </p>
        </div>

        <!-- Email Input Field -->
        <div class="mb-6 relative">
            <input
                id="register-email"
                v-model="form.email"
                type="email"
                class="w-full px-4 pt-6 pb-2 border-b-2 border-gray-300 focus:border-purple-600 outline-none transition-colors bg-transparent peer text-gray-700"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.email }"
                placeholder=" "
            />
            <label
                for="register-email"
                class="absolute left-4 top-2 text-sm text-gray-500 transition-all duration-200 pointer-events-none peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm peer-focus:text-purple-600"
                :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.email }"
            >
                Email
            </label>
            <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">
                {{ form.errors.email }}
            </p>
        </div>

        <!-- Password Input Field -->
        <div class="mb-6 relative">
            <input
                id="register-password"
                v-model="form.password"
                type="password"
                class="w-full px-4 pt-6 pb-2 border-b-2 border-gray-300 focus:border-purple-600 outline-none transition-colors bg-transparent peer text-gray-700"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.password }"
                placeholder=" "
            />
            <label
                for="register-password"
                class="absolute left-4 top-2 text-sm text-gray-500 transition-all duration-200 pointer-events-none peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm peer-focus:text-purple-600"
                :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.password }"
            >
                Password
            </label>
            <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">
                {{ form.errors.password }}
            </p>
        </div>

        <!-- Password Confirmation Input Field -->
        <div class="mb-6 relative">
            <input
                id="register-password-confirmation"
                v-model="form.password_confirmation"
                type="password"
                class="w-full px-4 pt-6 pb-2 border-b-2 border-gray-300 focus:border-purple-600 outline-none transition-colors bg-transparent peer text-gray-700"
                placeholder=" "
            />
            <label
                for="register-password-confirmation"
                class="absolute left-4 top-2 text-sm text-gray-500 transition-all duration-200 pointer-events-none peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm peer-focus:text-purple-600"
            >
                Confirm Password
            </label>
        </div>

        <!-- Register Button -->
        <button
            @click="handleRegister"
            :disabled="form.processing"
            class="w-full bg-blue-700 text-white py-3 rounded-lg font-medium hover:bg-blue-800 transition-colors mb-6 disabled:opacity-50 disabled:cursor-not-allowed"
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
                    class="text-blue-700 font-medium hover:text-blue-800"
                >
                    Log in here
                </button>
            </p>
        </div>
    </div>
</template>

