<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, usePage, router } from '@inertiajs/vue3';
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';
import ChatThread from '@/components/web/pages/ad/ChatThread.vue';
import type { ChatConversation, ChatMessage } from '@/types/chat';
import axios from 'axios';
import PageLoader from '@/components/web/general/PageLoader.vue';

const { route } = useRoute();
const { toast, confirm: sweetConfirm } = useSweetAlert();

type MediaLimit = { max_size_mb?: number };
const ALLOWED_MEDIA_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
const page = usePage();
const generalMediaLimits = computed<MediaLimit>(() => {
    const mediaLimits = ((page.props as any)?.mediaLimits ?? {}) as Record<string, MediaLimit>;
    return mediaLimits.general ?? {};
});

function isValidMediaFile(file: File): boolean {
    const maxMediaSizeBytes = Number(generalMediaLimits.value.max_size_mb || 10) * 1024 * 1024;
    const type = (file.type || '').toLowerCase();
    const allowed = ALLOWED_MEDIA_TYPES.includes(type) || (type === 'image/jpeg' && ALLOWED_MEDIA_TYPES.includes('image/jpg'));
    return allowed && file.size <= maxMediaSizeBytes;
}
const currentUserId = computed(() => {
    const auth = page.props.auth as { user?: { id?: number | string } } | undefined;
    const id = auth?.user?.id;
    const num = id != null ? Number(id) : NaN;
    return Number.isInteger(num) && num > 0 ? num : 0;
});

const activeTab = ref('messages');
const searchQuery = ref('');
const conversations = ref<Array<{
    id: number;
    ad_id: number | null;
    ad: { id: number; title: string; slug: string } | null;
    other_user: { id: number; name: string; profile_image_url?: string | null; is_online?: boolean };
    last_message: { id: number; body: string | null; type: string; sender_id: number; created_at: string } | null;
    last_message_at: string | null;
    is_starred: boolean;
    is_archived: boolean;
    is_deleted?: boolean;
    unread_count: number;
}>>([]);
const selectedId = ref<number | null>(null);
const selectedConversation = ref<ChatConversation | null>(null);
const loadingList = ref(false);
const loadingThread = ref(false);
const showMediaGallery = ref(false);
const mediaItems = ref<Array<{ id: number; url: string; is_sneak: boolean; viewed_at?: string | null }>>([]);
const allMediaItems = ref<Array<{ id: number; url: string; is_sneak: boolean; viewed_at?: string | null; conversation_id: number }>>([]);
const loadingAllMedia = ref(false);
const loadingMoreMedia = ref(false);
const mediaCurrentPage = ref(1);
const mediaLastPage = ref(1);
const mediaPerPage = 8;
const sendingMediaUrl = ref<string | null>(null);
const showContextMenu = ref(false);
const contextMenuConversation = ref<typeof conversations.value[0] | null>(null);
const contextMenuButtonRef = ref<HTMLElement | null>(null);
const contextMenuDropdownRef = ref<HTMLElement | null>(null);
const showChatHeaderMenu = ref(false);
const longPressTimer = ref<ReturnType<typeof setTimeout> | null>(null);
const preventNextClick = ref(false);
const isBelow780 = ref(false);
let echoChannel: { listen: (e: string, cb: (d: unknown) => void) => void; stopListening: (e: string) => void } | null = null;
let userChannel: { stopListening: (e: string) => void } | null = null;
let viewportMediaQuery: MediaQueryList | null = null;

const tabs = [
    { id: 'messages', label: 'Messages', icon: 'chat', filter: null },
    { id: 'starred', label: 'Starred', icon: 'star', filter: 'starred' },
    { id: 'archived', label: 'Archived', icon: 'folder', filter: 'archived' },
    { id: 'deleted', label: 'Deleted', icon: 'trash', filter: 'deleted' },
    { id: 'media', label: 'Media', icon: 'image', filter: null },
];

const apiFilter = computed(() => {
    const t = tabs.find((x) => x.id === activeTab.value);
    if (activeTab.value === 'media') return null;
    return t?.filter ?? null;
});

/** Patch a conversation in the list in place (no reload). Used when socket delivers new message. */
function patchConversationInList(
    conversationId: number,
    updates: Partial<{
        last_message: typeof conversations.value[0]['last_message'];
        last_message_at: string | null;
        unread_count: number;
    }>,
    incrementUnread = false
) {
    const c = conversations.value.find((x) => Number(x.id) === Number(conversationId));
    if (!c) return;
    if (updates.last_message != null) c.last_message = updates.last_message;
    if (updates.last_message_at != null) c.last_message_at = updates.last_message_at;
    if (updates.unread_count != null) c.unread_count = updates.unread_count;
    if (incrementUnread) c.unread_count = (c.unread_count || 0) + 1;
    // Move to top by reordering (same list, just re-sort by last_message_at)
    conversations.value.sort((a, b) => {
        const ta = a.last_message_at ? new Date(a.last_message_at).getTime() : 0;
        const tb = b.last_message_at ? new Date(b.last_message_at).getTime() : 0;
        return tb - ta;
    });
}

/** Messages for the thread in chronological order (oldest first, latest last). */
const sortedThreadMessages = computed(() => {
    const conv = selectedConversation.value;
    if (!conv?.messages?.length) return [];
    return [...conv.messages].sort(
        (a, b) => new Date(a.created_at).getTime() - new Date(b.created_at).getTime()
    );
});

async function loadConversations(silent = false) {
    if (!silent) loadingList.value = true;
    try {
        const filter = apiFilter.value ? `?filter=${apiFilter.value}` : '';
        const url = route('chat.conversations.index') + filter;
        const { data } = await axios.get<{ data: typeof conversations.value }>(url);
        conversations.value = data.data ?? [];
    } catch {
        if (!silent) conversations.value = [];
    } finally {
        if (!silent) loadingList.value = false;
    }
}

async function loadAllMedia() {
    loadingAllMedia.value = true;
    mediaCurrentPage.value = 1;
    try {
        const { data } = await axios.get<{ data: typeof allMediaItems.value; meta?: { current_page: number; last_page: number; per_page: number; total: number } }>(
            route('chat.media'),
            { params: { per_page: mediaPerPage, page: 1 } }
        );
        allMediaItems.value = data.data ?? [];
        mediaLastPage.value = data.meta?.last_page ?? 1;
    } catch {
        allMediaItems.value = [];
        mediaLastPage.value = 1;
    } finally {
        loadingAllMedia.value = false;
    }
}

async function loadMoreMedia() {
    if (loadingMoreMedia.value || mediaCurrentPage.value >= mediaLastPage.value) return;
    loadingMoreMedia.value = true;
    const nextPage = mediaCurrentPage.value + 1;
    try {
        const { data } = await axios.get<{ data: typeof allMediaItems.value; meta?: { current_page: number; last_page: number } }>(
            route('chat.media'),
            { params: { per_page: mediaPerPage, page: nextPage } }
        );
        const newItems = data.data ?? [];
        allMediaItems.value = [...allMediaItems.value, ...newItems];
        mediaCurrentPage.value = nextPage;
        mediaLastPage.value = data.meta?.last_page ?? nextPage;
    } catch {
        //
    } finally {
        loadingMoreMedia.value = false;
    }
}

const hasMoreMedia = computed(() => mediaCurrentPage.value < mediaLastPage.value);

