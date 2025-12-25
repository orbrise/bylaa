<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AccountCard from './AccountCard.vue';

interface Props {
    user?: {
        name?: string;
        email?: string;
        email_verified_at?: string;
    };
}

defineProps<Props>();
</script>

<template>
    <div class="space-y-6">
        <!-- My Locanto Overview Section -->
        <div class="bg-blue-50 rounded-lg p-6 border border-gray-200">
            <div class="flex items-start space-x-4">
                <!-- Grid Icon -->
                <div class="w-12 h-12 bgc-dark rounded-lg flex items-center justify-center shrink-0">
                    <svg
                        class="w-7 h-7 text-white"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
                        />
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 class="text-xl font-bold text-gray-900 mb-2">
                        My Locanto
                    </h2>
                    <p class="text-gray-600 text-sm">
                        Your most important updates at a glance: New followers,
                        ad views, messages & much more!
                    </p>
                </div>
            </div>
        </div>

        <!-- Locanto Updates Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-gray-900">Locanto Updates</h3>

            <!-- Two-Factor Authentication Card -->
            <div
                class="bg-purple-50 rounded-lg p-5 border border-purple-200 relative"
            >
                <!-- New Badge -->
                <div
                    class="absolute top-3 left-3 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded"
                >
                    new
                </div>

                <div class="flex items-start space-x-4 pt-2">
                    <!-- Shield Icon -->
                    <div
                        class="w-14 h-14 bg-purple-500 rounded-lg flex items-center justify-center shrink-0"
                    >
                        <svg
                            class="w-8 h-8 text-white"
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
                    </div>

                    <div class="flex-1">
                        <p class="text-gray-700 mb-1">
                            Make your account even more secure!
                        </p>
                        <Link
                            href="/settings/security"
                            class="text-purple-700 font-medium hover:text-purple-800 inline-flex items-center"
                        >
                            Set up two-factor authentication now
                            <span class="ml-1">»</span>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Pagination Dots -->
            <div class="flex items-center justify-center space-x-2 pt-2">
                <div
                    v-for="i in 5"
                    :key="i"
                    class="w-2 h-2 rounded-full transition-all"
                    :class="
                        i === 1
                            ? 'bg-purple-600 w-2.5 h-2.5'
                            : 'bg-purple-300'
                    "
                ></div>
            </div>
        </div>

        <!-- Account Cards Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <AccountCard
                title="My Wallet"
                icon="wallet"
                content=""
                button-text="Go to My Wallet"
                button-href="/my-account/my-wallet"
                balance="₹0"
                status="Active"
            />

            <AccountCard
                title="My Ads"
                icon="megaphone"
                content="You don't have any ads posted!"
                button-text="Go to My Ads"
                button-href="/my-account/my-ads"
            />

            <AccountCard
                title="Messages"
                icon="messages"
                content="No new messages"
                button-text="Go to messages"
                button-href="/my-account/messages"
            />

            <AccountCard
                title="Followers"
                icon="followers"
                content="You currently have no followers"
                button-text="View my followers"
                button-href="/my-account/followers"
            />
        </div>

        <!-- Purchases Card (Full Width) -->
        <div class="mt-6">
            <AccountCard
                title="Purchases"
                icon="purchases"
                content="You do not have any current purchases"
                button-text="Go to my purchases"
                button-href="/my-account/purchases"
            />
        </div>
    </div>
</template>
