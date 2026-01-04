<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';

const page = usePage();
const { route } = useRoute();
const currentPath = computed(() => page.url);

const menuItems = [
    {
        title: 'My Account',
        href: route('my-account'),
        icon: 'World',
    },
    {
        title: 'My Ads',
        href: route('my-account.my-ads'),
        icon: 'myadds',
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
                        ? ' '
                        : 'text-gray-700 hover:bg-gray-50'
                "
            >
                <div class="flex items-center space-x-3 flex-1">
                    <!-- Grid Icon -->
                    <img
                        v-if="item.icon === 'World'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? '' : 'text-gray-600'"
                        :src="asset('assets/web/images/World.png')"
                    />

                    <!-- Megaphone Icon -->
                    <img
                        v-else-if="item.icon === 'myadds'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
                        :src="asset('assets/web/images/myadds.png')"
                        />


                    <!-- Wallet Icon -->
                    <img
                        v-else-if="item.icon === 'wallet'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
                        :src="asset('assets/web/images/mywallet.png')"
                        />

                    <!-- Messages Icon -->
                    <img
                        v-else-if="item.icon === 'messages'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
                        :src="asset('assets/web/images/messages.png')"
                        />

                    <!-- Star Icon -->
                    <img
                        v-else-if="item.icon === 'star'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
                       :src="asset('assets/web/images/starrate2.svg')"
                        />


                    <!-- Reviews Icon -->
                    <img
                        v-else-if="item.icon === 'reviews'"
                        class=""
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
                    :src="asset('assets/web/images/reviews.png')"
                        />

                    <!-- Followers Icon -->
                    <img
                        v-else-if="item.icon === 'followers'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
                        :src="asset('assets/web/images/followers.png')"
                        />

                    <!-- Bell Icon -->
                    <img
                        v-else-if="item.icon === 'bell'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
                        :src="asset('assets/web/images/notification.png')"
                        />

                    <!-- Settings Icon -->
                    <img
                        v-else-if="item.icon === 'settings'"
                        class="w-5 h-5"
                        :class="isActive(item.href) ? 'text-white' : 'text-gray-600'"
                        :src="asset('assets/web/images/setting.png')"
                        />

                    <span class="font-medium text-normal txt-slate-600 ">{{ item.title }}</span>
                </div>

                <!-- Badge for Followers -->
                 <img


                    v-if="item.badge && !isActive(item.href)"
                     :src="asset('assets/web/images/rightarrows.png')" />


            </Link>
        </nav>
    </div>
</template>
