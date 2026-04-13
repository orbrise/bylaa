<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { ref } from 'vue';
import AccountUpdatesModal from './AccountUpdatesModal.vue';

// import AccountUpdatesModal from './AccountUpdatesModal.vue';



const props = withDefaults(defineProps<{ showLogout?: boolean }>(), { showLogout: false });
const page = usePage();
const { route } = useRoute();
const currentPath = computed(() => page.url);
const showAccountUpdatesModal = ref(false);



const menuItems = [
    {
        title: 'My Account',
        href: route('my-account'),
        icon: 'World',
        badge: true,
    },
    {
        title: 'Upgrade Account',
        href: route('my-account.upgrade'),
        icon: 'upgrade',
        badge: true,
    },
    {
        title: 'My Ads',
        href: route('my-account.my-ads'),
        icon: 'myadds',
        badge: true,
    },
    {
        title: 'My Wallet',
        href: route('my-account.wallet'),
        icon: 'wallet',
        badge: true,
    },
    {
        title: 'Messages',
        href: route('my-account.messages'),
        icon: 'messages',
        badge: true,
    },
    {
        title: 'Favourite Ads',
        href: route('my-account.favorites'),
        icon: 'star',
        badge: true,
    },
    {
        title: 'Reviews',
        href: route('my-account.reviews'),
        icon: 'reviews',
        badge: true,
    },
    {
        title: 'Followers',
        href: route('my-account.following'),
        icon: 'followers',
        badge: true,
    },

    {
        title: 'Notification Centre',
        href: route('my-account.notifications'),
        icon: 'bell',
        badge: true,
    },
    {
        title: 'Settings',
        href: route('my-account.settings'),
        icon: 'settings',
        badge: true,
    },
];

const isActive = (href: string) => {
    const path = currentPath.value;

    // Normalize paths (remove trailing slashes for comparison)
    const normalizedPath = path.replace(/\/$/, '') || '/';
    const normalizedHref = href.replace(/\/$/, '') || '/';

    // Exact match for root my-account page - only match exactly
    if (normalizedHref === '/my-account') {
        return normalizedPath === '/my-account';
    }

    // For all other paths, check exact match
    if (normalizedPath === normalizedHref) {
        return true;
    }

    // For child paths (e.g., /my-account/wishlist), check if current path starts with href + '/'
    // This ensures /my-account doesn't match /my-account/wishlist
    if (normalizedPath.startsWith(normalizedHref + '/')) {
        return true;
    }

    return false;
};
// Sidebar counts from AccountService (shared on all my-account pages via HandleInertiaRequests)
const adsCount = computed(() => (page.props.ads_count ?? (page.props.pagination as any)?.total ?? 0));
const walletBalance = computed(() => page.props.wallet_balance ?? 0);
const walletCurrency = computed(() => page.props.wallet_currency ?? '');
const messagesCount = computed(() => page.props.messages_count ?? 0);
const followersCount = computed(() => page.props.followers_count ?? 0);
const favoritesCount = computed(() => page.props.favorites_count ?? 0);
const unreadNotificationCount = computed(() => {
    const n = Number((page.props as any).unreadNotificationCount ?? 0);
    return Number.isFinite(n) ? Math.max(0, Math.floor(n)) : 0;
});


