<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import AccountTab from '@/components/web/pages/settings/AccountTab.vue';
import ProfileTab from '@/components/web/pages/settings/ProfileTab.vue';
import ContactTab from '@/components/web/pages/settings/ContactTab.vue';
import SecurityTab from '@/components/web/pages/settings/SecurityTab.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { asset } from '@/lib/utils';

const activeTab = ref('account');

const tabs = [
    { id: 'account', label: 'Account', component: AccountTab },
    { id: 'profile', label: 'Profile', component: ProfileTab },
    { id: 'contact', label: 'Contact', component: ContactTab },
    { id: 'security', label: 'Security', component: SecurityTab },
];
</script>

<template>
    <Head title="Settings" />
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
                            <img :src="asset('assets/web/images/setting.png')" class="h-5" alt="Settings" />
                        </div>
                        <div>
                            <h1 class="text-large font-semibold text-bgc-light">Settings</h1>
                            <p class="font-medium text-normal text-bgc-darker">
                                Manage your account's settings, add or change your profile photo and update your personal details.
                            </p>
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

                    <!-- Tab Content -->
                    <div class="mt-6">
                        <component :is="tabs.find(t => t.id === activeTab)?.component" />
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>

