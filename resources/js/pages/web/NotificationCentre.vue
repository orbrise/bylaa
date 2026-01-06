<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { asset } from '@/lib/utils';

const activeTab = ref('general');

const tabs = [
    { id: 'general', label: 'General' },
    { id: 'search-alerts', label: 'Search alerts' },
    { id: 'favourite-ads', label: 'Favourite ads' },
    { id: 'people-follow', label: 'People you follow' },
];

const notificationSettings = [
    {
        id: 'messages',
        title: 'Messages',
        description: 'Be notified when you receive messages from other people.',
        push: ref(true),
        email: ref(true),
    },
    {
        id: 'newsletter',
        title: 'Newsletter',
        description: 'Get interesting information about new features, helpful tips, promotions and more.',
        push: ref(true),
        email: ref(true),
    },
    {
        id: 'account-updates',
        title: 'Account updates',
        description: 'Receive important information about your account, ads and Premium Features.',
        push: ref(true),
        email: ref(false),
    },
    {
        id: 'user-reviews',
        title: 'User reviews',
        description: 'Receive emails enabling you to review people you\'ve previously contacted.',
        push: ref(false),
        email: ref(true),
    },
];
</script>

<template>
    <Head title="Notification Centre" />
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">
            <!-- Left Sidebar -->
            <aside class="hidden lg:block w-100 mb-2 shrink-0 bg-white border-gray-200">
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mt-4 border border-gray-200 rounded-[5px] mx-auto px-3 py-5">
                    <!-- Page Header -->
                    <div class="mb-6 flex bg-gray-50 py-3 px-1 rounded-md items-center space-x-3">
                        <div class="bgc-aed-btn p-2 rounded-full">
                            <img :src="asset('assets/web/images/notification.png')" class="h-5" alt="Notifications" />
                        </div>
                        <div>
                            <h1 class="text-large font-semibold text-bgc-light">Notification Centre</h1>
                            <p class="font-medium text-normal text-bgc-darker">
                                Manage which emails and push notifications you receive.
                            </p>
                        </div>
                    </div>

                    <!-- Push Notifications Disabled Warning -->
                    <div class="mb-6 rounded-lg border-2 border-red-500 bg-red-50 p-4">
                        <div class="flex items-center space-x-2">
                            <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <div>
                                <p class="font-semibold text-red-800">Push notifications disabled</p>
                                <p class="text-sm text-red-700">
                                    To get notifications: Browser settings > Allow notifications from Bylaa
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="mb-6 border-b border-gray-200">
                        <nav class="flex space-x-8">
                            <button
                                v-for="tab in tabs"
                                :key="tab.id"
                                @click="activeTab = tab.id"
                                :class="[
                                    'py-4 px-1 text-sm font-medium transition-colors border-b-2',
                                    activeTab === tab.id
                                        ? 'border-red-600 text-red-600'
                                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
                                ]">
                                {{ tab.label }}
                            </button>
                        </nav>
                    </div>

                    <!-- Notification Settings -->
                    <div class="space-y-6">
                        <div
                            v-for="setting in notificationSettings"
                            :key="setting.id"
                            class="rounded-lg border border-gray-200 bg-white p-6">
                            <div class="mb-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ setting.title }}</h3>
                                <p class="text-sm text-gray-600">{{ setting.description }}</p>
                            </div>

                            <div class="flex flex-col space-y-4 sm:flex-row sm:items-center sm:justify-between sm:space-y-0">
                                <!-- Push Notification Toggle -->
                                <div class="flex items-center justify-between sm:justify-start sm:space-x-4">
                                    <span class="text-sm font-medium text-gray-700">Push</span>
                                    <label class="relative inline-flex cursor-pointer items-center">
                                        <input
                                            v-model="setting.push.value"
                                            type="checkbox"
                                            class="peer sr-only" />
                                        <div
                                            class="peer h-6 w-11 rounded-full bg-gray-200 transition-colors peer-checked:bg-green-500 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300">
                                        </div>
                                        <div
                                            class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                                        </div>
                                    </label>
                                </div>

                                <!-- Email Toggle -->
                                <div class="flex items-center justify-between sm:justify-start sm:space-x-4">
                                    <span class="text-sm font-medium text-gray-700">Email</span>
                                    <label class="relative inline-flex cursor-pointer items-center">
                                        <input
                                            v-model="setting.email.value"
                                            type="checkbox"
                                            class="peer sr-only" />
                                        <div
                                            class="peer h-6 w-11 rounded-full bg-gray-200 transition-colors peer-checked:bg-green-500 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300">
                                        </div>
                                        <div
                                            class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>

