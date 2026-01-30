<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AccountCard from './AccountCard.vue';
import { asset } from '@/lib/utils';
import { computed } from 'vue';
import { formatCurrency } from '@/utils/currencyFormat';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface Props {
    user?: {
        name?: string;
        email?: string;
        email_verified_at?: string | null;
    };
    adsCount?: number;
    walletBalance?: number;
    walletCurrency?: string;
}

const props = withDefaults(defineProps<Props>(), {
    adsCount: 0,
    walletBalance: 0.0,
    walletCurrency: 'AED',
});

const page = usePage();
const defaultCurrency = computed(() => (page.props as any).defaultCurrency || props.walletCurrency);

const formattedBalance = computed(() => {
    return formatCurrency(props.walletBalance, defaultCurrency.value);
});

const adsCountText = computed(() => {
    if (props.adsCount === 0) {
        return "You don't have any ads posted!";
    }
    return `You have ${props.adsCount} ${props.adsCount === 1 ? 'ad' : 'ads'} posted`;
});
</script>

<template>
    <div class="space-y-2  ">

        <!-- Bylaa Updates Section -->
        <div class=" border border-gray-200 rounded-sm space-y-2 pb-5">
            <h3 class="text-nsmall font-medium text-bgc-light pt-2 px-6 ">Bylaa Updates</h3>

            <!-- Two-Factor Authentication Card -->
            <div class=" ms-6 mr-2 bg-red-50 rounded-sm py-1 border border-red-400 relative px-5">
                <!-- New Badge -->
                <div class="absolute top-7 left-11 bg-red-500 text-white text-[8px] font-medium px-1  rounded">
                    new
                </div>

                <div class="flex items-center space-x-2 py-0.5 ">
                    <!-- Shield Icon -->
                    <div class="h-9 w-9 bg-red-400 rounded-full flex items-center justify-center shrink-0">
                        <svg width="40" height="40" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="44" height="44" rx="22" fill="#FF7262" />
                            <path
                                d="M23.5018 24.29C23.5748 23.464 24.0883 22.805 24.9093 22.689C25.6283 22.5875 26.7323 22.5 28.4043 22.5C30.0763 22.5 31.1803 22.5875 31.8993 22.689C32.7203 22.805 33.2343 23.464 33.3063 24.29C33.3709 25.0249 33.4036 25.7623 33.4043 26.5C33.4043 28.757 32.2128 30.869 30.2063 31.902C29.5358 32.247 28.8813 32.5 28.4043 32.5C27.9273 32.5 27.2728 32.247 26.6023 31.902C24.5953 30.869 23.4043 28.757 23.4043 26.5C23.4043 25.646 23.4498 24.8835 23.5018 24.29Z"
                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M26.6545 26.8835L28.3015 28.75L30.6545 25.25M21.878 21.4135C22.7881 20.9552 23.553 20.2532 24.0874 19.3856C24.6218 18.518 24.9047 17.519 24.9045 16.5C24.9045 13.4625 22.442 11 19.4045 11C16.367 11 13.9045 13.4625 13.9045 16.5C13.9043 17.519 14.1871 18.518 14.7215 19.3856C15.2559 20.2532 16.0209 20.9552 16.931 21.4135C14.4225 22.2815 12.522 24.4325 12.0295 27.073C11.8705 27.926 12.367 28.623 13.228 28.7345C14.2755 28.87 16.133 29 19.4045 29C19.9415 29 20.4415 28.9967 20.9045 28.99"
                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </div>

                    <div class="flex items-center pl-4">
                        <p class="text-small text-bgc-light ">
                            Make your account even more secure!  
                        </p>
                        <Link :href="route('my-account.settings') + '#security'" class="text-light-blue text-small inline-flex items-center">
                           Set up two-factor authentication now
                        </Link>
                    </div>
                </div>
            </div>

        </div>

        <!-- Account Cards Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <AccountCard title="My Wallet" icon="wallet" content="" button-text="Go to My Wallet"
                :button-href="route('my-account.wallet')" :balance="formattedBalance" status="Active" />

            <AccountCard title="My Ads" icon="megaphone" :content="adsCountText" button-text="Go to My Ads"
                :button-href="route('my-account.my-ads')" :count="adsCount" />

            <AccountCard title="Messages" icon="messages" content="No new messages" button-text="Go to messages"
                button-href="/my-account/messages" />

            <AccountCard title="Followers" icon="followers" content="You currently have no followers"
                button-text="View my followers" button-href="/my-account/followers" />
        </div>

        <!-- Purchases Card (Full Width) -->
        <div class="mt-6">
            <AccountCard title="Purchases" icon="purchases" content="You do not have any current purchases"
                button-text="Go to my purchases" button-href="/my-account/purchases" />
        </div>
    </div>
</template>
