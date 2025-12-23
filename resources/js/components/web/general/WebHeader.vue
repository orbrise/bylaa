<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted, Transition } from 'vue';
import { asset } from '@/lib/utils';
import WebSearch from './WebSearch.vue';
import LoginModal from './LoginModal.vue';
import RegisterModal from './RegisterModal.vue';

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
const isSeeAllMenuOpen = ref(false);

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
const seeAllMenuRef = ref<HTMLElement | null>(null);

const categories = [
    'See all',
    'Classes',
    'Community',
    'Events',
    'For Sale',
    'Industrial',
    'Jobs',
    'Personals',
    '#Dating',
    'Real Estate',
    'Services',
    'Vehicles',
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
    if (countryMenuRef.value && !countryMenuRef.value.contains(event.target as Node)) {
        isCountryMenuOpen.value = false;
    }
    if (userMenuRef.value && !userMenuRef.value.contains(event.target as Node)) {
        isUserMenuOpen.value = false;
    }
    if (seeAllMenuRef.value && !seeAllMenuRef.value.contains(event.target as Node)) {
        isSeeAllMenuOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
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
    <header class="bg-white sticky top-0 z-[100] shadow-sm">
        <!-- Top Header Bar -->
        <div class="border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-14">
                    <!-- Logo Section -->
                    <div class="flex items-center space-x-2">
                        <Link href="/" class="flex items-center space-x-2">
                            <!-- Bylaa Logo with Country Flag -->
                            <div class="flex items-center space-x-2">
                                <img
                                    :src="asset('web/images/logo/Bylaa_logo.png')"
                                    alt="Bylaa"
                                    class="h-8 w-auto object-contain"
                                />
                                <!-- Pakistan Flag Icon positioned to the right of logo -->
                                <div class="w-5 h-5 bg-transparent rounded-full flex items-center justify-center p-1 shadow-sm">
                                    <img
                                        :src="asset('web/images/PK.svg')"
                                        alt="Pakistan"
                                        class="w-full h-full object-contain"
                                    />
                                </div>
                            </div>
                            <span class="text-sm text-gray-700 ml-2">Free classifieds Pakistan</span>
                        </Link>
                    </div>

                    <!-- Right Side Actions -->
                    <div class="flex items-center space-x-4">
                        <!-- Shopping Cart -->
                        <Link href="/cart" class="relative">
                            <svg
                                class="w-6 h-6 text-gray-700 hover:text-blue-600 transition-colors"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                                />
                            </svg>
                            <span
                                v-if="cartCount > 0"
                                class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center"
                            >
                                {{ cartCount }}
                            </span>
                        </Link>

                        <!-- Help Centre -->
                        <Link
                            href="/help"
                            class="text-gray-700 hover:text-blue-600 font-medium transition-colors text-sm"
                        >
                            Help Centre
                        </Link>

                        <!-- Country/Language Selector -->
                        <div class="relative" ref="countryMenuRef">
                            <button
                                @click.stop="isCountryMenuOpen = !isCountryMenuOpen"
                                class="flex items-center space-x-1 text-gray-700 hover:text-blue-600 transition-colors"
                            >
                                <img
                                    :src="asset('web/images/PK.svg')"
                                    alt="Pakistan"
                                    class="w-5 h-5"
                                />
                                <svg
                                    class="w-4 h-4 transition-transform"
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
                            </button>
                            <!-- Country Dropdown Menu -->
                            <div
                                v-if="isCountryMenuOpen"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-[1000] overflow-hidden"
                            >
                                <div class="py-1">
                                    <button
                                        v-for="country in countries"
                                        :key="country"
                                        @click.stop="selectCountry(country)"
                                        class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                        :class="{
                                            'bg-blue-50 text-blue-600': selectedCountry === country,
                                        }"
                                    >
                                        {{ country }}
                                    </button>
                                    <div class="border-t border-gray-200 mt-1"></div>
                                    <button
                                        @click.stop="isCountryMenuOpen = false"
                                        class="w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-gray-100 transition-colors font-medium"
                                    >
                                        Show all
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Post Free Ad Button -->
                        <Link
                            href="/post"
                            class="bg-[#ed9612] text-white px-4 py-2 rounded-md hover:bg-[#ed9612]/80 font-medium transition-colors flex items-center space-x-2"
                        >
                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 4v16m8-8H4"
                                />
                            </svg>
                            <span>Post free ad</span>
                        </Link>

                        <!-- User Profile (when logged in) -->
                        <div v-if="isLoggedIn" class="relative" ref="userMenuRef">
                            <button
                                @click.stop="isUserMenuOpen = !isUserMenuOpen"
                                class="flex items-center space-x-2"
                            >
                                <div class="w-8 h-8 bg-yellow-300 rounded-full flex items-center justify-center">
                                    <svg
                                        class="w-5 h-5 text-gray-700"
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
                                <span class="text-sm font-medium text-gray-700 hidden md:block"
                                    >{{ userName }}</span
                                >
                                <svg
                                    class="w-4 h-4 text-gray-700 transition-transform"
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
                                class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-xl border border-gray-200 z-[1000] overflow-hidden max-h-[80vh] overflow-y-auto"
                            >
                                <!-- User Info -->
                                <div class="px-4 py-3 border-b border-gray-200">
                                    <div class="font-semibold text-gray-900">{{ userName }}</div>
                                    <div class="text-sm text-gray-500">{{ userEmail }}</div>
                                </div>

                                <!-- Upgrade to Premium -->
                                <Link
                                    href="/premium"
                                    @click.stop="isUserMenuOpen = false"
                                    class="flex items-center space-x-3 px-4 py-3 bg-blue-50 hover:bg-blue-100 transition-colors"
                                >
                                    <svg
                                        class="w-5 h-5 text-blue-600"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                        />
                                    </svg>
                                    <span class="text-sm font-medium text-blue-600"
                                        >Upgrade to Premium</span
                                    >
                                </Link>

                                <!-- Menu Items -->
                                <div class="py-1">
                                    <Link
                                        href="/my-locanto"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                    >
                                        <svg
                                            class="w-5 h-5"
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
                                        <span>My Locanto</span>
                                    </Link>

                                    <Link
                                        href="/my-ads"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                    >
                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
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
                                        href="/my-wallet"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                    >
                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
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
                                        href="/messages"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                    >
                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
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
                                        href="/favourite-ads"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                    >
                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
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
                                        href="/reviews"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                    >
                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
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
                                        href="/followers"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                    >
                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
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
                                        href="/my-updates"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                    >
                                        <svg
                                            class="w-5 h-5"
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
                                        href="/notifications"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                    >
                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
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
                                        href="/settings"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                                    >
                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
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

                                    <div class="border-t border-gray-200 my-1"></div>

                                    <Link
                                        href="/logout"
                                        method="post"
                                        as="button"
                                        @click.stop="isUserMenuOpen = false"
                                        class="flex items-center space-x-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors w-full text-left"
                                    >
                                        <svg
                                            class="w-5 h-5"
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
                                class="bg-blue-700 text-white px-4 py-2 rounded-md hover:bg-blue-800 font-medium transition-colors"
                            >
                                Log in
                            </button>
                        </div>

                        <!-- Mobile Menu Button -->
                        <button
                            @click="isMenuOpen = !isMenuOpen"
                            class="lg:hidden p-2 text-gray-700 hover:text-blue-600"
                        >
                            <svg
                                class="w-6 h-6"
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
        </div>

        <!-- Navigation Bar -->
        <nav class="relative z-[100]" style="background-color: var(--primary-color, #256678);">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center space-x-6 overflow-x-auto py-3">
                    <!-- See All Category with Dropdown -->
                    <div class="relative shrink-0" ref="seeAllMenuRef">
                        <button
                            @click.stop="isSeeAllMenuOpen = !isSeeAllMenuOpen"
                            class="text-white hover:text-gray-200 font-medium whitespace-nowrap transition-colors text-sm flex items-center"
                        >
                            See all
                            <svg
                                class="w-4 h-4 ml-1 transition-transform"
                                :class="{ 'rotate-180': isSeeAllMenuOpen }"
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

                        
                    </div>

                    <!-- Other Categories -->
                    <Link
                        v-for="category in categories.filter((c) => c !== 'See all')"
                        :key="category"
                        :href="`/category/${category.toLowerCase().replace(/[#\s]/g, '-')}`"
                        class="text-white hover:text-gray-200 font-medium whitespace-nowrap transition-colors text-sm flex items-center"
                    >
                        {{ category }}
                    </Link>
                </div>
            </div>
        </nav>

        <!-- Search Bar Section -->
        <div class="border-b border-gray-200 py-2" style="background-color: var(--primary-color, #256678);">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <WebSearch />
            </div>
        </div>

        <!-- See All Dropdown Menu -->
        <Transition
        enter-active-class="transition ease-out duration-200"
        enter-from-class="opacity-0 translate-y-1"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition ease-in duration-150"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-1"
    >
        <div
            v-if="isSeeAllMenuOpen"
            class="absolute top-full left-0 mt-2 w-[800px] bg-white shadow-2xl border border-gray-200 z-[1000] rounded-lg overflow-y-auto max-h-[600px]"
        >
        <div class="p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Free Classifieds</h3>
            <div class="grid grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-6">
                    <div
                        v-for="cat in seeAllCategories.left"
                        :key="cat.name"
                        class="space-y-2"
                    >
                        <div class="flex items-center space-x-2">
                            <span class="text-2xl">{{ cat.icon }}</span>
                            <Link
                                :href="`/category/${cat.name.toLowerCase().replace(/[&,\s]/g, '-')}`"
                                @click.stop="isSeeAllMenuOpen = false"
                                class="font-semibold text-gray-900 hover:text-teal-700 transition-colors"
                            >
                                {{ cat.name }}
                            </Link>
                        </div>
                        <ul class="space-y-1 ml-8">
                            <li
                                v-for="subcat in cat.subcategories"
                                :key="subcat"
                            >
                                <Link
                                    :href="`/category/${cat.name.toLowerCase().replace(/[&,\s]/g, '-')}/${subcat.toLowerCase().replace(/[&,\s]/g, '-')}`"
                                    @click.stop="isSeeAllMenuOpen = false"
                                    class="text-sm text-gray-600 hover:text-teal-700 transition-colors"
                                >
                                    {{ subcat }}
                                </Link>
                            </li>
                            <li v-if="cat.moreLink">
                                <Link
                                    :href="cat.moreLink"
                                    @click.stop="isSeeAllMenuOpen = false"
                                    class="text-sm text-teal-700 font-medium hover:text-teal-800 transition-colors"
                                >
                                    More {{ cat.name }} »
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <div
                        v-for="cat in seeAllCategories.right"
                        :key="cat.name"
                        class="space-y-2"
                    >
                        <div class="flex items-center space-x-2">
                            <span class="text-2xl">{{ cat.icon }}</span>
                            <Link
                                :href="`/category/${cat.name.toLowerCase().replace(/[&,\s]/g, '-')}`"
                                @click.stop="isSeeAllMenuOpen = false"
                                class="font-semibold text-gray-900 hover:text-teal-700 transition-colors"
                            >
                                {{ cat.name }}
                            </Link>
                        </div>
                        <ul class="space-y-1 ml-8">
                            <li
                                v-for="subcat in cat.subcategories"
                                :key="subcat"
                            >
                                <Link
                                    :href="`/category/${cat.name.toLowerCase().replace(/[&,\s]/g, '-')}/${subcat.toLowerCase().replace(/[&,\s]/g, '-')}`"
                                    @click.stop="isSeeAllMenuOpen = false"
                                    class="text-sm text-gray-600 hover:text-teal-700 transition-colors"
                                >
                                    {{ subcat }}
                                </Link>
                            </li>
                            <li v-if="cat.moreLink">
                                <Link
                                    :href="cat.moreLink"
                                    @click.stop="isSeeAllMenuOpen = false"
                                    class="text-sm text-teal-700 font-medium hover:text-teal-800 transition-colors"
                                >
                                    More {{ cat.name }} »
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </Transition>
    </header>

    <!-- Login Modal -->
    <LoginModal :show="isLoginModalOpen" @close="closeLoginModal" @switch-to-register="switchToRegister" />
    <RegisterModal :show="isRegisterModalOpen" @close="closeRegisterModal" @switch-to-login="switchToLogin" />
</template>
