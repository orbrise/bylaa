import { onMounted, onUnmounted, ref } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { incrementUnreadNotificationCount } from '@/composables/useUnreadNotificationCount';
import { useBrowserNotifications } from '@/composables/useBrowserNotifications';

export interface BroadcastNotificationItem {
    id: string | null;
    type: string;
    data: Record<string, unknown>;
    read_at: string | null;
    created_at: string;
}

/** New notifications received via broadcast (for real-time list update in MyNotificationCentre) */
export const broadcastNotificationsRef = ref<BroadcastNotificationItem[]>([]);

function isChatMessagePayload(payload: unknown): boolean {
    const p = payload as Record<string, unknown> | undefined;
    if (!p || typeof p !== 'object') return false;
    const type = (p.type as string) ?? (p.data as Record<string, unknown>)?.type as string ?? '';
    return type === 'chat_message_received' || String(type).includes('ChatMessageReceived');
}

function normalizeBroadcastPayload(payload: unknown): BroadcastNotificationItem | null {
    const p = payload as Record<string, unknown> | undefined;
    if (!p || typeof p !== 'object') return null;
    // Handle both flat { id, type, data, created_at } and nested structures
    const id = (p.id as string) ?? null;
    const type = (p.type as string) ?? (p.data as Record<string, unknown>)?.type as string ?? 'unknown';
    const data = (p.data as Record<string, unknown>) ?? (p as Record<string, unknown>);
    const created_at = (p.created_at as string) ?? new Date().toISOString();
    return { id, type, data, read_at: null, created_at };
}

/**
 * Subscribe to user's private broadcast channel for real-time notifications.
 * - Updates header unread count immediately (no page refresh)
 * - Shows toast for chat messages
 * - Pushes new notifications to broadcastNotificationsRef for MyNotificationCentre
 */
export function useNotificationBroadcast() {
    const page = usePage();
    const { route } = useRoute();
    const { show: showBrowserNotification, syncPermission } = useBrowserNotifications();

    let channelName: string | null = null;

    function handleNotification(payload: unknown, isChatMessage: boolean) {
        incrementUnreadNotificationCount();
        const item = normalizeBroadcastPayload(payload);
        if (item) {
            broadcastNotificationsRef.value = [item, ...broadcastNotificationsRef.value].slice(0, 50);
        }
        if (isChatMessage) {
            const p = payload as { data?: { sender_name?: string; body?: string | null } };
            const d = p?.data;
            const senderName = d?.sender_name ?? 'Someone';
            const body = d?.body?.trim();
            const preview = body ? (body.length > 60 ? body.slice(0, 60) + '…' : body) : '📷 Sent a photo';
            const messagesUrl = route('my-account.messages');
            // Lazy-load sweetalert2 only when a chat toast is shown (no static link from layout)
            void import('@/composables/useSweetAlert').then(async ({ useSweetAlert }) => {
                const { toast } = useSweetAlert();
                await toast(`${senderName}: ${preview}`, 'message');
                const toastEl = document.querySelector('.swal2-container .swal2-popup') as HTMLElement | null;
                if (toastEl) {
                    toastEl.style.cursor = 'pointer';
                    toastEl.addEventListener('click', () => router.visit(messagesUrl));
                }
            });
            // Native browser/desktop notification (when user has allowed)
            syncPermission();
            showBrowserNotification(`${senderName} sent you a message`, {
                body: preview,
                url: messagesUrl,
            });
        } else {
            // Other notification types - show browser notification with link to notification centre
            const p = payload as { data?: Record<string, unknown> };
            const d = p?.data ?? {};
            const title = (d.title as string) ?? (d.type as string) ?? 'New notification';
            const body = (d.message as string) ?? (d.body as string) ?? '';
            const notificationsUrl = route('my-account.notifications');
            syncPermission();
            showBrowserNotification(title, {
                body: typeof body === 'string' ? (body.length > 100 ? body.slice(0, 100) + '…' : body) : '',
                url: notificationsUrl,
            });
        }
    }

    function subscribe(retryCount = 0) {
        const userId = (page.props.auth?.user as { id?: number } | undefined)?.id;
        if (!userId || typeof window === 'undefined') return;
        if (!window.Echo) {
            if (retryCount < 15) setTimeout(() => subscribe(retryCount + 1), 400);
            return;
        }
        channelName = `App.Models.User.${userId}`;
        try {
            const channel = window.Echo.private(channelName) as {
                listen: (e: string, cb: (p: unknown) => void) => void;
                notification?: (cb: (p: unknown) => void) => void;
            };
            // .notification() catches ALL broadcast notifications (default Laravel event)
            if (channel.notification) {
                channel.notification((payload: unknown) => {
                    const isChat = isChatMessagePayload(payload);
                    handleNotification(payload, isChat);
                });
            } else {
                channel.listen('.Illuminate\\Notifications\\Events\\BroadcastNotificationCreated', (payload: unknown) => {
                    const isChat = isChatMessagePayload(payload);
                    handleNotification(payload, isChat);
                });
            }
        } catch {
            if (retryCount < 5) setTimeout(() => subscribe(retryCount + 1), 500);
        }
    }

    onMounted(() => subscribe());

    onUnmounted(() => {
        if (channelName && typeof window !== 'undefined' && window.Echo) {
            try {
                (window.Echo as { leave?: (ch: string) => void }).leave?.(channelName);
            } catch {
                //
            }
            channelName = null;
        }
    });
}

/** Remove a notification from the broadcast list (e.g. after marking read or deleting) */
export function removeFromBroadcastList(id: string) {
    broadcastNotificationsRef.value = broadcastNotificationsRef.value.filter((n) => n.id !== id);
}
