<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { useRoute } from '@/composables/useRoute';
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';

const { route } = useRoute();
const activeTab = ref('wallet');
const balance = ref(0.0);
const showWalletModal = ref(false);
const walletStep = ref(1);

const handleStepChange = () => {
    if (walletStep.value === 1) {
        walletStep.value = 2;
    } else {
        showWalletModal.value = false;
        walletStep.value = 1;
    }
};

watch(showWalletModal, (val) => {
    if (!val) {
        walletStep.value = 1;
    }
});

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
            <aside class="hidden lg:block w-80 mb-2 shrink-0 bg-white border-gray-200 ">
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container  mx-auto  py-4">
                    <!-- Page Header -->
                    <div
                        class="mb-6 flex flex-col md:flex-row bg-slate-50 py-2 px-4 rounded-md items-center md:items-center space-y-4 md:space-y-0 md:space-x-2">
                        <div class="bgc-blue p-1.5 rounded-full shrink-0">
                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <div class="text-center md:text-left">
                            <h1 class="text-normal font-medium text-black-light ">My Wallet</h1>
                            <p class=" text-small text-gray-normal">
                                Get the most out of Locanto by adding money to your Wallet. It's easy to use and offers
                                a faster way
                                to get Premium Features.
                            </p>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="mb-5 border-b border-gray-200 overflow-x-auto">
                        <nav class="flex space-x-8 min-w-max">
                            <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" :class="[
                                'py-1 px-1 text-small transition-colors border-b-2 outline-none',
                                activeTab === tab.id
                                    ? 'border-orange text-orange'
                                    : 'border-transparent text-black-light hover:text-gray-600 ',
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
                            class="mb-5 flex flex-col md:flex-row items-stretch justify-between  bg-white rounded-lg border-2 border-green">
                            <!-- Left: Balance -->
                            <div
                                class="flex-1 flex flex-col items-center justify-center border-b-2 md:border-b-0 md:border-r-2  border-green  p-2">
                                <p class="text-large font-semibold text-green ">
                                    AED {{ balance.toFixed(2) }}
                                </p>
                                <div class="flex items-center space-x-1">
                                    <svg width="15" height="13" viewBox="0 0 17 15" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M0.7325 0.7325C-4.96705e-08 1.46417 0 2.64333 0 5V10C0 12.3567 -4.96705e-08 13.5358 0.7325 14.2675C1.46417 15 2.64333 15 5 15H13.3333C14.1083 15 14.4958 15 14.8133 14.915C15.2374 14.8015 15.6241 14.5783 15.9345 14.2678C16.2449 13.9574 16.4681 13.5707 16.5817 13.1467C16.6667 12.83 16.6667 12.4417 16.6667 11.6667H11.6667C11.3384 11.6667 11.0133 11.602 10.71 11.4764C10.4066 11.3507 10.131 11.1666 9.8989 10.9344C9.66675 10.7023 9.4826 10.4267 9.35697 10.1234C9.23133 9.82006 9.16667 9.49497 9.16667 9.16667C9.16667 8.83836 9.23133 8.51327 9.35697 8.20996C9.4826 7.90664 9.66675 7.63105 9.8989 7.3989C10.131 7.16675 10.4066 6.9826 10.71 6.85697C11.0133 6.73133 11.3384 6.66667 11.6667 6.66667H16.6667V5C16.6667 2.64333 16.6667 1.46417 15.9342 0.7325C15.2025 -4.96705e-08 14.0233 0 11.6667 0H5C2.64333 0 1.46417 -4.96705e-08 0.7325 0.7325ZM4.16667 3.33333C3.94565 3.33333 3.73369 3.42113 3.57741 3.57741C3.42113 3.73369 3.33333 3.94565 3.33333 4.16667C3.33333 4.38768 3.42113 4.59964 3.57741 4.75592C3.73369 4.9122 3.94565 5 4.16667 5H6.66667C6.88768 5 7.09964 4.9122 7.25592 4.75592C7.4122 4.59964 7.5 4.38768 7.5 4.16667C7.5 3.94565 7.4122 3.73369 7.25592 3.57741C7.09964 3.42113 6.88768 3.33333 6.66667 3.33333H4.16667Z"
                                            fill="#0BC47D" />
                                        <path d="M12.5013 9.16699H11.668" stroke="#0BC47D" stroke-width="2"
                                            stroke-linecap="round" />
                                    </svg>

                                    <span class="text-small  text-green">Active</span>
                                </div>
                            </div>

                            <!-- Right: Upload Action -->
                            <div class="flex-1 flex flex-col items-center justify-center p-4 md:p-0">
                                <button @click="showWalletModal = true" class="mb-2 bgc-green text-white rounded-xl px-2 transition-colors">
                                    <svg class="h-4 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                                <span class="text-small text-green">Upload Money</span>
                            </div>
                        </div>

                        <!-- Use your balance to: -->
                        <div class="mb-4">
                            <h2 class="text-normal font-medium text-gray-light mb-2">Use your balance to:</h2>
                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Upgrade your ads -->
                                <div class=" rounded-md px-6 py-8 bgc-gray-light">
                                    <div class="flex items-center space-x-2 mb-8">
                                        <div class="bgc-blue p-2 rounded-full flex-shrink-0">
                                            <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M8.48625 5.0931C7.55276 5.0931 6.75364 5.42557 6.08888 6.0905C5.42413 6.75544 5.09175 7.55477 5.09175 8.48851C5.09175 9.12514 5.25101 9.71227 5.56952 10.2499C5.88804 10.7875 6.32989 11.2048 6.89507 11.5019C7.12137 11.6151 7.28063 11.7812 7.37285 12.0002C7.46507 12.2192 7.46139 12.4422 7.36182 12.6691C7.26281 12.8672 7.1143 13.0157 6.91629 13.1147C6.71828 13.2138 6.52027 13.2138 6.32225 13.1147C5.4312 12.6903 4.72062 12.0608 4.19051 11.226C3.6604 10.3913 3.39506 9.47883 3.3945 8.48851C3.3945 7.07375 3.88953 5.87122 4.87959 4.88089C5.86965 3.89057 7.07187 3.3954 8.48625 3.3954C9.49045 3.3954 10.4135 3.66081 11.2553 4.19162C12.0971 4.72244 12.7229 5.44736 13.1325 6.36638C13.2173 6.56444 13.2139 6.76251 13.1223 6.96057C13.0306 7.15864 12.8855 7.30011 12.6869 7.385C12.4606 7.48403 12.2343 7.48403 12.008 7.385C11.7817 7.28597 11.612 7.12327 11.4989 6.89691C11.2018 6.33101 10.7846 5.88904 10.2471 5.57101C9.70968 5.25297 9.12271 5.09367 8.48625 5.0931ZM8.48625 1.6977C6.59098 1.6977 4.98567 2.35556 3.6703 3.67128C2.35493 4.987 1.69725 6.59274 1.69725 8.48851C1.69725 10.2711 2.28421 11.799 3.45815 13.0723C4.63208 14.3456 6.10302 15.0671 7.87099 15.2369C8.11144 15.2652 8.31991 15.3713 8.49643 15.5552C8.67294 15.7391 8.75441 15.9513 8.74083 16.1918C8.72725 16.4323 8.63871 16.6304 8.47521 16.786C8.31171 16.9416 8.1103 17.0124 7.87099 16.9982C6.76778 16.9275 5.73868 16.6516 4.7837 16.1706C3.82871 15.6896 2.99423 15.0634 2.28025 14.2921C1.56628 13.5208 1.0076 12.6366 0.604222 11.6394C0.200842 10.6423 -0.000564561 9.59201 1.18855e-06 8.48851C1.18855e-06 7.31426 0.222907 6.21076 0.668717 5.17799C1.11453 4.14522 1.71903 3.24685 2.48223 2.48289C3.24542 1.71892 4.14355 1.11426 5.17661 0.668894C6.20967 0.223531 7.31288 0.0005659 8.48625 0C10.7068 0 12.6411 0.756892 14.2891 2.27068C15.9372 3.78446 16.8387 5.65193 16.9937 7.87309C17.022 8.09945 16.955 8.29412 16.7926 8.4571C16.6302 8.62008 16.4285 8.70836 16.1875 8.72194C15.9465 8.73552 15.731 8.65771 15.5409 8.48851C15.3508 8.3193 15.241 8.11416 15.2116 7.87309C14.9994 6.17539 14.2606 4.72187 12.995 3.51254C11.7294 2.30321 10.2265 1.69827 8.48625 1.6977ZM14.8934 16.5526L12.0929 13.7726L11.4564 15.7037C11.3857 15.9018 11.2513 15.9974 11.0533 15.9906C10.8553 15.9839 10.721 15.8811 10.6502 15.6825L8.71962 9.25247C8.66304 9.09685 8.6984 8.95537 8.82569 8.82805C8.95299 8.70072 9.09443 8.66535 9.25001 8.72194L15.6783 10.6531C15.8764 10.7238 15.979 10.8582 15.9864 11.0563C15.9937 11.2543 15.8981 11.3887 15.6996 11.4595L13.7689 12.0961L16.5694 14.8973C16.8098 15.1378 16.9301 15.4137 16.9301 15.725C16.9301 16.0362 16.8098 16.3121 16.5694 16.5526C16.3289 16.7931 16.0498 16.9133 15.7318 16.9133C15.4138 16.9133 15.1344 16.7931 14.8934 16.5526Z"
                                                    fill="white" />
                                            </svg>

                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-large font-medium text-gray-light ">Upgrade your ads</h3>
                                            <p class="text-sm text-gray-light">Get up to 10x more views</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-center">
                                        <Link :href="walletActions[0].href"
                                            class="py-2.5 px-8 bg-white border border-gray-darker text-blue rounded-sm  transition-colors ">
                                            {{ walletActions[0].buttonText }}
                                        </Link>
                                    </div>
                                </div>

                                <!-- Upgrade your account -->
                                <div class=" rounded-md px-6 py-8 bgc-gray-light">
                                    <div class="flex items-center space-x-2 mb-8">
                                        <div class="bgc-blue p-2 rounded-full flex-shrink-0">
                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M1 15C1 13.9391 1.42143 12.9217 2.17157 12.1716C2.92172 11.4214 3.93913 11 5 11H13C14.0609 11 15.0783 11.4214 15.8284 12.1716C16.5786 12.9217 17 13.9391 17 15C17 15.5304 16.7893 16.0391 16.4142 16.4142C16.0391 16.7893 15.5304 17 15 17H3C2.46957 17 1.96086 16.7893 1.58579 16.4142C1.21071 16.0391 1 15.5304 1 15Z"
                                                    stroke="white" stroke-width="2" stroke-linejoin="round" />
                                                <path
                                                    d="M9 7C10.6569 7 12 5.65685 12 4C12 2.34315 10.6569 1 9 1C7.34315 1 6 2.34315 6 4C6 5.65685 7.34315 7 9 7Z"
                                                    stroke="white" stroke-width="2" />
                                            </svg>

                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-large font-medium text-gray-light ">Upgrade your account
                                            </h3>
                                            <p class="text-sm text-gray-light">Discover your account's full potential
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex justify-center">
                                        <Link :href="walletActions[1].href"
                                            class="py-2.5 px-5 bg-white border border-gray-darker text-blue  rounded-sm transition-colors ">
                                            {{ walletActions[1].buttonText }}
                                        </Link>
                                    </div>
                                </div>

                                <!-- Create a home page -->
                                <div class=" rounded-md px-6 py-8 bgc-gray-light md:col-span-2">
                                    <div class="flex items-center space-x-2 mb-8">
                                        <div class="bgc-blue p-2 rounded-full flex-shrink-0">
                                            <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M1 4.23077H16M6.35714 4.23077V15M6.35714 9.61538H16M2.07143 1H14.9286C14.9286 1 16 1 16 2.07692V13.9231C16 13.9231 16 15 14.9286 15H2.07143C2.07143 15 1 15 1 13.9231V2.07692C1 2.07692 1 1 2.07143 1Z"
                                                    stroke="white" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-large font-medium text-gray-light ">Create a home page
                                            </h3>
                                            <p class="text-sm text-gray-light">Boost your business growth</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-center">
                                        <Link :href="walletActions[2].href"
                                            class="py-2.5 px-8 bg-white border border-gray-darker text-blue   rounded-sm  transition-colors ">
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
