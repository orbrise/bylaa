<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import { broadcastNotificationsRef, removeFromBroadcastList } from '@/composables/useNotificationBroadcast';
import { resetUnreadNotificationCount } from '@/composables/useUnreadNotificationCount';
import { useBrowserNotifications } from '@/composables/useBrowserNotifications';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';
import axios from 'axios';

const { route } = useRoute();
const { isMobile } = useDeviceDetection();
const { toast, confirm: sweetConfirm, info } = useSweetAlert();
const { isSupported: browserNotificationsSupported, isGranted, isDenied, canAsk, requestPermission, syncPermission } = useBrowserNotifications();

const requestingPermission = ref(false);

async function allowBrowserNotifications() {
    requestingPermission.value = true;
    try {
        const granted = await requestPermission();
        if (granted) {
            toast('Browser notifications enabled. You\'ll receive alerts even when the tab is in the background.', 'success');
        } else if (isDenied.value) {
            // Show modal with step-by-step instructions when blocked
            const instructionsHtml = `<div class="text-left space-y-3">
                <p class="font-medium">To enable notifications for Bylaa:</p>
                <ol class="list-decimal list-inside space-y-2 text-sm">
                    <li>Click the <strong>lock icon</strong> or <strong>info icon</strong> in the address bar (left of the URL)</li>
                    <li>Find <strong>Notifications</strong> and change it to <strong>Allow</strong></li>
                    <li>Refresh this page</li>
                </ol>
                <p class="text-sm text-gray-600">Or go to: Browser Settings → Privacy and security → Site settings → Notifications</p>
            </div>`;
            info('', 'How to enable notifications', { html: instructionsHtml });
        }
    } finally {
        requestingPermission.value = false;
    }
}

onMounted(() => syncPermission());

interface NotificationItem {
    id: string;
    type: string;
    data: Record<string, unknown>;
    read_at: string | null;
    created_at: string;
}

interface PaginatorLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface NotificationsPaginator {
    current_page: number;
    data: NotificationItem[];
    last_page: number;
    per_page: number;
    total: number;
    links: PaginatorLink[];
}

interface NotificationSettingsPayload {
    messages?: { push?: boolean; email?: boolean };
    newsletter?: { push?: boolean; email?: boolean };
    account_updates?: { push?: boolean; email?: boolean };
    user_reviews?: { push?: boolean; email?: boolean };
}

const props = withDefaults(
    defineProps<{
        notificationsPaginator: NotificationsPaginator | null;
        pageContent?: unknown;
        notificationSettings?: NotificationSettingsPayload | null;
    }>(),
    { notificationSettings: null }
);

const activeTab = ref('your-notifications');

/** Accumulated server notifications (initial + loaded via Show more) */
const accumulatedNotifications = ref<NotificationItem[]>([]);

/** Current page and last page for Show more */
const currentPage = ref(1);
const lastPage = ref(1);
const loadingMore = ref(false);

/** Sync from props on load and when props change (e.g. after router.reload) */
watch(
    () => props.notificationsPaginator,
    (p) => {
        if (!p) return;
        if (p.current_page === 1) {
            accumulatedNotifications.value = [...(p.data ?? [])];
            currentPage.value = p.current_page;
            lastPage.value = p.last_page;
        }
    },
    { immediate: true }
);

/** Merged list: broadcast notifications (real-time) + accumulated server data, deduplicated, sorted by date */
const displayedNotifications = computed(() => {
    const serverData = accumulatedNotifications.value;
    const serverIds = new Set(serverData.map((n) => n.id));
    const fromBroadcast = broadcastNotificationsRef.value.filter((n) => n.id && !serverIds.has(n.id));
    const merged = [...fromBroadcast, ...serverData] as NotificationItem[];
    return merged.sort((a, b) => new Date(b.created_at).getTime() - new Date(a.created_at).getTime());
});

const hasMore = computed(() => currentPage.value < lastPage.value);