async function selectConversation(id: number) {
    if (Number(selectedId.value) === Number(id)) return;
    selectedId.value = id;
    selectedConversation.value = null;
    showChatHeaderMenu.value = false;
    showMediaGallery.value = false;
    loadingThread.value = true;
    try {
        const { data } = await axios.get<{ success: boolean; conversation?: ChatConversation }>(
            route('chat.conversations.show', { id })
        );
        if (data.success && data.conversation) {
            selectedConversation.value = data.conversation;
            subscribeEcho(id);
            // Refresh list in background so new chat appears without blink
            loadConversations(true);
        }
    } catch {
        selectedId.value = null;
    } finally {
        loadingThread.value = false;
    }
}

function subscribeEcho(conversationId: number, retryCount = 0) {
    try {
        const Echo = (window as unknown as { Echo?: { private: (ch: string) => { listen: (e: string, cb: (d: unknown) => void) => void; stopListening: (e: string) => void } } }).Echo;
        if (!Echo) {
            if (retryCount < 10) setTimeout(() => subscribeEcho(conversationId, retryCount + 1), 300);
            return;
        }
        if (!selectedConversation.value) return;
        echoChannel?.stopListening?.('message.sent');
        echoChannel?.stopListening?.('message.read');
        echoChannel = Echo.private(`conversation.${conversationId}`);
        echoChannel.listen('.message.sent', (payload: unknown) => {
            const data = payload as { message?: ChatMessage & { conversation_id?: number } };
            const msg = data.message;
            if (msg) {
                if (selectedConversation.value && Number(selectedConversation.value.id) === Number(conversationId)) {
                    const existing = selectedConversation.value.messages.find((m) => Number(m.id) === Number(msg.id));
                    if (existing) {
                        Object.assign(existing, msg);
                    } else {
                        selectedConversation.value.messages.push(msg);
                    }
                }
                // Update list in place: last message and time for this conversation (no reload)
                patchConversationInList(conversationId, {
                    last_message: { id: msg.id, body: msg.body ?? null, type: msg.type, sender_id: msg.sender_id, created_at: msg.created_at },
                    last_message_at: msg.created_at,
                });
            }
        });
        echoChannel.listen('.message.read', (payload: unknown) => {
            const data = payload as { message_ids?: (number | string)[]; read_at?: string };
            const ids = (data.message_ids ?? []).map((id) => Number(id));
            const readAt = data.read_at ?? null;
            if (!readAt || !ids.length || !selectedConversation.value || Number(selectedConversation.value.id) !== Number(conversationId)) return;
            const idsSet = new Set(ids);
            for (const m of selectedConversation.value.messages) {
                if (idsSet.has(Number(m.id))) (m as { read_at?: string | null }).read_at = readAt;
            }
        });
    } catch {
        if (retryCount < 10) setTimeout(() => subscribeEcho(conversationId, retryCount + 1), 300);
    }
}

async function sendText(body: string) {
    if (!selectedConversation.value) return;
    if (selectedConversation.value.is_deleted) {
        toast('Restore this chat to send messages.', 'info');
        return;
    }
    try {
        const { data } = await axios.post<{ success: boolean; message?: ChatMessage }>(route('chat.send'), {
            conversation_id: Number(selectedConversation.value.id),
            body,
        });
        if (data.success && data.message) {
            const newId = Number(data.message.id);
            if (!selectedConversation.value.messages.find((m) => Number(m.id) === newId)) {
                selectedConversation.value.messages.push(data.message);
            }
        }
    } catch {
        //
    }
}

const uploadingMedia = ref(false);
const uploadingMediaPreviews = ref<string[]>([]);

async function sendMedia(files: File[], sneak: boolean) {
    if (!selectedConversation.value || !files.length) return;
    if (selectedConversation.value.is_deleted) {
        toast('Restore this chat to send messages.', 'info');
        return;
    }
    const valid = files.filter(isValidMediaFile);
    if (valid.length < files.length) {
        const maxSizeMb = Number(generalMediaLimits.value.max_size_mb || 10);
        toast(`Images must be JPG, PNG, WebP, or GIF and under ${maxSizeMb}MB. Some files were skipped.`, 'warning');
    }
    if (!valid.length) return;
    const previewUrls = valid.map((f) => URL.createObjectURL(f));
    uploadingMedia.value = true;
    uploadingMediaPreviews.value = previewUrls;
    const form = new FormData();
    form.append('conversation_id', String(Number(selectedConversation.value.id)));
    form.append('sneak', sneak ? '1' : '0');
    valid.forEach((f) => form.append('images[]', f));
    try {
        const csrfToken = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content;
        const { data } = await axios.post<{ success: boolean; message?: ChatMessage }>(route('chat.send-media'), form, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                ...(csrfToken && { 'X-CSRF-TOKEN': csrfToken }),
            },
        });
        if (data.success && data.message && selectedConversation.value) {
            const newId = Number(data.message.id);
            if (!selectedConversation.value.messages.find((m) => Number(m.id) === newId)) {
                selectedConversation.value.messages.push(data.message);
            }
            toast('Sent', 'success');
        }
    } catch (err: unknown) {
        const ax = err as { response?: { data?: { message?: string; errors?: Record<string, string[]> }; status?: number } };
        const data = ax.response?.data;
        let msg = data?.message;
        if (!msg && data?.errors) {
            const first = Object.values(data.errors).flat()[0];
            if (first) msg = first;
        }
        if (!msg) msg = ax.response?.status === 422 ? 'Invalid image. Use JPG, PNG, WebP, or GIF within configured limits.' : 'Failed to send image.';
        toast(msg, 'error');
    } finally {
        uploadingMedia.value = false;
        previewUrls.forEach((url) => URL.revokeObjectURL(url));
        uploadingMediaPreviews.value = [];
    }
}

async function markSneakViewed(mediaId: number) {
    try {
        await axios.post(route('chat.sneak-viewed'), { media_id: mediaId });
        if (selectedConversation.value) {
            const mediaIdNum = Number(mediaId);
            for (const msg of selectedConversation.value.messages) {
                const m = msg.media.find((x) => Number(x.id) === mediaIdNum);
                if (m) {
                    m.viewed_at = new Date().toISOString();
                    break;
                }
            }
        }
    } catch {
        //
    }
}

async function toggleStarred() {
    if (!selectedConversation.value) return;
    if (selectedConversation.value.is_deleted) {
        toast('Restore this chat first.', 'info');
        return;
    }
    try {
        const { data } = await axios.post<{ success: boolean; is_starred: boolean }>(
            route('chat.conversations.starred', { id: selectedConversation.value.id })
        );
        if (data.success) {
            selectedConversation.value.is_starred = data.is_starred;
            const c = conversations.value.find((x) => Number(x.id) === Number(selectedConversation.value!.id));
            if (c) c.is_starred = data.is_starred;
            toast(data.is_starred ? 'Marked as favorite' : 'Removed from favorites', 'success');
        }
    } catch {
        toast('Could not update favorite', 'error');
    }
}

async function toggleArchived() {
    if (!selectedConversation.value) return;
    if (selectedConversation.value.is_deleted) {
        toast('Restore this chat first.', 'info');
        return;
    }
    try {
        const { data } = await axios.post<{ success: boolean; is_archived: boolean }>(
            route('chat.conversations.archived', { id: selectedConversation.value.id })
        );
        if (data.success) {
            selectedConversation.value.is_archived = data.is_archived;
            const c = conversations.value.find((x) => Number(x.id) === Number(selectedConversation.value!.id));
            if (c) c.is_archived = data.is_archived;
            selectedId.value = null;
            selectedConversation.value = null;
            loadConversations();
            toast(data.is_archived ? 'Chat archived' : 'Chat unarchived', 'success');
        }
    } catch {
        toast('Could not update archive', 'error');
    }
}

