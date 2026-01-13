<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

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
            <aside class="hidden lg:block w-80 mb-2 shrink-0 bg-white">
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mt-4  rounded-[5px] mx-auto  ">
                    <!-- Page Header -->
<<<<<<< Updated upstream
                    <div class="mb-5 flex bg-slate-50 p-3 rounded-md items-center ">
=======
                    <div class="mb-6 flex bg-slate-50 py-4 px-4 rounded-md items-center space-x-3">
>>>>>>> Stashed changes
                        <div class=" p-2 rounded-full flex-shrink-0">
                            <!-- Bell Icon -->
                            <svg width="35" height="35" viewBox="0 0 35 35" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect width="35" height="35" rx="17.5" fill="#237CCA" />
                                <path
                                    d="M23.2222 21.5714V16.8667C22.7778 16.9571 22.3333 17.0476 21.8889 17.0476H21.4444V22.4762H12.5556V16.1429C12.5556 13.6095 14.5111 11.619 17 11.619C17.0889 10.4429 17.6222 9.44762 18.3333 8.63333C18.0667 8.27143 17.5333 8 17 8C16.0222 8 15.2222 8.81429 15.2222 9.80952V10.081C12.5556 10.8952 10.7778 13.3381 10.7778 16.1429V21.5714L9 23.381V24.2857H25V23.381L23.2222 21.5714ZM15.2222 25.1905C15.2222 26.1857 16.0222 27 17 27C17.9778 27 18.7778 26.1857 18.7778 25.1905H15.2222ZM25 12.0714C25 13.7905 23.5778 15.2381 21.8889 15.2381C20.2 15.2381 18.7778 13.7905 18.7778 12.0714C18.7778 10.3524 20.2 8.90476 21.8889 8.90476C23.5778 8.90476 25 10.3524 25 12.0714Z"
                                    fill="white" />
                            </svg>

                        </div>
                        <div>
<<<<<<< Updated upstream
                            <h1 class="text-large  text-black-light">Notification Centre</h1>
=======
                            <h1 class="text-large font-medium text-black-light">Notification Centre</h1>
>>>>>>> Stashed changes
                            <p class="text-sm text-gray-lighter">
                                Manage which emails and push notifications you receive.
                            </p>
                        </div>
                    </div>

                    <!-- Push Notifications Disabled Warning -->
<<<<<<< Updated upstream
                    <div class="mb-4 rounded-sm border border-orange bg-orange-400/3 p-3">
                        <div class="flex flex-col">
                            <p class="  text-large text-black-light ">Push notifications disabled</p>
=======
                    <div class="mb-6 rounded-md border border-orange bg-orange-400/3 p-4">
                        <div class="flex flex-col">
                            <p class="font-semibold text-black-light mb-1">Push notifications disabled</p>
>>>>>>> Stashed changes
                            <p class="text-sm text-gray-lighter">
                                To get notifications: Browser settings > Allow notifications from Bylaa
                            </p>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="mb-5 border-b border-gray-200 overflow-x-auto">
                        <nav class="flex space-x-8 min-w-max">
                            <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" :class="[
                                'py-4 px-3 text-md  transition-colors border-b-2',
                                activeTab === tab.id
                                    ? 'border-message-active text-message-active'
                                    : 'border-transparent text-black-light ',
                            ]">
                                {{ tab.label }}
                            </button>
                        </nav>
                    </div>

                    <!-- Notification Settings -->
                    <div class="space-y-4">
                        <!-- General Settings Tab Content -->
                        <div v-if="activeTab === 'general'">
                            <div v-for="setting in notificationSettings" :key="setting.id"
<<<<<<< Updated upstream
                                class="rounded-sm border border-gray-normal bg-white px-4 py-3 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-4">
                                <div class="flex-1">
                                    <h3 class="text-large font-medium text-black-light mb-1">{{ setting.title }}</h3>
                                    <p class="text-nsmall text-gray-normal">{{ setting.description }}</p>
=======
                                class="rounded-lg border border-gray-200 bg-white p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-800 mb-1">{{ setting.title }}</h3>
                                    <p class="text-sm text-gray-500">{{ setting.description }}</p>
>>>>>>> Stashed changes
                                </div>

                                <div class="flex flex-col gap-3 min-w-[200px]">
                                    <!-- Push Notification Toggle -->
                                    <div v-if="setting.push !== undefined" class="flex items-center gap-5 justify-end">
                                        <span class="text-sm font-medium text-gray-500">Push</span>
                                        <label class="relative inline-flex cursor-pointer items-center">
                                            <input v-model="setting.push.value" type="checkbox" class="peer sr-only" />
                                            <div
                                                class="peer h-6 w-11 rounded-full bg-gray-200 transition-colors peer-checked:bg-green-500 peer-focus:outline-none">
                                            </div>
                                            <div
                                                class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Email Toggle -->
                                    <div v-if="setting.email !== undefined" class="flex items-center gap-5 justify-end">
                                        <span class="text-sm font-medium text-gray-500">Email</span>
                                        <label class="relative inline-flex cursor-pointer items-center">
                                            <input v-model="setting.email.value" type="checkbox" class="peer sr-only" />
                                            <div
                                                class="peer h-6 w-11 rounded-full bg-gray-200 transition-colors peer-checked:bg-green-500 peer-focus:outline-none">
                                            </div>
                                            <div
                                                class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Search Alerts Tab Empty State -->
                        <div v-if="activeTab === 'search-alerts'"
                            class="flex flex-col items-center justify-center py-20 text-center">
                            <div class="mb-4 rounded-full border-2 border-gray-400 p-2">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                        stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 16V12" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 8H12.01" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="text-gray-normal max-w-lg">
                                You currently have no alerts. To set one up, click "Set search alert"
                                when browsing search results or categories.
                            </p>
                        </div>

                        <!-- Favourite Ads Tab Empty State -->
                        <div v-if="activeTab === 'favourite-ads'"
                            class="flex flex-col items-center justify-center py-20 text-center">
                            <div class="mb-4 rounded-full border-2 border-gray-400 p-2">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                        stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 16V12" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 8H12.01" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="text-gray-normal max-w-lg">
                                You don’t have any favourite ads yet. Click on the star icon
                                on the ad to add it to your favourites.
                            </p>

                        </div>

                        <!-- People you follow Tab Empty State -->
                        <div v-if="activeTab === 'people-follow'"
                            class="flex flex-col items-center justify-center py-20 text-center">
                            <div class="mb-4 rounded-full border-2 border-gray-400 p-2">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                        stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 16V12" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 8H12.01" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="text-gray-normal max-w-lg">
<<<<<<< Updated upstream
                                You’re not following anyone. To follow someone,
                                click “Follow” on their ad or profile.
=======
                                You don’t have any favourite ads yet. Click on the star icon
                                on the ad to add it to your favourites.
>>>>>>> Stashed changes
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
