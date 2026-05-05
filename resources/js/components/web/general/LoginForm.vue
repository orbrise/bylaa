<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import { asset } from '@/lib/utils';
import axios from 'axios';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

withDefaults(
    defineProps<{
        /** When true, omits the “or” divider and Google button (e.g. full page shows Google above the form). */
        hideGoogleLogin?: boolean;
    }>(),
    { hideGoogleLogin: false }
);

const emit = defineEmits<{
    close: [];
    'login-without-password': [];
    'google-login': [];
    'switch-to-register': [];
    'two-factor-required': [];
    /** Fired before navigating to forgot-password so the login modal can close (standalone login page ignores this). */
    'forgot-password': [];
    /** Fired before full-page Google redirect so the auth modal can close. */
    'oauth-redirect': [];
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
    emit('oauth-redirect');
    window.location.href = route('auth.google');
};
</script>

<template>
    <div class="w-80 mx-auto">
        <div class="space-y-2">
            <!-- Email/Username Field -->
            <div class="relative">
                <input id="email" v-model="form.email" type="text"
                    class="block w-full text-left pl-0 pr-12 pt-8 pb-0 text-black-dark leading-tight border-b-2 border-gray-lightest indent-1 focus:border-blue-500 outline-none transition-colors bg-transparent peer placeholder-red-500 appearance-none"
                    :class="{ 'border-red-500 focus:border-red-500': form.errors.email }" placeholder=" " />
                <label for="email"
                    class="absolute left-0 top-1 text-small text-grey-lighter  transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                    :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.email }">
                    Email
                </label>
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">
                    {{ form.errors.email }}
                </p>
            </div>

            <!-- Password Field -->
            <div class="relative">
                <input id="password" v-model="form.password" :type="showPassword ? 'text' : 'password'"
                    class="block w-full text-left pl-0 pr-12 pt-8 pb-0 text-black-dark leading-tight border-b-2 border-gray-lightest indent-1 focus:border-blue-500 outline-none transition-colors bg-transparent peer text-gray-100 placeholder-slate-300 appearance-none"
                    :class="{ 'border-red-500 focus:border-red-500': form.errors.password }" placeholder="" />
                <label for="password"
                    class="absolute left-0 top-1 text-small text-grey-lighter transition-all duration-200 pointer-events-none peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                    :class="{ 'text-red-500 peer-focus:text-red-500': form.errors.password }">
                    Password
                </label>
                <button @click="showPassword = !showPassword" type="button"
                    class="absolute right-1 top-6 text-gray-500 hover:text-gray-700 transition-colors">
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
        </div>
        <!-- Stay Logged In Checkbox -->
        <div class="mb-6 pt-2 flex items-center mx-auto  ">
            <input id="stayLoggedIn" v-model="form.remember" type="checkbox"
                class="h-4 w-4 blue-600 focus:ring-teal-600" />
            <label for="stayLoggedIn" class="ml-2 text-sm text-gray-500">
                stay logged in
            </label>
        </div>
        <div class=" flex flex-col gap-2 py-1 ">
            <!-- Login Button -->
            <button @click="handleLogin" :disabled="form.processing"
                class="w-64 md:w-full mx-auto flex items-center justify-center gap-2 bgc-blue text-white py-2 rounded-sm font-medium text-normal hover:bgc-blue transition-colors mb-3 disabled:opacity-50 disabled:cursor-not-allowed">
                <ButtonLoader v-if="form.processing" class="shrink-0" />
                <span>{{ form.processing ? 'Logging in...' : 'Log in' }}</span>
            </button>

            <!-- Login Without Password Button -->
            <button @click="handleLoginWithoutPassword"
                class="w-64 md:w-full mx-auto  bgc-grey-lightest text-pcity py-2 rounded-sm text-nsmall hover:bg-gray-200 transition-colors mb-2">
                Log in without password
            </button>
        </div>

        <template v-if="!hideGoogleLogin">
          <!-- Separator -->
          <div class="py-2 flex items-center  w-80 md:w-full mx-auto ">
            <div class="flex-1 border-t-2 border-gray-lightest"></div>

            <span class="mx-3 text-small text-black-light bg-white">
                or
            </span>

            <div class="flex-1 border-t-2 border-gray-lightest"></div>
        </div>

        <!-- Google Login Button -->
        <button type="button" @click="handleGoogleLogin"
            class="w-64 md:w-full mx-auto border border-gray-lightest  bgc-white text-black-light py-2 rounded-sm  text-nsmall transition-colors flex items-center justify-center  gap-2">
            <img :src="asset('assets/web/images/Google.png')" class="  h-4.5 w-4.5 " alt="Google" />
            <span class="text-center">Continue with Google</span>
        </button>
        </template>



        <!-- Links -->
        <div class=" pt-4  text-center">
            <Link
                :href="route('password.request')"
                class="block text-nsmall font-medium text-blue  "
                @click="emit('forgot-password')"
            >
                Can't access your account?
            </Link>
            <div class=" pt-2 text-small text-gray-normal">
                Not registered yet?
                <button @click="emit('switch-to-register')" class=" text-small font-semibold ">
                    Join for free!
                </button>
            </div>
            <button @click="emit('switch-to-register')" class=" block pt-2 text-nsmall text-blue font-medium mx-auto">
                Register now
            </button>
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
