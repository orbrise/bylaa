<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
const activeTab = ref('wallet');
const balance = ref(0.0);

const tabs = [
    { id: 'wallet', label: 'My Wallet' },
    { id: 'history', label: 'Wallet transaction history' },
];

const walletActions = [
    {
        id: 'upgrade-ads',
        title: 'Upgrade your ads',
        description: 'Get up to 10x more views',
        icon: 'upgrade-ads',
        buttonText: 'Upgrade your ad',
        href: route('home'), // TODO: Update when ad upgrade route is available
    },
    {
        id: 'upgrade-account',
        title: 'Upgrade your account',
        description: 'Discover your account\'s full potential',
        icon: 'upgrade-account',
        buttonText: 'Upgrade your account',
        href: route('my-account.upgrade'),
    },
    {
        id: 'create-homepage',
        title: 'Create a home page',
        description: 'Boost your business growth',
        icon: 'homepage',
        buttonText: 'Create home page',
        href: route('home'), // TODO: Update when homepage creation route is available
    },
];
</script>

<template>

    <Head title="My Wallet" />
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
                    <div class="mb-6 flex bg-slate-50 py-4 px-4 rounded-md items-start space-x-4">
                        <div class="bg-blue-500 p-2 rounded-full shrink-0">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-large font-medium text-black-light mb-1">My Wallet</h1>
                            <p class="  text-gray-normal">
                                Get the most out of Locanto by adding money to your Wallet. It's easy to use and offers
                                a faster way
                                to get Premium Features.
                            </p>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="mb-6 border-b border-gray-200">
                        <nav class="flex space-x-8">
                            <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" :class="[
                                'py-4 px-1 text-sm font-medium transition-colors border-b-2 outline-none',
                                activeTab === tab.id
                                    ? 'border-red-400 text-red-400'
                                    : 'border-transparent text-gray-400 hover:text-gray-600 hover:border-gray-200',
                            ]">
                                {{ tab.label }}
                            </button>
                        </nav>
                    </div>

                    <!-- Wallet Content -->
                    <div v-if="activeTab === 'wallet'">
                        <!-- Current Balance -->
                        <!-- Current Balance -->
                        <div
                            class="mb-8 flex items-stretch justify-between p-6 bg-white rounded-lg border border-emerald-400">
                            <!-- Left: Balance -->
                            <div class="flex-1 flex flex-col items-center justify-center border-r border-emerald-400">
                                <p class="text-3xl font-bold text-emerald-500 mb-1">
                                    AED {{ balance.toFixed(2) }}
                                </p>
                                <div class="flex items-center space-x-2">
                                    <svg class="h-5 w-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                                        <path fill-rule="evenodd"
                                            d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-large font-medium text-emerald-500">Active</span>
                                </div>
                            </div>

                            <!-- Right: Upload Action -->
                            <div class="flex-1 flex flex-col items-center justify-center">
                                <button
                                    class="mb-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl p-1 transition-colors">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                                <span class="font-medium text-emerald-500">Upload Money</span>
                            </div>
                        </div>

                        <!-- Use your balance to: -->
                        <div class="mb-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Use your balance to:</h2>
                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Upgrade your ads -->
                                <div class="border border-slate-100/50 rounded-md p-6 bg-slate-50/50">
                                    <div class="flex items-start space-x-4 mb-8">
                                        <div class="bg-blue-500 p-2 rounded-full flex-shrink-0">
                                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-lg font-bold text-slate-700 mb-1">Upgrade your ads</h3>
                                            <p class="text-sm text-slate-500">Get up to 10x more views</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-center">
                                        <Link :href="walletActions[0].href"
                                            class="py-2.5 px-8 bg-white border border-gray-200 text-blue-600 font-medium rounded-md hover:bg-gray-50 transition-colors shadow-sm">
                                            {{ walletActions[0].buttonText }}
                                        </Link>
                                    </div>
                                </div>

                                <!-- Upgrade your account -->
                                <div class="border border-slate-100/50 rounded-md p-6 bg-slate-50/50">
                                    <div class="flex items-start space-x-4 mb-8">
                                        <div class="bg-blue-600 p-2 rounded-full flex-shrink-0">
                                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-lg font-bold text-slate-700 mb-1">Upgrade your account</h3>
                                            <p class="text-sm text-slate-500">Discover your account's full potential</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-center">
                                        <Link :href="walletActions[1].href"
                                            class="py-2.5 px-8 bg-white border border-gray-200 text-blue-600 font-medium rounded-md hover:bg-gray-50 transition-colors shadow-sm">
                                            {{ walletActions[1].buttonText }}
                                        </Link>
                                    </div>
                                </div>

                                <!-- Create a home page -->
                                <div class="border border-slate-100/50 rounded-md p-6 bg-slate-50/50 md:col-span-2">
                                    <div class="flex items-start space-x-4 mb-8">
                                        <div class="bg-blue-600 p-2 rounded-full flex-shrink-0">
                                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-lg font-bold text-slate-700 mb-1">Create a home page</h3>
                                            <p class="text-sm text-slate-500">Boost your business growth</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-center">
                                        <Link :href="walletActions[2].href"
                                            class="py-2.5 px-8 bg-white border border-gray-200 text-blue-600 font-medium rounded-md hover:bg-gray-50 transition-colors shadow-sm">
                                            {{ walletActions[2].buttonText }}
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Transaction History Tab -->
                    <div v-if="activeTab === 'history'" class="py-8">
                        <div class="text-center">
                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <p class="text-gray-500 text-lg mb-2">No transaction history</p>
                            <p class="text-gray-400 text-sm">Your wallet transaction history will appear here</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
