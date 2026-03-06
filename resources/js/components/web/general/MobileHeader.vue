<script setup lang="ts">
import { asset } from '@/lib/utils';
import { Link, usePage, router } from '@inertiajs/vue3';
import { computed, inject, ref, onMounted, onUnmounted } from 'vue';
import { useRoute } from '@/composables/useRoute';
import { useMobileSearch } from '@/composables/useMobileSearch';
import CartIconLink from './CartIconLink.vue';
import NotificationBellLink from './NotificationBellLink.vue';

const { route } = useRoute();
const page = usePage();

const props = defineProps<{
    isMenuOpen?: boolean;
    /** Optional custom title to override route-based title */
    title?: string;
    /** Optional custom back handler */
    onBack?: () => void;
}>();

const emit = defineEmits<{
    (e: 'toggle-menu'): void;
}>();

// Inject checkout step title if available (provided by Checkout page)
const checkoutStepTitle = inject<string | null>('checkoutStepTitle', null);

// Get current URL path (with query) and pathname (without query) for route matching
const currentPath = computed(() => page.url);
const pathname = computed(() => {
    const url = page.url;
    const q = url.indexOf('?');
    return q >= 0 ? url.slice(0, q) : url;
});

// Search functionality for MyAds page
const isMyAdsPage = computed(() => currentPath.value === '/my-account/my-ads');
const showSearchInput = ref(false);
const { mobileSearchQuery, setMobileSearchQuery } = useMobileSearch();

const toggleSearch = () => {
    showSearchInput.value = !showSearchInput.value;
    if (!showSearchInput.value) {
        mobileSearchQuery.value = '';
    }
};

// Close search dropdown when clicking outside
const handleClickOutside = (event: MouseEvent) => {
    if (showSearchInput.value && isMyAdsPage.value) {
        const target = event.target as HTMLElement;
        // Check if click is outside the header and dropdown
        const headerWrapper = target.closest('[data-mobile-header]');
        if (!headerWrapper) {
            showSearchInput.value = false;
        }
    }
};

// Add click outside listener
onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});
onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

// Map routes to page titles
const routeTitleMap: Record<string, string> = {
    '/listing/filters': 'Filters',
    '/cart': 'Cart',
    '/checkout': 'Contact Information', // Default checkout step (will be overridden by inject if available)
    '/my-account/my-ads': 'My Ads',
    '/my-account': 'My Account',
    '/my-account/upgrade': 'Upgrade Account',
    '/my-account/notifications': 'Notifications',
    '/my-account/messages': 'Messages',
    '/my-account/wallet': 'My Wallet',
    '/my-account/reviews': 'Reviews',
    '/my-account/settings': 'Settings',
    '/my-account/favorites': 'Favorites',
    '/my-account/wishlist': 'Wishlist',
    '/my-account/following': 'Following',
    '/my-profile': 'My Profile',
    '/post': 'Post Ad',
    '/packages': 'Packages',
    '/contact-us': 'Contact Us',
    '/privacy-policy': 'Privacy Policy',
    '/terms-and-conditions': 'Terms & Conditions',
    '/anti-scam': 'Anti Scam',
};

// Determine page title based on current route
const pageTitle = computed(() => {
    // Priority 1: Custom title prop
    if (props.title) {
        return props.title;
    }

    // Priority 2: Checkout step title (injected) - use pathname to match /checkout with or without query params
    if (checkoutStepTitle && pathname.value === '/checkout') {
        return typeof checkoutStepTitle === 'object' && 'value' in checkoutStepTitle
            ? (checkoutStepTitle as { value: string }).value
            : checkoutStepTitle;
    }

    // Priority 3: Route-based title (use pathname to ignore query params)
    if (routeTitleMap[pathname.value]) {
        return routeTitleMap[pathname.value];
    }

    // Check if path starts with any route (for nested routes)
    for (const [routePath, title] of Object.entries(routeTitleMap)) {
        if (pathname.value === routePath || pathname.value.startsWith(routePath + '/')) {
            return title;
        }
    }

    // Default: show logo
    return null;
});

// Check if back button should be shown (hide on home, login, register)
const noBackButtonPaths = ['/', '/login', '/register'];
const showBackButton = computed(() => !noBackButtonPaths.includes(pathname.value));

// Check if icons should be shown (only on home page, hidden on cart and other pages)
const showIcons = computed(() => {
    return currentPath.value === '/';
});

// Handle back navigation
const handleBack = (event: MouseEvent) => {
    event.preventDefault();

    if (props.onBack) {
        props.onBack();
    } else {
        // Use browser history to go back
        // This works with Inertia.js as it respects browser history
        if (window.history.length > 1) {
            window.history.back();
        } else {
            // If no history, go to home
            router.visit(route('home'));
        }
    }
};
</script>

<template>
    <div class="relative" data-mobile-header>
        <!-- Header Bar -->
        <div class="relative flex h-12 items-center justify-between bg-white">
            <!-- Left: Back Button (flush with myboxpd boundary, no gap) -->
            <div class="-ml-3.5  shrink-0 ">
                <button v-if="showBackButton" @click="handleBack" type="button"
                    class="flex h-10 w-10 shrink-0 items-center justify-center p-0 text-gray-700 hover:text-gray-900 transition-colors"
                    aria-label="Go back">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M0.318083 6.22234L6.46383 -1.34296e-07L8 1.55531L2.62233 7L8 12.4447L6.46383 14L0.318082 7.77766C0.114414 7.57139 -3.67213e-07 7.29166 -3.41715e-07 7C-3.16217e-07 6.70834 0.114414 6.42861 0.318083 6.22234Z"
                        fill="currentColor" />
                </svg>
                </button>
            </div>

            <!-- Center: Title or Logo (absolutely centered) -->
            <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 flex items-center justify-center">
                <h1 v-if="pageTitle" class="text-normal font-medium text-black-dark">
                    {{ pageTitle }}
                </h1>
                <Link v-else :href="route('home')" class="flex items-center justify-center">
                    <img :src="asset('web/images/logo/logo.svg')" alt="Bylaa" class="h-6 shrink-0" />
                </Link>
            </div>

            <!-- Right: Search Icon (MyAds page), Cart and Notification Icons (home page) - flush with myboxpd boundary -->
            <div class=" flex shrink-0 items-center justify-end ">
                <!-- Search Icon (only on MyAds page) -->
                <button v-if="isMyAdsPage" @click="toggleSearch"
                    class="flex h-10 w-10 shrink-0 items-center justify-center p-0 text-gray-600 transition-colors hover:text-gray-900"
                    aria-label="Search">
                    <svg class="h-6 w-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                <!-- Cart and Notification Icons (only on home page) -->
                <template v-else-if="showIcons">
                    <CartIconLink size="sm" />
                    <NotificationBellLink size="sm" />
                </template>
            </div>
        </div>

        <!-- Search Dropdown (full width below header) -->
        <div v-if="isMyAdsPage && showSearchInput"
            class="absolute top-full left-0 right-0 w-full bg-white border-b border-gray-200 shadow-md z-50">
            <div class="flex items-center px-4 py-3 gap-3">
                <div class="flex-1 relative">
                    <input
                        v-model="mobileSearchQuery"
                        type="text"
                        placeholder="Search your ads..."
                        class="w-full md:px-4 py-2.5 pl-10 pr-4 text-sm bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-colors"
                        autofocus
                    />
                    <!-- Search Icon inside input -->
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <button
                    @click="toggleSearch"
                    class="shrink-0 p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors"
                    aria-label="Close search">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M15 5L5 15M5 5L15 15"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>
