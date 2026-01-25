<script setup lang="ts">
import { Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { asset } from '@/lib/utils';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';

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
    'two-factor-required': [];
}>();

const handleLogin = async () => {
    // Use axios to intercept the response before Inertia navigates
    try {
        const response = await axios.post('/login', {
            email: form.email,
            password: form.password,
            remember: form.remember,
        }, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                // DO NOT include X-Inertia headers - prevents Inertia from processing response
            },
            maxRedirects: 0, // Don't follow redirects - axios will throw error for 302/303
            validateStatus: () => true, // Accept all status codes to inspect them
        });
        
        // Check response body for 2FA requirement
        // Backend returns {two_factor: true} when 2FA is required
        console.log('Checking response data for 2FA:', response.data);
        if (response.data && (response.data.two_factor === true || response.data.two_factor_required === true)) {
            console.log('2FA required detected from JSON response:', response.data);
            console.log('Emitting two-factor-required event');
            emit('two-factor-required');
            console.log('Event emitted, preventing navigation');
            // Prevent any navigation
            window.history.replaceState({}, '', window.location.pathname);
            return;
        }
        
        // Check response headers for redirect location (fallback)
        // Note: Header names are case-insensitive, but axios normalizes them to lowercase
        const location = response.headers?.['location'] || 
                        response.headers?.['Location'] ||
                        response.headers?.['x-inertia-location'];
        const status = response.status;
        
        console.log('Login response status:', status, 'Location:', location, 'Data:', response.data);
        
        // Check if it's a redirect to 2FA challenge (status 302/303)
        if ((status === 302 || status === 303) && location && location.includes('two-factor-challenge')) {
            console.log('2FA required detected from redirect header');
            emit('two-factor-required');
            // Prevent any navigation
            window.history.replaceState({}, '', window.location.pathname);
            return;
        }
        
        // If no 2FA, proceed with normal Inertia form submission
        // This will handle successful login or validation errors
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
    } catch (error: any) {
        console.log('Login axios error:', error);
        
        // Axios throws an error for redirects when maxRedirects: 0
        // Check if it's a redirect to 2FA challenge
        if (error.response) {
            const status = error.response.status;
            const location = error.response.headers?.['location'] || 
                           error.response.headers?.['Location'] ||
                           error.response.headers?.['x-inertia-location'];
            
            console.log('Error response status:', status, 'Location:', location, 'All headers:', Object.keys(error.response.headers || {}));
            
            if ((status === 302 || status === 303) && location && location.includes('two-factor-challenge')) {
                console.log('2FA required detected from redirect error');
                emit('two-factor-required');
                // Prevent any navigation
                window.history.replaceState({}, '', window.location.pathname);
                return;
            }
        }
        
        // For validation errors or network errors, use Inertia form to show errors
        form.post('/login', {
            preserveScroll: true,
            onError: (errors) => {
                console.log('Login errors:', errors);
            },
        });
    }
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
                class="block w-full text-left pl-0 pr-0 pt-8 pb-0 leading-tight border-b-2 border-gray-300 focus:border-teal-500 outline-none transition-colors bg-transparent peer text-gray-700 placeholder-red-500 appearance-none"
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
                class="block w-full text-left pl-0 pr-12 pt-8 pb-0 leading-tight border-b-2 border-gray-300 focus:border-teal-500 outline-none transition-colors bg-transparent peer text-gray-100 placeholder-slate-300 appearance-none"

                :class="{ 'border-red-500 focus:border-red-500': form.errors.password }"
                placeholder=""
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
                class="h-4 w-4 blue-600 focus:ring-teal-600"
            />
            <label for="stayLoggedIn" class="ml-2 text-sm text-gray-500">
                stay logged in
            </label>
        </div>

        <!-- Login Button -->
        <button
            @click="handleLogin"
            :disabled="form.processing"
            class="w-full sm:w-80 mx-auto flex justify-center bgc-aed-btn text-white py-3 rounded-lg font-semibold text-large hover:bgc-aed-btn transition-colors mb-3 disabled:opacity-50 disabled:cursor-not-allowed"
        >
            <span v-if="form.processing">Logging in...</span>
            <span v-else>Log in</span>
        </button>

        <!-- Login Without Password Button -->
        <button
            @click="handleLoginWithoutPassword"
            class="w-full sm:w-80 mx-auto  bg-gray-100 text-gray-700 py-3 rounded-lg text-large font-medium hover:bg-gray-200 transition-colors mb-2 flex items-center justify-center space-x-2"
        >
            <svg
                class="w-5 h-5 text-blue-600"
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
            class="w-full sm:w-[80%] mx-auto  bg-[#0BC47D] text-white py-0.5 rounded-md font-semibold text-large transition-colors flex items-center justify-between space-x-1"
        >
            <img :src="asset('assets/web/images/Google.png')" class=" bg-white ms-0.5 p-1.5 rounded-md " alt="Google" />
            <span class="flex-1 text-center">Continue with Google</span>
            <div class="w-5 h-5"></div>
        </button>

        <!-- Links -->
        <div class=" pt-6  text-center">
            <Link
                href="/forgot-password"
                class="block text-normal font-medium text-blue-600 hover:text-teal-700 underline"
            >
                Can't access your account?
            </Link>
            <div class=" pt-4 text-normal text-gray-400">
                Not registered yet?
                <button
                    @click="emit('switch-to-register')"
                    class=" text-normal font-semibold text-blue-600"
                >
                    Join for free!
                </button>
            </div>
            <button
                @click="emit('switch-to-register')"
                class=" block text-normal text-blue-600 font-medium mx-auto"
            >
                Register now
            </button>
        </div>
    </div>
</template>
