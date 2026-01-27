<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch, computed, onMounted } from 'vue';
import { useRoute } from '@/composables/useRoute';
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';
import axios from 'axios';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { formatCurrency } from '@/utils/currencyFormat';
import { getTransactionStatusClasses, getTransactionTypeClasses, getTransferRequestStatusClasses } from '@/utils/statusColors';
import { asset } from '@/lib/utils';

const { route } = useRoute();
const { toast } = useSweetAlert();

interface Wallet {
    id: number;
    user_id: number;
    balance: number;
    currency: string;
    status: number;
}

interface WalletTransaction {
    id: number;
    wallet_id: number;
    amount: number;
    debit: number;
    credit: number;
    type: number;
    status: number;
    created_at: string;
}

interface WalletTransferRequest {
    id: number;
    wallet_id: number;
    type: number;
    amount: number;
    payment_method: string | null;
    reference_text: string | null;
    status: number;
    created_at: string;
    updated_at: string;
}

interface Props {
    wallet?: Wallet;
    transactions?: {
        data: WalletTransaction[];
        links: Array<{ label: string; url: string | null; active: boolean }>;
        from: number;
        to: number;
        total: number;
    };
    defaultCurrency: string;
}

const props = withDefaults(defineProps<Props>(), {
    wallet: undefined,
    transactions: undefined,
    defaultCurrency: 'USD',
});

const activeTab = ref('wallet');
const showWalletModal = ref(true);
const walletStep = ref(1);
const showUploadModal = ref(false);
const uploadAmount = ref('');
const paymentMethod = ref<'whatsapp' | 'card'>('whatsapp');
const referenceText = ref('');
const isSubmitting = ref(false);
const transactions = ref(props.transactions);
const topupRequests = ref<{
    data: WalletTransferRequest[];
    links: Array<{ label: string; url: string | null; active: boolean }>;
    from: number;
    to: number;
    total: number;
} | null>(null);

const balance = computed(() => {
    return props.wallet?.balance || 0.0;
});

const currency = computed(() => {
    return props.wallet?.currency || props.defaultCurrency;
});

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
    { id: 'history', label: 'Wallet Transaction History' },
];

