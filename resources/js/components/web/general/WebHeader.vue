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
const isSearchBarVisible = ref(true);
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

    // Hide only AFTER passing 20px
    if (y > SEARCH_HIDE_AT && isSearchBarVisible.value) {
        isSearchBarVisible.value = false;
    }

    // Show only when REALLY near top
    if (y < SEARCH_SHOW_AT && !isSearchBarVisible.value) {
        isSearchBarVisible.value = true;
    }

    /* ---------------- NAVBAR ---------------- */

    if (y > NAV_HIDE_AT && !isNavBarHidden.value) {
        isNavBarHidden.value = true;
    }

    if (y < NAV_SHOW_AT && isNavBarHidden.value) {
        isNavBarHidden.value = false;
    }

    lastScrollY.value = y;
};


onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    window.addEventListener('scroll', handleScroll, { passive: true });
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    window.removeEventListener('scroll', handleScroll);
});

const selectCountry = (country: string) => {
    selectedCountry.value = country;
    isCountryMenuOpen.value = false;
};

// Categories dropdown data
const seeAllCategories = {
    left: [
        {
            name: 'Fashion & Beauty',
            icon: '👗',
            iconColor: 'text-pink-600',
            subcategories: [
                'Accessories & Jewellery',
                'Health & Beauty Products',
                "Men's Clothes",
                "Women's Clothes",
            ],
        },
        {
            name: 'Baby & Kids',
            icon: '🧸',
            iconColor: 'text-teal-600',
            subcategories: [
                'Baby & Kids Clothes',
                'Buggies & Pushchairs',
                'Carriers & Child Seats',
                "Children's Furniture",
            ],
            moreLink: '/category/baby-kids',
        },
        {
            name: 'Personals',
            icon: '❤️',
            iconColor: 'text-red-600',
            subcategories: ['Dating', 'Friendship', 'Romance'],
        },
        {
            name: 'Events',
            icon: '🏛️',
            iconColor: 'text-purple-600',
            subcategories: ['Concerts', 'Festivals', 'Workshops', 'Meetups'],
        },
    ],
    right: [
        {
            name: 'Music, Movies & Books',
            icon: '🎧',
            iconColor: 'text-blue-600',
            subcategories: [
                'Books',
                'CDs & Records',
                'Movies, Blu-rays & DVDs',
                'Office Supplies & Stationery',
            ],
        },
        {
            name: 'Vehicles',
            icon: '🚗',
            iconColor: 'text-purple-600',
            subcategories: [
                'Cars',
                'Auto Rickshaws',
                'Cycles',
                'Motorcycles & Motorbikes',
            ],
            moreLink: '/category/vehicles',
        },
    ],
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
                        <div
                            class="relative inline-flex items-center overflow-visible"
                        >
                            <img
                                :src="asset('web/images/logo/logo.svg')"
                                alt="Bylaa"
                                class="h-9 w-auto object-contain lg:h-10"
                            />

                            <!-- <div
                                class="absolute top-0 -right-2 z-10 flex h-5 items-center justify-center rounded-full bg-white shadow-sm"
                            >
                                <img
                                    :src="asset('web/images/PK.svg')"
                                    alt="Pakistan"
                                    class="h-full w-full object-contain"
                                />
                            </div> -->
                        </div>
                    </Link>
                </div>

                <!-- Right: Login / User (small) -->
                <div class="flex w-1/3 items-center justify-end">
                    <div v-if="isLoggedIn" class="relative">
                        <button
                            @click.stop="isUserMenuOpen = !isUserMenuOpen"
                            class="flex items-center space-x-2 "
                        >
                            <div
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-yellow-300"
                            >
                                <svg
                                    class="h-4 w-4 text-gray-700"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                    />
                                </svg>
                            </div>
                        </button>
                    </div>

                    <div v-else class="flex items-center">
                        <button
                            @click="openLoginModal"
                            class="flex items-center space-x-2 rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 transition-colors hover:bg-gray-50"
                        >
                            <img
                                :src="asset('web/images/login-icon.png')"
                                alt="Login"
                                class="h-5 w-5 shrink-0"
                            />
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
                        <!-- Bylaa Logo with Country Flag -->
                        <!-- <div
                            class="relative inline-flex items-center overflow-visible"
                        > -->
                            <!-- Company Logo -->
                            <img
                                :src="asset('web/images/logo/logo.svg')"
                                alt="Bylaa"
                                class=" w-auto items-center overflow-visible object-contain"
                            />

                            <!-- Pakistan Flag (Top Right of Logo) -->
                            <!-- <div
                                class="absolute top-0 -right-4 z-10 flex h-5 items-center justify-center rounded-full bg-white shadow-sm"
                            >
                                <img
                                    :src="asset('web/images/PK.svg')"
                                    alt="Pakistan"
                                    class="h-full w-full object-contain"
                                />
                            </div> -->
                        <!-- </div> -->

                        <!-- <span class="mt-7 ml-2 text-xl font-bold text-black"
                            >Free classifieds Pakistan</span
                        > -->
                    </Link>
                </div>

                <!-- Right Side Actions -->
                <div class="flex items-center gap-5">
                    <!-- Help Centre -->
                    <!-- <Link
                        :href="route('home')"
                        class="text-md font-medium text-blue-800/90 transition duration-200 hover:underline"
                    >
                        Help Centre
                    </Link> -->

                    <!-- Country/Language Selector -->
                    <!-- <div class="relative" ref="countryMenuRef">
                        <button
                            @click.stop="isCountryMenuOpen = !isCountryMenuOpen"
                            class="flex items-center space-x-1 px-2 py-1 text-gray-700 transition-colors hover:bg-gray-200"
                        >
                            <img
                                :src="asset('web/images/PK.svg')"
                                alt="Pakistan"
                                class="h-6"
                            />
                            <svg
                                class="h-4 w-4 transition-transform"
                                :class="{ 'rotate-180': isCountryMenuOpen }"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"
                                />
                            </svg>
                        </button> -->
                        <!-- Country Dropdown Menu -->
                        <!-- <div
                            v-if="isCountryMenuOpen"
                            class="absolute right-0 z-[1000] mt-2 w-48 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg"
                        >
                            <div class="py-1">
                                <button
                                    v-for="country in countries"
                                    :key="country"
                                    @click.stop="selectCountry(country)"
                                    class="w-full px-4 py-2 text-left text-sm text-gray-700 transition-colors hover:bg-gray-100"
                                    :class="{
                                        'bg-blue-50 text-blue-600':
                                            selectedCountry === country,
                                    }"
                                >
                                    {{ country }}
                                </button>
                                <div
                                    class="mt-1 border-t border-gray-200"
                                ></div>
                                <button
                                    @click.stop="isCountryMenuOpen = false"
                                    class="w-full px-4 py-2 text-left text-sm font-medium text-blue-600 transition-colors hover:bg-gray-100"
                                >
                                    Show all
                                </button>
                            </div> -->
                        <!-- </div> -->
                    <!-- </div> -->

                    <!-- Post Free Ad Button -->


                    <!-- User Profile (when logged in) -->
                    <div v-if="isLoggedIn" class="relative" ref="userMenuRef">
                        <button
                            @click.stop="isUserMenuOpen = !isUserMenuOpen"
                            class="flex items-center space-x-2 rounded-md bg-gray-200 px-2 py-1"
                        >
                            <div
                                class="flex h-8 w-8 items-center justify-center"
                            >
                                <img
                                    :src="asset('web/images/no_avatar_mobile.png')"
                                    alt=""
                                    className="h-8 w-8 rounded-full object-cover"
                                />
                            </div>
                            <span
                                class="text- hidden font-medium text-gray-700 md:block"
                                >{{ userName }}</span
                            >
                            <svg
                                class="h-4 w-4 text-gray-700 transition-transform"
                                :class="{ 'rotate-180': isUserMenuOpen }"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"
                                />
                            </svg>
                        </button>
                        <!-- User Dropdown Menu -->
                        <div
                            v-if="isUserMenuOpen"
                            class="absolute right-0 z-[1000] mt-2 max-h-[80vh] w-64 overflow-hidden overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-xl"
                        >
                            <!-- User Info -->
                            <div class="border-b border-gray-200 px-4 py-3">
                                <div class="flex items-center space-x-3">
                                    <!-- Avatar -->
                                    <img
                                        :src="asset('web/images/no_avatar_mobile.png')"
                                        alt=""
                                        class="h-7 w-7 rounded-full object-cover"
                                    />

                                    <!-- Name + Email -->
                                    <div class="flex flex-col justify-center">
                                        <p
                                            class="leading-tight font-semibold text-slate-600"
                                        >
                                            {{ userName }}
                                        </p>
                                        <p
                                            class="text-sm leading-tight text-gray-500"
                                        >
                                            {{ userEmail }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Upgrade to Premium -->
                            <Link
                                :href="route('upgrade-account')"
                                @click="isUserMenuOpen = false"
                                class="flex items-center space-x-1 px-4 py-3 transition-colors "
                            >
                                <img
                                        :src="asset('web/images/1398.svg')"
                                        alt=""
                                        class="h-7 w-7 rounded-full object-cover"
                                    />
                                <span class="text-[15px] font-medium text-blue-500"
                                    >Upgrade to Premium</span
                                >
                            </Link>

                            <!-- Menu Items -->
                            <div class="py-1">
                                <Link
                                    :href="route('my-account')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px] font-medium text-slate-600 transition-colors hover:bg-gray-200"
                                >
                                <img
                                        :src="asset('web/images/World.png')"
                                        alt=""

                                    />

                                    <span>My Account</span>
                                </Link>

                                <Link
                                    :href="route('my-account.my-ads')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px] font-medium text-slate-600 transition-colors hover:bg-gray-200"
                                >
                                     <img
                                    :src="asset('web/images/myadds.png')"
                                    alt=""

                                />
                                    <span>My Ads</span>
                                </Link>

                                <Link
                                    :href="route('my-account.wallet')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px] font-medium text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                     <img
                                    :src="asset('web/images/mywallet.png')"
                                    alt=""

                                />
                                    <span>My Wallet</span>
                                </Link>

                                <Link
                                    :href="route('my-account.messages')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px] font-medium text-slate-600 transition-colors hover:bg-gray-200"
                                >
                                     <img
                                    :src="asset('web/images/messages.png')"
                                    alt=""

                                />
                                    <span>Messages</span>
                                </Link>

                                <Link
                                    :href="route('my-account.favorites')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px] font-medium text-slate-600 transition-colors hover:bg-gray-200"
                                >
                                     <img
                                    :src="asset('web/images/favourite.png')"
                                    alt=""

                                />
                                    <span>Favourite Ads</span>
                                </Link>

                                <Link
                                    :href="route('my-account.reviews')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px]  font-medium text-slate-600 transition-colors hover:bg-gray-200"
                                >
                                     <img
                                    :src="asset('web/images/reviews.png')"
                                    alt=""

                                />
                                    <span>Reviews</span>
                                </Link>

                                <Link
                                    :href="route('home')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px] font-medium  text-slate-600 transition-colors hover:bg-gray-200"
                                >
                                     <img
                                    :src="asset('web/images/followers.png')"
                                    alt=""

                                />
                                    <span>Followers</span>
                                </Link>

                                <Link
                                    :href="route('home')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px] font-medium text-slate-600 transition-colors hover:bg-gray-200"
                                >
                                    <img
                                    :src="asset('web/images/update.png')"
                                    alt=""

                                />
                                    <span>My Updates</span>
                                </Link>

                                <Link
                                    :href="route('my-account.notifications')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px] font-medium text-slate-600 transition-colors hover:bg-gray-200"
                                >
                                     <img
                                    :src="asset('web/images/notification.png')"
                                    alt=""

                                />
                                    <span>Notification Centre</span>
                                </Link>

                                <Link
                                    :href="route('my-account.settings')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-2.5 px-5 py-2 text-[15px] font-medium text-slate-600 transition-colors hover:bg-gray-200"
                                >
                                     <img
                                    :src="asset('web/images/setting.png')"
                                    alt=""
                                />
                                    <span>Settings</span>
                                </Link>

                                <div
                                    class="my-1 border-t border-gray-200"
                                ></div>

                                <Link
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                    @click="isUserMenuOpen = false"
                                    class="flex w-full items-center space-x-2 px-6 py-2 text-left text-nsmall  font-medium text-bgc-bright transition-colors hover:bg-red-50"
                                >
                                  <img
                                    :src="asset('web/images/logout.png')"
                                    alt=""
                                />
                                    <span>Log out</span>
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Login Button (when not logged in) -->
                    <div v-else class="flex items-center">
                        <button
                            @click="openLoginModal"
                            class="flex items-center space-x-2 rounded-md border border-gray-300 bgc-border-login px-4 py-1 text-large font-medium text-bgc-nav transition-colors hover:bg-gray-50"
                        >
                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="path-1-outside-1_225_930" maskUnits="userSpaceOnUse" x="-0.800781" y="-0.800049" width="18" height="18" fill="black">
                            <rect fill="white" x="-0.800781" y="-0.800049" width="18" height="18"/>
                            <path d="M13.6992 9.19995C13.8346 9.19995 13.9518 9.24943 14.0508 9.34839C14.1497 9.44735 14.1992 9.56453 14.1992 9.69995C14.1992 9.83537 14.1497 9.95256 14.0508 10.0515C13.9518 10.1505 13.8346 10.2 13.6992 10.2C13.5638 10.2 13.4466 10.1505 13.3477 10.0515C13.2487 9.95256 13.1992 9.83537 13.1992 9.69995C13.1992 9.56453 13.2487 9.44735 13.3477 9.34839C13.4466 9.24943 13.5638 9.19995 13.6992 9.19995ZM8.98828 9.05151C8.57682 8.77026 8.13411 8.55933 7.66016 8.4187C7.1862 8.27808 6.69922 8.20516 6.19922 8.19995C5.74089 8.19995 5.29818 8.25985 4.87109 8.37964C4.44401 8.49943 4.04557 8.6661 3.67578 8.87964C3.30599 9.09318 2.97005 9.3536 2.66797 9.66089C2.36589 9.96818 2.10547 10.3067 1.88672 10.6765C1.66797 11.0463 1.4987 11.4447 1.37891 11.8718C1.25911 12.2989 1.19922 12.7416 1.19922 13.2H0.199219C0.199219 12.5906 0.290365 11.9942 0.472656 11.4109C0.654948 10.8276 0.917969 10.2885 1.26172 9.7937C1.60547 9.29891 2.01432 8.85881 2.48828 8.47339C2.96224 8.08797 3.49089 7.7937 4.07422 7.59058C3.78255 7.40308 3.52214 7.18693 3.29297 6.94214C3.0638 6.69735 2.86589 6.42912 2.69922 6.13745C2.53255 5.84578 2.41016 5.53849 2.33203 5.21558C2.25391 4.89266 2.20964 4.55412 2.19922 4.19995C2.19922 3.64787 2.30339 3.12964 2.51172 2.64526C2.72005 2.16089 3.00391 1.73641 3.36328 1.37183C3.72266 1.00724 4.14714 0.720784 4.63672 0.512451C5.1263 0.304118 5.64714 0.199951 6.19922 0.199951C6.7513 0.199951 7.26953 0.304118 7.75391 0.512451C8.23828 0.720784 8.66276 1.00464 9.02734 1.36401C9.39193 1.72339 9.67839 2.14787 9.88672 2.63745C10.0951 3.12703 10.1992 3.64787 10.1992 4.19995C10.1992 4.54891 10.1576 4.88485 10.0742 5.20776C9.99089 5.53068 9.86589 5.84058 9.69922 6.13745C9.53255 6.43433 9.33724 6.70256 9.11328 6.94214C8.88932 7.18172 8.6263 7.39787 8.32422 7.59058C8.74609 7.74162 9.15234 7.94995 9.54297 8.21558L8.98828 9.05151ZM3.19922 4.19995C3.19922 4.61662 3.27734 5.00464 3.43359 5.36401C3.58984 5.72339 3.80339 6.0411 4.07422 6.31714C4.34505 6.59318 4.66276 6.80933 5.02734 6.96558C5.39193 7.12183 5.78255 7.19995 6.19922 7.19995C6.61068 7.19995 6.9987 7.12183 7.36328 6.96558C7.72786 6.80933 8.04557 6.59578 8.31641 6.32495C8.58724 6.05412 8.80339 5.73641 8.96484 5.37183C9.1263 5.00724 9.20443 4.61662 9.19922 4.19995C9.19922 3.78849 9.12109 3.40047 8.96484 3.03589C8.80859 2.67131 8.59505 2.3536 8.32422 2.08276C8.05339 1.81193 7.73307 1.59578 7.36328 1.43433C6.99349 1.27287 6.60547 1.19474 6.19922 1.19995C5.78255 1.19995 5.39453 1.27808 5.03516 1.43433C4.67578 1.59058 4.35807 1.80412 4.08203 2.07495C3.80599 2.34578 3.58984 2.6661 3.43359 3.03589C3.27734 3.40568 3.19922 3.7937 3.19922 4.19995ZM13.1992 7.19995C13.6107 7.19995 13.9987 7.27808 14.3633 7.43433C14.7279 7.59058 15.0456 7.80412 15.3164 8.07495C15.5872 8.34578 15.8034 8.6661 15.9648 9.03589C16.1263 9.40568 16.2044 9.7937 16.1992 10.2C16.1992 10.6166 16.1211 11.0046 15.9648 11.364C15.8086 11.7234 15.5951 12.0411 15.3242 12.3171C15.0534 12.5932 14.7331 12.8093 14.3633 12.9656C13.9935 13.1218 13.6055 13.2 13.1992 13.2C12.8607 13.2 12.5273 13.1401 12.1992 13.0203V14.2H11.1992V15.2H10.1992V16.2H7.19922V13.9968L10.2852 10.9031C10.2279 10.6635 10.1992 10.4291 10.1992 10.2C10.1992 9.78849 10.2773 9.40047 10.4336 9.03589C10.5898 8.67131 10.8034 8.3536 11.0742 8.08276C11.3451 7.81193 11.6628 7.59578 12.0273 7.43433C12.3919 7.27287 12.7826 7.19474 13.1992 7.19995ZM13.1992 12.2C13.4753 12.2 13.7331 12.1479 13.9727 12.0437C14.2122 11.9395 14.4258 11.7963 14.6133 11.614C14.8008 11.4317 14.944 11.2208 15.043 10.9812C15.1419 10.7416 15.194 10.4812 15.1992 10.2C15.1992 9.92391 15.1471 9.6661 15.043 9.42651C14.9388 9.18693 14.7956 8.97339 14.6133 8.78589C14.431 8.59839 14.2201 8.45516 13.9805 8.3562C13.7409 8.25724 13.4805 8.20516 13.1992 8.19995C12.9232 8.19995 12.6654 8.25203 12.4258 8.3562C12.1862 8.46037 11.9727 8.6036 11.7852 8.78589C11.5977 8.96818 11.4544 9.17912 11.3555 9.4187C11.2565 9.65828 11.2044 9.9187 11.1992 10.2C11.1992 10.3822 11.2227 10.5489 11.2695 10.7C11.3164 10.851 11.3711 11.0098 11.4336 11.1765L8.19922 14.4031V15.2H9.19922V14.2H10.1992V13.2H11.1992V12.489L11.9258 11.7703C12.1341 11.8901 12.3346 11.9916 12.5273 12.075C12.7201 12.1583 12.944 12.2 13.1992 12.2Z"/>
                            </mask>
                            <path d="M13.6992 9.19995C13.8346 9.19995 13.9518 9.24943 14.0508 9.34839C14.1497 9.44735 14.1992 9.56453 14.1992 9.69995C14.1992 9.83537 14.1497 9.95256 14.0508 10.0515C13.9518 10.1505 13.8346 10.2 13.6992 10.2C13.5638 10.2 13.4466 10.1505 13.3477 10.0515C13.2487 9.95256 13.1992 9.83537 13.1992 9.69995C13.1992 9.56453 13.2487 9.44735 13.3477 9.34839C13.4466 9.24943 13.5638 9.19995 13.6992 9.19995ZM8.98828 9.05151C8.57682 8.77026 8.13411 8.55933 7.66016 8.4187C7.1862 8.27808 6.69922 8.20516 6.19922 8.19995C5.74089 8.19995 5.29818 8.25985 4.87109 8.37964C4.44401 8.49943 4.04557 8.6661 3.67578 8.87964C3.30599 9.09318 2.97005 9.3536 2.66797 9.66089C2.36589 9.96818 2.10547 10.3067 1.88672 10.6765C1.66797 11.0463 1.4987 11.4447 1.37891 11.8718C1.25911 12.2989 1.19922 12.7416 1.19922 13.2H0.199219C0.199219 12.5906 0.290365 11.9942 0.472656 11.4109C0.654948 10.8276 0.917969 10.2885 1.26172 9.7937C1.60547 9.29891 2.01432 8.85881 2.48828 8.47339C2.96224 8.08797 3.49089 7.7937 4.07422 7.59058C3.78255 7.40308 3.52214 7.18693 3.29297 6.94214C3.0638 6.69735 2.86589 6.42912 2.69922 6.13745C2.53255 5.84578 2.41016 5.53849 2.33203 5.21558C2.25391 4.89266 2.20964 4.55412 2.19922 4.19995C2.19922 3.64787 2.30339 3.12964 2.51172 2.64526C2.72005 2.16089 3.00391 1.73641 3.36328 1.37183C3.72266 1.00724 4.14714 0.720784 4.63672 0.512451C5.1263 0.304118 5.64714 0.199951 6.19922 0.199951C6.7513 0.199951 7.26953 0.304118 7.75391 0.512451C8.23828 0.720784 8.66276 1.00464 9.02734 1.36401C9.39193 1.72339 9.67839 2.14787 9.88672 2.63745C10.0951 3.12703 10.1992 3.64787 10.1992 4.19995C10.1992 4.54891 10.1576 4.88485 10.0742 5.20776C9.99089 5.53068 9.86589 5.84058 9.69922 6.13745C9.53255 6.43433 9.33724 6.70256 9.11328 6.94214C8.88932 7.18172 8.6263 7.39787 8.32422 7.59058C8.74609 7.74162 9.15234 7.94995 9.54297 8.21558L8.98828 9.05151ZM3.19922 4.19995C3.19922 4.61662 3.27734 5.00464 3.43359 5.36401C3.58984 5.72339 3.80339 6.0411 4.07422 6.31714C4.34505 6.59318 4.66276 6.80933 5.02734 6.96558C5.39193 7.12183 5.78255 7.19995 6.19922 7.19995C6.61068 7.19995 6.9987 7.12183 7.36328 6.96558C7.72786 6.80933 8.04557 6.59578 8.31641 6.32495C8.58724 6.05412 8.80339 5.73641 8.96484 5.37183C9.1263 5.00724 9.20443 4.61662 9.19922 4.19995C9.19922 3.78849 9.12109 3.40047 8.96484 3.03589C8.80859 2.67131 8.59505 2.3536 8.32422 2.08276C8.05339 1.81193 7.73307 1.59578 7.36328 1.43433C6.99349 1.27287 6.60547 1.19474 6.19922 1.19995C5.78255 1.19995 5.39453 1.27808 5.03516 1.43433C4.67578 1.59058 4.35807 1.80412 4.08203 2.07495C3.80599 2.34578 3.58984 2.6661 3.43359 3.03589C3.27734 3.40568 3.19922 3.7937 3.19922 4.19995ZM13.1992 7.19995C13.6107 7.19995 13.9987 7.27808 14.3633 7.43433C14.7279 7.59058 15.0456 7.80412 15.3164 8.07495C15.5872 8.34578 15.8034 8.6661 15.9648 9.03589C16.1263 9.40568 16.2044 9.7937 16.1992 10.2C16.1992 10.6166 16.1211 11.0046 15.9648 11.364C15.8086 11.7234 15.5951 12.0411 15.3242 12.3171C15.0534 12.5932 14.7331 12.8093 14.3633 12.9656C13.9935 13.1218 13.6055 13.2 13.1992 13.2C12.8607 13.2 12.5273 13.1401 12.1992 13.0203V14.2H11.1992V15.2H10.1992V16.2H7.19922V13.9968L10.2852 10.9031C10.2279 10.6635 10.1992 10.4291 10.1992 10.2C10.1992 9.78849 10.2773 9.40047 10.4336 9.03589C10.5898 8.67131 10.8034 8.3536 11.0742 8.08276C11.3451 7.81193 11.6628 7.59578 12.0273 7.43433C12.3919 7.27287 12.7826 7.19474 13.1992 7.19995ZM13.1992 12.2C13.4753 12.2 13.7331 12.1479 13.9727 12.0437C14.2122 11.9395 14.4258 11.7963 14.6133 11.614C14.8008 11.4317 14.944 11.2208 15.043 10.9812C15.1419 10.7416 15.194 10.4812 15.1992 10.2C15.1992 9.92391 15.1471 9.6661 15.043 9.42651C14.9388 9.18693 14.7956 8.97339 14.6133 8.78589C14.431 8.59839 14.2201 8.45516 13.9805 8.3562C13.7409 8.25724 13.4805 8.20516 13.1992 8.19995C12.9232 8.19995 12.6654 8.25203 12.4258 8.3562C12.1862 8.46037 11.9727 8.6036 11.7852 8.78589C11.5977 8.96818 11.4544 9.17912 11.3555 9.4187C11.2565 9.65828 11.2044 9.9187 11.1992 10.2C11.1992 10.3822 11.2227 10.5489 11.2695 10.7C11.3164 10.851 11.3711 11.0098 11.4336 11.1765L8.19922 14.4031V15.2H9.19922V14.2H10.1992V13.2H11.1992V12.489L11.9258 11.7703C12.1341 11.8901 12.3346 11.9916 12.5273 12.075C12.7201 12.1583 12.944 12.2 13.1992 12.2Z" fill="#434343"/>
                            <path d="M13.6992 9.19995C13.8346 9.19995 13.9518 9.24943 14.0508 9.34839C14.1497 9.44735 14.1992 9.56453 14.1992 9.69995C14.1992 9.83537 14.1497 9.95256 14.0508 10.0515C13.9518 10.1505 13.8346 10.2 13.6992 10.2C13.5638 10.2 13.4466 10.1505 13.3477 10.0515C13.2487 9.95256 13.1992 9.83537 13.1992 9.69995C13.1992 9.56453 13.2487 9.44735 13.3477 9.34839C13.4466 9.24943 13.5638 9.19995 13.6992 9.19995ZM8.98828 9.05151C8.57682 8.77026 8.13411 8.55933 7.66016 8.4187C7.1862 8.27808 6.69922 8.20516 6.19922 8.19995C5.74089 8.19995 5.29818 8.25985 4.87109 8.37964C4.44401 8.49943 4.04557 8.6661 3.67578 8.87964C3.30599 9.09318 2.97005 9.3536 2.66797 9.66089C2.36589 9.96818 2.10547 10.3067 1.88672 10.6765C1.66797 11.0463 1.4987 11.4447 1.37891 11.8718C1.25911 12.2989 1.19922 12.7416 1.19922 13.2H0.199219C0.199219 12.5906 0.290365 11.9942 0.472656 11.4109C0.654948 10.8276 0.917969 10.2885 1.26172 9.7937C1.60547 9.29891 2.01432 8.85881 2.48828 8.47339C2.96224 8.08797 3.49089 7.7937 4.07422 7.59058C3.78255 7.40308 3.52214 7.18693 3.29297 6.94214C3.0638 6.69735 2.86589 6.42912 2.69922 6.13745C2.53255 5.84578 2.41016 5.53849 2.33203 5.21558C2.25391 4.89266 2.20964 4.55412 2.19922 4.19995C2.19922 3.64787 2.30339 3.12964 2.51172 2.64526C2.72005 2.16089 3.00391 1.73641 3.36328 1.37183C3.72266 1.00724 4.14714 0.720784 4.63672 0.512451C5.1263 0.304118 5.64714 0.199951 6.19922 0.199951C6.7513 0.199951 7.26953 0.304118 7.75391 0.512451C8.23828 0.720784 8.66276 1.00464 9.02734 1.36401C9.39193 1.72339 9.67839 2.14787 9.88672 2.63745C10.0951 3.12703 10.1992 3.64787 10.1992 4.19995C10.1992 4.54891 10.1576 4.88485 10.0742 5.20776C9.99089 5.53068 9.86589 5.84058 9.69922 6.13745C9.53255 6.43433 9.33724 6.70256 9.11328 6.94214C8.88932 7.18172 8.6263 7.39787 8.32422 7.59058C8.74609 7.74162 9.15234 7.94995 9.54297 8.21558L8.98828 9.05151ZM3.19922 4.19995C3.19922 4.61662 3.27734 5.00464 3.43359 5.36401C3.58984 5.72339 3.80339 6.0411 4.07422 6.31714C4.34505 6.59318 4.66276 6.80933 5.02734 6.96558C5.39193 7.12183 5.78255 7.19995 6.19922 7.19995C6.61068 7.19995 6.9987 7.12183 7.36328 6.96558C7.72786 6.80933 8.04557 6.59578 8.31641 6.32495C8.58724 6.05412 8.80339 5.73641 8.96484 5.37183C9.1263 5.00724 9.20443 4.61662 9.19922 4.19995C9.19922 3.78849 9.12109 3.40047 8.96484 3.03589C8.80859 2.67131 8.59505 2.3536 8.32422 2.08276C8.05339 1.81193 7.73307 1.59578 7.36328 1.43433C6.99349 1.27287 6.60547 1.19474 6.19922 1.19995C5.78255 1.19995 5.39453 1.27808 5.03516 1.43433C4.67578 1.59058 4.35807 1.80412 4.08203 2.07495C3.80599 2.34578 3.58984 2.6661 3.43359 3.03589C3.27734 3.40568 3.19922 3.7937 3.19922 4.19995ZM13.1992 7.19995C13.6107 7.19995 13.9987 7.27808 14.3633 7.43433C14.7279 7.59058 15.0456 7.80412 15.3164 8.07495C15.5872 8.34578 15.8034 8.6661 15.9648 9.03589C16.1263 9.40568 16.2044 9.7937 16.1992 10.2C16.1992 10.6166 16.1211 11.0046 15.9648 11.364C15.8086 11.7234 15.5951 12.0411 15.3242 12.3171C15.0534 12.5932 14.7331 12.8093 14.3633 12.9656C13.9935 13.1218 13.6055 13.2 13.1992 13.2C12.8607 13.2 12.5273 13.1401 12.1992 13.0203V14.2H11.1992V15.2H10.1992V16.2H7.19922V13.9968L10.2852 10.9031C10.2279 10.6635 10.1992 10.4291 10.1992 10.2C10.1992 9.78849 10.2773 9.40047 10.4336 9.03589C10.5898 8.67131 10.8034 8.3536 11.0742 8.08276C11.3451 7.81193 11.6628 7.59578 12.0273 7.43433C12.3919 7.27287 12.7826 7.19474 13.1992 7.19995ZM13.1992 12.2C13.4753 12.2 13.7331 12.1479 13.9727 12.0437C14.2122 11.9395 14.4258 11.7963 14.6133 11.614C14.8008 11.4317 14.944 11.2208 15.043 10.9812C15.1419 10.7416 15.194 10.4812 15.1992 10.2C15.1992 9.92391 15.1471 9.6661 15.043 9.42651C14.9388 9.18693 14.7956 8.97339 14.6133 8.78589C14.431 8.59839 14.2201 8.45516 13.9805 8.3562C13.7409 8.25724 13.4805 8.20516 13.1992 8.19995C12.9232 8.19995 12.6654 8.25203 12.4258 8.3562C12.1862 8.46037 11.9727 8.6036 11.7852 8.78589C11.5977 8.96818 11.4544 9.17912 11.3555 9.4187C11.2565 9.65828 11.2044 9.9187 11.1992 10.2C11.1992 10.3822 11.2227 10.5489 11.2695 10.7C11.3164 10.851 11.3711 11.0098 11.4336 11.1765L8.19922 14.4031V15.2H9.19922V14.2H10.1992V13.2H11.1992V12.489L11.9258 11.7703C12.1341 11.8901 12.3346 11.9916 12.5273 12.075C12.7201 12.1583 12.944 12.2 13.1992 12.2Z" stroke="#434343" stroke-width="0.4" mask="url(#path-1-outside-1_225_930)"/>
                            </svg>
                            
                          
                            <span>Login</span>
                        </button>
                    </div>

                    <Link
                        :href="route('post')"
                        class="group text-large font-medium bgc-header-btn hover:bgc-header-btn flex items-center space-x-2 py-1 px-2 text-white transition-colors rounded-sm "
                    >
                        <svg
                            class="h-4 w-4 shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <defs>
                                <mask id="plus-mask-header">
                                    <rect width="24" height="24" fill="white"/>
                                    <!-- Plus shape in black (will be transparent/cut out) -->
                                    <rect x="11" y="4" width="2" height="16" fill="black"/>
                                    <rect x="4" y="11" width="16" height="2" fill="black"/>
                                </mask>
                            </defs>
                            <!-- White circle background with mask applied - plus area will be transparent -->
                            <circle
                                cx="12"
                                cy="12"
                                r="12"
                                fill="white"
                                mask="url(#plus-mask-header)"
                            />
                        </svg>
                        <!-- <img :src="asset('web/images/Group 1.png')"> -->
                        <span>Post free ad</span>
                    </Link>

                    <!-- Mobile Menu Button -->
                    <button
                        @click="isMenuOpen = !isMenuOpen"
                        class="p-2 text-gray-700 hover:text-blue-600 lg:hidden"
                    >
                        <svg
                            class="h-6 w-6"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                v-if="!isMenuOpen"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                            <path
                                v-else
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Navigation Bar -->
        <div
            class="overflow-hidden transition-all duration-300 ease-in-out"
            :class="
                !isNavBarHidden
                    ? 'max-h-[120px] opacity-100'
                    : 'max-h-0 opacity-0'
            "
        >
            <WebNavigationBar
                :categories="categories"
                :see-all-categories="seeAllCategories"
            />
        </div>

        <!-- Search Bar Section -->
        <Transition
            enter-active-class="transition-all duration-200 ease-out"
            enter-from-class="opacity-0 -translate-y-full"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition-all duration-200 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-full"
        >
            <div
                v-show="isSearchBarVisible"
                class="border-0 border-gray-100/30 lg:border-t xl:border-0 bg-gradient-to-r from-[#0ACF831A] to-[#A259FF1A] py-8"
            >
                <div class="container mx-auto px-4 sm:px-6 md:px-6 lg:px-18">
                    <div
                        class="overflow-hidden transition-all duration-300 ease-in-out"
                        :class="
                            isSearchBarVisible
                                ? 'max-h-[120px] opacity-100'
                                : 'mt-0 max-h-0 opacity-0'
                        "
                    >
                        <WebSearch />
                    </div>
                </div>
            </div>
        </Transition>
    </header>

    <!-- Login Modal -->
    <LoginModal
        :show="isLoginModalOpen"
        @close="closeLoginModal"
        @switch-to-register="switchToRegister"
    />
    <RegisterModal
        :show="isRegisterModalOpen"
        @close="closeRegisterModal"
        @switch-to-login="switchToLogin"
    />
</template>