async function toggleDeleted() {
    if (!selectedConversation.value) return;
    const isRestore = selectedConversation.value.is_deleted;
    const msg = isRestore
        ? 'Restore this chat? It will appear back in your messages.'
        : 'Move this chat to trash? You can restore it later from the Deleted tab.';
    const { isConfirmed } = await sweetConfirm(msg, isRestore ? 'Restore chat?' : 'Move to trash?');
    if (!isConfirmed) return;
    try {
        const { data } = await axios.post<{ success: boolean; is_deleted: boolean }>(
            route('chat.conversations.deleted', { id: selectedConversation.value.id })
        );
        if (data.success) {
            if (selectedConversation.value) selectedConversation.value.is_deleted = data.is_deleted;
            const c = conversations.value.find((x) => Number(x.id) === Number(selectedConversation.value!.id));
            if (c) c.is_deleted = data.is_deleted;
            selectedId.value = null;
            selectedConversation.value = null;
            loadConversations();
            toast(data.is_deleted ? 'Chat moved to trash' : 'Chat restored', 'success');
        }
    } catch {
        toast('Could not update', 'error');
    }
}

async function loadMediaGallery() {
    if (!selectedConversation.value) return;
    try {
        const { data } = await axios.get<{ data: typeof mediaItems.value }>(
            route('chat.conversations.media', { id: selectedConversation.value.id })
        );
        mediaItems.value = (data.data ?? []).map((m: { id: number; url: string; is_sneak: boolean; viewed_at?: string | null }) => ({
            id: m.id,
            url: m.url,
            is_sneak: m.is_sneak,
            viewed_at: m.viewed_at,
        }));
        showMediaGallery.value = true;
    } catch {
        mediaItems.value = [];
    }
}

function fullMediaUrl(url: string): string {
    if (typeof window === 'undefined') return url;
    return url.startsWith('http') ? url : `${window.location.origin}${url.startsWith('/') ? '' : '/'}${url}`;
}

async function sendMediaFromGallery(mediaUrl: string) {
    if (!selectedConversation.value) {
        toast('Open a conversation first (Messages tab), then select an image to send.', 'info');
        return;
    }
    if (selectedConversation.value.is_deleted) {
        toast('Restore this chat to send messages.', 'info');
        return;
    }
    const url = fullMediaUrl(mediaUrl);
    sendingMediaUrl.value = mediaUrl;
    try {
        const res = await fetch(url, { mode: 'cors' });
        if (!res.ok) throw new Error('Failed to load image');
        const blob = await res.blob();
        const file = new File([blob], 'image.jpg', { type: blob.type || 'image/jpeg' });
        if (!isValidMediaFile(file)) {
            const maxSizeMb = Number(generalMediaLimits.value.max_size_mb || 10);
            toast(`Images must be JPG, PNG, WebP, or GIF and under ${maxSizeMb}MB.`, 'warning');
            return;
        }
        await sendMedia([file], false);
        toast('Image sent', 'success');
    } catch {
        toast('Could not send this image. Try uploading from the chat instead.', 'error');
    } finally {
        sendingMediaUrl.value = null;
    }
}

const filteredConversations = computed(() => {
    let list = conversations.value;
    const q = searchQuery.value.trim().toLowerCase();
    if (q) list = list.filter((c) => c.other_user.name.toLowerCase().includes(q));
    return list;
});

const placeholderAvatar = asset('web/images/avatar_self.jpg');
const backupPlaceholderAvatar = asset('web/images/avatar1.svg');
function avatarUrl(u: { profile_image_url?: string | null }) {
    const rawUrl = (u?.profile_image_url ?? '').trim();
    if (!rawUrl || rawUrl === 'null' || rawUrl === 'undefined') return placeholderAvatar;
    const url = rawUrl;
    return url.startsWith('http') ? url : `${typeof window !== 'undefined' ? window.location.origin : ''}${url.startsWith('/') ? '' : '/'}${url}`;
}

function onAvatarError(event: Event): void {
    const target = event.target as HTMLImageElement | null;
    if (!target) return;
    if (target.src !== placeholderAvatar) {
        target.src = placeholderAvatar;
        return;
    }
    if (target.src !== backupPlaceholderAvatar) {
        target.src = backupPlaceholderAvatar;
    }
}

function formatPreview(body: string | null): string {
    if (!body) return '📷 Photo';
    return body.length > 50 ? body.slice(0, 50) + '…' : body;
}

function shortAdTitle(title: string, maxLen = 36): string {
    if (!title) return '';
    return title.length > maxLen ? title.slice(0, maxLen) + '…' : title;
}

function formatTime(iso: string | null): string {
    if (!iso) return '';
    try {
        const d = new Date(iso);
        const now = new Date();
        const isToday = d.toDateString() === now.toDateString();
        if (isToday) return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        return d.toLocaleDateString([], { month: 'short', day: 'numeric' });
    } catch {
        return '';
    }
}

function openContextMenu(c: typeof conversations.value[0], event?: Event) {
    if (contextMenuConversation.value && Number(contextMenuConversation.value.id) === Number(c.id)) {
        closeContextMenu();
        return;
    }
    contextMenuConversation.value = c;
    showContextMenu.value = true;
    contextMenuButtonRef.value = (event?.currentTarget as HTMLElement) ?? null;
}

function closeContextMenu() {
    showContextMenu.value = false;
    contextMenuConversation.value = null;
    contextMenuButtonRef.value = null;
}

function handleContextMenuClickOutside(e: MouseEvent) {
    if (!showContextMenu.value) return;
    const target = e.target as Node;
    if (contextMenuDropdownRef.value?.contains(target) || contextMenuButtonRef.value?.contains(target)) return;
    closeContextMenu();
}

function onRowPointerDown(c: typeof conversations.value[0], e?: MouseEvent | TouchEvent) {
    longPressTimer.value = setTimeout(() => {
        longPressTimer.value = null;
        preventNextClick.value = true;
        if (e?.preventDefault) e.preventDefault();
        openContextMenu(c);
    }, 500);
}

function onRowPointerUp() {
    if (longPressTimer.value) {
        clearTimeout(longPressTimer.value);
        longPressTimer.value = null;
    }
}

function onRowClick(c: typeof conversations.value[0]) {
    closeContextMenu();
    if (preventNextClick.value) {
        preventNextClick.value = false;
        return;
    }
    selectConversation(c.id);
}

async function contextMarkFavorite() {
    const c = contextMenuConversation.value;
    if (!c) return;
    if (c.is_deleted) {
        closeContextMenu();
        toast('Restore this chat first.', 'info');
        return;
    }
    closeContextMenu();
    try {
        const { data } = await axios.post<{ success: boolean; is_starred: boolean }>(route('chat.conversations.starred', { id: c.id }));
        if (data.success) {
            const item = conversations.value.find((x) => Number(x.id) === Number(c.id));
            if (item) item.is_starred = data.is_starred;
            if (selectedConversation.value && Number(selectedConversation.value.id) === Number(c.id)) selectedConversation.value.is_starred = data.is_starred;
            toast(data.is_starred ? 'Marked as favorite' : 'Removed from favorites', 'success');
        }
    } catch {
        toast('Could not update favorite', 'error');
    }
}

