<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

const emit = defineEmits<{
    close: [];
    'login-without-password': [];
    'google-login': [];
    'switch-to-register': [];
}>();

const handleLogin = () => {
    form.post('/login', {
        preserveScroll: true,
        onSuccess: () => {
            emit('close');
            form.reset();
        },
        onError: (errors) => {
            console.log('Login errors:', errors);
        },
    });
};

const handleLoginWithoutPassword = () => {
    emit('login-without-password');
};

const handleGoogleLogin = () => {
    emit('google-login');
};
</script>

<template>
    <div>
        <!-- Email/Username Field -->
        <div class="relative w-full sm:w-[75%] mx-auto">
            <input
                id="email"
                v-model="form.email"
                type="text"
                class="block w-full text-left pl-0 pr-0 pt-8 pb-0 leading-tight border-b-2 border-gray-300 focus:border-teal-500 outline-none transition-colors bg-transparent peer text-gray-700 appearance-none"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.email }"
                placeholder=" "
            />
            <label
                for="email"
                class="absolute left-0 top-1 text-sm text-gray-900  transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.email }"
            >
                Email/Username
            </label>
            <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">
                {{ form.errors.email }}
            </p>
        </div>

        <!-- Password Field -->
        <div class="relative w-full sm:w-[75%] mx-auto">
            <input
                id="password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                class="block w-full text-left pl-0 pr-12 pt-8 pb-0 leading-tight border-b-2 border-gray-300 focus:border-teal-500 outline-none transition-colors bg-transparent peer text-gray-700 appearance-none"
                :class="{ 'border-red-500 focus:border-red-500': form.errors.password }"
                placeholder=" "
            />
            <label
                for="password"
                class="absolute left-0 top-1 text-sm text-gray-900 transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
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

        <!-- Stay Logged In Checkbox -->
        <div class="mb-6 pt-2 flex items-center mx-auto w-full sm:w-[75%]">
            <input
                id="stayLoggedIn"
                v-model="form.remember"
                type="checkbox"
                class="h-4 w-4 accent-teal-600 focus:ring-teal-600"
            />
            <label for="stayLoggedIn" class="ml-2 text-sm text-gray-500">
                stay logged in
            </label>
        </div>

        <!-- Login Button -->
        <button
            @click="handleLogin"
            :disabled="form.processing"
            class="w-full sm:w-80 mx-auto flex justify-center bgc-dark text-white py-3 rounded-lg font-medium hover:bgc-darkest transition-colors mb-3 disabled:opacity-50 disabled:cursor-not-allowed"
        >
            <span v-if="form.processing">Logging in...</span>
            <span v-else>Log in</span>
        </button>

        <!-- Login Without Password Button -->
        <button
            @click="handleLoginWithoutPassword"
            class="w-full sm:w-80 mx-auto  bg-gray-100 text-gray-700 py-3 rounded-lg font-medium hover:bg-gray-200 transition-colors mb-2 flex items-center justify-center space-x-2"
        >
            <svg
                class="w-5 h-5 text-green-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                />
            </svg>
            <span>Log in without password</span>
        </button>

        <!-- Separator -->
        <div class="py-2 flex items-center px-4 sm:px-6">
            <div class="flex-1 border-t border-gray-300"></div>

            <span class="mx-3 text-sm text-gray-700 bg-white">
                or
            </span>

            <div class="flex-1 border-t border-gray-300"></div>
        </div>


        <!-- Google Login Button -->
        <button
            @click="handleGoogleLogin"
            class="w-full sm:w-[80%] mx-auto   bgc-dark text-white py-3 rounded-md font-sm text-xs md:text-sm hover:bgc-darkest transition-colors flex items-center justify-center space-x-1"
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
            <span >Continue as iamdeveloper5490@gmail.com</span>
        </button>

        <!-- Links -->
        <div class=" pt-6  text-center">
            <Link
                href="/forgot-password"
                class="block text-sm text-teal-600 hover:text-teal-700 underline" "
            >
                Can't access your account?
            </Link>
            <div class=" pt-4 text-sm text-gray-700">
                Not registered yet?
                <button
                    @click="emit('switch-to-register')"
                    class="font-semibold text-teal-600 hover:text-teal-700"
                >
                    Join for free!
                </button>
            </div>
            <button
                @click="emit('switch-to-register')"
                class=" block text-sm text-teal-600 hover:text-teal-700 mx-auto"
            >
                Register now
            </button>
        </div>
    </div>
</template>
