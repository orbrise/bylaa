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
    <header class="sticky top-0 z-[1000] bg-white shadow-sm">
        <!-- Top Header Bar -->
        <div class="container mx-auto px-8 py-2 sm:px-6 lg:px-11">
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
                                            class="leading-tight font-semibold text-gray-900"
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
                                :href="route('home')"
                                @click="isUserMenuOpen = false"
                                class="flex items-center space-x-3 bg-teal-50 px-4 py-3 transition-colors "
                            >
                                <svg
                                    class="h-5 w-5 text-teal-600"
                                    fill="currentColor"
                                    viewBox="0 0 20 20"
                                >
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                    />
                                </svg>
                                <span class="text-sm font-medium text-teal-600"
                                    >Upgrade to Premium</span
                                >
                            </Link>

                            <!-- Menu Items -->
                            <div class="py-1">
                                <Link
                                    :href="route('my-account')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                    <svg
                                        class="h-5 w-5 text-gray-900 "
                                        fill="true"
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
                                    <span>My Account</span>
                                </Link>

                                <Link
                                    :href="route('my-account.my-ads')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                    <svg
                                        class="h-5 w-5 text-gray-900"
                                        fill="true"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"
                                        />
                                    </svg>
                                    <span>My Ads</span>
                                </Link>

                                <Link
                                    :href="route('home')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                    <svg
                                        class="h-5 w-5 text-gray-900"
                                        fill="true"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"
                                        />
                                    </svg>
                                    <span>My Wallet</span>
                                </Link>

                                <Link
                                    :href="route('home')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                    <svg
                                        class="h-5 w-5  text-white"
                                        fill="true"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                                        />
                                    </svg>
                                    <span>Messages</span>
                                </Link>

                                <Link
                                    :href="route('my-account.favorites')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                    <svg
                                        class="h-5 w-5 text-gray-900"
                                        fill="true"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                                        />
                                    </svg>
                                    <span>Favourite Ads</span>
                                </Link>

                                <Link
                                    :href="route('home')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                    <svg
                                        class="h-6 w-5 text-white"
                                        fill="true"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                        />
                                    </svg>
                                    <span>Reviews</span>
                                </Link>

                                <Link
                                    :href="route('home')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-2 text-sm hover:underline  text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                    <svg
                                        class="h-5 w-5 text-gray-900"
                                        fill="true"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                                        />
                                    </svg>
                                    <span>Followers</span>
                                </Link>

                                <Link
                                    :href="route('home')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                    <svg
                                        class="h-5 w-5 text-gray-900"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                                        />
                                    </svg>
                                    <span>My Updates</span>
                                </Link>

                                <Link
                                    :href="route('home')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                    <svg
                                        class="h-5 w-5 text-gray-900"
                                        fill="true"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                                        />
                                    </svg>
                                    <span>Notification Centre</span>
                                </Link>

                                <Link
                                    :href="route('home')"
                                    @click="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-900 transition-colors hover:bg-gray-200"
                                >
                                    <svg
                                        class="h-6 w-6 text-white"
                                        fill="true"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                        />
                                    </svg>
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
                                    class="flex w-full items-center space-x-3 px-4 py-2 text-left text-sm text-gray-900 transition-colors hover:bg-red-50"
                                >
                                    <svg
                                        class="h-5 w-5 text-black"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                                        />
                                    </svg>
                                    <span>Log out</span>
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Login Button (when not logged in) -->
                    <div v-else class="flex items-center">
                        <button
                            @click="openLoginModal"
                            class="flex items-center space-x-2 rounded-sm border border-gray-300 bg-white px-3 py-2 text-lg font-medium text-gray-700 transition-colors hover:bg-gray-50"
                        >
                            <img
                                :src="asset('web/images/login-icon.png')"
                                alt="Login"
                                class="h-5 w-5 shrink-0"
                            />
                            <span>Login</span>
                        </button>
                    </div>

                    <Link
                        :href="route('post')"
                        class="group text-lg font-medium bgc-header-btn hover:bgc-header-btn flex items-center space-x-2 py-2 px-3 text-white transition-colors rounded-sm "
                    >
                        <svg
                            class="h-5 w-5 shrink-0"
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
                        <span class="text-lg">Post free ad</span>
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
                class="border-0 border-gray-100/30 lg:border-t xl:border-0 bg-gradient-to-r from-[#0ACF831A] to-[#A259FF1A] p-8"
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