async function loadMore() {
    if (loadingMore.value || !hasMore.value) return;
    loadingMore.value = true;
    try {
        const nextPage = currentPage.value + 1;
        const res = await axios.get(route('my-account.notifications'), {
            params: { page: nextPage, per_page: 6, format: 'json' },
        });
        const paginator = res.data?.notificationsPaginator;
        if (paginator?.data?.length) {
            accumulatedNotifications.value = [...accumulatedNotifications.value, ...paginator.data];
            currentPage.value = paginator.current_page;
            lastPage.value = paginator.last_page;
        }
    } catch {
        // ignore
    } finally {
        loadingMore.value = false;
    }
}

const tabs = [
    { id: 'your-notifications', label: 'Your notifications' },
    { id: 'general', label: 'General' },
    { id: 'search-alerts', label: 'Search alerts' },
    { id: 'favourite-ads', label: 'Favourite ads' },
    { id: 'people-follow', label: 'People you follow' },
];

function isChatMessageNotification(n: NotificationItem): boolean {
    const d = n.data || {};
    return n.type === 'App\\Notifications\\ChatMessageReceivedNotification' || (d as { type?: string }).type === 'chat_message_received';
}

function notificationSenderName(n: NotificationItem): string {
    const d = n.data || {};
    return (d as { sender_name?: string }).sender_name ?? 'Someone';
}

function notificationTitle(n: NotificationItem): string {
    const d = n.data || {};
    if (isChatMessageNotification(n)) {
        const sender = notificationSenderName(n);
        return sender ? `${sender} sent you a message` : 'New message';
    }
    if ((d as { type?: string }).type === 'newsletter') {
        return (d as { title?: string }).title ?? 'Newsletter';
    }
    if ((d as { type?: string }).type === 'account_update') {
        const subtype = (d as { subtype?: string }).subtype;
        if (subtype === 'subscription_created') return 'Subscription activated';
        if (subtype === 'subscription_near_expire') return 'Subscription expiring soon';
        if (subtype === 'account_created') return 'Welcome!';
        return (d as { title?: string }).title ?? 'Account update';
    }
    if ((d as { type?: string }).type === 'user_review') {
        const reviewer = (d as { reviewer_name?: string }).reviewer_name;
        return reviewer ? `${reviewer} left a review` : 'New review';
    }
    return (d as { title?: string }).title ?? 'Notification';
}

function notificationMessage(n: NotificationItem): string {
    const d = n.data || {};
    const body = (d as { body?: string }).body;
    if (body) return body;
    if ((d as { type?: string }).type === 'user_review') {
        const adTitle = (d as { ad_title?: string }).ad_title;
        return adTitle ? `Review on your ad: ${adTitle}` : 'Someone left a review on your ad.';
    }
    return (d as { message?: string }).message ?? '';
}

async function markAsRead(id: string) {
    try {
        await axios.post(route('my-account.notifications.read', { id }));
        removeFromBroadcastList(id);
        toast('Marked as read', 'success');
        router.reload();
    } catch {
        toast('Could not mark as read', 'error');
    }
}

const hasUnread = computed(() => displayedNotifications.value.some((n) => !n.read_at));
const markingAllRead = ref(false);

async function markAllAsRead() {
    if (!hasUnread.value || markingAllRead.value) return;
    markingAllRead.value = true;
    try {
        await axios.post(route('my-account.notifications.read-all'));
        broadcastNotificationsRef.value = broadcastNotificationsRef.value.map((n) => ({ ...n, read_at: new Date().toISOString() }));
        accumulatedNotifications.value = accumulatedNotifications.value.map((n) => ({ ...n, read_at: new Date().toISOString() }));
        resetUnreadNotificationCount();
        toast('All notifications marked as read', 'success');
    } catch {
        toast('Could not mark all as read', 'error');
    } finally {
        markingAllRead.value = false;
    }
}

async function deleteNotification(id: string) {
    const { isConfirmed } = await sweetConfirm('Remove this notification?', 'Delete notification');
    if (!isConfirmed) return;
    try {
        await axios.post(route('my-account.notifications.delete', { id }));
        removeFromBroadcastList(id);
        toast('Notification removed', 'success');
        router.reload();
    } catch {
        toast('Could not remove notification', 'error');
    }
}

