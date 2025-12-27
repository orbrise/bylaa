<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const page = usePage();
const { route } = useRoute();
const currentPath = computed(() => page.url);

const menuItems = [
    {
        title: 'My Account',
        href: route('my-account'),
        icon: 'grid',
    },
    {
        title: 'My Ads',
        href: route('my-account.my-ads'),
        icon: 'megaphone',
    },
    {
        title: 'My Wallet',
        href: route('home'), // TODO: Add route when implemented
        icon: 'wallet',
    },
    {
        title: 'Messages',
        href: route('home'), // TODO: Add route when implemented
        icon: 'messages',
    },
    {
        title: 'Wishlist',
        href: route('my-account.wishlist'),
        icon: 'star',
    },
    {
        title: 'Favourite Ads',
        href: route('my-account.favorites'),
        icon: 'star',
    },
    {
        title: 'Reviews',
        href: '/my-account/reviews',
        icon: 'reviews',
    },
    {
        title: 'Followers',
        href: '/my-account/followers',
        icon: 'followers',
        badge: true,
    },
    {
        title: 'Notification Centre',
        href: '/my-account/notifications',
        icon: 'bell',
    },
    {
        title: 'Settings',
        href: '/settings/profile',
        icon: 'settings',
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
</script>

<template>
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <nav class="divide-y divide-gray-200">
            <Link
                v-for="item in menuItems"
                :key="item.href"
                :href="item.href"
                class="flex items-center justify-between px-4 py-3 transition-colors"
                :class="
                    isActive(item.href)
                        ? 'bgc-dark text-white'
                        : 'text-gray-700 hover:bg-gray-50'
                "
            >
                <div class="flex items-center space-x-3 flex-1">
                    <!-- Grid Icon -->
                    <svg
                        v-if="item.icon === 'grid'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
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

                    <!-- Megaphone Icon -->
                    <svg
                        v-else-if="item.icon === 'megaphone'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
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

                    <!-- Wallet Icon -->
                    <svg
                        v-else-if="item.icon === 'wallet'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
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

                    <!-- Messages Icon -->
                    <svg
                        v-else-if="item.icon === 'messages'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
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

                    <!-- Star Icon -->
                    <svg
                        v-else-if="item.icon === 'star'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
                        fill="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                        />
                    </svg>

                    <!-- Reviews Icon -->
                    <svg
                        v-else-if="item.icon === 'reviews'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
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

                    <!-- Followers Icon -->
                    <svg
                        v-else-if="item.icon === 'followers'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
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

                    <!-- Bell Icon -->
                    <svg
                        v-else-if="item.icon === 'bell'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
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

                    <!-- Settings Icon -->
                    <svg
                        v-else-if="item.icon === 'settings'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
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

                    <span class="font-medium">{{ item.title }}</span>
                </div>

                <!-- Badge for Followers -->
                <div
                    v-if="item.badge && !isActive(item.href)"
                    class="w-2 h-2 bg-blue-500 rounded-full"
                ></div>
            </Link>
        </nav>
    </div>
</template>
