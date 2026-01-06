<script setup lang="ts">
import { asset } from '@/lib/utils';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { useRoute } from '@/composables/useRoute';
import LoginModal from './LoginModal.vue';
import RegisterModal from './RegisterModal.vue';
import WebNavigationBar from './WebNavigationBar.vue';
import WebSearch from './WebSearch.vue';

const { route } = useRoute();

const props = withDefaults(defineProps<{
    showNavbar?: boolean;
    showSearch?: boolean;
}>(), {
    showNavbar: true,
    showSearch: true,
});

const page = usePage();
const isLoggedIn = computed(() => !!page.props.auth?.user);
const user = computed(() => page.props.auth?.user);
const userName = computed(() => user.value?.name || '');
const userEmail = computed(() => user.value?.email || '');
const isLoginModalOpen = ref(false);
const isRegisterModalOpen = ref(false);

const isMenuOpen = ref(false);
const isCountryMenuOpen = ref(false);
const isUserMenuOpen = ref(false);
const isSearchBarVisible = ref(props.showSearch);
const isNavBarHidden = ref(false);

const openLoginModal = () => {
    isLoginModalOpen.value = true;
};

const closeLoginModal = () => {
    isLoginModalOpen.value = false;
};

const openRegisterModal = () => {
    isRegisterModalOpen.value = true;
};

const closeRegisterModal = () => {
    isRegisterModalOpen.value = false;
};

const switchToRegister = () => {
    isLoginModalOpen.value = false;
    isRegisterModalOpen.value = true;
};

const switchToLogin = () => {
    isRegisterModalOpen.value = false;
    isLoginModalOpen.value = true;
};
const cartCount = ref(1);
const location = ref('+0 km');
const selectedCountry = ref('Pakistan');
const countryMenuRef = ref<HTMLElement | null>(null);
const userMenuRef = ref<HTMLElement | null>(null);

// Scroll detection for search bar

const categories = [
    // 'See all',
    'Vehicles',
    'Real Estate',
    'For Sale',
    'Classified',
    'Community',
    'Classes',
    'Jobs',
    'Industrial',
    'Services',
    'Personal',
    // 'Vehicles',
];

const countries = [
    'Australia',
    'Bangladesh',
    'Canada',
    'India',
    'Pakistan',
    'United Kingdom',
    'United States',
];

// Close dropdown when clicking outside
const handleClickOutside = (event: MouseEvent) => {
    const target = event.target as HTMLElement;

    // Don't interfere with Inertia Link clicks - check if clicked element is a link or inside a link
    if (target.closest('a[href]')) {
        return;
    }

    if (
        countryMenuRef.value &&
        !countryMenuRef.value.contains(event.target as Node)
    ) {
        isCountryMenuOpen.value = false;
    }
    if (
        userMenuRef.value &&
        !userMenuRef.value.contains(event.target as Node)
    ) {
        isUserMenuOpen.value = false;
    }
};

// Handle scroll for search bar visibility with debounce
const lastScrollY = ref(0);

const SEARCH_HIDE_AT = 250;
const SEARCH_SHOW_AT = 20;

const NAV_HIDE_AT = 500;
const NAV_SHOW_AT = 100;

const handleScroll = () => {
    const y = window.scrollY;

    /* ---------------- SEARCH BAR ---------------- */
    if (props.showSearch) {
        // Hide only AFTER passing 20px
        if (y > SEARCH_HIDE_AT && isSearchBarVisible.value) {
            isSearchBarVisible.value = false;
        }

        // Show only when REALLY near top
        if (y < SEARCH_SHOW_AT && !isSearchBarVisible.value) {
            isSearchBarVisible.value = true;
        }
    }

    /* ---------------- NAVBAR ---------------- */
    if (props.showNavbar) {
        if (y > NAV_HIDE_AT && !isNavBarHidden.value) {
            isNavBarHidden.value = true;
        }

        if (y < NAV_SHOW_AT && isNavBarHidden.value) {
            isNavBarHidden.value = false;
        }
    }

    lastScrollY.value = y;
};


onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    if (props.showNavbar || props.showSearch) {
        window.addEventListener('scroll', handleScroll, { passive: true });
    }
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    window.removeEventListener('scroll', handleScroll);
});

const selectCountry = (country: string) => {
    selectedCountry.value = country;
    isCountryMenuOpen.value = false;
};


</script>