const defaults: NotificationSettingsPayload = {
    messages: { push: true, email: true },
    newsletter: { push: true, email: true },
    account_updates: { push: true, email: false },
    user_reviews: { push: false, email: true },
};
const saved = props.notificationSettings ?? defaults;

const notificationSettings = [
    {
        id: 'messages' as const,
        title: 'Messages',
        description: 'Be notified when you receive messages from other people.',
        push: ref(saved.messages?.push ?? true),
        email: ref(saved.messages?.email ?? true),
    },
    {
        id: 'newsletter' as const,
        title: 'Newsletter',
        description: 'Get interesting information about new features, helpful tips, promotions and more.',
        push: ref(saved.newsletter?.push ?? true),
        email: ref(saved.newsletter?.email ?? true),
    },
    {
        id: 'account-updates' as const,
        title: 'Account updates',
        description: 'Receive important information about your account, ads and Premium Features.',
        push: ref(saved.account_updates?.push ?? true),
        email: ref(saved.account_updates?.email ?? false),
    },
    {
        id: 'user-reviews' as const,
        title: 'User reviews',
        description: 'Receive emails enabling you to review people you\'ve previously contacted.',
        push: ref(saved.user_reviews?.push ?? false),
        email: ref(saved.user_reviews?.email ?? true),
    },
];

const idToBackendKey: Record<string, keyof NotificationSettingsPayload> = {
    messages: 'messages',
    newsletter: 'newsletter',
    'account-updates': 'account_updates',
    'user-reviews': 'user_reviews',
};

function getSettingsPayload(): NotificationSettingsPayload {
    const payload: NotificationSettingsPayload = {};
    for (const s of notificationSettings) {
        const key = idToBackendKey[s.id] ?? s.id;
        payload[key] = { push: s.push.value, email: s.email.value };
    }
    return payload;
}

let saveTimeout: ReturnType<typeof setTimeout> | null = null;
function scheduleSave() {
    if (saveTimeout) clearTimeout(saveTimeout);
    saveTimeout = setTimeout(async () => {
        saveTimeout = null;
        try {
            await axios.post(route('my-account.notifications.settings'), { settings: getSettingsPayload() });
            toast('Notification settings saved', 'success');
        } catch {
            toast('Could not save settings', 'error');
        }
    }, 400);
}

function onSettingChange() {
    scheduleSave();
}
</script>

