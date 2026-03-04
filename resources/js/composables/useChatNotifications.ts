import { onMounted, onUnmounted } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import { incrementUnreadNotificationCount } from '@/composables/useUnreadNotificationCount';

declare global {
    interface Window {
        Echo?: {
            private: (channel: string) => {
                listen: (event: string, callback: (payload: unknown) => void) => void;
                leave: (channel: string) => void;
            };
        };
    }
}

/**
 * Live notifications via WebSocket only — no polling, no page refresh.
 * Subscribes to the current user's private notification channel on every page.
 * All latest notifications are pushed in real time over the user's channel.
 * Requires Laravel Reverb + Echo (WebSocket).
 */
export function useChatNotifications() {
    const page = usePage();
    const { route } = useRoute();
    const { toast } = useSweetAlert();

    let channelName: string | null = null;

    onMounted(() => {
        const userId = (page.props.auth?.user as { id?: number } | undefined)?.id;
        if (!userId || typeof window === 'undefined' || !window.Echo) return;

        // User's private WebSocket channel — single source for live notifications on every page
        channelName = `App.Models.User.${userId}`;
        try {
            const channel = window.Echo.private(channelName);
            channel.listen('ChatMessageReceived', (payload: unknown) => {
                const data = payload as {
                    data?: {
                        sender_name?: string;
                        body?: string | null;
                        conversation_id?: number;
                        ad?: { slug?: string } | null;
                    };
                };
                const d = data?.data;
                if (!d) return;
                incrementUnreadNotificationCount();
                const senderName = d.sender_name ?? 'Someone';
                const body = d.body?.trim();
                const preview = body ? (body.length > 60 ? body.slice(0, 60) + '…' : body) : '📷 Sent a photo';
                const messagesUrl = route('my-account.messages');
                toast(`${senderName}: ${preview}`, 'info');
                // Optional: make toast clickable to open messages
                const toastEl = document.querySelector('.swal2-container .swal2-popup');
                if (toastEl) {
                    toastEl.style.cursor = 'pointer';
                    toastEl.addEventListener('click', () => {
                        router.visit(messagesUrl);
                    });
                }
            });
        } catch {
            // Echo not configured or subscription failed
        }
    });

    onUnmounted(() => {
        if (channelName && typeof window !== 'undefined' && window.Echo) {
            try {
                window.Echo.leave(channelName);
            } catch {
                //
            }
            channelName = null;
        }
    });
}
