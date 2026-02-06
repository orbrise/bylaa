<script setup lang="ts">
import { asset } from '@/lib/utils';
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import CartIconLink from './CartIconLink.vue';

const { route } = useRoute();

const props = defineProps<{
    isMenuOpen?: boolean;
}>();

const emit = defineEmits<{
    (e: 'toggle-menu'): void;
}>();

const toggleMenu = () => {
    emit('toggle-menu');
};
</script>

<template>
    <div class="flex h-12 items-center justify-between px-4 bg-white">
        <!-- Left: Hamburger Menu Button -->
        <button
            @click="toggleMenu"
            class="p-2 text-gray-700 hover:text-gray-900 transition-colors"
            aria-label="Toggle menu"
        >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

        <!-- Center: Logo -->
        <div class="flex-1 flex justify-center">
            <Link :href="route('home')" class="flex items-center">
                <div class="relative inline-flex items-center overflow-visible">
                    <img
                        :src="asset('web/images/logo/logo.svg')"
                        alt="Bylaa"
                        class="h-7 w-auto object-contain"
                    />
                </div>
            </Link>
        </div>

        <!-- Right: Cart and Notification Icons -->
        <div class="flex items-center gap-2">
            <!-- Cart Icon -->
            <CartIconLink size="sm" />

            <!-- Notification Bell Icon -->
            <button
                class="relative flex items-center justify-center h-8 w-8 text-gray-600 transition-colors hover:text-gray-900"
                aria-label="Notifications"
            >
                <svg class="h-5.5 w-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                    />
                </svg>
                <!-- Notification Badge -->
                <span
                    class="absolute right-0 top-0 z-10 flex h-3 w-3 bg-red-500 items-center justify-center rounded-full"
                ></span>
            </button>
        </div>
    </div>
</template>