<template>
    <header class="sticky top-0 z-[1000] bg-white">
        <!-- Top Header Bar -->
        <div class="container mx-auto myboxpd py-2  border-b border-gray-500/20">
            <!-- Small/Medium simplified header (logo centered + login on right) -->
            <div class="flex h-14 items-center justify-between xl:hidden">
                <div class="w-1/3"></div>

                <!-- Centered Logo -->
                <div class="flex w-1/3 justify-center">
                    <Link :href="route('home')" class="flex items-center">
                        <div class="relative inline-flex items-center overflow-visible">
                            <img :src="asset('web/images/logo/logo.svg')" alt="Bylaa"
                                class="h-9 w-auto object-contain lg:h-10" />


                        </div>
                    </Link>
                </div>

                <!-- Right: Login / User (small) -->
                <div class="flex w-1/3 items-center justify-end">
                    <div v-if="isLoggedIn" class="relative">
                        <button @click.stop="isUserMenuOpen = !isUserMenuOpen" class="flex items-center space-x-2 ">
                            <div class="flex h-7 w-7 items-center justify-center rounded-full bg-yellow-300">
                                <svg class="h-4 w-4 text-gray-700" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </button>
                    </div>

                    <div v-else class="flex items-center">
                        <button @click="openLoginModal"
                            class="flex items-center space-x-2 rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 transition-colors hover:bg-gray-50">
                            <img :src="asset('web/images/login-icon.png')" alt="Login" class="h-5 w-5 shrink-0" />
                            <span>Login</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Large header (unchanged) -->
            <div class="hidden h-14 items-center justify-between xl:flex">
                <!-- Logo Section -->
                <div class="flex items-center space-x-2">
                    <Link :href="route('home')" class="flex items-center space-x-2">

                        <!-- Company Logo -->
                        <img :src="asset('web/images/logo/logo.svg')" alt="Bylaa"
                            class=" w-auto items-center overflow-visible object-contain" />


                    </Link>
                </div>

                <!-- Right Side Actions -->
                <div class="flex items-center gap-5">

                    <!-- Post Free Ad Button -->


                    <!-- User Profile (when logged in) -->
                    <div v-if="isLoggedIn" class="relative" ref="userMenuRef">
                        <button @click.stop="isUserMenuOpen = !isUserMenuOpen"
                            class="flex items-center cursor-pointer space-x-2 rounded-md border border-gray-light px-2 py-1">
                            <div class="flex h-8 w-8 items-center justify-center">
                                <svg width="37" height="37" viewBox="0 0 37 37" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <rect width="37" height="37" fill="url(#pattern0_574_1254)" />
                                        <defs>
                                            <pattern id="pattern0_574_1254" patternContentUnits="objectBoundingBox"
                                                width="1" height="1">
                                                <use xlink:href="#image0_574_1254" transform="scale(0.00195312)" />
                                            </pattern>
                                            <image id="image0_574_1254" width="512" height="512"
                                                preserveAspectRatio="none"
                                                />
                                        </defs>

                                    </svg>
                            </div>
                            <span class="text- hidden font-medium text-gray-700 md:block">{{ userName }}</span>
                            <svg class="h-4 w-4 text-gray-700 transition-transform"
                                :class="{ 'rotate-180': isUserMenuOpen }" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <!-- User Dropdown Menu -->
                        <div v-if="isUserMenuOpen"
                            class="absolute right-0 z-[1000] mt-2 max-h-[80vh] w-64 overflow-hidden overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-xl">
                            <!-- User Info -->
                            <div class="border-b border-gray-200 px-3 py-3">
                                <div class="flex items-center space-x-3">
                                    <!-- Avatar -->
                                    <svg width="37" height="37" viewBox="0 0 37 37" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <rect width="37" height="37" fill="url(#pattern0_574_1254)" />
                                        <defs>
                                            <pattern id="pattern0_574_1254" patternContentUnits="objectBoundingBox"
                                                width="1" height="1">
                                                <use xlink:href="#image0_574_1254" transform="scale(0.00195312)" />
                                            </pattern>
                                            <image id="image0_574_1254" width="512" height="512"
                                                preserveAspectRatio="none"
                                               />
                                        </defs>

                                    </svg>


                                    <!-- Name + Email -->
                                    <div class="flex flex-col justify-center">
                                        <p class="leading-tight font-semibold text-black-light">
                                            {{ userName }}
                                        </p>
                                        <p class="text-sm leading-tight text-black-light">
                                            {{ userEmail }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Upgrade to Premium -->
                            <Link :href="route('my-account.upgrade')" @click="isUserMenuOpen = false"
                                class="flex items-center space-x-3 px-5.5 py-1 transition-colors ">
                                <svg width="15" height="20" viewBox="0 0 15 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M5.32031 11.1429L6.14062 8.42857L3.98438 6.66667H6.65625L7.5 4L8.34375 6.66667H11.0156L8.83594 8.42857L9.65625 11.1429L7.5 9.45238L5.32031 11.1429ZM1.875 20V12.6429C1.28125 11.9762 0.820313 11.2143 0.492188 10.3571C0.164063 9.5 0 8.5873 0 7.61905C0 5.49206 0.726562 3.69048 2.17969 2.21429C3.63281 0.738095 5.40625 0 7.5 0C9.59375 0 11.3672 0.738095 12.8203 2.21429C14.2734 3.69048 15 5.49206 15 7.61905C15 8.5873 14.8359 9.5 14.5078 10.3571C14.1797 11.2143 13.7188 11.9762 13.125 12.6429V20L7.5 18.0952L1.875 20ZM7.5 13.3333C9.0625 13.3333 10.3906 12.7778 11.4844 11.6667C12.5781 10.5556 13.125 9.20635 13.125 7.61905C13.125 6.03175 12.5781 4.68254 11.4844 3.57143C10.3906 2.46032 9.0625 1.90476 7.5 1.90476C5.9375 1.90476 4.60938 2.46032 3.51562 3.57143C2.42188 4.68254 1.875 6.03175 1.875 7.61905C1.875 9.20635 2.42188 10.5556 3.51562 11.6667C4.60938 12.7778 5.9375 13.3333 7.5 13.3333ZM3.75 17.1667L7.5 16.1905L11.25 17.1667V14.2143C10.7031 14.5317 10.1131 14.7819 9.48 14.9648C8.84688 15.1476 8.18688 15.2387 7.5 15.2381C6.81313 15.2375 6.15281 15.146 5.51906 14.9638C4.88531 14.7816 4.29563 14.5321 3.75 14.2152V17.1667Z"
                                        fill="#237CCA" />
                                </svg>

                                <span class="text-nsmall text-blue-500">Upgrade to Premium</span>
                            </Link>

                            <!-- Menu Items -->
                            <div class="py-1">
                             <div class="text-black-light hover:text-orange">
                                 <Link :href="route('my-account')" @click="isUserMenuOpen = false"
                                     class="flex items-center space-x-2 px-5 py-2 text-[15px]   transition-colors">
                                     <div class="">
                                     <svg
                                      width="20" height="20" viewBox="0 0 19 19" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                         <path
                                             d="M4.44531 9.49989C4.44531 10.8407 4.97795 12.1266 5.92605 13.0747C6.87415 14.0228 8.16005 14.5554 9.50087 14.5554C10.8417 14.5554 12.1276 14.0228 13.0757 13.0747C14.0238 12.1266 14.5564 10.8407 14.5564 9.49989C14.5564 8.15907 14.0238 6.87317 13.0757 5.92507C12.1276 4.97697 10.8417 4.44434 9.50087 4.44434C8.16005 4.44434 6.87415 4.97697 5.92605 5.92507C4.97795 6.87317 4.44531 8.15907 4.44531 9.49989Z"
                                             stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                             stroke-linejoin="round" />
                                         <path
                                             d="M4.44444 9.5H14.5556M9.5 4.44444C12.0278 7.81482 12.0278 11.1852 9.5 14.5556C6.97222 11.1852 6.97222 7.81482 9.5 4.44444ZM8.91667 1.33333C8.91667 1.48804 8.97813 1.63642 9.08752 1.74581C9.19692 1.85521 9.34529 1.91667 9.5 1.91667C9.65471 1.91667 9.80308 1.85521 9.91248 1.74581C10.0219 1.63642 10.0833 1.48804 10.0833 1.33333C10.0833 1.17862 10.0219 1.03025 9.91248 0.920854C9.80308 0.811458 9.65471 0.75 9.5 0.75C9.34529 0.75 9.19692 0.811458 9.08752 0.920854C8.97813 1.03025 8.91667 1.17862 8.91667 1.33333ZM14.6917 3.725C14.6917 3.87971 14.7531 4.02808 14.8625 4.13748C14.9719 4.24688 15.1203 4.30833 15.275 4.30833C15.4297 4.30833 15.5781 4.24688 15.6875 4.13748C15.7969 4.02808 15.8583 3.87971 15.8583 3.725C15.8583 3.57029 15.7969 3.42192 15.6875 3.31252C15.5781 3.20313 15.4297 3.14167 15.275 3.14167C15.1203 3.14167 14.9719 3.20313 14.8625 3.31252C14.7531 3.42192 14.6917 3.57029 14.6917 3.725ZM17.0833 9.5C17.0833 9.65471 17.1448 9.80308 17.2542 9.91248C17.3636 10.0219 17.512 10.0833 17.6667 10.0833C17.8214 10.0833 17.9698 10.0219 18.0791 9.91248C18.1885 9.80308 18.25 9.65471 18.25 9.5C18.25 9.34529 18.1885 9.19692 18.0791 9.08752C17.9698 8.97813 17.8214 8.91667 17.6667 8.91667C17.512 8.91667 17.3636 8.97813 17.2542 9.08752C17.1448 9.19692 17.0833 9.34529 17.0833 9.5ZM14.6917 15.275C14.6917 15.4297 14.7531 15.5781 14.8625 15.6875C14.9719 15.7969 15.1203 15.8583 15.275 15.8583C15.4297 15.8583 15.5781 15.7969 15.6875 15.6875C15.7969 15.5781 15.8583 15.4297 15.8583 15.275C15.8583 15.1203 15.7969 14.9719 15.6875 14.8625C15.5781 14.7531 15.4297 14.6917 15.275 14.6917C15.1203 14.6917 14.9719 14.7531 14.8625 14.8625C14.7531 14.9719 14.6917 15.1203 14.6917 15.275ZM8.91667 17.6667C8.91667 17.8214 8.97813 17.9698 9.08752 18.0791C9.19692 18.1885 9.34529 18.25 9.5 18.25C9.65471 18.25 9.80308 18.1885 9.91248 18.0791C10.0219 17.9698 10.0833 17.8214 10.0833 17.6667C10.0833 17.512 10.0219 17.3636 9.91248 17.2542C9.80308 17.1448 9.65471 17.0833 9.5 17.0833C9.34529 17.0833 9.19692 17.1448 9.08752 17.2542C8.97813 17.3636 8.91667 17.512 8.91667 17.6667ZM3.14167 15.275C3.14167 15.4297 3.20313 15.5781 3.31252 15.6875C3.42192 15.7969 3.57029 15.8583 3.725 15.8583C3.87971 15.8583 4.02808 15.7969 4.13748 15.6875C4.24688 15.5781 4.30833 15.4297 4.30833 15.275C4.30833 15.1203 4.24688 14.9719 4.13748 14.8625C4.02808 14.7531 3.87971 14.6917 3.725 14.6917C3.57029 14.6917 3.42192 14.7531 3.31252 14.8625C3.20313 14.9719 3.14167 15.1203 3.14167 15.275ZM0.75 9.5C0.75 9.65471 0.811458 9.80308 0.920854 9.91248C1.03025 10.0219 1.17862 10.0833 1.33333 10.0833C1.48804 10.0833 1.63642 10.0219 1.74581 9.91248C1.85521 9.80308 1.91667 9.65471 1.91667 9.5C1.91667 9.34529 1.85521 9.19692 1.74581 9.08752C1.63642 8.97813 1.48804 8.91667 1.33333 8.91667C1.17862 8.91667 1.03025 8.97813 0.920854 9.08752C0.811458 9.19692 0.75 9.34529 0.75 9.5ZM3.14167 3.725C3.14167 3.87971 3.20313 4.02808 3.31252 4.13748C3.42192 4.24688 3.57029 4.30833 3.725 4.30833C3.87971 4.30833 4.02808 4.24688 4.13748 4.13748C4.24688 4.02808 4.30833 3.87971 4.30833 3.725C4.30833 3.57029 4.24688 3.42192 4.13748 3.31252C4.02808 3.20313 3.87971 3.14167 3.725 3.14167C3.57029 3.14167 3.42192 3.20313 3.31252 3.31252C3.20313 3.42192 3.14167 3.57029 3.14167 3.725Z"
                                             stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                             stroke-linejoin="round" />
                                     </svg>
                                 </div>

                                     <span>My Account</span>
                                 </Link>
                             </div>
                             <div class="text-black-light hover:text-orange">
                                 <Link :href="route('my-account.my-ads')" @click="isUserMenuOpen = false"
                                     class="flex items-center space-x-3 px-5 py-2 text-[15px] transition-colors">
                                     <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                         <path
                                             d="M8.48625 5.0931C7.55276 5.0931 6.75364 5.42557 6.08888 6.0905C5.42413 6.75544 5.09175 7.55477 5.09175 8.48851C5.09175 9.12514 5.25101 9.71227 5.56952 10.2499C5.88804 10.7875 6.32989 11.2048 6.89507 11.5019C7.12137 11.6151 7.28063 11.7812 7.37285 12.0002C7.46507 12.2192 7.46139 12.4422 7.36182 12.6691C7.26281 12.8672 7.1143 13.0157 6.91629 13.1147C6.71828 13.2138 6.52027 13.2138 6.32225 13.1147C5.4312 12.6903 4.72062 12.0608 4.19051 11.226C3.6604 10.3913 3.39506 9.47883 3.3945 8.48851C3.3945 7.07375 3.88953 5.87122 4.87959 4.88089C5.86965 3.89057 7.07187 3.3954 8.48625 3.3954C9.49045 3.3954 10.4135 3.66081 11.2553 4.19162C12.0971 4.72244 12.7229 5.44736 13.1325 6.36638C13.2173 6.56444 13.2139 6.76251 13.1223 6.96057C13.0306 7.15864 12.8855 7.30011 12.6869 7.385C12.4606 7.48403 12.2343 7.48403 12.008 7.385C11.7817 7.28597 11.612 7.12327 11.4989 6.89691C11.2018 6.33101 10.7846 5.88904 10.2471 5.57101C9.70968 5.25297 9.12271 5.09367 8.48625 5.0931ZM8.48625 1.6977C6.59098 1.6977 4.98567 2.35556 3.6703 3.67128C2.35493 4.987 1.69725 6.59274 1.69725 8.48851C1.69725 10.2711 2.28421 11.799 3.45815 13.0723C4.63208 14.3456 6.10302 15.0671 7.87099 15.2369C8.11144 15.2652 8.31991 15.3713 8.49643 15.5552C8.67294 15.7391 8.75441 15.9513 8.74083 16.1918C8.72725 16.4323 8.63871 16.6304 8.47521 16.786C8.31171 16.9416 8.1103 17.0124 7.87099 16.9982C6.76778 16.9275 5.73868 16.6516 4.7837 16.1706C3.82871 15.6896 2.99423 15.0634 2.28025 14.2921C1.56628 13.5208 1.0076 12.6366 0.604222 11.6394C0.200842 10.6423 -0.000564561 9.59201 1.18855e-06 8.48851C1.18855e-06 7.31426 0.222907 6.21076 0.668717 5.17799C1.11453 4.14522 1.71903 3.24685 2.48223 2.48289C3.24542 1.71892 4.14355 1.11426 5.17661 0.668894C6.20967 0.223531 7.31288 0.0005659 8.48625 0C10.7068 0 12.6411 0.756892 14.2891 2.27068C15.9372 3.78446 16.8387 5.65193 16.9937 7.87309C17.022 8.09945 16.955 8.29412 16.7926 8.4571C16.6302 8.62008 16.4285 8.70836 16.1875 8.72194C15.9465 8.73552 15.731 8.65771 15.5409 8.48851C15.3508 8.3193 15.241 8.11416 15.2116 7.87309C14.9994 6.17539 14.2606 4.72187 12.995 3.51254C11.7294 2.30321 10.2265 1.69827 8.48625 1.6977ZM14.8934 16.5526L12.0929 13.7726L11.4564 15.7037C11.3857 15.9018 11.2513 15.9974 11.0533 15.9906C10.8553 15.9839 10.721 15.8811 10.6502 15.6825L8.71962 9.25247C8.66304 9.09685 8.6984 8.95537 8.82569 8.82805C8.95299 8.70072 9.09443 8.66535 9.25001 8.72194L15.6783 10.6531C15.8764 10.7238 15.979 10.8582 15.9864 11.0563C15.9937 11.2543 15.8981 11.3887 15.6996 11.4595L13.7689 12.0961L16.5694 14.8973C16.8098 15.1378 16.9301 15.4137 16.9301 15.725C16.9301 16.0362 16.8098 16.3121 16.5694 16.5526C16.3289 16.7931 16.0498 16.9133 15.7318 16.9133C15.4138 16.9133 15.1344 16.7931 14.8934 16.5526Z"
                                             fill="currentColor" />
                                     </svg>

                                     <span>My Ads</span>
                                 </Link>
                             </div>
                             <div class="text-black-light hover:text-orange">
                                <Link :href="route('my-account.wallet')" @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-5 py-2 text-[15px] transition-colors">
                                    <svg width="18" height="17" viewBox="0 0 18 17" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M11 1H7C4.17156 1 2.75733 1 1.87911 1.89244C1.00089 2.78489 1 4.22133 1 7.09511V9.12711C1 12 1 13.4373 1.87911 14.3298C2.75733 15.2222 4.17156 15.2222 7 15.2222H11C13.8284 15.2222 15.2427 15.2222 16.1218 14.3298C17.0009 13.4373 17 12.0009 17 9.12711V7.09511C17 4.22222 17 2.78489 16.1218 1.89244C15.2427 1 13.8284 1 11 1Z"
                                            stroke="currentColor" stroke-width="2" />
                                        <path d="M4.55469 4.55566H7.22135" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" />
                                        <path
                                            d="M15.2216 11.6669H13.4438C12.6056 11.6669 12.1869 11.6669 11.9265 11.4064C11.666 11.146 11.666 10.7273 11.666 9.88911C11.666 9.05088 11.666 8.63222 11.9265 8.37177C12.1869 8.11133 12.6056 8.11133 13.4438 8.11133H15.2216C16.0598 8.11133 16.4785 8.11133 16.7389 8.37177C16.9993 8.63222 16.9993 9.05088 16.9993 9.88911C16.9993 10.7273 16.9993 11.146 16.7389 11.4064C16.4785 11.6669 16.0598 11.6669 15.2216 11.6669Z"
                                            stroke="currentColor" stroke-width="2" />
                                    </svg>

                                    <span>My Wallet</span>
                                </Link>
                            </div>
                            <div class="text-black-light hover:text-orange">
                                <Link :href="route('my-account.messages')" @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px] transition-colors">
                                    <svg width="18" height="17" viewBox="0 0 18 17" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M5.44444 5.41176H12.5556M5.44444 8.94118H10.7778M14.3333 1C15.0406 1 15.7189 1.27889 16.219 1.77531C16.719 2.27173 17 2.94502 17 3.64706V10.7059C17 11.4079 16.719 12.0812 16.219 12.5776C15.7189 13.0741 15.0406 13.3529 14.3333 13.3529H9.88889L5.44444 16V13.3529H3.66667C2.95942 13.3529 2.28115 13.0741 1.78105 12.5776C1.28095 12.0812 1 11.4079 1 10.7059V3.64706C1 2.94502 1.28095 2.27173 1.78105 1.77531C2.28115 1.27889 2.95942 1 3.66667 1H14.3333Z"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>

                                    <span>Messages</span>
                                </Link>
                            </div>
                            <div class="text-black-light hover:text-orange">
                                <Link :href="route('my-account.favorites')" @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-5 py-2 text-[15px]  transition-colors">
                                    <svg width="19" height="18" viewBox="0 0 19 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M9.50596 14.2664L4.2524 17L5.25596 11.2101L1 7.11004L6.87322 6.26763L9.5 1L12.1268 6.26763L18 7.11004L13.744 11.2101L14.7476 17L9.50596 14.2664Z"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>

                                    <span>Favourite Ads</span>
                                </Link>
                            </div>
                            <div class="text-black-light hover:text-orange">
                                <Link :href="route('my-account.reviews')" @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-5 py-2 text-[15px]  transition-colors">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M2 18C0.89543 18 0 17.1046 0 16V2C0 0.89543 0.895431 0 2 0H16C17.1046 0 18 0.895431 18 2V16C18 17.1046 17.1046 18 16 18H2ZM1.125 14.875C1.125 15.9796 2.02043 16.875 3.125 16.875H14.875C15.9796 16.875 16.875 15.9796 16.875 14.875V5.375C16.875 4.27043 15.9796 3.375 14.875 3.375H3.125C2.02043 3.375 1.125 4.27043 1.125 5.375V14.875ZM9 13.5C7.77975 13.5 6.68025 13.1873 5.7015 12.5618C5.01835 12.1257 4.45176 11.5983 4.00172 10.9795C3.63119 10.4701 3.63119 9.77993 4.00172 9.27048C4.45176 8.65173 5.01835 8.12431 5.7015 7.68825C6.68025 7.06275 7.77975 6.75 9 6.75C10.2203 6.75 11.3197 7.06275 12.2985 7.68825C12.9814 8.12469 13.5479 8.65205 13.9978 9.27033C14.3686 9.77983 14.3687 10.4702 13.9981 10.9798C13.5481 11.5984 12.9815 12.1258 12.2985 12.5618C11.3197 13.1873 10.2203 13.5 9 13.5ZM9 12.5044C9.89175 12.5044 10.722 12.2959 11.4907 11.8789C11.8545 11.6816 12.1915 11.4468 12.5018 11.1745C13.1375 10.6166 13.1372 9.63364 12.5015 9.07582C12.1912 8.8036 11.8543 8.5687 11.4907 8.37113C10.722 7.95337 9.89175 7.74488 9 7.74563C8.10825 7.74638 7.278 7.95487 6.50925 8.37113C6.14509 8.56831 5.80777 8.80327 5.49729 9.07602C4.86254 9.63364 4.86349 10.6156 5.49839 11.1731C5.80897 11.4458 6.1463 11.681 6.51037 11.8789C7.27912 12.2966 8.10938 12.5055 9.00113 12.5055M9.00675 11.3805C9.35625 11.3805 9.65175 11.2579 9.89325 11.0126C10.1355 10.7674 10.2566 10.47 10.2566 10.1205C10.2566 9.77025 10.134 9.474 9.88875 9.23175C9.6435 8.991 9.34612 8.87063 8.99662 8.87063C8.64637 8.87063 8.35012 8.99288 8.10787 9.23738C7.86712 9.48263 7.74675 9.78 7.74675 10.1295C7.74675 10.4797 7.869 10.776 8.1135 11.0182C8.35875 11.2597 8.65725 11.3805 9.00675 11.3805Z"
                                            fill="currentColor" />
                                    </svg>

                                    <span>Reviews</span>
                                </Link>
                            </div>
                            <div class="text-black-light hover:text-orange">
                                <Link :href="route('home')" @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-5 py-2 text-[15px]  transition-colors">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M8.9987 9.88802C10.4715 9.88802 11.6654 8.69411 11.6654 7.22135C11.6654 5.74859 10.4715 4.55469 8.9987 4.55469C7.52594 4.55469 6.33203 5.74859 6.33203 7.22135C6.33203 8.69411 7.52594 9.88802 8.9987 9.88802Z"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path
                                            d="M13.4436 13.4442C13.4436 11.4798 11.4534 9.88867 8.99913 9.88867C6.54491 9.88867 4.55469 11.4798 4.55469 13.4442"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path
                                            d="M14.3333 1H3.66667C2.19391 1 1 2.19391 1 3.66667V14.3333C1 15.8061 2.19391 17 3.66667 17H14.3333C15.8061 17 17 15.8061 17 14.3333V3.66667C17 2.19391 15.8061 1 14.3333 1Z"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>

                                    <span>Followers</span>
                                </Link>
                            </div>
                            <div class="text-black-light hover:text-orange">
                                <Link :href="route('home')" @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-5 py-2 text-[15px]transition-colors">
                                    <svg width="18" height="20" viewBox="0 0 18 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M13.5 18.1818L16.2 15.4545L15.57 14.8182L13.95 16.4545V12.7273H13.05V16.4545L11.43 14.8182L10.8 15.4545L13.5 18.1818ZM8.1 1.81818L2.7675 4.93182L8.1 8.04545L13.4325 4.93182L8.1 1.81818ZM0 12.7045V5.47727C0 5.14394 0.0789 4.84091 0.2367 4.56818C0.3945 4.29545 0.6156 4.07576 0.9 3.90909L7.2 0.25C7.35 0.174242 7.4964 0.113636 7.6392 0.0681819C7.782 0.0227273 7.9356 0 8.1 0C8.2644 0 8.4219 0.0227273 8.5725 0.0681819C8.7231 0.113636 8.8656 0.174242 9 0.25L15.3 3.90909C15.585 4.07576 15.8064 4.29545 15.9642 4.56818C16.122 4.84091 16.2006 5.14394 16.2 5.47727V9.09091H14.4V6.45455L8.0775 10.1364L1.8 6.45455V12.6818L7.2 15.8409V17.9318L0.9 14.2727C0.615 14.1061 0.3939 13.8864 0.2367 13.6136C0.0795 13.3409 0.0006 13.0379 0 12.7045ZM13.5 20C12.255 20 11.1939 19.5567 10.3167 18.67C9.4395 17.7833 9.0006 16.7115 9 15.4545C8.9994 14.1976 9.4383 13.1258 10.3167 12.2391C11.1951 11.3524 12.2562 10.9091 13.5 10.9091C14.7438 10.9091 15.8052 11.3524 16.6842 12.2391C17.5632 13.1258 18.0018 14.1976 18 15.4545C17.9982 16.7115 17.5593 17.7836 16.6833 18.6709C15.8073 19.5582 14.7462 20.0012 13.5 20Z"
                                            fill="currentColor" />
                                    </svg>

                                    <span>My Updates</span>
                                </Link>
                            </div>
                            <div class="text-black-light hover:text-orange">
                                <Link :href="route('my-account.notifications')" @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-5 py-2 text-[15px]  transition-colors">
                                    <svg width="16" height="19" viewBox="0 0 16 19" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M14.2222 13.5714V8.86667C13.7778 8.95714 13.3333 9.04762 12.8889 9.04762H12.4444V14.4762H3.55556V8.14286C3.55556 5.60952 5.51111 3.61905 8 3.61905C8.08889 2.44286 8.62222 1.44762 9.33333 0.633333C9.06667 0.271429 8.53333 0 8 0C7.02222 0 6.22222 0.814286 6.22222 1.80952V2.08095C3.55556 2.89524 1.77778 5.3381 1.77778 8.14286V13.5714L0 15.381V16.2857H16V15.381L14.2222 13.5714ZM6.22222 17.1905C6.22222 18.1857 7.02222 19 8 19C8.97778 19 9.77778 18.1857 9.77778 17.1905H6.22222ZM16 4.07143C16 5.79048 14.5778 7.2381 12.8889 7.2381C11.2 7.2381 9.77778 5.79048 9.77778 4.07143C9.77778 2.35238 11.2 0.904762 12.8889 0.904762C14.5778 0.904762 16 2.35238 16 4.07143Z"
                                            fill="currentColor" />
                                    </svg>

                                    <span>Notification Centre</span>
                                </Link>
                            </div>
                            <div class="text-black-light hover:text-orange">
                                <Link :href="route('my-account.settings')" @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-5 py-2 text-[15px] transition-colors">
                                    <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.611 9.06092C15.4723 8.90583 15.3958 8.70644 15.3958 8.5C15.3958 8.29356 15.4723 8.09417 15.611 7.93908L16.7185 6.71524C16.8405 6.58153 16.9163 6.41328 16.9349 6.23464C16.9536 6.056 16.9141 5.87614 16.8223 5.72088L15.0919 2.78028C15.001 2.62519 14.8625 2.50226 14.6963 2.42901C14.5301 2.35576 14.3445 2.33592 14.1661 2.37233L12.5396 2.69529C12.3326 2.7373 12.1172 2.70344 11.9339 2.6001C11.7506 2.49677 11.6121 2.3311 11.5446 2.13437L11.0169 0.579077C10.9588 0.410272 10.8482 0.263655 10.7007 0.15995C10.5532 0.0562444 10.3763 0.000695882 10.1949 0.00115581H6.73416C6.5455 -0.00851761 6.35879 0.0427376 6.20256 0.147093C6.04633 0.251448 5.92917 0.403167 5.86897 0.579077L5.38447 2.13437C5.31698 2.3311 5.17853 2.49677 4.99523 2.6001C4.81193 2.70344 4.59647 2.7373 4.3895 2.69529L2.71968 2.37233C2.55058 2.34886 2.37819 2.37507 2.22423 2.44767C2.07027 2.52026 1.94162 2.63599 1.85449 2.78028L0.124112 5.72088C0.0299451 5.87441 -0.0123955 6.05326 0.00314371 6.23185C0.0186829 6.41044 0.0913063 6.57964 0.210631 6.71524L1.30942 7.93908C1.44813 8.09417 1.52463 8.29356 1.52463 8.5C1.52463 8.70644 1.44813 8.90583 1.30942 9.06092L0.210631 10.2848C0.0913063 10.4204 0.0186829 10.5896 0.00314371 10.7682C-0.0123955 10.9467 0.0299451 11.1256 0.124112 11.2791L1.85449 14.2197C1.94542 14.3748 2.08387 14.4977 2.2501 14.571C2.41633 14.6442 2.60186 14.6641 2.78025 14.6277L4.4068 14.3047C4.61377 14.2627 4.82924 14.2966 5.01253 14.3999C5.19583 14.5032 5.33429 14.6689 5.40177 14.8656L5.92954 16.4209C5.98974 16.5968 6.1069 16.7486 6.26313 16.8529C6.41935 16.9573 6.60606 17.0085 6.79473 16.9988H10.2555C10.4369 16.9993 10.6138 16.9438 10.7613 16.8401C10.9088 16.7363 11.0194 16.5897 11.0774 16.4209L11.6052 14.8656C11.6727 14.6689 11.8111 14.5032 11.9944 14.3999C12.1777 14.2966 12.3932 14.2627 12.6002 14.3047L14.2267 14.6277C14.4051 14.6641 14.5906 14.6442 14.7569 14.571C14.9231 14.4977 15.0615 14.3748 15.1525 14.2197L16.8828 11.2791C16.9747 11.1239 17.0141 10.944 16.9955 10.7654C16.9768 10.5867 16.9011 10.4185 16.779 10.2848L15.611 9.06092ZM14.3219 10.1998L15.014 10.9647L13.9066 12.8514L12.8857 12.6474C12.2625 12.5223 11.6143 12.6263 11.0641 12.9396C10.5139 13.253 10.0999 13.7538 9.90076 14.3472L9.57199 15.2991H7.3571L7.04563 14.3302C6.84651 13.7369 6.43254 13.236 5.8823 12.9226C5.33206 12.6093 4.68386 12.5053 4.06073 12.6304L3.0398 12.8344L1.91506 10.9562L2.60721 10.1913C3.03284 9.72381 3.26815 9.11866 3.26815 8.4915C3.26815 7.86434 3.03284 7.25919 2.60721 6.79173L1.91506 6.02684L3.0225 4.15709L4.04342 4.36106C4.66655 4.48619 5.31476 4.38221 5.865 4.06887C6.41524 3.75553 6.82921 3.25465 7.02833 2.66129L7.3571 1.70092H9.57199L9.90076 2.66979C10.0999 3.26315 10.5139 3.76403 11.0641 4.07737C11.6143 4.39071 12.2625 4.49468 12.8857 4.36956L13.9066 4.16559L15.014 6.05233L14.3219 6.81723C13.901 7.28361 13.6686 7.88526 13.6686 8.5085C13.6686 9.13173 13.901 9.73339 14.3219 10.1998ZM8.46455 5.10046C7.78007 5.10046 7.11097 5.29984 6.54185 5.67339C5.97273 6.04693 5.52916 6.57787 5.26722 7.19905C5.00528 7.82024 4.93675 8.50377 5.07028 9.16322C5.20382 9.82266 5.53342 10.4284 6.01742 10.9038C6.50141 11.3793 7.11806 11.703 7.78938 11.8342C8.46071 11.9654 9.15655 11.8981 9.78892 11.6408C10.4213 11.3835 10.9618 10.9477 11.3421 10.3887C11.7223 9.82963 11.9253 9.17237 11.9253 8.5C11.9253 7.59839 11.5607 6.7337 10.9117 6.09616C10.2627 5.45863 9.3824 5.10046 8.46455 5.10046ZM8.46455 10.1998C8.12231 10.1998 7.78776 10.1001 7.5032 9.91331C7.21864 9.72653 6.99685 9.46107 6.86588 9.15047C6.73491 8.83988 6.70065 8.49811 6.76741 8.16839C6.83418 7.83867 6.99898 7.5358 7.24098 7.29808C7.48298 7.06037 7.7913 6.89848 8.12696 6.83289C8.46263 6.76731 8.81055 6.80097 9.12673 6.92962C9.44292 7.05827 9.71317 7.27613 9.9033 7.55566C10.0934 7.83519 10.1949 8.16382 10.1949 8.5C10.1949 8.95081 10.0126 9.38315 9.68811 9.70192C9.3636 10.0207 8.92347 10.1998 8.46455 10.1998Z"
                                            fill="currentColor" />
                                    </svg>

                                    <span>Settings</span>
                                </Link>
                            </div>

                                <div class="my-1 border-t border-gray-200"></div>
                            <div class="text-black-light hover:text-orange">
                                <Link :href="route('logout')" method="post" as="button" @click="isUserMenuOpen = false"
                                    class="flex w-full items-center space-x-3 px-6 py-2 text-left text-nsmall  transition-colors">
                                    <svg width="18" height="16" class="hover:text-orange" viewBox="0 0 18 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M13.4444 11.5L17 8M17 8L13.4444 4.5M17 8H4.55556M9.88889 11.5V12.375C9.88889 13.0712 9.60794 13.7389 9.10784 14.2312C8.60774 14.7234 7.92947 15 7.22222 15H3.66667C2.95942 15 2.28115 14.7234 1.78105 14.2312C1.28095 13.7389 1 13.0712 1 12.375V3.625C1 2.92881 1.28095 2.26113 1.78105 1.76884C2.28115 1.27656 2.95942 1 3.66667 1H7.22222C7.92947 1 8.60774 1.27656 9.10784 1.76884C9.60794 2.26113 9.88889 2.92881 9.88889 3.625V4.5"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>

                                    <span>Logout</span>
                                </Link>
                            </div></div>
                        </div>
                    </div>

                    <!-- Login Button (when not logged in) -->
                    <div v-else class="flex items-center">
                        <button @click="openLoginModal"
                            class="flex items-center space-x-2 rounded-md border border-gray-light  px-3 py-1 text-large  text-black-dark transition-colors hover:bg-gray-50">
                            <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <mask id="path-1-outside-1_225_930" maskUnits="userSpaceOnUse" x="-0.800781"
                                    y="-0.800049" width="18" height="18" fill="black">
                                    <rect fill="white" x="-0.800781" y="-0.800049" width="18" height="18" />
                                    <path
                                        d="M13.6992 9.19995C13.8346 9.19995 13.9518 9.24943 14.0508 9.34839C14.1497 9.44735 14.1992 9.56453 14.1992 9.69995C14.1992 9.83537 14.1497 9.95256 14.0508 10.0515C13.9518 10.1505 13.8346 10.2 13.6992 10.2C13.5638 10.2 13.4466 10.1505 13.3477 10.0515C13.2487 9.95256 13.1992 9.83537 13.1992 9.69995C13.1992 9.56453 13.2487 9.44735 13.3477 9.34839C13.4466 9.24943 13.5638 9.19995 13.6992 9.19995ZM8.98828 9.05151C8.57682 8.77026 8.13411 8.55933 7.66016 8.4187C7.1862 8.27808 6.69922 8.20516 6.19922 8.19995C5.74089 8.19995 5.29818 8.25985 4.87109 8.37964C4.44401 8.49943 4.04557 8.6661 3.67578 8.87964C3.30599 9.09318 2.97005 9.3536 2.66797 9.66089C2.36589 9.96818 2.10547 10.3067 1.88672 10.6765C1.66797 11.0463 1.4987 11.4447 1.37891 11.8718C1.25911 12.2989 1.19922 12.7416 1.19922 13.2H0.199219C0.199219 12.5906 0.290365 11.9942 0.472656 11.4109C0.654948 10.8276 0.917969 10.2885 1.26172 9.7937C1.60547 9.29891 2.01432 8.85881 2.48828 8.47339C2.96224 8.08797 3.49089 7.7937 4.07422 7.59058C3.78255 7.40308 3.52214 7.18693 3.29297 6.94214C3.0638 6.69735 2.86589 6.42912 2.69922 6.13745C2.53255 5.84578 2.41016 5.53849 2.33203 5.21558C2.25391 4.89266 2.20964 4.55412 2.19922 4.19995C2.19922 3.64787 2.30339 3.12964 2.51172 2.64526C2.72005 2.16089 3.00391 1.73641 3.36328 1.37183C3.72266 1.00724 4.14714 0.720784 4.63672 0.512451C5.1263 0.304118 5.64714 0.199951 6.19922 0.199951C6.7513 0.199951 7.26953 0.304118 7.75391 0.512451C8.23828 0.720784 8.66276 1.00464 9.02734 1.36401C9.39193 1.72339 9.67839 2.14787 9.88672 2.63745C10.0951 3.12703 10.1992 3.64787 10.1992 4.19995C10.1992 4.54891 10.1576 4.88485 10.0742 5.20776C9.99089 5.53068 9.86589 5.84058 9.69922 6.13745C9.53255 6.43433 9.33724 6.70256 9.11328 6.94214C8.88932 7.18172 8.6263 7.39787 8.32422 7.59058C8.74609 7.74162 9.15234 7.94995 9.54297 8.21558L8.98828 9.05151ZM3.19922 4.19995C3.19922 4.61662 3.27734 5.00464 3.43359 5.36401C3.58984 5.72339 3.80339 6.0411 4.07422 6.31714C4.34505 6.59318 4.66276 6.80933 5.02734 6.96558C5.39193 7.12183 5.78255 7.19995 6.19922 7.19995C6.61068 7.19995 6.9987 7.12183 7.36328 6.96558C7.72786 6.80933 8.04557 6.59578 8.31641 6.32495C8.58724 6.05412 8.80339 5.73641 8.96484 5.37183C9.1263 5.00724 9.20443 4.61662 9.19922 4.19995C9.19922 3.78849 9.12109 3.40047 8.96484 3.03589C8.80859 2.67131 8.59505 2.3536 8.32422 2.08276C8.05339 1.81193 7.73307 1.59578 7.36328 1.43433C6.99349 1.27287 6.60547 1.19474 6.19922 1.19995C5.78255 1.19995 5.39453 1.27808 5.03516 1.43433C4.67578 1.59058 4.35807 1.80412 4.08203 2.07495C3.80599 2.34578 3.58984 2.6661 3.43359 3.03589C3.27734 3.40568 3.19922 3.7937 3.19922 4.19995ZM13.1992 7.19995C13.6107 7.19995 13.9987 7.27808 14.3633 7.43433C14.7279 7.59058 15.0456 7.80412 15.3164 8.07495C15.5872 8.34578 15.8034 8.6661 15.9648 9.03589C16.1263 9.40568 16.2044 9.7937 16.1992 10.2C16.1992 10.6166 16.1211 11.0046 15.9648 11.364C15.8086 11.7234 15.5951 12.0411 15.3242 12.3171C15.0534 12.5932 14.7331 12.8093 14.3633 12.9656C13.9935 13.1218 13.6055 13.2 13.1992 13.2C12.8607 13.2 12.5273 13.1401 12.1992 13.0203V14.2H11.1992V15.2H10.1992V16.2H7.19922V13.9968L10.2852 10.9031C10.2279 10.6635 10.1992 10.4291 10.1992 10.2C10.1992 9.78849 10.2773 9.40047 10.4336 9.03589C10.5898 8.67131 10.8034 8.3536 11.0742 8.08276C11.3451 7.81193 11.6628 7.59578 12.0273 7.43433C12.3919 7.27287 12.7826 7.19474 13.1992 7.19995ZM13.1992 12.2C13.4753 12.2 13.7331 12.1479 13.9727 12.0437C14.2122 11.9395 14.4258 11.7963 14.6133 11.614C14.8008 11.4317 14.944 11.2208 15.043 10.9812C15.1419 10.7416 15.194 10.4812 15.1992 10.2C15.1992 9.92391 15.1471 9.6661 15.043 9.42651C14.9388 9.18693 14.7956 8.97339 14.6133 8.78589C14.431 8.59839 14.2201 8.45516 13.9805 8.3562C13.7409 8.25724 13.4805 8.20516 13.1992 8.19995C12.9232 8.19995 12.6654 8.25203 12.4258 8.3562C12.1862 8.46037 11.9727 8.6036 11.7852 8.78589C11.5977 8.96818 11.4544 9.17912 11.3555 9.4187C11.2565 9.65828 11.2044 9.9187 11.1992 10.2C11.1992 10.3822 11.2227 10.5489 11.2695 10.7C11.3164 10.851 11.3711 11.0098 11.4336 11.1765L8.19922 14.4031V15.2H9.19922V14.2H10.1992V13.2H11.1992V12.489L11.9258 11.7703C12.1341 11.8901 12.3346 11.9916 12.5273 12.075C12.7201 12.1583 12.944 12.2 13.1992 12.2Z" />
                                </mask>
                                <path
                                    d="M13.6992 9.19995C13.8346 9.19995 13.9518 9.24943 14.0508 9.34839C14.1497 9.44735 14.1992 9.56453 14.1992 9.69995C14.1992 9.83537 14.1497 9.95256 14.0508 10.0515C13.9518 10.1505 13.8346 10.2 13.6992 10.2C13.5638 10.2 13.4466 10.1505 13.3477 10.0515C13.2487 9.95256 13.1992 9.83537 13.1992 9.69995C13.1992 9.56453 13.2487 9.44735 13.3477 9.34839C13.4466 9.24943 13.5638 9.19995 13.6992 9.19995ZM8.98828 9.05151C8.57682 8.77026 8.13411 8.55933 7.66016 8.4187C7.1862 8.27808 6.69922 8.20516 6.19922 8.19995C5.74089 8.19995 5.29818 8.25985 4.87109 8.37964C4.44401 8.49943 4.04557 8.6661 3.67578 8.87964C3.30599 9.09318 2.97005 9.3536 2.66797 9.66089C2.36589 9.96818 2.10547 10.3067 1.88672 10.6765C1.66797 11.0463 1.4987 11.4447 1.37891 11.8718C1.25911 12.2989 1.19922 12.7416 1.19922 13.2H0.199219C0.199219 12.5906 0.290365 11.9942 0.472656 11.4109C0.654948 10.8276 0.917969 10.2885 1.26172 9.7937C1.60547 9.29891 2.01432 8.85881 2.48828 8.47339C2.96224 8.08797 3.49089 7.7937 4.07422 7.59058C3.78255 7.40308 3.52214 7.18693 3.29297 6.94214C3.0638 6.69735 2.86589 6.42912 2.69922 6.13745C2.53255 5.84578 2.41016 5.53849 2.33203 5.21558C2.25391 4.89266 2.20964 4.55412 2.19922 4.19995C2.19922 3.64787 2.30339 3.12964 2.51172 2.64526C2.72005 2.16089 3.00391 1.73641 3.36328 1.37183C3.72266 1.00724 4.14714 0.720784 4.63672 0.512451C5.1263 0.304118 5.64714 0.199951 6.19922 0.199951C6.7513 0.199951 7.26953 0.304118 7.75391 0.512451C8.23828 0.720784 8.66276 1.00464 9.02734 1.36401C9.39193 1.72339 9.67839 2.14787 9.88672 2.63745C10.0951 3.12703 10.1992 3.64787 10.1992 4.19995C10.1992 4.54891 10.1576 4.88485 10.0742 5.20776C9.99089 5.53068 9.86589 5.84058 9.69922 6.13745C9.53255 6.43433 9.33724 6.70256 9.11328 6.94214C8.88932 7.18172 8.6263 7.39787 8.32422 7.59058C8.74609 7.74162 9.15234 7.94995 9.54297 8.21558L8.98828 9.05151ZM3.19922 4.19995C3.19922 4.61662 3.27734 5.00464 3.43359 5.36401C3.58984 5.72339 3.80339 6.0411 4.07422 6.31714C4.34505 6.59318 4.66276 6.80933 5.02734 6.96558C5.39193 7.12183 5.78255 7.19995 6.19922 7.19995C6.61068 7.19995 6.9987 7.12183 7.36328 6.96558C7.72786 6.80933 8.04557 6.59578 8.31641 6.32495C8.58724 6.05412 8.80339 5.73641 8.96484 5.37183C9.1263 5.00724 9.20443 4.61662 9.19922 4.19995C9.19922 3.78849 9.12109 3.40047 8.96484 3.03589C8.80859 2.67131 8.59505 2.3536 8.32422 2.08276C8.05339 1.81193 7.73307 1.59578 7.36328 1.43433C6.99349 1.27287 6.60547 1.19474 6.19922 1.19995C5.78255 1.19995 5.39453 1.27808 5.03516 1.43433C4.67578 1.59058 4.35807 1.80412 4.08203 2.07495C3.80599 2.34578 3.58984 2.6661 3.43359 3.03589C3.27734 3.40568 3.19922 3.7937 3.19922 4.19995ZM13.1992 7.19995C13.6107 7.19995 13.9987 7.27808 14.3633 7.43433C14.7279 7.59058 15.0456 7.80412 15.3164 8.07495C15.5872 8.34578 15.8034 8.6661 15.9648 9.03589C16.1263 9.40568 16.2044 9.7937 16.1992 10.2C16.1992 10.6166 16.1211 11.0046 15.9648 11.364C15.8086 11.7234 15.5951 12.0411 15.3242 12.3171C15.0534 12.5932 14.7331 12.8093 14.3633 12.9656C13.9935 13.1218 13.6055 13.2 13.1992 13.2C12.8607 13.2 12.5273 13.1401 12.1992 13.0203V14.2H11.1992V15.2H10.1992V16.2H7.19922V13.9968L10.2852 10.9031C10.2279 10.6635 10.1992 10.4291 10.1992 10.2C10.1992 9.78849 10.2773 9.40047 10.4336 9.03589C10.5898 8.67131 10.8034 8.3536 11.0742 8.08276C11.3451 7.81193 11.6628 7.59578 12.0273 7.43433C12.3919 7.27287 12.7826 7.19474 13.1992 7.19995ZM13.1992 12.2C13.4753 12.2 13.7331 12.1479 13.9727 12.0437C14.2122 11.9395 14.4258 11.7963 14.6133 11.614C14.8008 11.4317 14.944 11.2208 15.043 10.9812C15.1419 10.7416 15.194 10.4812 15.1992 10.2C15.1992 9.92391 15.1471 9.6661 15.043 9.42651C14.9388 9.18693 14.7956 8.97339 14.6133 8.78589C14.431 8.59839 14.2201 8.45516 13.9805 8.3562C13.7409 8.25724 13.4805 8.20516 13.1992 8.19995C12.9232 8.19995 12.6654 8.25203 12.4258 8.3562C12.1862 8.46037 11.9727 8.6036 11.7852 8.78589C11.5977 8.96818 11.4544 9.17912 11.3555 9.4187C11.2565 9.65828 11.2044 9.9187 11.1992 10.2C11.1992 10.3822 11.2227 10.5489 11.2695 10.7C11.3164 10.851 11.3711 11.0098 11.4336 11.1765L8.19922 14.4031V15.2H9.19922V14.2H10.1992V13.2H11.1992V12.489L11.9258 11.7703C12.1341 11.8901 12.3346 11.9916 12.5273 12.075C12.7201 12.1583 12.944 12.2 13.1992 12.2Z"
                                    fill="#434343" />
                                <path
                                    d="M13.6992 9.19995C13.8346 9.19995 13.9518 9.24943 14.0508 9.34839C14.1497 9.44735 14.1992 9.56453 14.1992 9.69995C14.1992 9.83537 14.1497 9.95256 14.0508 10.0515C13.9518 10.1505 13.8346 10.2 13.6992 10.2C13.5638 10.2 13.4466 10.1505 13.3477 10.0515C13.2487 9.95256 13.1992 9.83537 13.1992 9.69995C13.1992 9.56453 13.2487 9.44735 13.3477 9.34839C13.4466 9.24943 13.5638 9.19995 13.6992 9.19995ZM8.98828 9.05151C8.57682 8.77026 8.13411 8.55933 7.66016 8.4187C7.1862 8.27808 6.69922 8.20516 6.19922 8.19995C5.74089 8.19995 5.29818 8.25985 4.87109 8.37964C4.44401 8.49943 4.04557 8.6661 3.67578 8.87964C3.30599 9.09318 2.97005 9.3536 2.66797 9.66089C2.36589 9.96818 2.10547 10.3067 1.88672 10.6765C1.66797 11.0463 1.4987 11.4447 1.37891 11.8718C1.25911 12.2989 1.19922 12.7416 1.19922 13.2H0.199219C0.199219 12.5906 0.290365 11.9942 0.472656 11.4109C0.654948 10.8276 0.917969 10.2885 1.26172 9.7937C1.60547 9.29891 2.01432 8.85881 2.48828 8.47339C2.96224 8.08797 3.49089 7.7937 4.07422 7.59058C3.78255 7.40308 3.52214 7.18693 3.29297 6.94214C3.0638 6.69735 2.86589 6.42912 2.69922 6.13745C2.53255 5.84578 2.41016 5.53849 2.33203 5.21558C2.25391 4.89266 2.20964 4.55412 2.19922 4.19995C2.19922 3.64787 2.30339 3.12964 2.51172 2.64526C2.72005 2.16089 3.00391 1.73641 3.36328 1.37183C3.72266 1.00724 4.14714 0.720784 4.63672 0.512451C5.1263 0.304118 5.64714 0.199951 6.19922 0.199951C6.7513 0.199951 7.26953 0.304118 7.75391 0.512451C8.23828 0.720784 8.66276 1.00464 9.02734 1.36401C9.39193 1.72339 9.67839 2.14787 9.88672 2.63745C10.0951 3.12703 10.1992 3.64787 10.1992 4.19995C10.1992 4.54891 10.1576 4.88485 10.0742 5.20776C9.99089 5.53068 9.86589 5.84058 9.69922 6.13745C9.53255 6.43433 9.33724 6.70256 9.11328 6.94214C8.88932 7.18172 8.6263 7.39787 8.32422 7.59058C8.74609 7.74162 9.15234 7.94995 9.54297 8.21558L8.98828 9.05151ZM3.19922 4.19995C3.19922 4.61662 3.27734 5.00464 3.43359 5.36401C3.58984 5.72339 3.80339 6.0411 4.07422 6.31714C4.34505 6.59318 4.66276 6.80933 5.02734 6.96558C5.39193 7.12183 5.78255 7.19995 6.19922 7.19995C6.61068 7.19995 6.9987 7.12183 7.36328 6.96558C7.72786 6.80933 8.04557 6.59578 8.31641 6.32495C8.58724 6.05412 8.80339 5.73641 8.96484 5.37183C9.1263 5.00724 9.20443 4.61662 9.19922 4.19995C9.19922 3.78849 9.12109 3.40047 8.96484 3.03589C8.80859 2.67131 8.59505 2.3536 8.32422 2.08276C8.05339 1.81193 7.73307 1.59578 7.36328 1.43433C6.99349 1.27287 6.60547 1.19474 6.19922 1.19995C5.78255 1.19995 5.39453 1.27808 5.03516 1.43433C4.67578 1.59058 4.35807 1.80412 4.08203 2.07495C3.80599 2.34578 3.58984 2.6661 3.43359 3.03589C3.27734 3.40568 3.19922 3.7937 3.19922 4.19995ZM13.1992 7.19995C13.6107 7.19995 13.9987 7.27808 14.3633 7.43433C14.7279 7.59058 15.0456 7.80412 15.3164 8.07495C15.5872 8.34578 15.8034 8.6661 15.9648 9.03589C16.1263 9.40568 16.2044 9.7937 16.1992 10.2C16.1992 10.6166 16.1211 11.0046 15.9648 11.364C15.8086 11.7234 15.5951 12.0411 15.3242 12.3171C15.0534 12.5932 14.7331 12.8093 14.3633 12.9656C13.9935 13.1218 13.6055 13.2 13.1992 13.2C12.8607 13.2 12.5273 13.1401 12.1992 13.0203V14.2H11.1992V15.2H10.1992V16.2H7.19922V13.9968L10.2852 10.9031C10.2279 10.6635 10.1992 10.4291 10.1992 10.2C10.1992 9.78849 10.2773 9.40047 10.4336 9.03589C10.5898 8.67131 10.8034 8.3536 11.0742 8.08276C11.3451 7.81193 11.6628 7.59578 12.0273 7.43433C12.3919 7.27287 12.7826 7.19474 13.1992 7.19995ZM13.1992 12.2C13.4753 12.2 13.7331 12.1479 13.9727 12.0437C14.2122 11.9395 14.4258 11.7963 14.6133 11.614C14.8008 11.4317 14.944 11.2208 15.043 10.9812C15.1419 10.7416 15.194 10.4812 15.1992 10.2C15.1992 9.92391 15.1471 9.6661 15.043 9.42651C14.9388 9.18693 14.7956 8.97339 14.6133 8.78589C14.431 8.59839 14.2201 8.45516 13.9805 8.3562C13.7409 8.25724 13.4805 8.20516 13.1992 8.19995C12.9232 8.19995 12.6654 8.25203 12.4258 8.3562C12.1862 8.46037 11.9727 8.6036 11.7852 8.78589C11.5977 8.96818 11.4544 9.17912 11.3555 9.4187C11.2565 9.65828 11.2044 9.9187 11.1992 10.2C11.1992 10.3822 11.2227 10.5489 11.2695 10.7C11.3164 10.851 11.3711 11.0098 11.4336 11.1765L8.19922 14.4031V15.2H9.19922V14.2H10.1992V13.2H11.1992V12.489L11.9258 11.7703C12.1341 11.8901 12.3346 11.9916 12.5273 12.075C12.7201 12.1583 12.944 12.2 13.1992 12.2Z"
                                    stroke="#434343" stroke-width="0.4" mask="url(#path-1-outside-1_225_930)" />
                            </svg>


                            <span>Login</span>
                        </button>
                    </div>

                    <Link :href="route('post')"
                        class="group text-large bgc-header-btn hover:bgc-header-btn flex items-center space-x-2 py-1 px-2 text-white transition-colors rounded-sm ">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none">
                            <defs>
                                <mask id="plus-mask-header">
                                    <rect width="24" height="24" fill="white" />
                                    <!-- Plus shape in black (will be transparent/cut out) -->
                                    <rect x="11" y="4" width="2" height="16" fill="black" />
                                    <rect x="4" y="11" width="16" height="2" fill="black" />
                                </mask>
                            </defs>
                            <!-- White circle background with mask applied - plus area will be transparent -->
                            <circle cx="12" cy="12" r="12" fill="white" mask="url(#plus-mask-header)" />
                        </svg>
                        <!-- <img :src="asset('web/images/Group 1.png')"> -->
                        <span>Post free ad</span>
                    </Link>

                    <!-- Mobile Menu Button -->
                    <button @click="isMenuOpen = !isMenuOpen" class="p-2 text-gray-700 hover:text-blue-600 lg:hidden">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path v-if="!isMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Navigation Bar -->
        <div v-if="showNavbar" class="overflow-hidden transition-all duration-300 ease-in-out" :class="!isNavBarHidden
            ? 'max-h-[120px] opacity-100'
            : 'max-h-0 opacity-0'
            ">
            <WebNavigationBar :categories="categories" />
        </div>

        <!-- Search Bar Section -->
        <Transition v-if="showSearch" enter-active-class="transition-all duration-200 ease-out"
            enter-from-class="opacity-0 -translate-y-full" enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition-all duration-200 ease-in" leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-full">
            <div v-show="isSearchBarVisible"
                class="border-0 border-gray-100/30 lg:border-t xl:border-0 bg-gradient-to-r from-[#0ACF831A] to-[#A259FF1A] py-8">
                <div class="container mx-auto px-4 sm:px-6 md:px-6 lg:px-18">
                    <div class="overflow-hidden transition-all duration-300 ease-in-out" :class="isSearchBarVisible
                        ? 'max-h-[120px] opacity-100'
                        : 'mt-0 max-h-0 opacity-0'
                        ">
                        <WebSearch />
                    </div>
                </div>
            </div>
        </Transition>
    </header>

    <!-- Login Modal -->
    <LoginModal :show="isLoginModalOpen" @close="closeLoginModal" @switch-to-register="switchToRegister" />
    <RegisterModal :show="isRegisterModalOpen" @close="closeRegisterModal" @switch-to-login="switchToLogin" />
</template>
