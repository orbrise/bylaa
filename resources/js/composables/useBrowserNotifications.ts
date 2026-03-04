import { computed, ref } from 'vue';

/** Permission state: 'default' = not asked, 'granted' = allowed, 'denied' = blocked */
const permissionRef = ref<NotificationPermission>('default');

export function useBrowserNotifications() {
    const isSupported = typeof window !== 'undefined' && 'Notification' in window;

    const permission = computed(() => {
        if (!isSupported) return 'denied' as NotificationPermission;
        return permissionRef.value;
    });

    const isGranted = computed(() => permission.value === 'granted');
    const isDenied = computed(() => permission.value === 'denied');
    const canAsk = computed(() => permission.value === 'default');

    /** Sync permission from browser (e.g. after user changes it in browser settings) */
    function syncPermission() {
        if (isSupported) {
            permissionRef.value = Notification.permission;
        }
    }

    /** Request permission from the user. Returns true if granted. */
    async function requestPermission(): Promise<boolean> {
        if (!isSupported) return false;
        if (Notification.permission === 'granted') {
            permissionRef.value = 'granted';
            return true;
        }
        if (Notification.permission === 'denied') {
            permissionRef.value = 'denied';
            return false;
        }
        try {
            const result = await Notification.requestPermission();
            permissionRef.value = result;
            return result === 'granted';
        } catch {
            permissionRef.value = 'denied';
            return false;
        }
    }

    /**
     * Show a native browser/desktop notification.
     * Only works if permission is granted. Clicking opens the given URL.
     */
    function show(title: string, options?: { body?: string; icon?: string; url?: string }) {
        if (!isSupported || Notification.permission !== 'granted') return;
        try {
            const n = new Notification(title, {
                body: options?.body ?? '',
                icon: options?.icon ?? '/favicon.ico',
                tag: options?.url ?? title,
            });
            if (options?.url) {
                n.onclick = () => {
                    window.focus();
                    window.location.href = options!.url!;
                    n.close();
                };
            }
        } catch {
            // Ignore (e.g. in iframe, or notification failed)
        }
    }

    // Sync on init
    if (isSupported) {
        permissionRef.value = Notification.permission;
    }

    return {
        isSupported,
        permission,
        isGranted,
        isDenied,
        canAsk,
        requestPermission,
        show,
        syncPermission,
    };
}