const walletActions = [
    {
        id: 'upgrade-ads',
        title: 'Upgrade your ads',
        description: 'Get up to 10x more views',
        icon: 'upgrade-ads',
        buttonText: 'Upgrade your ad',
        href: route('my-account.my-ads'), 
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

const closeUploadModal = () => {
    showUploadModal.value = false;
    uploadAmount.value = '';
    paymentMethod.value = 'whatsapp';
    referenceText.value = '';
};

const submitTopupRequest = async () => {
    if (!uploadAmount.value || parseFloat(uploadAmount.value) <= 0) {
        return;
    }

    isSubmitting.value = true;

    try {
        const formData = new FormData();
        formData.append('amount', uploadAmount.value);
        formData.append('payment_method', paymentMethod.value);
        if (referenceText.value) {
            formData.append('reference_text', referenceText.value);
        }

        const response = await axios.post(route('my-account.wallet.topup-request'), formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });

        if (response.data.success) {
            toast(response.data.message || 'Topup request submitted successfully!', 'success');
            closeUploadModal();
            
            // If WhatsApp, redirect to WhatsApp
            if (response.data.redirect_url) {
                window.open(response.data.redirect_url, '_blank');
            }
            
            // Reload wallet data and topup requests if on that tab
            router.reload({ only: ['wallet'] });
            if (activeTab.value === 'topup-request') {
                loadTopupRequests();
            }
        }
    } catch (err: any) {
        toast(err.response?.data?.message || 'Failed to submit topup request.', 'error');
    } finally {
        isSubmitting.value = false;
    }
};

const loadTransactions = async () => {
    if (activeTab.value === 'history') {
        try {
            const response = await axios.get(route('my-account.wallet.transactions'));
            if (response.data.success) {
                transactions.value = response.data.transactions;
            }
        } catch (err) {
            console.error('Failed to load transactions:', err);
        }
    }
};

const loadTopupRequests = async () => {
    if (activeTab.value === 'topup-request') {
        try {
            const response = await axios.get(route('my-account.wallet.topup-requests'));
            if (response.data.success) {
                topupRequests.value = response.data.requests;
            }
        } catch (err) {
            console.error('Failed to load topup requests:', err);
        }
    }
};

watch(activeTab, (newTab) => {
    if (newTab === 'history' && (!transactions.value || transactions.value.data.length === 0)) {
        loadTransactions();
    } else if (newTab === 'topup-request' && (!topupRequests.value || topupRequests.value.data.length === 0)) {
        loadTopupRequests();
    }
});

// Load data on mount if tab is active
onMounted(() => {
    if (activeTab.value === 'history' && (!transactions.value || transactions.value.data.length === 0)) {
        loadTransactions();
    } else if (activeTab.value === 'topup-request' && (!topupRequests.value || topupRequests.value.data.length === 0)) {
        loadTopupRequests();
    }
});


const getTypeText = (type: number): string => {
    switch (type) {
        case 0:
            return 'General';
        case 1:
            return 'Topup';
        case 2:
            return 'Transfer';
        case 3:
            return 'Withdraw';
            case 4:
            return 'Purchase';            
        default:
            return 'Unknown';
    }
};

const getStatusText = (status: number): string => {
    switch (status) {
        case 0:
            return 'Pending';
        case 1:
            return 'Completed';
        case 2:
            return 'Rejected';
        default:
            return 'Unknown';
    }
};

const getTransferRequestStatusText = (status: number): string => {
    switch (status) {
        case 0:
            return 'Pending';
        case 1:
            return 'Accepted';
        case 2:
            return 'Rejected';
        default:
            return 'Unknown';
    }
};


const formatDate = (date: string): string => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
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
                                'py-1 px-1 text-medium transition-colors border-b-2 outline-none',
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
                                    {{ formatCurrency(balance, currency) }}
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
                                <button @click="showUploadModal = true" class="mb-2 bgc-green text-white rounded-xl px-2 transition-colors hover:bg-green-600">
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
                                            class="py-2.5 px-5 bg-white border border-gray-darker text-blue  rounded-sm transition-colors ">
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
                        <div v-if="transactions && transactions.data && transactions.data.length > 0">
                            <div class="rounded-lg border border-gray-200 bg-white overflow-hidden">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Debit</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Credit</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <tr v-for="transaction in transactions.data" :key="transaction.id" class="hover:bg-gray-50">
                                            <td class="px-4 py-2">
                                                <span :class="[
                                                    'px-2 py-1 text-xs font-medium rounded-full',
                                                    getTransactionTypeClasses(transaction.type)
                                                ]">
                                                    {{ getTypeText(transaction.type) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2 text-sm">{{ formatCurrency(transaction.amount, currency) }}</td>
                                            <td class="px-4 py-2 text-sm text-green-600">{{ transaction.debit > 0 ? formatCurrency(transaction.debit, currency) : '—' }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-600">{{ transaction.credit > 0 ? formatCurrency(transaction.credit, currency) : '—' }}</td>
                                            <td class="px-4 py-2">
                                                <span :class="[
                                                    'px-2 py-1 text-xs font-medium rounded-full',
                                                    getTransactionStatusClasses(transaction.status)
                                                ]">
                                                    {{ getStatusText(transaction.status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2 text-sm text-gray-600">{{ formatDate(transaction.created_at) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- Pagination -->
                                <div v-if="transactions.links && transactions.links.length > 3" class="px-4 py-3 border-t border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm text-gray-500">
                                            Showing {{ transactions.from }} to {{ transactions.to }} of {{ transactions.total }} transactions
                                        </div>
                                        <div class="flex gap-2">
                                            <Link
                                                v-for="link in transactions.links"
                                                :key="link.label"
                                                :href="link.url || '#'"
                                                :class="[
                                                    'px-3 py-2 text-sm rounded-lg',
                                                    link.active
                                                        ? 'bg-brand-500 text-white'
                                                        : 'bg-white text-gray-700 hover:bg-gray-50',
                                                    !link.url && 'opacity-50 cursor-not-allowed'
                                                ]"
                                                v-html="link.label"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center">
                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <p class="text-gray-500 text-lg mb-2">No transaction history</p>
                            <p class="text-gray-400 text-sm">Your wallet transaction history will appear here</p>
                        </div>
                    </div>

                    <!-- Topup Request Tab -->
                    <div v-if="activeTab === 'topup-request'" class="py-8">
                        <div v-if="topupRequests && topupRequests.data && topupRequests.data.length > 0">
                            <div class="rounded-lg border border-gray-200 bg-white overflow-hidden">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment Method</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <tr v-for="request in topupRequests.data" :key="request.id" class="hover:bg-gray-50">
                                            <td class="px-4 py-2 text-sm font-semibold">{{ formatCurrency(request.amount, currency) }}</td>
                                            <td class="px-4 py-2">
                                                <span class="text-sm font-medium text-gray-700 capitalize">
                                                    {{ request.payment_method || 'N/A' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2 text-sm text-gray-600">
                                                {{ request.reference_text || '—' }}
                                            </td>
                                            <td class="px-4 py-2">
                                                <span :class="[
                                                    'px-2 py-1 text-xs font-medium rounded-full',
                                                    getTransferRequestStatusClasses(request.status)
                                                ]">
                                                    {{ getTransferRequestStatusText(request.status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2 text-sm text-gray-600">{{ formatDate(request.created_at) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- Pagination -->
                                <div v-if="topupRequests.links && topupRequests.links.length > 3" class="px-4 py-3 border-t border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm text-gray-500">
                                            Showing {{ topupRequests.from }} to {{ topupRequests.to }} of {{ topupRequests.total }} requests
                                        </div>
                                        <div class="flex gap-2">
                                            <Link
                                                v-for="link in topupRequests.links"
                                                :key="link.label"
                                                :href="link.url || '#'"
                                                :class="[
                                                    'px-3 py-2 text-sm rounded-lg',
                                                    link.active
                                                        ? 'bg-brand-500 text-white'
                                                        : 'bg-white text-gray-700 hover:bg-gray-50',
                                                    !link.url && 'opacity-50 cursor-not-allowed'
                                                ]"
                                                v-html="link.label"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center">
                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-gray-500 text-lg mb-2">No topup requests</p>
                            <p class="text-gray-400 text-sm">Your topup requests will appear here</p>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </WebLayout>

    <!-- Wallet Modal -->
    <Dialog v-model:open="showWalletModal">
        <DialogContent class="w-sm p-0 overflow-hidden bg-white rounded-3xl border-none shadow-2xl">
            <!-- Custom Close Button -->
            <button @click="showWalletModal = false"
                class="absolute top-1 right-2 z-50 p-1 bg-white rounded-full  hover:bg-gray-50 transition-colors group">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="11" fill="#FF7D6B" />
                    <path d="M15 9L9 15M9 9L15 15" stroke="white" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>

            <div class="relative px-8 py-10 flex flex-col items-center text-center">
                <!-- Header -->
                <p class="text-nlarge text-black-light font-medium mb-4">Introducing Bylaa</p>

                <!-- Wallet Logo & Title -->
                <div class="flex items-center space-x-1 mb-4">
                    <div class="rounded-2xl bg-[#E7E7E7] p-2">
                        <img :src="asset('images/wallet icon.png')" alt="Wallet" class="w-10 h-10" />
                    </div>
                    <h2 class="text-4xlarge font-semibold text-blue tracking-tight">Wallet</h2>
                </div>

                <!-- Description -->
                <p v-if="walletStep === 1" class=" mb-5 text-normal text-black-light px-4 leading-normal">
                    A smarter, faster way to get upgrades learn more
                </p>
                <p v-else class=" mb-5 text-normal text-black-light px-4 leading-normal">
                    it's easy to get started
                </p>

                <!-- Learn More Main Button -->
                <button @click="handleStepChange"
                    class="w-60 py-1 border border-black-light rounded-sm text-black-light font-medium text-normal hover:bg-gray-50 transition-colors mb-5">
                    {{ walletStep === 1 ? 'Learn more' : 'Try Wallet now' }}
                </button>

                <!-- Promotional Messages -->
                <div v-if="walletStep === 1"
                    class="space-y-4  text-normal text-start   text-black-light font-medium  border-b-0">
                    <p>activation of upgrades in seconds</p>
                    <p>additional payment options</p>
                    <p>Exclusive features and promotions</p>
                    <p>Take the highest position with Spotlight</p>
                </div>
                <div v-else class="space-y-4 text-start text-black-light font-medium border-b-0">
                    <p>1 Click on "Upload money"</p>
                    <p>2 Choose an amount</p>
                    <p>3 Shop for Bylaa upgrade</p>
                    <p>4 use your Wallet balance to checkout</p>
                    <p>5 Enjoy your upgrades immediately!</p>
                </div>

                <!-- Carousel Indicators -->
                <div class="flex space-x-2 mt-8">
                    <div
                        :class="['rounded-full transition-all duration-300', walletStep === 1 ? 'w-8 h-2.5 bg-gray-300' : 'w-2.5 h-2.5 bg-gray-200']">
                    </div>
                    <div
                        :class="['rounded-full transition-all duration-300', walletStep === 2 ? 'w-8 h-2.5 bg-gray-300' : 'w-2.5 h-2.5 bg-gray-200']">
                    </div>
                </div>
            </div>
        </DialogContent>
    </Dialog>

    <!-- Upload Money Modal -->
    <Dialog v-model:open="showUploadModal">
        <DialogContent class="w-sm p-0 overflow-hidden bg-white rounded-2xl border-none shadow-2xl">
            <!-- Custom Close Button -->
            <button @click="closeUploadModal"
                class="absolute top-3 right-3 z-50 p-1.5 bg-white rounded-full hover:bg-gray-50 transition-colors shadow-sm">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="11" fill="#FF7D6B" />
                    <path d="M15 9L9 15M9 9L15 15" stroke="white" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>

            <!-- Header Section with Gradient -->
            <div class="relative px-6 pt-6 pb-4 bg-gradient-to-br from-brand-500 to-brand-600">
                <div class="flex items-center gap-2.5 mb-1.5">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm">
                        <svg class="w-5 h-5 text-black-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-black-light">Upload Money</h2>
                </div>
                <p class="text-xs text-black-light">Add funds to your wallet by uploading a payment slip</p>
            </div>

            <!-- Form Content -->
            <div class="px-6 py-4">
                <form @submit.prevent="submitTopupRequest" class="space-y-4">
                    <!-- Amount Input -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-700 mb-2">
                            <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Amount <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm font-medium">{{ currency }}</span>
                            </div>
                            <input
                                v-model="uploadAmount"
                                type="number"
                                step="0.01"
                                min="0.01"
                                required
                                placeholder="0.00"
                                class="w-full h-10 pl-16 pr-3 rounded-lg border-2 border-gray-200 bg-gray-50 text-base font-semibold text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/10 transition-all"
                            />
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Minimum amount: {{ formatCurrency(0.01, currency) }}</p>
                    </div>

                    <!-- Payment Method Selection -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-700 mb-3">
                            <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            Payment Method <span class="text-red-500">*</span>
                        </label>
                        <div class="space-y-3">
                            <!-- WhatsApp Option -->
                            <label class="flex items-center gap-3 p-3 rounded-lg border-2 cursor-pointer transition-all"
                                :class="paymentMethod === 'whatsapp' 
                                    ? 'border-brand-500 bg-brand-50' 
                                    : 'border-gray-200 hover:border-gray-300'">
                                <input
                                    type="radio"
                                    v-model="paymentMethod"
                                    value="whatsapp"
                                    class="w-4 h-4 text-brand-500 focus:ring-brand-500"
                                />
                                <div class="flex items-center gap-2 flex-1">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                    </svg>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-800">WhatsApp</p>
                                        <p class="text-xs text-gray-500">Contact us via WhatsApp to complete payment</p>
                                    </div>
                                </div>
                            </label>

                            <!-- Card Option -->
                            <label class="flex items-center gap-3 p-3 rounded-lg border-2 cursor-pointer transition-all"
                                :class="paymentMethod === 'card' 
                                    ? 'border-brand-500 bg-brand-50' 
                                    : 'border-gray-200 hover:border-gray-300'">
                                <input
                                    type="radio"
                                    v-model="paymentMethod"
                                    value="card"
                                    class="w-4 h-4 text-brand-500 focus:ring-brand-500"
                                />
                                <div class="flex items-center gap-2 flex-1">
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-800">Card Payment</p>
                                        <p class="text-xs text-gray-500">Card payment methods will be added later</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Reference Text -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-700 mb-2">
                            <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                            </svg>
                            Reference <span class="text-xs font-normal text-gray-500">(Optional)</span>
                        </label>
                        <textarea
                            v-model="referenceText"
                            rows="2"
                            placeholder="Add any reference number or note about this payment..."
                            class="w-full rounded-lg border-2 border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/10 transition-all resize-none"
                        ></textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2 pt-1">
                        <button
                            type="button"
                            @click="closeUploadModal"
                            class="flex-1 px-4 py-2 text-sm font-semibold text-gray-700 bg-white border-2 border-gray-300 rounded-lg hover:bg-gray-50 hover:border-gray-400 transition-all"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="isSubmitting || !uploadAmount || parseFloat(uploadAmount) <= 0"
                            class="flex-1 px-4 py-2 text-sm font-semibold text-green-400 border-2 border-green-400 bg-gradient-to-r from-brand-500 to-brand-600 rounded-lg hover:from-brand-600 hover:to-brand-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-md hover:shadow-lg disabled:shadow-none flex items-center justify-center gap-2"
                        >
                            <svg v-if="isSubmitting" class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>{{ isSubmitting ? 'Submitting...' : 'Submit Request' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </DialogContent>
    </Dialog>

</template>
