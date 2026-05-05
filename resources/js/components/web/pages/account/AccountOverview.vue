<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AccountCard from './AccountCard.vue';
import { asset } from '@/lib/utils';
import { computed, ref, onMounted, onUnmounted } from 'vue';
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
    messagesCount?: number;
    followersCount?: number;
    purchasesCount?: number;
}

const props = withDefaults(defineProps<Props>(), {
    adsCount: 0,
    walletBalance: 0.0,
    walletCurrency: 'AED',
    messagesCount: 0,
    followersCount: 0,
    purchasesCount: 0,
});

const page = usePage();
const defaultCurrency = computed(() => (page.props as any).defaultCurrency || props.walletCurrency);
const messagesCount = computed(() => Number(props.messagesCount ?? (page.props as any).messages_count ?? 0));
const followersCount = computed(() => Number(props.followersCount ?? (page.props as any).followers_count ?? 0));
const purchasesCount = computed(() => Number(props.purchasesCount ?? 0));

const formattedBalance = computed(() => {
    return formatCurrency(props.walletBalance, defaultCurrency.value);
});

const adsCountText = computed(() => {
    if (props.adsCount === 0) {
        return "You don't have any ads posted!";
    }
    return `You have ${props.adsCount} ${props.adsCount === 1 ? 'ad' : 'ads'} posted`;
});

const updates = [

    {
        id: 1,
        type: 'security',
        text: 'Make your account even more secure!',
        linkText: 'Set up two-factor authentication now',
        link: route('my-account.settings') + '#security',
        icon: 'shield',
        badge: 'new'
    },
    {
        id: 2,
        type: 'profile',
        text: 'Your profile is still missing some details',
        linkText: 'Add them now.',
        link: route('my-account.settings') + '#security',
        icon: 'shield',
        badge: ''
    },
    {
        id: 3,
        type: 'safety',
        text: 'Buy, sell interact safely on Bylaa',
        linkText: 'Read our Safety Tips.',
        link: '#', // Assuming a route or link exists
        icon: 'safety',
        badge: ''
    },
    {
        id: 4,
        type: 'notification',
        text: 'We’ll notify your followers via email and push notification when you post a new ad.',
        linkText: '',
        link: '#',
        icon: 'verify',
        badge: ''
    },
    {
        id: 5,
        type: 'updates',
        text: 'Discover the my updates section: Your new followers, views messages, Bylaa updates & more!',
        linkText: '',
        link: '#',
        icon: 'smartphone',
        badge: ''
    }
];

const currentIndex = ref(0);
let timer: any = null;

const startTimer = () => {
    timer = setInterval(() => {
        currentIndex.value = (currentIndex.value + 1) % updates.length;
    }, 5000);
};

onMounted(() => {
    startTimer();
});

onUnmounted(() => {
    if (timer) clearInterval(timer);
});

const setCurrentIndex = (index: number) => {
    currentIndex.value = index;
    if (timer) clearInterval(timer);
    startTimer();
};
</script>

