<script setup lang="ts">
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const formOfAddress = ref('');
const firstName = ref(user.value?.name?.split(' ')[0] || 'Omer');
const lastName = ref(user.value?.name?.split(' ').slice(1).join(' ') || 'khalid');
const username = ref('Omerkhalid');
const isUsernameEditable = ref(false);
const birthday = ref('');
const email = ref(user.value?.email || 'Omerkhalid@gmail.com');
const password = ref('');
const isPasswordEditable = ref(false);
const companyName = ref('');

const editUsername = () => {
    isUsernameEditable.value = true;
};

const editPassword = () => {
    isPasswordEditable.value = true;
};
</script>

<template>
    <div class="max-w-2xl">
        <form class="space-y-5">
            <!-- Form of address -->
            <div>
                <label class="block text-small font-medium text-black-light mb-2">Form of address</label>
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
                        class="w-full px-4 py-1.5 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent" />
                </div>
                <div>
                    <label for="lastName" class="block text-small font-medium text-black-dark mb-2">Last name</label>
                    <input id="lastName" v-model="lastName" type="text"
                        class="w-full px-4 py-1.5 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent" />
                </div>
            </div>

            <!-- Username and Birthday -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="flex items-center justify-between">
                        <label for="username" class="block text-small font-medium text-black-dark mb-2">Username</label>
                        <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="27" height="27" rx="5" fill="#F1F4F9" />
                            <path
                                d="M17.1351 7.00015C16.9825 6.99766 16.8309 7.02582 16.6893 7.08295C16.5477 7.14009 16.419 7.22505 16.3109 7.33279L15.8037 7.85558L19.1478 11.2149L19.6551 10.6926C19.7644 10.5834 19.8512 10.4537 19.9104 10.3109C19.9695 10.1681 20 10.0151 20 9.86052C20 9.70597 19.9695 9.55294 19.9104 9.41017C19.8512 9.26739 19.7644 9.13767 19.6551 9.02842L17.9751 7.34851C17.7519 7.12645 17.4501 7.00129 17.1351 7.00015ZM15.233 8.31549L14.4402 9.07609L17.9274 12.5622L18.736 11.8173L15.233 8.31549ZM13.9325 9.63082L8.44931 15.0651C8.3871 15.0971 8.33236 15.1419 8.28866 15.1965C8.24495 15.2511 8.21327 15.3143 8.19569 15.382L7.02196 19.3599C6.99545 19.4459 6.99289 19.5374 7.01455 19.6246C7.0362 19.7119 7.08125 19.7916 7.14485 19.8552C7.20845 19.9188 7.28819 19.9638 7.37548 19.9855C7.46278 20.0071 7.55432 20.0045 7.64027 19.9781L11.619 18.8052C11.7092 18.7915 11.7939 18.7531 11.8638 18.6945C11.9336 18.6358 11.986 18.559 12.0151 18.4726L17.4202 13.1164L16.6756 12.372L11.1275 17.9341L8.89263 18.5831L8.41684 18.108L9.09856 15.779L14.599 10.2961L13.9325 9.63082ZM15.1372 10.8508L9.57384 16.4286L10.3819 16.6025L10.4929 17.3479L16.0725 11.7854L15.1372 10.8508Z"
                                fill="#445F77" />
                        </svg>

                    </div>
                    <div class="relative">
                        <input id="username" v-model="username" :disabled="!isUsernameEditable" type="text"
                            class="w-full px-4 py-1.5 pl-10 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent disabled:bg-gray-100" />
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-black-light"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <button type="button" @click="editUsername"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">

                        </button>
                    </div>
                </div>
                <div>
                    <label for="birthday" class="block text-small font-medium text-black-dark mb-2">Birthday</label>
                    <div class="relative">
                        <input id="birthday" v-model="birthday" type="text" placeholder="mm/dd/yyyy"
                            class="w-full px-4 py-1.5 pr-10 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent" />
                        <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-black-light"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Email and Password -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="email" class="block text-small font-medium text-black-dark mb-2">Email</label>
                    <div class="relative">
                        <input id="email" v-model="email" type="email" disabled
                            class="w-full px-4 py-1.5 pl-10 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent disabled:bg-gray-100" />
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-black-light"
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
                        <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="27" height="27" rx="5" fill="#F1F4F9" />
                            <path
                                d="M17.1351 7.00015C16.9825 6.99766 16.8309 7.02582 16.6893 7.08295C16.5477 7.14009 16.419 7.22505 16.3109 7.33279L15.8037 7.85558L19.1478 11.2149L19.6551 10.6926C19.7644 10.5834 19.8512 10.4537 19.9104 10.3109C19.9695 10.1681 20 10.0151 20 9.86052C20 9.70597 19.9695 9.55294 19.9104 9.41017C19.8512 9.26739 19.7644 9.13767 19.6551 9.02842L17.9751 7.34851C17.7519 7.12645 17.4501 7.00129 17.1351 7.00015ZM15.233 8.31549L14.4402 9.07609L17.9274 12.5622L18.736 11.8173L15.233 8.31549ZM13.9325 9.63082L8.44931 15.0651C8.3871 15.0971 8.33236 15.1419 8.28866 15.1965C8.24495 15.2511 8.21327 15.3143 8.19569 15.382L7.02196 19.3599C6.99545 19.4459 6.99289 19.5374 7.01455 19.6246C7.0362 19.7119 7.08125 19.7916 7.14485 19.8552C7.20845 19.9188 7.28819 19.9638 7.37548 19.9855C7.46278 20.0071 7.55432 20.0045 7.64027 19.9781L11.619 18.8052C11.7092 18.7915 11.7939 18.7531 11.8638 18.6945C11.9336 18.6358 11.986 18.559 12.0151 18.4726L17.4202 13.1164L16.6756 12.372L11.1275 17.9341L8.89263 18.5831L8.41684 18.108L9.09856 15.779L14.599 10.2961L13.9325 9.63082ZM15.1372 10.8508L9.57384 16.4286L10.3819 16.6025L10.4929 17.3479L16.0725 11.7854L15.1372 10.8508Z"
                                fill="#445F77" />
                        </svg>
                    </div>

                    <div class="relative">
                        <input id="password" v-model="password" :disabled="!isPasswordEditable" type="password"
                            placeholder="Create password"
                            class="w-full px-4 py-1.5 pl-10 pr-10 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent disabled:bg-gray-100" />
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-black-light"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <button type="button" @click="editPassword"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-black-light">

                        </button>
                    </div>
                </div>
            </div>

            <!-- Company name -->
            <div>
                <label for="companyName" class="block text-small font-medium text-black-dark mb-2">Company name</label>
                <input id="companyName" v-model="companyName" type="text"
                    class="w-full px-4 py-1.5 border border-gray-normal text-black-light rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent" />
            </div>

            <!-- Delete Account Button -->
            <div class="pt-6 ">
                <button type="button"
                    class=" w-52 md:w-64 lg:w-64 mx-auto flex items-center justify-center space-x-2 py-2 border-2 border-orange text-orange text-white font-medium rounded-sm  transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Delete account</span>
                </button>
            </div>
        </form>
    </div>
</template>