async function contextArchive() {
    const c = contextMenuConversation.value;
    if (!c) return;
    if (c.is_deleted) {
        closeContextMenu();
        toast('Restore this chat first.', 'info');
        return;
    }
    closeContextMenu();
    try {
        const { data } = await axios.post<{ success: boolean; is_archived: boolean }>(route('chat.conversations.archived', { id: c.id }));
        if (data.success) {
            const item = conversations.value.find((x) => Number(x.id) === Number(c.id));
            if (item) item.is_archived = data.is_archived;
            if (Number(selectedId.value) === Number(c.id)) {
                selectedId.value = null;
                selectedConversation.value = null;
            }
            loadConversations();
            toast(data.is_archived ? 'Chat archived' : 'Chat unarchived', 'success');
        }
    } catch {
        toast('Could not update archive', 'error');
    }
}

async function contextDelete() {
    const c = contextMenuConversation.value;
    if (!c) return;
    closeContextMenu();
    const isRestore = c.is_deleted;
    const msg = isRestore
        ? 'Restore this chat? It will appear back in your messages.'
        : 'Move this chat to trash? You can restore it later from the Deleted tab.';
    const { isConfirmed } = await sweetConfirm(msg, isRestore ? 'Restore chat?' : 'Move to trash?');
    if (!isConfirmed) return;
    try {
        const { data } = await axios.post<{ success: boolean; is_deleted: boolean }>(route('chat.conversations.deleted', { id: c.id }));
        if (data.success) {
            const item = conversations.value.find((x) => Number(x.id) === Number(c.id));
            if (item) item.is_deleted = data.is_deleted;
            if (Number(selectedId.value) === Number(c.id)) {
                selectedId.value = null;
                selectedConversation.value = null;
            }
            loadConversations();
            toast(data.is_deleted ? 'Chat moved to trash' : 'Chat restored', 'success');
        }
    } catch {
        toast('Could not update', 'error');
    }
}

watch(activeTab, (tab) => {
    loadConversations();
    if (tab === 'media') loadAllMedia();
});
watch(showContextMenu, (isOpen) => {
    if (typeof document === 'undefined') return;
    if (isOpen) {
        setTimeout(() => document.addEventListener('click', handleContextMenuClickOutside), 0);
    } else {
        document.removeEventListener('click', handleContextMenuClickOutside);
    }
});
watch(selectedId, (id) => {
    if (!id && echoChannel) {
        try {
            echoChannel.stopListening('message.sent');
            echoChannel.stopListening('message.read');
        } catch {
            //
        }
        echoChannel = null;
    }
    // Keep URL in sync so refresh reopens the same chat
    if (typeof window === 'undefined') return;
    const base = route('my-account.messages').split('?')[0];
    const want = id ? `${base}?conversation=${id}` : base;
    const cur = window.location.pathname + (window.location.search || '');
    if (cur !== want) {
        router.get(want, {}, { preserveState: true, preserveScroll: true });
    }
});

function subscribeUserChannel(retryCount = 0) {
    const userId = currentUserId.value;
    if (!userId || typeof window === 'undefined') return;
    const Echo = (window as unknown as { Echo?: { private: (ch: string) => { listen: (e: string, cb: (d: unknown) => void) => void; stopListening: (e: string) => void } } }).Echo;
    if (!Echo) {
        if (retryCount < 15) setTimeout(() => subscribeUserChannel(retryCount + 1), 300);
        return;
    }
    try {
        userChannel?.stopListening?.('.ChatMessageReceived');
        userChannel?.stopListening?.('.ConversationListUpdated');
        const ch = Echo.private(`App.Models.User.${userId}`);
        ch.listen('.ConversationListUpdated', () => {
            loadConversations(true);
        });
        ch.listen('.ChatMessageReceived', (payload: unknown) => {
            const data = payload as { data?: { conversation_id?: number; body?: string | null; type?: string; sender_id?: number; created_at?: string } };
            const d = data?.data;
            if (!d?.conversation_id) return;
            const conversationId = d.conversation_id;
            const isCurrentConversation = Number(selectedId.value) === Number(conversationId);
            const lastMessage = {
                id: 0,
                body: d.body ?? null,
                type: d.type ?? 'text',
                sender_id: d.sender_id ?? 0,
                created_at: d.created_at ?? new Date().toISOString(),
            };
            const conv = conversations.value.find((x) => Number(x.id) === Number(conversationId));
            if (conv) {
                patchConversationInList(conversationId, {
                    last_message: lastMessage,
                    last_message_at: d.created_at ?? lastMessage.created_at,
                }, !isCurrentConversation);
            } else {
                loadConversations(true);
            }
        });
        userChannel = ch;
    } catch {
        //
    }
}

function onVisibilityChange() {
    if (typeof document !== 'undefined' && !document.hidden) {
        loadConversations(true);
    }
}

function handleViewportChange(event: MediaQueryListEvent): void {
    isBelow780.value = event.matches;
}

onMounted(() => {
    if (typeof window !== 'undefined') {
        viewportMediaQuery = window.matchMedia('(max-width: 779px)');
        isBelow780.value = viewportMediaQuery.matches;
        viewportMediaQuery.addEventListener('change', handleViewportChange);
    }
    const params = typeof window !== 'undefined' ? new URLSearchParams(window.location.search) : null;
    const conversationId = params?.get('conversation');
    const id = conversationId ? parseInt(conversationId, 10) : NaN;
    if (Number.isInteger(id) && id > 0) {
        selectConversation(id);
    }
    subscribeUserChannel();
    if (typeof document !== 'undefined') {
        document.addEventListener('visibilitychange', onVisibilityChange);
    }
});

onUnmounted(() => {
    if (viewportMediaQuery) {
        viewportMediaQuery.removeEventListener('change', handleViewportChange);
        viewportMediaQuery = null;
    }
    if (typeof document !== 'undefined') {
        document.removeEventListener('visibilitychange', onVisibilityChange);
        document.removeEventListener('click', handleContextMenuClickOutside);
    }
    if (userChannel) {
        try {
            userChannel.stopListening('.ChatMessageReceived');
            userChannel.stopListening('.ConversationListUpdated');
        } catch {
            //
        }
        userChannel = null;
    }
});

loadConversations();
</script>