const formattedWalletBalance = computed(() => {
    const b = walletBalance.value;
    const n = typeof b === 'number' ? b : parseFloat(String(b));
    if (Number.isNaN(n)) return '0';
    return n.toLocaleString('en', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
});



</script>


<template>
    <div class="bg-white rounded-lg  md:border border-graylightest overflow-hidden">
        <nav class="pt-1 md:pt-2 h-[446px]">
            <template v-for="item in menuItems" :key="item.href">
                <Link
                    :href="item.href"
                    class="w-full flex gap-2 items-center transition-colors justify-between  md:px-4 py-1.5 md:py-2 text-left group hover:text-orange cursor-pointer"
                    :class="isActive(item.href)
                        ? 'text-orange'
                        : 'text-black-light'
                        ">
                    <!-- Badge (Active Indicator) -->
                    <svg v-if="item.badge && isActive(item.href)" width="13" height="13" viewBox="0 0 14 15" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M0 15L5.22388 7.5L0 0H2.5597L7.78358 7.5L2.5597 15H0ZM6.21642 15L11.4403 7.5L6.21642 0H8.77612L14 7.5L8.77612 15H6.21642Z"
                            fill="#FF7262" />
                    </svg>
                    <div class="flex items-center space-x-2 flex-1">
                        <!-- Grid Icon -->
                        <svg v-if="item.icon === 'World'" class="transition-colors" width="20" height="20"
                            viewBox="9 10 19 15" fill="none" xmlns="http://www.w3.org/2000/svg">

                            <path
                                d="M12.6953 17.7499C12.6953 19.0907 13.2279 20.3766 14.1761 21.3247C15.1242 22.2728 16.4101 22.8054 17.7509 22.8054C19.0917 22.8054 20.3776 22.2728 21.3257 21.3247C22.2738 20.3766 22.8064 19.0907 22.8064 17.7499C22.8064 16.4091 22.2738 15.1232 21.3257 14.1751C20.3776 13.227 19.0917 12.6943 17.7509 12.6943C16.4101 12.6943 15.1242 13.227 14.1761 14.1751C13.2279 15.1232 12.6953 16.4091 12.6953 17.7499Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M12.6944 17.75H22.8056M17.75 12.6944C20.2778 16.0648 20.2778 19.4352 17.75 22.8056C15.2222 19.4352 15.2222 16.0648 17.75 12.6944ZM17.1667 9.58333C17.1667 9.73804 17.2281 9.88642 17.3375 9.99581C17.4469 10.1052 17.5953 10.1667 17.75 10.1667C17.9047 10.1667 18.0531 10.1052 18.1625 9.99581C18.2719 9.88642 18.3333 9.73804 18.3333 9.58333C18.3333 9.42862 18.2719 9.28025 18.1625 9.17085C18.0531 9.06146 17.9047 9 17.75 9C17.5953 9 17.4469 9.06146 17.3375 9.17085C17.2281 9.28025 17.1667 9.42862 17.1667 9.58333ZM22.9417 11.975C22.9417 12.1297 23.0031 12.2781 23.1125 12.3875C23.2219 12.4969 23.3703 12.5583 23.525 12.5583C23.6797 12.5583 23.8281 12.4969 23.9375 12.3875C24.0469 12.2781 24.1083 12.1297 24.1083 11.975C24.1083 11.8203 24.0469 11.6719 23.9375 11.5625C23.8281 11.4531 23.6797 11.3917 23.525 11.3917C23.3703 11.3917 23.2219 11.4531 23.1125 11.5625C23.0031 11.6719 22.9417 11.8203 22.9417 11.975ZM25.3333 17.75C25.3333 17.9047 25.3948 18.0531 25.5042 18.1625C25.6136 18.2719 25.762 18.3333 25.9167 18.3333C26.0714 18.3333 26.2198 18.2719 26.3291 18.1625C26.4385 18.0531 26.5 17.9047 26.5 17.75C26.5 17.5953 26.4385 17.4469 26.3291 17.3375C26.2198 17.2281 26.0714 17.1667 25.9167 17.1667C25.762 17.1667 25.6136 17.2281 25.5042 17.3375C25.3948 17.4469 25.3333 17.5953 25.3333 17.75ZM22.9417 23.525C22.9417 23.6797 23.0031 23.8281 23.1125 23.9375C23.2219 24.0469 23.3703 24.1083 23.525 24.1083C23.6797 24.1083 23.8281 24.0469 23.9375 23.9375C24.0469 23.8281 24.1083 23.6797 24.1083 23.525C24.1083 23.3703 24.0469 23.2219 23.9375 23.1125C23.8281 23.0031 23.6797 22.9417 23.525 22.9417C23.3703 22.9417 23.2219 23.0031 23.1125 23.1125C23.0031 23.2219 22.9417 23.3703 22.9417 23.525ZM17.1667 25.9167C17.1667 26.0714 17.2281 26.2198 17.3375 26.3291C17.4469 26.4385 17.5953 26.5 17.75 26.5C17.9047 26.5 18.0531 26.4385 18.1625 26.3291C18.2719 26.2198 18.3333 26.0714 18.3333 25.9167C18.3333 25.762 18.2719 25.6136 18.1625 25.5042C18.0531 25.3948 17.9047 25.3333 17.75 25.3333C17.5953 25.3333 17.4469 25.3948 17.3375 25.5042C17.2281 25.6136 17.1667 25.762 17.1667 25.9167ZM11.3917 23.525C11.3917 23.6797 11.4531 23.8281 11.5625 23.9375C11.6719 24.0469 11.8203 24.1083 11.975 24.1083C12.1297 24.1083 12.2781 24.0469 12.3875 23.9375C12.4969 23.8281 12.5583 23.6797 12.5583 23.525C12.5583 23.3703 12.4969 23.2219 12.3875 23.1125C12.2781 23.0031 12.1297 22.9417 11.975 22.9417C11.8203 22.9417 11.6719 23.0031 11.5625 23.1125C11.4531 23.2219 11.3917 23.3703 11.3917 23.525ZM9 17.75C9 17.9047 9.06146 18.0531 9.17085 18.1625C9.28025 18.2719 9.42862 18.3333 9.58333 18.3333C9.73804 18.3333 9.88642 18.2719 9.99581 18.1625C10.1052 18.0531 10.1667 17.9047 10.1667 17.75C10.1667 17.5953 10.1052 17.4469 9.99581 17.3375C9.88642 17.2281 9.73804 17.1667 9.58333 17.1667C9.42862 17.1667 9.28025 17.2281 9.17085 17.3375C9.06146 17.4469 9 17.5953 9 17.75ZM11.3917 11.975C11.3917 12.1297 11.4531 12.2781 11.5625 12.3875C11.6719 12.4969 11.8203 12.5583 11.975 12.5583C12.1297 12.5583 12.2781 12.4969 12.3875 12.3875C12.4969 12.2781 12.5583 12.1297 12.5583 11.975C12.5583 11.8203 12.4969 11.6719 12.3875 11.5625C12.2781 11.4531 12.1297 11.3917 11.975 11.3917C11.8203 11.3917 11.6719 11.4531 11.5625 11.5625C11.4531 11.6719 11.3917 11.8203 11.3917 11.975Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>

                        <!-- Upgrade Icon -->
                        <svg v-else-if="item.icon === 'upgrade'" class="transition-colors" width="20" height="20"
                            viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9 0L11.0206 6.21885H17.5595L12.2694 10.0623L14.2901 16.2812L9 12.4377L3.70993 16.2812L5.73056 10.0623L0.440491 6.21885H6.97937L9 0Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                fill="none" />
                        </svg>

                        <!-- Megaphone Icon -->
                        <svg v-else-if="item.icon === 'myadds'" class="transition-colors" width="20" height="20"
                            viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.48625 5.0931C7.55276 5.0931 6.75364 5.42557 6.08888 6.0905C5.42413 6.75544 5.09175 7.55477 5.09175 8.48851C5.09175 9.12514 5.25101 9.71227 5.56952 10.2499C5.88804 10.7875 6.32989 11.2048 6.89507 11.5019C7.12137 11.6151 7.28063 11.7812 7.37285 12.0002C7.46507 12.2192 7.46139 12.4422 7.36182 12.6691C7.26281 12.8672 7.1143 13.0157 6.91629 13.1147C6.71828 13.2138 6.52027 13.2138 6.32225 13.1147C5.4312 12.6903 4.72062 12.0608 4.19051 11.226C3.6604 10.3913 3.39506 9.47883 3.3945 8.48851C3.3945 7.07375 3.88953 5.87122 4.87959 4.88089C5.86965 3.89057 7.07187 3.3954 8.48625 3.3954C9.49045 3.3954 10.4135 3.66081 11.2553 4.19162C12.0971 4.72244 12.7229 5.44736 13.1325 6.36638C13.2173 6.56444 13.2139 6.76251 13.1223 6.96057C13.0306 7.15864 12.8855 7.30011 12.6869 7.385C12.4606 7.48403 12.2343 7.48403 12.008 7.385C11.7817 7.28597 11.612 7.12327 11.4989 6.89691C11.2018 6.33101 10.7846 5.88904 10.2471 5.57101C9.70968 5.25297 9.12271 5.09367 8.48625 5.0931ZM8.48625 1.6977C6.59098 1.6977 4.98567 2.35556 3.6703 3.67128C2.35493 4.987 1.69725 6.59274 1.69725 8.48851C1.69725 10.2711 2.28421 11.799 3.45815 13.0723C4.63208 14.3456 6.10302 15.0671 7.87099 15.2369C8.11144 15.2652 8.31991 15.3713 8.49643 15.5552C8.67294 15.7391 8.75441 15.9513 8.74083 16.1918C8.72725 16.4323 8.63871 16.6304 8.47521 16.786C8.31171 16.9416 8.1103 17.0124 7.87099 16.9982C6.76778 16.9275 5.73868 16.6516 4.7837 16.1706C3.82871 15.6896 2.99423 15.0634 2.28025 14.2921C1.56628 13.5208 1.0076 12.6366 0.604222 11.6394C0.200842 10.6423 -0.000564561 9.59201 1.18855e-06 8.48851C1.18855e-06 7.31426 0.222907 6.21076 0.668717 5.17799C1.11453 4.14522 1.71903 3.24685 2.48223 2.48289C3.24542 1.71892 4.14355 1.11426 5.17661 0.668894C6.20967 0.223531 7.31288 0.0005659 8.48625 0C10.7068 0 12.6411 0.756892 14.2891 2.27068C15.9372 3.78446 16.8387 5.65193 16.9937 7.87309C17.022 8.09945 16.955 8.29412 16.7926 8.4571C16.6302 8.62008 16.4285 8.70836 16.1875 8.72194C15.9465 8.73552 15.731 8.65771 15.5409 8.48851C15.3508 8.3193 15.241 8.11416 15.2116 7.87309C14.9994 6.17539 14.2606 4.72187 12.995 3.51254C11.7294 2.30321 10.2265 1.69827 8.48625 1.6977ZM14.8934 16.5526L12.0929 13.7726L11.4564 15.7037C11.3857 15.9018 11.2513 15.9974 11.0533 15.9906C10.8553 15.9839 10.721 15.8811 10.6502 15.6825L8.71962 9.25247C8.66304 9.09685 8.6984 8.95537 8.82569 8.82805C8.95299 8.70072 9.09443 8.66535 9.25001 8.72194L15.6783 10.6531C15.8764 10.7238 15.979 10.8582 15.9864 11.0563C15.9937 11.2543 15.8981 11.3887 15.6996 11.4595L13.7689 12.0961L16.5694 14.8973C16.8098 15.1378 16.9301 15.4137 16.9301 15.725C16.9301 16.0362 16.8098 16.3121 16.5694 16.5526C16.3289 16.7931 16.0498 16.9133 15.7318 16.9133C15.4138 16.9133 15.1344 16.7931 14.8934 16.5526Z"
                                fill="currentColor" />
                        </svg>


                        <!-- Wallet Icon -->
                        <svg v-else-if="item.icon === 'wallet'" class="transition-colors" width="20" height="20"
                            viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M11 1H7C4.17156 1 2.75733 1 1.87911 1.89244C1.00089 2.78489 1 4.22133 1 7.09511V9.12711C1 12 1 13.4373 1.87911 14.3298C2.75733 15.2222 4.17156 15.2222 7 15.2222H11C13.8284 15.2222 15.2427 15.2222 16.1218 14.3298C17.0009 13.4373 17 12.0009 17 9.12711V7.09511C17 4.22222 17 2.78489 16.1218 1.89244C15.2427 1 13.8284 1 11 1Z"
                                stroke="currentColor" stroke-width="2" />
                            <path d="M4.55469 4.55566H7.22135" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" />
                            <path
                                d="M15.2216 11.6669H13.4438C12.6056 11.6669 12.1869 11.6669 11.9265 11.4064C11.666 11.146 11.666 10.7273 11.666 9.88911C11.666 9.05088 11.666 8.63222 11.9265 8.37177C12.1869 8.11133 12.6056 8.11133 13.4438 8.11133H15.2216C16.0598 8.11133 16.4785 8.11133 16.7389 8.37177C16.9993 8.63222 16.9993 9.05088 16.9993 9.88911C16.9993 10.7273 16.9993 11.146 16.7389 11.4064C16.4785 11.6669 16.0598 11.6669 15.2216 11.6669Z"
                                stroke="currentColor" stroke-width="2" />
                        </svg>

                        <!-- Messages Icon -->
                        <svg v-else-if="item.icon === 'messages'" class="transition-colors" width="20" height="20"
                            viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M5.44444 5.41176H12.5556M5.44444 8.94118H10.7778M14.3333 1C15.0406 1 15.7189 1.27889 16.219 1.77531C16.719 2.27173 17 2.94502 17 3.64706V10.7059C17 11.4079 16.719 12.0812 16.219 12.5776C15.7189 13.0741 15.0406 13.3529 14.3333 13.3529H9.88889L5.44444 16V13.3529H3.66667C2.95942 13.3529 2.28115 13.0741 1.78105 12.5776C1.28095 12.0812 1 11.4079 1 10.7059V3.64706C1 2.94502 1.28095 2.27173 1.78105 1.77531C2.28115 1.27889 2.95942 1 3.66667 1H14.3333Z"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                        <!-- Star Icon -->
                        <svg v-else-if="item.icon === 'star'" class="transition-colors" width="20" height="20"
                            viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9.50596 14.2664L4.2524 17L5.25596 11.2101L1 7.11004L6.87322 6.26763L9.5 1L12.1268 6.26763L18 7.11004L13.744 11.2101L14.7476 17L9.50596 14.2664Z"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>


                        <!-- Reviews Icon -->
                        <svg v-else-if="item.icon === 'reviews'" class="transition-colors" width="20" height="20"
                            viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M2 18C0.89543 18 0 17.1046 0 16V2C0 0.89543 0.895431 0 2 0H16C17.1046 0 18 0.895431 18 2V16C18 17.1046 17.1046 18 16 18H2ZM1.125 14.875C1.125 15.9796 2.02043 16.875 3.125 16.875H14.875C15.9796 16.875 16.875 15.9796 16.875 14.875V5.375C16.875 4.27043 15.9796 3.375 14.875 3.375H3.125C2.02043 3.375 1.125 4.27043 1.125 5.375V14.875ZM9 13.5C7.77975 13.5 6.68025 13.1873 5.7015 12.5618C5.01835 12.1257 4.45176 11.5983 4.00172 10.9795C3.63119 10.4701 3.63119 9.77993 4.00172 9.27048C4.45176 8.65173 5.01835 8.12431 5.7015 7.68825C6.68025 7.06275 7.77975 6.75 9 6.75C10.2203 6.75 11.3197 7.06275 12.2985 7.68825C12.9814 8.12469 13.5479 8.65205 13.9978 9.27033C14.3686 9.77983 14.3687 10.4702 13.9981 10.9798C13.5481 11.5984 12.9815 12.1258 12.2985 12.5618C11.3197 13.1873 10.2203 13.5 9 13.5ZM9 12.5044C9.89175 12.5044 10.722 12.2959 11.4907 11.8789C11.8545 11.6816 12.1915 11.4468 12.5018 11.1745C13.1375 10.6166 13.1372 9.63364 12.5015 9.07582C12.1912 8.8036 11.8543 8.5687 11.4907 8.37113C10.722 7.95337 9.89175 7.74488 9 7.74563C8.10825 7.74638 7.278 7.95487 6.50925 8.37113C6.14509 8.56831 5.80777 8.80327 5.49729 9.07602C4.86254 9.63364 4.86349 10.6156 5.49839 11.1731C5.80897 11.4458 6.1463 11.681 6.51037 11.8789C7.27912 12.2966 8.10938 12.5055 9.00113 12.5055M9.00675 11.3805C9.35625 11.3805 9.65175 11.2579 9.89325 11.0126C10.1355 10.7674 10.2566 10.47 10.2566 10.1205C10.2566 9.77025 10.134 9.474 9.88875 9.23175C9.6435 8.991 9.34612 8.87063 8.99662 8.87063C8.64637 8.87063 8.35012 8.99288 8.10787 9.23738C7.86712 9.48263 7.74675 9.78 7.74675 10.1295C7.74675 10.4797 7.869 10.776 8.1135 11.0182C8.35875 11.2597 8.65725 11.3805 9.00675 11.3805Z"
                                fill="currentColor" />
                        </svg>

                        <!-- Followers Icon -->
                        <svg v-else-if="item.icon === 'followers'" class="transition-colors" width="20" height="20"
                            viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.9987 9.88802C10.4715 9.88802 11.6654 8.69411 11.6654 7.22135C11.6654 5.74859 10.4715 4.55469 8.9987 4.55469C7.52594 4.55469 6.33203 5.74859 6.33203 7.22135C6.33203 8.69411 7.52594 9.88802 8.9987 9.88802Z"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M13.4436 13.4442C13.4436 11.4798 11.4534 9.88867 8.99913 9.88867C6.54491 9.88867 4.55469 11.4798 4.55469 13.4442"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M14.3333 1H3.66667C2.19391 1 1 2.19391 1 3.66667V14.3333C1 15.8061 2.19391 17 3.66667 17H14.3333C15.8061 17 17 15.8061 17 14.3333V3.66667C17 2.19391 15.8061 1 14.3333 1Z"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                        <!-- Bell Icon -->
                        <svg v-else-if="item.icon === 'bell'" class="transition-colors" width="20" height="20"
                            viewBox="0 0 16 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M14.2222 13.5714V8.86667C13.7778 8.95714 13.3333 9.04762 12.8889 9.04762H12.4444V14.4762H3.55556V8.14286C3.55556 5.60952 5.51111 3.61905 8 3.61905C8.08889 2.44286 8.62222 1.44762 9.33333 0.633333C9.06667 0.271429 8.53333 0 8 0C7.02222 0 6.22222 0.814286 6.22222 1.80952V2.08095C3.55556 2.89524 1.77778 5.3381 1.77778 8.14286V13.5714L0 15.381V16.2857H16V15.381L14.2222 13.5714ZM6.22222 17.1905C6.22222 18.1857 7.02222 19 8 19C8.97778 19 9.77778 18.1857 9.77778 17.1905H6.22222ZM16 4.07143C16 5.79048 14.5778 7.2381 12.8889 7.2381C11.2 7.2381 9.77778 5.79048 9.77778 4.07143C9.77778 2.35238 11.2 0.904762 12.8889 0.904762C14.5778 0.904762 16 2.35238 16 4.07143Z"
                                fill="currentColor" />
                        </svg>

                        <!-- Settings Icon -->
                        <svg v-else-if="item.icon === 'settings'" class="transition-colors" width="20" height="20"
                            viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M15.611 9.06092C15.4723 8.90583 15.3958 8.70644 15.3958 8.5C15.3958 8.29356 15.4723 8.09417 15.611 7.93908L16.7185 6.71524C16.8405 6.58153 16.9163 6.41328 16.9349 6.23464C16.9536 6.056 16.9141 5.87614 16.8223 5.72088L15.0919 2.78028C15.001 2.62519 14.8625 2.50226 14.6963 2.42901C14.5301 2.35576 14.3445 2.33592 14.1661 2.37233L12.5396 2.69529C12.3326 2.7373 12.1172 2.70344 11.9339 2.6001C11.7506 2.49677 11.6121 2.3311 11.5446 2.13437L11.0169 0.579077C10.9588 0.410272 10.8482 0.263655 10.7007 0.15995C10.5532 0.0562444 10.3763 0.000695882 10.1949 0.00115581H6.73416C6.5455 -0.00851761 6.35879 0.0427376 6.20256 0.147093C6.04633 0.251448 5.92917 0.403167 5.86897 0.579077L5.38447 2.13437C5.31698 2.3311 5.17853 2.49677 4.99523 2.6001C4.81193 2.70344 4.59647 2.7373 4.3895 2.69529L2.71968 2.37233C2.55058 2.34886 2.37819 2.37507 2.22423 2.44767C2.07027 2.52026 1.94162 2.63599 1.85449 2.78028L0.124112 5.72088C0.0299451 5.87441 -0.0123955 6.05326 0.00314371 6.23185C0.0186829 6.41044 0.0913063 6.57964 0.210631 6.71524L1.30942 7.93908C1.44813 8.09417 1.52463 8.29356 1.52463 8.5C1.52463 8.70644 1.44813 8.90583 1.30942 9.06092L0.210631 10.2848C0.0913063 10.4204 0.0186829 10.5896 0.00314371 10.7682C-0.0123955 10.9467 0.0299451 11.1256 0.124112 11.2791L1.85449 14.2197C1.94542 14.3748 2.08387 14.4977 2.2501 14.571C2.41633 14.6442 2.60186 14.6641 2.78025 14.6277L4.4068 14.3047C4.61377 14.2627 4.82924 14.2966 5.01253 14.3999C5.19583 14.5032 5.33429 14.6689 5.40177 14.8656L5.92954 16.4209C5.98974 16.5968 6.1069 16.7486 6.26313 16.8529C6.41935 16.9573 6.60606 17.0085 6.79473 16.9988H10.2555C10.4369 16.9993 10.6138 16.9438 10.7613 16.8401C10.9088 16.7363 11.0194 16.5897 11.0774 16.4209L11.6052 14.8656C11.6727 14.6689 11.8111 14.5032 11.9944 14.3999C12.1777 14.2966 12.3932 14.2627 12.6002 14.3047L14.2267 14.6277C14.4051 14.6641 14.5906 14.6442 14.7569 14.571C14.9231 14.4977 15.0615 14.3748 15.1525 14.2197L16.8828 11.2791C16.9747 11.1239 17.0141 10.944 16.9955 10.7654C16.9768 10.5867 16.9011 10.4185 16.779 10.2848L15.611 9.06092ZM14.3219 10.1998L15.014 10.9647L13.9066 12.8514L12.8857 12.6474C12.2625 12.5223 11.6143 12.6263 11.0641 12.9396C10.5139 13.253 10.0999 13.7538 9.90076 14.3472L9.57199 15.2991H7.3571L7.04563 14.3302C6.84651 13.7369 6.43254 13.236 5.8823 12.9226C5.33206 12.6093 4.68386 12.5053 4.06073 12.6304L3.0398 12.8344L1.91506 10.9562L2.60721 10.1913C3.03284 9.72381 3.26815 9.11866 3.26815 8.4915C3.26815 7.86434 3.03284 7.25919 2.60721 6.79173L1.91506 6.02684L3.0225 4.15709L4.04342 4.36106C4.66655 4.48619 5.31476 4.38221 5.865 4.06887C6.41524 3.75553 6.82921 3.25465 7.02833 2.66129L7.3571 1.70092H9.57199L9.90076 2.66979C10.0999 3.26315 10.5139 3.76403 11.0641 4.07737C11.6143 4.39071 12.2625 4.49468 12.8857 4.36956L13.9066 4.16559L15.014 6.05233L14.3219 6.81723C13.901 7.28361 13.6686 7.88526 13.6686 8.5085C13.6686 9.13173 13.901 9.73339 14.3219 10.1998ZM8.46455 5.10046C7.78007 5.10046 7.11097 5.29984 6.54185 5.67339C5.97273 6.04693 5.52916 6.57787 5.26722 7.19905C5.00528 7.82024 4.93675 8.50377 5.07028 9.16322C5.20382 9.82266 5.53342 10.4284 6.01742 10.9038C6.50141 11.3793 7.11806 11.703 7.78938 11.8342C8.46071 11.9654 9.15655 11.8981 9.78892 11.6408C10.4213 11.3835 10.9618 10.9477 11.3421 10.3887C11.7223 9.82963 11.9253 9.17237 11.9253 8.5C11.9253 7.59839 11.5607 6.7337 10.9117 6.09616C10.2627 5.45863 9.3824 5.10046 8.46455 5.10046ZM8.46455 10.1998C8.12231 10.1998 7.78776 10.1001 7.5032 9.91331C7.21864 9.72653 6.99685 9.46107 6.86588 9.15047C6.73491 8.83988 6.70065 8.49811 6.76741 8.16839C6.83418 7.83867 6.99898 7.5358 7.24098 7.29808C7.48298 7.06037 7.7913 6.89848 8.12696 6.83289C8.46263 6.76731 8.81055 6.80097 9.12673 6.92962C9.44292 7.05827 9.71317 7.27613 9.9033 7.55566C10.0934 7.83519 10.1949 8.16382 10.1949 8.5C10.1949 8.95081 10.0126 9.38315 9.68811 9.70192C9.3636 10.0207 8.92347 10.1998 8.46455 10.1998Z"
                                fill="currentColor" />
                        </svg>

                        <span class="text-medium transition-colors">{{
                            item.title }}</span>
                    </div>

                    <!-- My Ads count -->
                    <div v-if="item.title === 'My Ads' && adsCount > 0"
                        class="ml-2 px-1 py-0.5 min-w-[20px] h-5 flex items-center justify-center bg-[#FFF5F5] rounded-sm border border-orange text-[10px] font-bold text-orange leading-none shrink-0">
                        {{ adsCount }}
                    </div>
                    <!-- Wallet balance -->
                    <div v-else-if="item.title === 'My Wallet'"
                        class="ml-2 px-1.5 py-0.5 min-w-[20px] h-5 flex items-center justify-center bg-[#FFF5F5] rounded-sm border border-orange text-[10px] font-bold text-orange leading-none shrink-0">
                        {{ formattedWalletBalance }} {{ walletCurrency || '' }}
                    </div>
                    <!-- Messages count -->
                    <div v-else-if="item.title === 'Messages'"
                        class="ml-2 px-1 py-0.5 min-w-[20px] h-5 flex items-center justify-center bg-[#FFF5F5] rounded-sm border border-orange text-[10px] font-bold text-orange leading-none shrink-0">
                        {{ messagesCount }}
                    </div>
                    <!-- Followers count -->
                    <div v-else-if="item.title === 'Followers'"
                        class="ml-2 px-1 py-0.5 min-w-[20px] h-5 flex items-center justify-center bg-[#FFF5F5] rounded-sm border border-orange text-[10px] font-bold text-orange leading-none shrink-0">
                        {{ followersCount }}
                    </div>
                    <!-- Favourite Ads count -->
                    <div v-else-if="item.title === 'Favourite Ads'"
                        class="ml-2 px-1 py-0.5 min-w-[20px] h-5 flex items-center justify-center bg-[#FFF5F5] rounded-sm border border-orange text-[10px] font-bold text-orange leading-none shrink-0">
                        {{ favoritesCount }}
                    </div>
                    <!-- Unread notification count -->
                    <div v-else-if="item.title === 'Notification Centre'"
                        class="ml-2 px-1 py-0.5 min-w-[20px] h-5 flex items-center justify-center bg-[#FFF5F5] rounded-sm border border-orange text-[10px] font-bold text-orange leading-none shrink-0">
                        {{ unreadNotificationCount > 99 ? '99+' : unreadNotificationCount }}
                    </div>
                </Link>
            </template>

            <!-- Logout (only when showLogout prop is true, e.g. on Profile page) -->
            <Link v-if="showLogout" :href="route('logout')" method="post" as="button"
                class="w-full flex gap-2 items-center transition-colors justify-between md:px-4 py-2 text-left group hover:text-orange cursor-pointer text-black-light">
                <div class="flex items-center space-x-2 flex-1">
                    <svg class="transition-colors" width="20" height="20" viewBox="0 0 18 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M13.4444 11.5L17 8M17 8L13.4444 4.5M17 8H4.55556M9.88889 11.5V12.375C9.88889 13.0712 9.60794 13.7389 9.10784 14.2312C8.60774 14.7234 7.92947 15 7.22222 15H3.66667C2.95942 15 2.28115 14.7234 1.78105 14.2312C1.28095 13.7389 1 13.0712 1 12.375V3.625C1 2.92881 1.28095 2.26113 1.78105 1.76884C2.28115 1.27656 2.95942 1 3.66667 1H7.22222C7.92947 1 8.60774 1.27656 9.10784 1.76884C9.60794 2.26113 9.88889 2.92881 9.88889 3.625V4.5"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="text-medium transition-colors">Logout</span>
                </div>
            </Link>
        </nav>
        <AccountUpdatesModal v-model="showAccountUpdatesModal" />
    </div>
</template>
