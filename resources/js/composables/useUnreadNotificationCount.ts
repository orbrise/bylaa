import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

/**
 * Reactive unread notification count for the header bell.
 * Syncs from page.props on load/navigation, and can be incremented
 * when a new notification arrives via Echo (real-time).
 */
const unreadCountRef = ref<number>(0);

export function useUnreadNotificationCount() {
    const page = usePage();

    const fromProps = computed(() => {
        const props = page.props as Record<string, unknown> | undefined;
        if (!props || typeof props !== 'object') return 0;
        const raw = props.unreadNotificationCount;
        if (typeof raw === 'number' && Number.isFinite(raw)) return Math.max(0, Math.floor(raw));
        const n = Number(raw);
        return Number.isFinite(n) ? Math.max(0, Math.floor(n)) : 0;
    });

    // Sync from page props when they change (e.g. after navigation)
    watch(
        fromProps,
        (val) => {
            unreadCountRef.value = val;
        },
        { immediate: true }
    );

    const unreadCount = computed(() => unreadCountRef.value);

    /** Increment count when a new notification arrives via Echo (real-time) */
    function increment() {
        unreadCountRef.value = Math.min(99, unreadCountRef.value + 1);
    }

    /** Sync from server (e.g. after marking as read on notifications page) */
    function syncFromProps() {
        unreadCountRef.value = fromProps.value;
    }

    return { unreadCount, increment, syncFromProps };
}

/** Call from Echo listener when a new notification arrives (e.g. in useChatNotifications) */
export function incrementUnreadNotificationCount(): void {
    unreadCountRef.value = Math.min(99, unreadCountRef.value + 1);
}

/** Reset unread count to 0 (e.g. after marking all as read) */
export function resetUnreadNotificationCount(): void {
    unreadCountRef.value = 0;
}