<template>
    <div class="space-y-2 mb-16 md:mb-0 ">

        <!-- Bylaa Updates Slider -->
        <div class="border border-gray-lightest rounded-sm space-y-2 pb-3">
            <h3 class="text-nsmall xxl:text-nlarge text-bgc-light pt-3 px-2 md:px-6">Bylaa Updates</h3>

            <div class="px-2 md:px-6 relative">
                <!-- Slider Content -->
                <div class="relative overflow-hidden min-h-[64px]">
                    <div v-for="(update, index) in updates" :key="update.id" v-show="currentIndex === index"
                        class="flex items-center gap-2 p-2 rounded-sm border transition-all duration-500" :class="[
                            update.type === 'security' ? 'border-orange bg-[#FF7262]/10' :
                                update.type === 'profile' ? 'border-light-purple bg-[#7B7BFF]/10 ' :
                                    update.type === 'safety' ? 'border-light-green bg-[#3AB887]/10' :
                                        update.type === 'notification' ? 'border-maroon bg-[#D7257D]/10' :
                                            'border-light-yellow bg-[#FEA71A]/10'
                        ]">

                        <!-- Icon Container -->
                        <div class="p-2 flex items-center justify-center  rounded-full" :class="[
                            update.type === 'security' ? 'bgc-orange' :
                                update.type === 'profile' ? 'bgc-light-purple' :
                                    update.type === 'safety' ? 'bgc-light-green' :
                                        update.type === 'notification' ? 'bgc-maroon' :
                                            'bgc-light-yellow'
                        ]">

                            <!-- Security Icon -->
                            <svg v-if="update.type === 'security'" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12.5018 14.29C12.5748 13.464 13.0883 12.805 13.9093 12.689C14.6283 12.5875 15.7323 12.5 17.4043 12.5C19.0763 12.5 20.1803 12.5875 20.8993 12.689C21.7203 12.805 22.2343 13.464 22.3063 14.29C22.3709 15.0249 22.4036 15.7623 22.4043 16.5C22.4043 18.757 21.2128 20.869 19.2063 21.902C18.5358 22.247 17.8813 22.5 17.4043 22.5C16.9273 22.5 16.2728 22.247 15.6023 21.902C13.5953 20.869 12.4043 18.757 12.4043 16.5C12.4043 15.646 12.4498 14.8835 12.5018 14.29Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M15.6545 16.8835L17.3015 18.75L19.6545 15.25M10.878 11.4135C11.7881 10.9552 12.553 10.2532 13.0874 9.38556C13.6218 8.51797 13.9047 7.51897 13.9045 6.5C13.9045 3.4625 11.442 1 8.40447 1C5.36697 1 2.90447 3.4625 2.90447 6.5C2.90427 7.51897 3.18714 8.51797 3.72154 9.38556C4.25594 10.2532 5.02086 10.9552 5.93097 11.4135C3.42247 12.2815 1.52197 14.4325 1.02947 17.073C0.870467 17.926 1.36697 18.623 2.22797 18.7345C3.27547 18.87 5.13297 19 8.40447 19C8.94147 19 9.44147 18.9967 9.90447 18.99"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>


                            <!-- Profile Icon  -->
                            <svg v-else-if="update.type === 'profile'" width="15" height="15" viewBox="0 0 18 18"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M8.9987 9.88802C10.4715 9.88802 11.6654 8.69411 11.6654 7.22135C11.6654 5.74859 10.4715 4.55469 8.9987 4.55469C7.52594 4.55469 6.33203 5.74859 6.33203 7.22135C6.33203 8.69411 7.52594 9.88802 8.9987 9.88802Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M13.4436 13.4442C13.4436 11.4798 11.4534 9.88867 8.99913 9.88867C6.54491 9.88867 4.55469 11.4798 4.55469 13.4442"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M14.3333 1H3.66667C2.19391 1 1 2.19391 1 3.66667V14.3333C1 15.8061 2.19391 17 3.66667 17H14.3333C15.8061 17 17 15.8061 17 14.3333V3.66667C17 2.19391 15.8061 1 14.3333 1Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            <!-- Safety Icon -->
                            <svg v-else-if="update.type === 'safety'" width="15" height="15" viewBox="0 0 22 24"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M1 3.8908L10.9049 1L20.8 3.8908V9.8187C20.8 16.0491 16.8125 21.0305 10.9016 23C4.98915 21.031 1 16.048 1 9.81595V3.8908Z"
                                    stroke="white" stroke-width="2" stroke-linejoin="round" />
                                <path
                                    d="M10.9004 11.4502C12.4192 11.4502 13.6504 10.219 13.6504 8.7002C13.6504 7.18141 12.4192 5.9502 10.9004 5.9502C9.38161 5.9502 8.15039 7.18141 8.15039 8.7002C8.15039 10.219 9.38161 11.4502 10.9004 11.4502Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M15.3 15.8502C15.3 14.6832 14.8364 13.5641 14.0113 12.7389C13.1861 11.9138 12.067 11.4502 10.9 11.4502C9.73305 11.4502 8.61389 11.9138 7.78873 12.7389C6.96357 13.5641 6.5 14.6832 6.5 15.8502"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            <!-- Notification Icon -->

                            <svg v-else-if="update.type === 'notification'" width="15" height="15" viewBox="0 0 20 24"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M17.7778 17.1429V11.2C17.2222 11.3143 16.6667 11.4286 16.1111 11.4286H15.5556V18.2857H4.44444V10.2857C4.44444 7.08571 6.88889 4.57143 10 4.57143C10.1111 3.08571 10.7778 1.82857 11.6667 0.8C11.3333 0.342857 10.6667 0 10 0C8.77778 0 7.77778 1.02857 7.77778 2.28571V2.62857C4.44444 3.65714 2.22222 6.74286 2.22222 10.2857V17.1429L0 19.4286V20.5714H20V19.4286L17.7778 17.1429ZM7.77778 21.7143C7.77778 22.9714 8.77778 24 10 24C11.2222 24 12.2222 22.9714 12.2222 21.7143H7.77778ZM20 5.14286C20 7.31429 18.2222 9.14286 16.1111 9.14286C14 9.14286 12.2222 7.31429 12.2222 5.14286C12.2222 2.97143 14 1.14286 16.1111 1.14286C18.2222 1.14286 20 2.97143 20 5.14286Z"
                                    fill="white" />
                            </svg>

                            <!-- Updates Icon -->
                            <svg v-else width="17" height="17" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_678_2071" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0"
                                    y="0" width="24" height="24">
                                    <path d="M23 1V23H1V1H23Z" fill="white" stroke="white" stroke-width="2" />
                                </mask>
                                <g mask="url(#mask0_678_2071)">
                                    <path
                                        d="M13.5011 9.75H10.5011V12M10.5011 12H12.9011M10.5011 12V14.25H13.5011M5.25113 15V9M8.25113 9V15M6.00113 9C6.00113 9.75 7.50113 14.25 7.50113 15M15.0011 9V14.25M15.0011 14.25V15M15.0011 14.25C15.0011 12.8625 15.9806 11.484 16.7306 11.484C17.4806 11.484 18.7511 12.8625 18.7511 14.25M18.7511 14.25V9M18.7511 14.25V15M12.0011 1.5L14.8556 3.2115L18.1721 3.5055L19.4771 6.5685L21.9866 8.7555L21.2411 12L21.9866 15.2445L19.4756 17.4315L18.1721 20.4945L14.8571 20.787L12.0011 22.5L9.14513 20.787L5.83012 20.4945L4.52512 17.4315L2.01562 15.2445L2.76112 12L2.01562 8.7555L4.52512 6.5685L5.83012 3.5055L9.14513 3.2115L12.0011 1.5Z"
                                        stroke="white" stroke-width="1.5" />
                                </g>
                            </svg>



                        </div>

                        <!-- Text & Link -->
                        <div class="flex flex-wrap items-center text-small ">
                            <span class="text-bgc-light mr-1 text-small xxl:text-normal ">{{ update.text }}</span>
                            <Link v-if="update.link.startsWith('/') || update.link.includes('http')" :href="update.link"
                                class="text-light-blue text-small xxl:text-nsmall hover:underline">
                                {{ update.linkText }}
                            </Link>
                            <a v-else :href="update.link" class="text-light-blue text-small xxl:text-nsmall hover:underline">
                                {{ update.linkText }}
                            </a>
                        </div>

                        <!-- Badge -->
                        <div v-if="update.badge"
                            class="absolute top-2 left-6 bg-red-500 text-white text-[7px] font-medium px-1 rounded uppercase">
                            {{ update.badge }}
                        </div>
                    </div>
                </div>

                <!-- Slider Dots -->
                <div class="flex justify-center space-x-1.5 mt-2">
                    <button v-for="(_, index) in updates" :key="index" @click="setCurrentIndex(index)"
                        class="h-1.5 transition-all duration-300 rounded-full" :class="[
                            currentIndex === index ? 'w-4 bgc-blue' : 'w-1.5 bg-gray-300'
                        ]" :aria-label="'Go to slide ' + (index + 1)">
                    </button>
                </div>
            </div>
        </div>

        <!-- Account Cards Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 ">
            <AccountCard  title="My Wallet" icon="wallet" content="" button-text="Go to My Wallet"
                :button-href="route('my-account.wallet')" :balance="formattedBalance" status="Active" />

            <AccountCard title="My Ads" icon="megaphone" :content="adsCountText" button-text="Go to My Ads"
                :button-href="route('my-account.my-ads')" :count="adsCount" />

            <AccountCard title="Messages" icon="messages" content="" button-text="Go to messages"
                :button-href="route('my-account.messages')" :count="messagesCount" />

            <AccountCard title="Followers" icon="followers" content=""
                button-text="View my followers" :button-href="route('my-account.following')" :count="followersCount" />
        </div>

        <!-- Purchases Card (Full Width) -->
        <div class="mt-3">
            <AccountCard title="Purchases" icon="purchases" content=""
                button-text="Go to my purchases" :button-href="route('my-account.my-purchase')" :count="purchasesCount" />
        </div>
    </div>
</template>
