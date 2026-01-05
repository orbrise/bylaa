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

const profilePhoto = ref(null);
const profilePhotoPreview = ref('');

const handlePhotoChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];
        profilePhoto.value = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            profilePhotoPreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};
</script>

<template>
    <div class="max-w-2xl">
        <form class="space-y-6">
            <!-- Profile Photo Section -->
            <div class="border-b border-gray-200 pb-6">
                <label class="block text-sm font-medium text-gray-700 mb-4">Profile Photo</label>
                <div class="flex items-center space-x-6">
                    <div class="relative">
                        <div class="h-24 w-24 rounded-full overflow-hidden bg-gray-200 border-2 border-gray-300">
                            <img
                                v-if="profilePhotoPreview"
                                :src="profilePhotoPreview"
                                alt="Profile"
                                class="h-full w-full object-cover" />
                            <div v-else class="h-full w-full flex items-center justify-center">
                                <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="flex-1">
                        <label
                            for="profilePhoto"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 cursor-pointer transition-colors">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Change Photo
                        </label>
                        <input
                            id="profilePhoto"
                            type="file"
                            accept="image/*"
                            @change="handlePhotoChange"
                            class="hidden" />
                        <p class="mt-2 text-xs text-gray-500">JPG, PNG or GIF. Max size of 2MB.</p>
                    </div>
                </div>
            </div>

            <!-- Form of address -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Form of address</label>
                <div class="flex space-x-4">
                    <button
                        type="button"
                        @click="formOfAddress = 'Mr'"
                        :class="[
                            'px-4 py-2 border-2 rounded-lg font-medium transition-colors',
                            formOfAddress === 'Mr'
                                ? 'border-red-600 text-red-600 bg-red-50'
                                : 'border-gray-300 text-gray-700 hover:border-gray-400',
                        ]">
                        Mr
                    </button>
                    <button
                        type="button"
                        @click="formOfAddress = 'Mrs'"
                        :class="[
                            'px-4 py-2 border-2 rounded-lg font-medium transition-colors',
                            formOfAddress === 'Mrs'
                                ? 'border-red-600 text-red-600 bg-red-50'
                                : 'border-gray-300 text-gray-700 hover:border-gray-400',
                        ]">
                        Mrs
                    </button>
                    <button
                        type="button"
                        @click="formOfAddress = 'Ms'"
                        :class="[
                            'px-4 py-2 border-2 rounded-lg font-medium transition-colors',
                            formOfAddress === 'Ms'
                                ? 'border-red-600 text-red-600 bg-red-50'
                                : 'border-gray-300 text-gray-700 hover:border-gray-400',
                        ]">
                        Ms
                    </button>
                </div>
            </div>

            <!-- First name and Last name -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="firstName" class="block text-sm font-medium text-gray-700 mb-2">First name</label>
                    <input
                        id="firstName"
                        v-model="firstName"
                        type="text"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" />
                </div>
                <div>
                    <label for="lastName" class="block text-sm font-medium text-gray-700 mb-2">Last name</label>
                    <input
                        id="lastName"
                        v-model="lastName"
                        type="text"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" />
                </div>
            </div>

            <!-- Username and Birthday -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <div class="relative">
                        <input
                            id="username"
                            v-model="username"
                            :disabled="!isUsernameEditable"
                            type="text"
                            class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent disabled:bg-gray-100" />
                        <svg
                            class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <button
                            type="button"
                            @click="editUsername"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label for="birthday" class="block text-sm font-medium text-gray-700 mb-2">Birthday</label>
                    <div class="relative">
                        <input
                            id="birthday"
                            v-model="birthday"
                            type="text"
                            placeholder="mm/dd/yyyy"
                            class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" />
                        <svg
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Email and Password -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <input
                            id="email"
                            v-model="email"
                            type="email"
                            disabled
                            class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent disabled:bg-gray-100" />
                        <svg
                            class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Your email address isn't visible to other users</p>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <input
                            id="password"
                            v-model="password"
                            :disabled="!isPasswordEditable"
                            type="password"
                            placeholder="Create password"
                            class="w-full px-4 py-2 pl-10 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent disabled:bg-gray-100" />
                        <svg
                            class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <button
                            type="button"
                            @click="editPassword"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Company name -->
            <div>
                <label for="companyName" class="block text-sm font-medium text-gray-700 mb-2">Company name</label>
                <input
                    id="companyName"
                    v-model="companyName"
                    type="text"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" />
            </div>

            <!-- Save Button -->
            <div class="pt-6 border-t border-gray-200">
                <button
                    type="submit"
                    class="px-6 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-colors">
                    Save Changes
                </button>
            </div>

            <!-- Delete Account Button -->
            <div class="pt-4 border-t border-gray-200">
                <button
                    type="button"
                    class="flex items-center space-x-2 px-4 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Delete account</span>
                </button>
            </div>
        </form>
    </div>
</template>

