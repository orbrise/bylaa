<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useRoute } from '@/composables/useRoute';
import { useUnreadNotificationCount } from '@/composables/useUnreadNotificationCount';

const { route } = useRoute();
const page = usePage();
const { unreadCount } = useUnreadNotificationCount();

const props = withDefaults(defineProps<{
    /** Size variant: sm = compact (mobile/small header), md = default (large header) */
    size?: 'sm' | 'md';
}>(), {
    size: 'md',
});

const isLoggedIn = computed(() => !!page.props.auth?.user);

const sizeClasses = computed(() =>
    props.size === 'sm'
        ? 'h-8 w-8'
        : 'h-9 w-10'
);
</script>

<template>
    <Link
        v-if="isLoggedIn"
        :href="route('my-account.notifications')"
        class="relative flex items-center justify-center rounded-md text-gray-600 transition-colors"
        :class="sizeClasses"
        :aria-label="unreadCount > 0 ? `Notifications (${unreadCount} unread)` : 'Notifications'"
    >
        <svg class="shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
        </svg>
        <span
            v-if="unreadCount > 0"
            class="absolute right-0 -top-0.5 md:right-1 md:-top-0.5 z-10 flex h-3.5 w-3.5 lg:h-4 lg:w-4 bgc-orange items-center justify-center rounded-full px-1 text-[9px] xxl:text-xsmall font-semibold text-white"
        >
            {{ unreadCount > 99 ? '99+' : unreadCount }}
        </span>
    </Link>
</template>
