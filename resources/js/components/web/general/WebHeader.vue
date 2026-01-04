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
                                :href="route('home')"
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
                                    :href="route('home')"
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
                                    :href="route('home')"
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
                                    :href="route('home')"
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
                                    :href="route('home')"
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
                                    :href="route('home')"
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
                                    class="flex w-full items-center space-x-2 px-6 py-2 text-left text-[15px]  font-medium text-red-400 transition-colors hover:bg-red-50"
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
                            class="flex items-center space-x-2 rounded-sm border border-gray-300 bg-white px-3 py-2 text-lg font-medium text-slate-600 transition-colors hover:bg-gray-50"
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
