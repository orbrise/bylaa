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
    slip_image: string | null;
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
const slipImage = ref<File | null>(null);
const slipImagePreview = ref<string | null>(null);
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
const showImageModal = ref(false);
const selectedImageUrl = ref<string | null>(null);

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
    { id: 'topup-request', label: 'Topup Request' },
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

const handleImageSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        slipImage.value = target.files[0];
        const reader = new FileReader();
        reader.onload = (e) => {
            slipImagePreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(target.files[0]);
    }
};

const closeUploadModal = () => {
    showUploadModal.value = false;
    uploadAmount.value = '';
    slipImage.value = null;
    slipImagePreview.value = null;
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
        if (slipImage.value) {
            formData.append('slip_image', slipImage.value);
        }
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

const openImageModal = (imagePath: string) => {
    selectedImageUrl.value = `/storage/${imagePath}`;
    showImageModal.value = true;
};

const closeImageModal = () => {
    showImageModal.value = false;
    selectedImageUrl.value = null;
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
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slip Image</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <tr v-for="request in topupRequests.data" :key="request.id" class="hover:bg-gray-50">
                                            <td class="px-4 py-2 text-sm font-semibold">{{ formatCurrency(request.amount, currency) }}</td>
                                            <td class="px-4 py-2">
                                                <button v-if="request.slip_image" 
                                                   @click="openImageModal(request.slip_image)"
                                                   class="text-blue-600 hover:text-blue-800 underline text-sm flex items-center gap-1 cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    View Image
                                                </button>
                                                <span v-else class="text-gray-400 text-sm">No image</span>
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
                    <div>
                        <svg width="40" height="40" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink">
                            <rect width="55" height="55" rx="14" fill="#E7E7E7" />
                            <rect x="7.85547" y="5" width="38.5714" height="38.5714" fill="url(#pattern0_1399_1398)" />
                            <defs>
                                <pattern id="pattern0_1399_1398" patternContentUnits="objectBoundingBox" width="1"
                                    height="1">
                                    <use xlink:href="#image0_1399_1398" transform="scale(0.00195312)" />
                                </pattern>
                                <image id="image0_1399_1398" width="512" height="512" preserveAspectRatio="none"
                                    xlink:href="data:image/png;base64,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" />
                            </defs>
                        </svg>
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

                    <!-- Slip Image Upload -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-700 mb-2">
                            <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Payment Slip Image
                        </label>
                        <label class="block cursor-pointer">
                            <div v-if="!slipImagePreview" 
                                class="relative border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-brand-400 hover:bg-brand-50/50 transition-all group">
                                <input
                                    type="file"
                                    accept="image/*"
                                    @change="handleImageSelect"
                                    class="hidden"
                                />
                                <div class="flex flex-col items-center">
                                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 group-hover:bg-brand-100 mb-2 transition-colors">
                                        <svg class="w-6 h-6 text-gray-400 group-hover:text-brand-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                    </div>
                                    <p class="text-xs font-medium text-gray-700 mb-0.5">Click to upload or drag and drop</p>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </div>
                            <div v-else class="relative inline-block">
                                <img :src="slipImagePreview" alt="Slip preview" class="w-[100px] h-[100px] object-cover rounded-lg border-2 border-gray-200" />
                                <button
                                    type="button"
                                    @click.stop="slipImage = null; slipImagePreview = null"
                                    class="absolute top-1 right-1 p-1.5 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors shadow-lg"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                                <div class="mt-1.5 text-center">
                                    <span class="text-xs text-gray-600">{{ slipImage?.name }}</span>
                                </div>
                            </div>
                        </label>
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

    <!-- Image View Modal -->
    <Dialog v-model:open="showImageModal">
        <DialogContent class="w-full max-w-2xl p-0 overflow-hidden bg-white rounded-2xl border-none shadow-2xl">
            <!-- Custom Close Button -->
            <button @click="closeImageModal"
                class="absolute top-3 right-3 z-50 p-2 bg-white rounded-full hover:bg-gray-50 transition-colors shadow-lg">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="11" fill="#FF7D6B" />
                    <path d="M15 9L9 15M9 9L15 15" stroke="white" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>

            <!-- Image Container -->
            <div class="p-4">
                <div class="relative w-full flex items-center justify-center bg-gray-100 rounded-lg overflow-hidden">
                    <img 
                        v-if="selectedImageUrl" 
                        :src="selectedImageUrl" 
                        alt="Payment slip" 
                        class="max-w-full max-h-[70vh] object-contain"
                    />
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