<template>
    <Head title="Messages" />
    <WebLayout
        main-class="flex-1 min-w-0 flex flex-col min-h-0 overflow-hidden bgc-main"
        :show-navbar="false"
        :show-search="false"
        :constrain-viewport="true"
        :box="!isBelow780"
        :hide-mobile-navigation="true"
    >
        <div class="flex flex-col flex-1 min-h-0 overflow-hidden">
        <div
            class="flex flex-col md:flex-row gap-5 overflow-hidden flex-1 min-h-0 pb-0 md:pb-4 md:my-4"
            :class="{ 'min-h-[400px]': !isBelow780 }"
        >
            <!-- Left Sidebar - Messages List (3 columns). On mobile: hidden when chat is selected -->
            <aside
                class="w-full md:w-4/12 shrink-0 bg-white rounded-md px-2 flex flex-col min-h-0 h-full overflow-hidden"
                :class="{ 'hidden md:flex': selectedId }"
            >
                <!-- Search and Settings -->
                <div class=" py-3  flex items-center justify-between flex-shrink-0">
                    <div class="flex-1"></div>
                    <button type="button" class="text-gray-normal hover:text-gray-600 transition-colors" @click="router.visit(route('my-account.notifications'))">
                        <svg width="17" height="17" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21.1208 12.2589C20.9331 12.0491 20.8296 11.7793 20.8296 11.5C20.8296 11.2207 20.9331 10.9509 21.1208 10.7411L22.6191 9.08533C22.7842 8.90442 22.8867 8.67679 22.912 8.4351C22.9372 8.19341 22.8838 7.95007 22.7596 7.74001L20.4185 3.76155C20.2954 3.55173 20.1081 3.38541 19.8832 3.28631C19.6583 3.1872 19.4073 3.16037 19.166 3.20963L16.9653 3.64657C16.6853 3.7034 16.3938 3.65759 16.1458 3.51779C15.8978 3.37798 15.7105 3.15384 15.6192 2.88767L14.9052 0.783457C14.8266 0.555074 14.677 0.35671 14.4775 0.216403C14.2779 0.0760954 14.0385 0.000941488 13.7931 0.00156374H9.11093C8.85567 -0.0115238 8.60307 0.0578214 8.3917 0.199008C8.18033 0.340195 8.02182 0.545462 7.94038 0.783457L7.28487 2.88767C7.19357 3.15384 7.00624 3.37798 6.75825 3.51779C6.51026 3.65759 6.21875 3.7034 5.93873 3.64657L3.67957 3.20963C3.45079 3.17787 3.21755 3.21333 3.00925 3.31155C2.80095 3.40977 2.6269 3.56634 2.50902 3.76155L0.167917 7.74001C0.040514 7.94773 -0.0167704 8.1897 0.00425325 8.43132C0.0252769 8.67295 0.123532 8.90186 0.284972 9.08533L1.77157 10.7411C1.95923 10.9509 2.06273 11.2207 2.06273 11.5C2.06273 11.7793 1.95923 12.0491 1.77157 12.2589L0.284972 13.9147C0.123532 14.0981 0.0252769 14.327 0.00425325 14.5687C-0.0167704 14.8103 0.040514 15.0523 0.167917 15.26L2.50902 19.2384C2.63204 19.4483 2.81935 19.6146 3.04426 19.7137C3.26916 19.8128 3.52017 19.8396 3.76151 19.7904L5.96215 19.3534C6.24216 19.2966 6.53367 19.3424 6.78166 19.4822C7.02966 19.622 7.21698 19.8462 7.30828 20.1123L8.02232 22.2165C8.10376 22.4545 8.26227 22.6598 8.47364 22.801C8.68501 22.9422 8.93761 23.0115 9.19287 22.9984H13.8751C14.1205 22.9991 14.3599 22.9239 14.5594 22.7836C14.759 22.6433 14.9086 22.4449 14.9871 22.2165L15.7011 20.1123C15.7924 19.8462 15.9798 19.622 16.2277 19.4822C16.4757 19.3424 16.7673 19.2966 17.0473 19.3534L19.2479 19.7904C19.4892 19.8396 19.7403 19.8128 19.9652 19.7137C20.1901 19.6146 20.3774 19.4483 20.5004 19.2384L22.8415 15.26C22.9658 15.0499 23.0191 14.8066 22.9939 14.5649C22.9687 14.3232 22.8661 14.0956 22.701 13.9147L21.1208 12.2589ZM19.3767 13.7997L20.3131 14.8345L18.8148 17.3872L17.4335 17.1112C16.5905 16.942 15.7135 17.0826 14.9691 17.5066C14.2246 17.9305 13.6645 18.6081 13.3951 19.4109L12.9503 20.6987H9.95372L9.53233 19.3879C9.26293 18.5852 8.70285 17.9075 7.95841 17.4836C7.21397 17.0596 6.33698 16.919 5.49393 17.0882L4.11267 17.3642L2.59096 14.823L3.5274 13.7882C4.10326 13.1557 4.42162 12.337 4.42162 11.4885C4.42162 10.64 4.10326 9.82125 3.5274 9.18881L2.59096 8.15395L4.08926 5.6243L5.47051 5.90026C6.31357 6.06954 7.19056 5.92887 7.935 5.50494C8.67944 5.08102 9.23952 4.40335 9.50891 3.60057L9.95372 2.30125H12.9503L13.3951 3.61207C13.6645 4.41485 14.2246 5.09251 14.9691 5.51644C15.7135 5.94037 16.5905 6.08104 17.4335 5.91176L18.8148 5.6358L20.3131 8.18845L19.3767 9.22331C18.8073 9.8543 18.4929 10.6683 18.4929 11.5115C18.4929 12.3547 18.8073 13.1687 19.3767 13.7997ZM11.452 6.90063C10.526 6.90063 9.62072 7.17037 8.85074 7.67576C8.08075 8.18115 7.48062 8.89947 7.12624 9.73989C6.77185 10.5803 6.67913 11.5051 6.85979 12.3973C7.04046 13.2895 7.48639 14.109 8.14121 14.7522C8.79603 15.3955 9.63032 15.8335 10.5386 16.011C11.4468 16.1885 12.3883 16.0974 13.2438 15.7493C14.0994 15.4012 14.8307 14.8116 15.3451 14.0553C15.8596 13.2989 16.1342 12.4097 16.1342 11.5C16.1342 10.2802 15.6409 9.1103 14.7628 8.24775C13.8848 7.3852 12.6938 6.90063 11.452 6.90063ZM11.452 13.7997C10.989 13.7997 10.5364 13.6648 10.1514 13.4121C9.76639 13.1594 9.46633 12.8003 9.28913 12.3801C9.11194 11.9598 9.06558 11.4974 9.15591 11.0514C9.24624 10.6053 9.46921 10.1955 9.79662 9.87388C10.124 9.55226 10.5412 9.33323 10.9953 9.2445C11.4494 9.15577 11.9202 9.20131 12.3479 9.37537C12.7757 9.54942 13.1413 9.84418 13.3986 10.2224C13.6558 10.6005 13.7931 11.0452 13.7931 11.5C13.7931 12.1099 13.5465 12.6948 13.1074 13.1261C12.6684 13.5574 12.0729 13.7997 11.452 13.7997Z" fill="currentColor" />
                        </svg>
                    </button>
                </div>
                <div class="pb-3 mb-3 md:mb-4 flex-shrink-0">
                    <div class="relative">
                        <input v-model="searchQuery" type="text" placeholder="Search messages"
                            class="w-full pl-10 pr-4 py-2 bg-gray-50 border md:border-none border-gray-normal rounded-sm text-xsmall xxl:text-nsmall placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-200 box-border" />
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21.6628 19.7917L16.6755 14.8044C17.8763 13.206 18.5245 11.2603 18.5222 9.26112C18.5222 4.15457 14.3677 0 9.26112 0C4.15457 0 0 4.15457 0 9.26112C0 14.3677 4.15457 18.5222 9.26112 18.5222C11.2603 18.5245 13.206 17.8763 14.8044 16.6755L19.7917 21.6628C20.0442 21.8885 20.3734 22.009 20.7119 21.9995C21.0504 21.99 21.3724 21.8513 21.6119 21.6119C21.8513 21.3724 21.99 21.0504 21.9995 20.7119C22.009 20.3734 21.8885 20.0442 21.6628 19.7917ZM2.64603 9.26112C2.64603 7.95278 3.034 6.67382 3.76088 5.58598C4.48775 4.49813 5.52089 3.65026 6.72964 3.14958C7.93838 2.6489 9.26846 2.5179 10.5517 2.77314C11.8349 3.02839 13.0136 3.65841 13.9387 4.58355C14.8638 5.50868 15.4939 6.68738 15.7491 7.97058C16.0043 9.25378 15.8733 10.5839 15.3727 11.7926C14.872 13.0014 14.0241 14.0345 12.9363 14.7614C11.8484 15.4882 10.5695 15.8762 9.26112 15.8762C7.50734 15.8741 5.82599 15.1765 4.58587 13.9364C3.34576 12.6963 2.64814 11.0149 2.64603 9.26112Z" fill="#BFC8D0" />
                        </svg>
                    </div>
                </div>
                <!-- Left content: Media tab = media grid; else = conversation list or empty state. Scroll when content exceeds, scrollbar hidden. -->
                <div class="conversations-scroll flex-1 min-h-0 overflow-y-auto flex flex-col scrollbar-hide max-md:pb-14">
                    <!-- Media tab: show media grid in left section -->
                    <template v-if="activeTab === 'media'">
                        <div class="pb-2 border-b border-gray-100 flex-shrink-0">
                            <h3 class="text-small font-semibold text-gray-900">Media from all chats</h3>
                            <p class="text-xxsmall text-gray-500 mt-0.5">Photos and images shared or received. Select one to send to the open chat.</p>
                        </div>
                        <div v-if="loadingAllMedia" class="p-4 text-xsmall text-gray-500">Loading...</div>
                        <div v-else-if="allMediaItems.length === 0" class="flex-1 flex items-center p-4">
                            <p class="text-xsmall text-gray-500 text-center">No shared media yet.</p>
                        </div>
                        <div v-else class="flex flex-col flex-1 min-h-0">
                            <div class="grid grid-cols-2 gap-2 py-3 flex-1 content-start">
                                <button
                                    v-for="m in allMediaItems"
                                    :key="m.id"
                                    type="button"
                                    class="relative block aspect-square rounded-lg overflow-hidden bg-gray-100 border border-gray-200 hover:ring-2 hover:ring-[#237CCA] focus:ring-2 focus:ring-[#237CCA] focus:outline-none"
                                    :disabled="String(sendingMediaUrl) === String(m.url)"
                                    @click="sendMediaFromGallery(m.url)"
                                >
                                    <img v-if="!m.is_sneak || !m.viewed_at" :src="m.url" alt="" class="w-full h-full object-cover" />
                                    <div v-else class="w-full h-full flex items-center justify-center text-gray-400 text-xxsmall">Viewed</div>
                                    <div v-if="String(sendingMediaUrl) === String(m.url)" class="absolute inset-0 flex items-center justify-center bg-black/30 rounded-lg">
                                        <span class="text-white text-xsmall">Sending...</span>
                                    </div>
                                </button>
                            </div>
                            <button
                                v-if="hasMoreMedia"
                                type="button"
                                class="mt-3 py-2.5 w-full rounded-lg border border-gray-200 text-xsmall font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition-colors disabled:opacity-50"
                                :disabled="loadingMoreMedia"
                                @click="loadMoreMedia"
                            >
                                {{ loadingMoreMedia ? 'Loading...' : 'Load more' }}
                            </button>
                        </div>
                    </template>
                    <!-- Other tabs: conversation list or empty state -->
                    <template v-else>
                        <div v-if="loadingList" class="flex flex-1 min-h-0 w-full items-center justify-center py-12">
                            <PageLoader />
                        </div>
                        <template v-else-if="filteredConversations.length > 0">
                            <div
                                v-for="c in filteredConversations"
                                :key="c.id"
                                role="button"
                                tabindex="0"
                                class="w-full flex items-center gap-3  py-2 px-1 border-b border-gray-100 hover:bg-gray-50 text-left rounded cursor-pointer"
                                :class="{ 'bg-[#7B7BFF]/10  ': Number(selectedId) === Number(c.id) }"
                                @click="onRowClick(c)"
                                @contextmenu.prevent="openContextMenu(c)"
                                @mousedown="onRowPointerDown(c, $event)"
                                @mouseup="onRowPointerUp"
                                @mouseleave="onRowPointerUp"
                                @touchstart="onRowPointerDown(c, $event)"
                                @touchend="onRowPointerUp"
                                @touchcancel="onRowPointerUp"
                                @keydown.enter="onRowClick(c)"
                            >
                                <div class="relative shrink-0 h-12 w-12">
                                    <img :src="avatarUrl(c.other_user)" :alt="c.other_user.name" class="h-12 w-12 rounded-full object-cover" @error="onAvatarError" />
                                    <span
                                        v-if="c.other_user.is_online"
                                        class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-emerald-500 ring-2 ring-white"
                                        title="Online"
                                        aria-label="Online"
                                    />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between ">
                                        <span class="text-small xxl:text-nsmall font-medium text-black-dark truncate">{{ c.other_user.name }}</span>
                                        <span class="text-xxsmall xxl:text-xsmall text-gray-500 shrink-0">{{ formatTime(c.last_message_at) }}</span>
                                    </div>
                                    <p v-if="c.ad" class="text-xxsmall  text-gray-500 truncate">📌 {{ shortAdTitle(c.ad.title) }}</p>
                                    <p class="text-xsmall xxl:text-nsmall text-gray-500 truncate">{{ formatPreview(c.last_message?.body ?? null) }}</p>
                                </div>
                                <span v-if="c.unread_count > 0" class="shrink-0 h-5 min-w-[20px] rounded-full bg-[#237CCA] text-white text-xxsmall flex items-center justify-center px-1.5">{{ c.unread_count }}</span>
                                <div class="relative shrink-0">
                                    <button type="button" class=" text-gray-400 hover:text-gray-700 rounded" title="Options" @click.stop="openContextMenu(c, $event)">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="6" r="2.5" />
                                            <circle cx="12" cy="12" r="2.5" />
                                            <circle cx="12" cy="18" r="2.5" />
                                        </svg>
                                    </button>
                                    <div
                                        v-if="showContextMenu && contextMenuConversation && Number(contextMenuConversation.id) === Number(c.id)"
                                        ref="contextMenuDropdownRef"
                                        class="absolute right-0 top-full mt-1 z-50 bg-white rounded-lg shadow-lg border border-gray-200 py-1 min-w-[180px]"
                                        @click.stop
                                    >
                                        <button v-if="!contextMenuConversation?.is_deleted" type="button" class="w-full flex items-center justify-between gap-3 px-3 py-2 text-left text-gray-900 text-small hover:bg-gray-50 transition-colors" @click="contextMarkFavorite">
                                            <span class="">Mark As Favorite</span>
                                            <svg class="w-5 h-5 shrink-0" text-gray-normal :class="contextMenuConversation?.is_starred ? 'text-orange' : 'text-gray-900'" :fill="contextMenuConversation?.is_starred ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                            </svg>
                                        </button>
                                        <button v-if="!contextMenuConversation?.is_deleted" type="button" class="w-full flex items-center justify-between gap-3 px-3 py-2 text-left text-gray-900 text-small hover:bg-gray-50 transition-colors" @click="contextArchive">
                                            <span class="">Archive</span>
                                            <svg class="w-5 h-5 text-gray-normal shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                            </svg>
                                        </button>
                                        <button type="button" class="w-full flex items-center justify-between gap-3 px-3 py-2 text-left text-gray-900 text-small hover:bg-gray-50 transition-colors" @click="contextDelete">
                                            <span class="">{{ contextMenuConversation?.is_deleted ? 'Restore' : 'Delete' }}</span>
                                            <svg class="w-5 h-5 text-gray-normal shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <div v-else class="bg-message-empty rounded-md p-4">
                        <p class="text-xsmall text-gray-normal leading-relaxed">
                                <template v-if="activeTab === 'deleted'">No deleted chats. Chats you delete will appear here.</template>
                                <template v-else-if="activeTab === 'archived'">No archived chats. Archive conversations from the chat header to see them here.</template>
                                <template v-else-if="activeTab === 'starred'">No starred chats. Star conversations to see them here.</template>
                                <template v-else>
                            You currently have no messages. Why don't you contact
                            advertisers through the <span class="">"contact advertiser"</span> button on the
                            ad page? You will then see your sent and received
                            messages here.
                                </template>
                        </p>
                    </div>
                    </template>
                </div>
                <!-- Bottom tabs: fixed full-width only on mobile; in-flow under sidebar on md+ -->
                <div
                    class="border-t border-gray-100 p-2 flex items-center justify-between shrink-0 overflow-x-auto bg-white max-md:fixed max-md:bottom-0 max-md:left-0 max-md:right-0 max-md:z-[60]"
                >
                    <template v-for="(tab, index) in tabs" :key="tab.id">
                        <button type="button" @click="activeTab = tab.id"
                            class="p-2 rounded-lg transition-colors relative shrink-0"
                            :class="activeTab === tab.id ? 'text-orange-500' : 'text-gray-normal hover:text-gray-600'">
                            <svg v-if="tab.icon === 'chat'" width="20" height="20" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.00156 10.2996H17.2016M8.00156 14.8996H12.6016M12.6016 24.0996C18.953 24.0996 24.1016 18.9511 24.1016 12.5996C24.1016 6.24816 18.953 1.09961 12.6016 1.09961C6.25011 1.09961 1.10156 6.24816 1.10156 12.5996C1.10156 14.6938 1.66161 16.6591 2.64026 18.3496L1.67656 23.5246L6.85156 22.5609C8.59914 23.5716 10.5828 24.1024 12.6016 24.0996Z" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <svg v-else-if="tab.icon === 'star'" width="20" height="20" viewBox="0 0 26 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.6096 19.3409L5.50187 23.0996L6.85962 15.1385L1.10156 9.50092L9.04769 8.34259L12.6016 1.09961L16.1554 8.34259L24.1016 9.50092L18.3435 15.1385L19.7013 23.0996L12.6096 19.3409Z" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <svg v-else-if="tab.icon === 'folder'" width="20" height="20" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.024 4.76169e-09C9.34718 -2.05397e-05 9.66703 0.066439 9.96438 0.195393C10.2617 0.324347 10.5304 0.513138 10.7544 0.750445L10.8984 0.917889L12.576 3.05556H21.6C22.2055 3.05536 22.7887 3.28827 23.2327 3.70761C23.6766 4.12694 23.9486 4.7017 23.994 5.31667L24 5.5V19.5556C24.0002 20.1723 23.7715 20.7662 23.3598 21.2184C22.9481 21.6706 22.3838 21.9476 21.78 21.9939L21.6 22H2.4C1.79451 22.0002 1.21132 21.7673 0.767343 21.3479C0.323365 20.9286 0.0514121 20.3539 0.00600026 19.7389L1.20322e-07 19.5556V2.44444C-0.000191495 1.82774 0.228488 1.23375 0.640196 0.781552C1.05191 0.329353 1.61621 0.0523641 2.22 0.00611126L2.4 4.76169e-09H9.024ZM21.6 9.77778H2.4V19.5556H21.6V9.77778ZM9.024 2.44444H2.4V7.33333H21.6V5.5H12.576C12.2528 5.50002 11.933 5.43356 11.6356 5.30461C11.3383 5.17565 11.0696 4.98686 10.8456 4.74956L10.7016 4.58211L9.024 2.44444Z" fill="currentColor" />
                            </svg>
                            <svg v-else-if="tab.icon === 'trash'" width="20" height="20" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3.75 22C3.0625 22 2.47417 21.7608 1.985 21.2826C1.49584 20.8043 1.25084 20.2286 1.25 19.5556V3.66667C0.895837 3.66667 0.599171 3.54933 0.360004 3.31467C0.120838 3.08 0.000837643 2.78993 4.31034e-06 2.44444C-0.000829023 2.09896 0.119171 1.80889 0.360004 1.57422C0.600838 1.33956 0.897504 1.22222 1.25 1.22222H6.25C6.25 0.875926 6.37 0.585852 6.61 0.352C6.85 0.118148 7.14667 0.000814815 7.5 0H12.5C12.8542 0 13.1512 0.117333 13.3912 0.352C13.6312 0.586667 13.7508 0.876741 13.75 1.22222H18.75C19.1042 1.22222 19.4012 1.33956 19.6412 1.57422C19.8812 1.80889 20.0008 2.09896 20 2.44444C19.9992 2.78993 19.8792 3.08041 19.64 3.31589C19.4008 3.55137 19.1042 3.6683 18.75 3.66667V19.5556C18.75 20.2278 18.5054 20.8034 18.0162 21.2826C17.5271 21.7617 16.9383 22.0008 16.25 22H3.75ZM16.25 3.66667H3.75V19.5556H16.25V3.66667ZM7.5 17.1111C7.85417 17.1111 8.15125 16.9938 8.39125 16.7591C8.63125 16.5244 8.75083 16.2344 8.75 15.8889V7.33333C8.75 6.98704 8.63 6.69696 8.39 6.46311C8.15 6.22926 7.85333 6.11193 7.5 6.11111C7.14667 6.1103 6.85 6.22763 6.61 6.46311C6.37 6.69859 6.25 6.98867 6.25 7.33333V15.8889C6.25 16.2352 6.37 16.5257 6.61 16.7603C6.85 16.995 7.14667 17.1119 7.5 17.1111ZM12.5 17.1111C12.8542 17.1111 13.1512 16.9938 13.3912 16.7591C13.6312 16.5244 13.7508 16.2344 13.75 15.8889V7.33333C13.75 6.98704 13.63 6.69696 13.39 6.46311C13.15 6.22926 12.8533 6.11193 12.5 6.11111C12.1467 6.1103 11.85 6.22763 11.61 6.46311C11.37 6.69859 11.25 6.98867 11.25 7.33333V15.8889C11.25 16.2352 11.37 16.5257 11.61 16.7603C11.85 16.995 12.1467 17.1119 12.5 17.1111Z" fill="currentColor" />
                            </svg>
                            <svg v-else-if="tab.icon === 'image'" width="20" height="20" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.10156 15.3496L6.54744 9.90373C6.99282 9.45849 7.5968 9.20837 8.22656 9.20837C8.85633 9.20837 9.46031 9.45849 9.90569 9.90373L15.3516 15.3496M12.9766 12.9746L14.8599 11.0912C15.3053 10.646 15.9093 10.3959 16.5391 10.3959C17.1688 10.3959 17.7728 10.646 18.2182 11.0912L20.1016 12.9746M12.9766 5.84961H12.9884M3.47656 20.0996H17.7266C18.3565 20.0996 18.9605 19.8494 19.4059 19.404C19.8513 18.9586 20.1016 18.3545 20.1016 17.7246V3.47461C20.1016 2.84472 19.8513 2.24063 19.4059 1.79523C18.9605 1.34983 18.3565 1.09961 17.7266 1.09961H3.47656C2.84667 1.09961 2.24258 1.34983 1.79718 1.79523C1.35178 2.24063 1.10156 2.84472 1.10156 3.47461V17.7246C1.10156 18.3545 1.35178 18.9586 1.79718 19.404C2.24258 19.8494 2.84667 20.0996 3.47656 20.0996Z" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div v-if="activeTab === tab.id" class="absolute -top-2 left-0 right-0 h-[2px] bg-orange-500"></div>
                        </button>
                        <div v-if="index < tabs.length - 1" class="h-6 w-px bg-gray-200 mx-2"></div>
                    </template>
                </div>
            </aside>

            <!-- Main Content Area - Chat thread (9 columns). On mobile: hidden when no chat selected. Scroll inside, not page. -->
            <main
                class="flex-1 md:w-8/12 flex flex-col rounded-md bg-white min-w-0 min-h-0 md:min-h-[400px] overflow-hidden"
                :class="{ 'hidden md:flex': !selectedId }"
            >
                <!-- Media gallery overlay (single conversation) -->
                <div v-if="showMediaGallery" class="flex flex-col h-full">
                    <div class="flex items-center justify-between p-3 border-b flex-shrink-0">
                        <h3 class="text-normal font-semibold">Shared media</h3>
                        <button type="button" class="text-gray-500 hover:text-gray-700" @click="showMediaGallery = false">✕</button>
                    </div>
                    <div class="flex-1 overflow-y-auto p-3 grid grid-cols-3 gap-2">
                        <a v-for="m in mediaItems" :key="m.id" :href="m.url" target="_blank" rel="noopener" class="block aspect-square rounded overflow-hidden bg-gray-100">
                            <img v-if="!m.is_sneak || !m.viewed_at" :src="m.url" alt="" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full flex items-center justify-center text-gray-400 text-xsmall">Viewed</div>
                        </a>
                    </div>
                </div>
                <!-- Thread -->
                <template v-else-if="selectedConversation">
                    <div class="flex items-center justify-between gap-2 px-2 py-3  flex-shrink-0">
                        <div class="flex items-center gap-3 min-w-0 flex-1">

                            <div class="relative shrink-0 h-10 w-10">
                                <img :src="avatarUrl(selectedConversation.other_user)" :alt="selectedConversation.other_user.name" class="h-10 w-10 rounded-full object-cover" @error="onAvatarError" />
                                <span
                                    v-if="selectedConversation.other_user.is_online"
                                    class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full bg-emerald-500 ring-2 ring-white"
                                    title="Online"
                                    aria-label="Online"
                                />
                            </div>
                            <div class="min-w-0 flex-1">
                                <h2 class="text-black-dark text-normal font-medium truncate">{{ selectedConversation.other_user.name }}</h2>
                                <p v-if="selectedConversation.other_user.is_online" class="text-xxsmall text-emerald-600">Online</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <!-- Desktop: show all 4 icons -->
                            <div class="hidden md:flex items-center gap-1">
                                <template v-if="selectedConversation.is_deleted">
                                    <button type="button" class="p-2 rounded hover:bg-gray-100 text-gray-400" title="Restore" @click="toggleDeleted">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l-4-4m0 0l4-4m-4 4h11a4 4 0 014 4v1" />
                                        </svg>
                                    </button>
                                </template>
                                <template v-else>
                                <button type="button" class="p-2 rounded hover:bg-gray-100" :class="selectedConversation.is_starred ? 'text-orange-500' : 'text-gray-400'" title="Starred" @click="toggleStarred">
                                    <svg class="w-5 h-5" :fill="selectedConversation.is_starred ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                    </svg>
                                </button>
                                <button type="button" class="p-2 rounded hover:bg-gray-100 text-gray-400" title="Archive" @click="toggleArchived">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                            </svg>
                        </button>
                                <button type="button" class="p-2 rounded hover:bg-gray-100 text-gray-400" title="Media" @click="loadMediaGallery">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14" />
                            </svg>
                        </button>
                                <button type="button" class="p-2 rounded hover:bg-gray-100 text-gray-400" :title="selectedConversation.is_deleted ? 'Restore' : 'Move to trash'" @click="toggleDeleted">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                        </button>
                                </template>
                    </div>
                            <!-- Mobile: 3-dots dropdown -->
                            <div class="relative md:hidden">
                                <button
                                    type="button"
                                    class="  md:p-2 rounded hover:bg-gray-100 text-gray-400"
                                    title="Options"
                                    @click.stop="showChatHeaderMenu = !showChatHeaderMenu"
                                >
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="6" r="2.5" />
                                        <circle cx="12" cy="12" r="2.5" />
                                        <circle cx="12" cy="18" r="2.5" />
                        </svg>
                    </button>
                                <Teleport to="body">
                                    <div v-if="showChatHeaderMenu" class="fixed inset-0 z-40" aria-hidden="true" @click="showChatHeaderMenu = false" />
                                </Teleport>
                                <div
                                    v-if="showChatHeaderMenu"
                                    class="absolute right-0 top-full mt-1 py-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50"
                                >
                                    <button v-if="!selectedConversation.is_deleted" type="button" class="w-full flex items-center gap-3 px-4 py-2.5 text-left text-gray-900 text-small hover:bg-gray-50" :class="selectedConversation.is_starred ? 'text-orange-500' : ''" @click="toggleStarred(); showChatHeaderMenu = false">
                                        <svg class="w-5 h-5 shrink-0" :fill="selectedConversation.is_starred ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                        </svg>
                                        <span>{{ selectedConversation.is_starred ? 'Remove from favorites' : 'Mark favorite' }}</span>
                                    </button>
                                    <button v-if="!selectedConversation.is_deleted" type="button" class="w-full flex items-center gap-3 px-4 py-2.5 text-left text-gray-900 text-small hover:bg-gray-50" @click="toggleArchived(); showChatHeaderMenu = false">
                                        <svg class="w-5 h-5 shrink-0 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                        </svg>
                                        <span>Archive</span>
                                    </button>
                                    <button v-if="!selectedConversation.is_deleted" type="button" class="w-full flex items-center gap-3 px-4 py-2.5 text-left text-gray-900 text-small hover:bg-gray-50" @click="loadMediaGallery(); showChatHeaderMenu = false">
                                        <svg class="w-5 h-5 shrink-0 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14" />
                                        </svg>
                                        <span>Media</span>
                                    </button>
                                    <button type="button" class="w-full flex items-center gap-3 px-4 py-2.5 text-left text-gray-900 text-small hover:bg-gray-50" @click="toggleDeleted(); showChatHeaderMenu = false">
                                        <svg class="w-5 h-5 shrink-0 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span>{{ selectedConversation.is_deleted ? 'Restore' : 'Move to trash' }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <ChatThread
                        :conversation-id="selectedConversation.id"
                        :messages="sortedThreadMessages"
                        :other-user="selectedConversation.other_user"
                        :current-user-id="currentUserId"
                        :ad="selectedConversation.ad"
                        :is-read-only="Boolean(selectedConversation.is_deleted)"
                        :uploading-media="uploadingMedia"
                        :uploading-media-previews="uploadingMediaPreviews"
                        class="flex-1 min-h-0"
                        @send-text="sendText"
                        @send-media="sendMedia"
                        @mark-sneak-viewed="markSneakViewed"
                    />
                </template>
                <div v-else class="flex-1 flex items-center justify-center p-4 md:p-8 min-h-0 overflow-y-auto">
                    <p class="text-center text-xsmall text-gray-500">
                        <template v-if="activeTab === 'media'">Select a conversation on the left (switch to Messages tab first), then choose an image from the media list to send to that chat.</template>
                        <template v-else>Select a conversation or use "Contact advertiser" on an ad page to start a chat.</template>
                    </p>
                </div>
            </main>
        </div>
        </div>
    </WebLayout>
</template>

<style scoped>
.conversations-scroll {
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE/Edge */
}
.conversations-scroll::-webkit-scrollbar {
    display: none; /* Chrome, Safari, Opera */
}
</style>