<template>

    <Head title="Notification Centre" />
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">
            <!-- Left Sidebar -->
            <aside class="hidden lg:block w-80 mb-2 shrink-0 bg-white">
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mt-4  pb-16 md:pb-0 rounded-[5px] mx-auto  ">
                    <!-- Page Header -->

                    <div class="mb-5 flex bg-slate-50 p-3 gap-1 rounded-md items-center ">

                        <div v-if="!isMobile" class=" p-1 rounded-full">
                            <!-- Bell Icon -->
                            <svg width="32" height="32" viewBox="0 0 35 35" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect width="35" height="35" rx="17.5" fill="#237CCA" />
                                <path
                                    d="M23.2222 21.5714V16.8667C22.7778 16.9571 22.3333 17.0476 21.8889 17.0476H21.4444V22.4762H12.5556V16.1429C12.5556 13.6095 14.5111 11.619 17 11.619C17.0889 10.4429 17.6222 9.44762 18.3333 8.63333C18.0667 8.27143 17.5333 8 17 8C16.0222 8 15.2222 8.81429 15.2222 9.80952V10.081C12.5556 10.8952 10.7778 13.3381 10.7778 16.1429V21.5714L9 23.381V24.2857H25V23.381L23.2222 21.5714ZM15.2222 25.1905C15.2222 26.1857 16.0222 27 17 27C17.9778 27 18.7778 26.1857 18.7778 25.1905H15.2222ZM25 12.0714C25 13.7905 23.5778 15.2381 21.8889 15.2381C20.2 15.2381 18.7778 13.7905 18.7778 12.0714C18.7778 10.3524 20.2 8.90476 21.8889 8.90476C23.5778 8.90476 25 10.3524 25 12.0714Z"
                                    fill="white" />
                            </svg>
                        </div>

                        <div v-if="isMobile"
                            class="mb-0 flex items-center justify-center w-14 h-14 rounded-2xl bg-[#75C8FF]/15 p-4">
                            <div class="shrink-0 w-9 h-9 bg-[#75C8FF] rounded-xl flex items-center justify-center">
                                <svg width="15" height="18" viewBox="0 0 15 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M13.3333 12.8571V8.4C12.9167 8.48571 12.5 8.57143 12.0833 8.57143H11.6667V13.7143H3.33333V7.71429C3.33333 5.31429 5.16667 3.42857 7.5 3.42857C7.58333 2.31429 8.08333 1.37143 8.75 0.6C8.5 0.257143 8 0 7.5 0C6.58333 0 5.83333 0.771429 5.83333 1.71429V1.97143C3.33333 2.74286 1.66667 5.05714 1.66667 7.71429V12.8571L0 14.5714V15.4286H15V14.5714L13.3333 12.8571ZM5.83333 16.2857C5.83333 17.2286 6.58333 18 7.5 18C8.41667 18 9.16667 17.2286 9.16667 16.2857H5.83333ZM15 3.85714C15 5.48571 13.6667 6.85714 12.0833 6.85714C10.5 6.85714 9.16667 5.48571 9.16667 3.85714C9.16667 2.22857 10.5 0.857143 12.0833 0.857143C13.6667 0.857143 15 2.22857 15 3.85714Z"
                                        fill="white" />
                                </svg>

                            </div>
                        </div>

                        <div>
                            <h1 class="text-nlarge  text-black-light">Notification Centre</h1>

                            <p class=" text-xsmall md:text-small text-gray-lighter">
                                Manage which emails and push notifications you receive.
                            </p>
                        </div>
                    </div>

                    <!-- Browser notifications banner -->
                    <div v-if="browserNotificationsSupported && !isMobile" class="mb-4 rounded-sm border p-3"
                        :class="isGranted ? 'border-green-500/50 bg-green-50' : isDenied ? 'border-orange bg-orange-400/3' : 'border-message-active/50 bg-blue-50/50'">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <p class="text-normal text-black-light font-medium">
                                    {{ isGranted ? 'Browser notifications enabled' : isDenied ? 'Notifications blocked' : 'Allow browser notifications' }}
                                </p>
                                <p class="text-small text-gray-lighter mt-0.5">
                                    {{ isGranted ? 'You\'ll receive alerts on your desktop even when this tab is in the background.' : isDenied ? 'Enable notifications in your browser settings (address bar or site settings) to get alerts.' : 'Get instant alerts on your desktop when you receive messages, even when this tab is in the background.' }}
                                </p>
                            </div>
                            <button v-if="!isGranted"
                                type="button"
                                @click="allowBrowserNotifications"
                                :disabled="requestingPermission"
                                class="shrink-0 px-4 py-2 rounded-md bg-message-active text-white text-small font-medium hover:opacity-90 disabled:opacity-60 transition-opacity">
                                {{ requestingPermission ? 'Asking...' : canAsk ? 'Allow notifications' : 'Enable in browser settings' }}
                            </button>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="mb-5 border-b border-gray-200 overflow-x-auto scrollbar-hide">
                        <nav class="flex space-x-4 min-w-max">
                            <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" :class="[
                                'py-4 px-3 text-normal transition-colors border-b-2',
                                activeTab === tab.id
                                    ? 'border-message-active text-message-active'
                                    : 'border-transparent text-black-light ',
                            ]">
                                {{ tab.label }}
                            </button>
                        </nav>
                    </div>

                    <!-- Browser notifications banner (mobile) -->
                    <div v-if="browserNotificationsSupported && isMobile" class="mb-4 rounded-sm border p-3"
                        :class="isGranted ? 'border-green-500/50 bg-green-50' : isDenied ? 'border-orange bg-orange-400/3' : 'border-message-active/50 bg-blue-50/50'">
                        <div class="flex flex-col gap-3">
                            <div>
                                <p class="text-normal text-black-light font-medium">
                                    {{ isGranted ? 'Browser notifications enabled' : isDenied ? 'Notifications blocked' : 'Allow browser notifications' }}
                                </p>
                                <p class="text-small text-gray-lighter mt-0.5">
                                    {{ isGranted ? 'You\'ll receive alerts even when the app is in the background.' : isDenied ? 'Enable in browser settings to get alerts.' : 'Get instant alerts when you receive messages.' }}
                                </p>
                            </div>
                            <button v-if="!isGranted"
                                type="button"
                                @click="allowBrowserNotifications"
                                :disabled="requestingPermission"
                                class="w-full sm:w-auto px-4 py-2 rounded-md bg-message-active text-white text-small font-medium hover:opacity-90 disabled:opacity-60 transition-opacity">
                                {{ requestingPermission ? 'Asking...' : canAsk ? 'Allow notifications' : 'Enable in browser settings' }}
                            </button>
                        </div>
                    </div>


                    <!-- Notification Settings -->
                    <div class="space-y-4">
                        <!-- Your Notifications Tab -->
                        <div v-if="activeTab === 'your-notifications'">
                            <!-- Mark all as read button -->
                            <div v-if="displayedNotifications.length && hasUnread"
                                class="mb-4 flex justify-end">
                                <button
                                    type="button"
                                    @click="markAllAsRead"
                                    :disabled="markingAllRead"
                                    class="text-small font-medium text-gray-normal hover:text-green-500 disabled:opacity-60 disabled:cursor-not-allowed transition-colors"
                                >
                                    {{ markingAllRead ? 'Marking...' : 'Mark all as read' }}
                                </button>
                            </div>
                            <div v-if="!displayedNotifications.length"
                                class="flex flex-col items-center justify-center py-20 text-center">
                                <div class="mb-4 rounded-full border-2 border-gray-400 p-2">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"
                                            stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M13.73 21a2 2 0 0 1-3.46 0"
                                            stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <p class="text-gray-normal max-w-lg">
                                    You have no notifications yet.
                                </p>
                            </div>
                            <div v-else class="space-y-3">
                                <div
                                    v-for="n in displayedNotifications"
                                    :key="n.id || `broadcast-${n.created_at}`"
                                    :class="[
                                        'rounded-xl md:rounded-sm border border-gray-normal px-4 py-3 flex flex-col gap-2',
                                        n.read_at ? ' bg-white' : '  bg-blue-50/50'
                                    ]"
                                >
                                    <div class="flex flex-col flex-row items-start justify-between gap-2">
                                        <div class="flex-1 min-w-0">
                                            <template v-if="isChatMessageNotification(n)">
                                                <p class="text-normal text-black-light">
                                                    <span class="font-semibold">{{ notificationSenderName(n) }}</span>
                                                    <span class="text-gray-normal font-normal"> sent you a message</span>
                                                </p>
                                                <p v-if="notificationMessage(n)" class="text-small text-gray-normal mt-0.5 line-clamp-2">
                                                    {{ notificationMessage(n) }}
                                                </p>
                                            </template>
                                            <template v-else>
                                                <p class="text-normal font-medium text-black-light">
                                                    {{ notificationTitle(n) }}
                                                </p>
                                                <p v-if="notificationMessage(n)" class="text-small text-gray-normal mt-0.5 line-clamp-2">
                                                    {{ notificationMessage(n) }}
                                                </p>
                                            </template>
                                            <p class="text-xsmall text-gray-lighter mt-1">
                                                {{ new Date(n.created_at).toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' }) }}
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-1 shrink-0">
                                            <button
                                                v-if="!n.read_at"
                                                type="button"
                                                @click="markAsRead(n.id)"
                                                class="p-2 rounded-md  hover:text-green-500 hover:bg-green-100 transition-colors"
                                                title="Mark as read"
                                                aria-label="Mark as read"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                            <button
                                                type="button"
                                                @click="deleteNotification(n.id)"
                                                class="p-2 rounded-md hover:text-red-600 hover:bg-red-50 transition-colors"
                                                title="Delete"
                                                aria-label="Delete"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- Show more -->
                                <div v-if="hasMore" class="flex justify-center py-2">
                                    <button
                                        type="button"
                                        @click="loadMore"
                                        :disabled="loadingMore"
                                        class="px-6 py-2.5 rounded-lg border border-gray-normal text-gray-normal  hover:text-orange-500 hover:border-orange-500 font-medium text-sm disabled:opacity-60 disabled:cursor-not-allowed transition-colors"
                                    >
                                        {{ loadingMore ? 'Loading...' : 'Show more' }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- General Settings Tab Content -->
                        <div v-if="activeTab === 'general'">
                            <div v-for="setting in notificationSettings" :key="setting.id"
                                class="rounded-xl md:rounded-sm border border-gray-normal bg-white px-4 py-3 flex flex-col md:flex-row justify-between items-start md:items-center gap-2 md:gap-6 mb-4">
                                <div class="flex-1">
                                    <h3 class="text-normal font-medium text-black-light mb-1">{{ setting.title }}</h3>
                                    <p class=" text-xsmall md:text-small text-gray-normal">{{ setting.description }}</p>
                                </div>

                                <div
                                    class="flex flex-row w-full md:w-auto md:flex-col gap-4 md:gap-3 mt-4 md:mt-0 justify-start md:justify-end md:min-w-[200px]">
                                    <!-- Email Toggle -->
                                    <div v-if="setting.email !== undefined" class="flex items-center gap-3 md:gap-5">
                                        <span class="text-sm font-medium text-gray-500 w-10 md:w-auto">Email</span>
                                        <label class="relative inline-flex cursor-pointer items-center">
                                            <input v-model="setting.email.value" type="checkbox" class="peer sr-only" @change="onSettingChange" />
                                            <div
                                                class="peer h-6 w-11 md:h-5 md:w-9 rounded-full bg-gray-200 transition-colors peer-checked:bg-green-500 peer-focus:outline-none">
                                            </div>
                                            <div
                                                class="absolute left-0.5 top-0.5 md:left-0.5 md:top-0.5 h-5 w-5 md:h-4 md:w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5 md:peer-checked:translate-x-4">
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Push Notification Toggle -->
                                    <div v-if="setting.push !== undefined" class="flex items-center gap-3 md:gap-5">
                                        <span class="text-sm font-medium text-gray-500 w-10 md:w-auto">Push</span>
                                        <label class="relative inline-flex cursor-pointer items-center">
                                            <input v-model="setting.push.value" type="checkbox" class="peer sr-only" @change="onSettingChange" />
                                            <div
                                                class="peer h-6 w-11 md:h-5 md:w-9 rounded-full bg-gray-200 transition-colors peer-checked:bg-green-500 peer-focus:outline-none">
                                            </div>
                                            <div
                                                class="absolute left-0.5 top-0.5 md:left-0.5 md:top-0.5 h-5 w-5 md:h-4 md:w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5 md:peer-checked:translate-x-4">
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Search Alerts Tab Empty State -->
                        <div v-if="activeTab === 'search-alerts'"
                            class="flex flex-col items-center justify-center py-20 text-center">
                            <div class="mb-4 rounded-full border-2 border-gray-400 p-2">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                        stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 16V12" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 8H12.01" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="text-gray-normal max-w-lg">
                                You currently have no alerts. To set one up, click "Set search alert"
                                when browsing search results or categories.
                            </p>
                        </div>

                        <!-- Favourite Ads Tab Empty State -->
                        <div v-if="activeTab === 'favourite-ads'"
                            class="flex flex-col items-center justify-center py-20 text-center">
                            <div class="mb-4 rounded-full border-2 border-gray-400 p-2">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                        stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 16V12" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 8H12.01" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="text-gray-normal max-w-lg">
                                You don’t have any favourite ads yet. Click on the star icon
                                on the ad to add it to your favourites.
                            </p>

                        </div>

                        <!-- People you follow Tab Empty State -->
                        <div v-if="activeTab === 'people-follow'"
                            class="flex flex-col items-center justify-center py-20 text-center">
                            <div class="mb-4 rounded-full border-2 border-gray-400 p-2">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                        stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 16V12" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 8H12.01" stroke="#546E7A" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="text-gray-normal max-w-lg">
                                You’re not following anyone. To follow someone,
                                click “Follow” on their ad or profile.
                            </p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
