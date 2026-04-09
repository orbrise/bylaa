<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';
import ChatThread from './ChatThread.vue';
import type { ChatConversation, ChatMessage } from '@/types/chat';
import axios from 'axios';
import { useLoginModal } from '@/composables/useLoginModal';
import { useRoute } from '@/composables/useRoute';
import { usePage } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import PageLoader from '@/components/web/general/PageLoader.vue';
const { toast } = useSweetAlert();

type MediaLimit = { max_size_mb?: number };
const generalMediaLimits = computed<MediaLimit>(() => {
    const mediaLimits = ((page.props as any)?.mediaLimits ?? {}) as Record<string, MediaLimit>;
    return mediaLimits.general ?? {};
});

async function isValidMediaFile(file: File): Promise<boolean> {
    const allowedMediaTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
    const maxMediaSizeBytes = Number(generalMediaLimits.value.max_size_mb || 10) * 1024 * 1024;
    const type = (file.type || '').toLowerCase();
    const allowed = allowedMediaTypes.includes(type) || (type === 'image/jpeg' && allowedMediaTypes.includes('image/jpg'));
    return allowed && file.size <= maxMediaSizeBytes;
}

interface Props {
    open?: boolean;
    sellerId: number;
    sellerName?: string;
    adId?: number;
    adTitle?: string;
    initialMessage?: string;
}

const props = withDefaults(defineProps<Props>(), {
    open: false,
    sellerName: '',
    adTitle: '',
    initialMessage: '',
});

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const page = usePage();
const { route } = useRoute();
const { openLoginModal } = useLoginModal();
const currentUserId = computed(() => (page.props.auth?.user as { id?: number })?.id ?? 0);

const isOpen = computed({
    get: () => props.open,
    set: (v) => emit('update:open', v),
});

const loading = ref(false);
const error = ref('');
const conversation = ref<ChatConversation | null>(null);
let echoChannel: { listen: (e: string, cb: (d: unknown) => void) => void; stopListening: (e: string) => void } | null = null;

async function loadConversation() {
    if (!currentUserId.value) {
        openLoginModal();
        return;
    }
    loading.value = true;
    error.value = '';
    try {
        const { data } = await axios.post<{ success: boolean; conversation?: ChatConversation; message?: string }>(
            route('chat.start'),
            { user_id: props.sellerId, ad_id: props.adId ?? null }
        );
        if (data.success && data.conversation) {
            conversation.value = data.conversation;
            subscribeEcho(data.conversation.id);
            if (props.initialMessage?.trim()) {
                await sendText(props.initialMessage.trim());
            }
        } else {
            error.value = data.message ?? 'Could not start conversation';
        }
    } catch (e: unknown) {
        const ax = e as { response?: { data?: { message?: string }; status?: number } };
        if (ax.response?.status === 401) openLoginModal();
        else error.value = ax.response?.data?.message ?? 'Something went wrong';
    } finally {
        loading.value = false;
    }
}

function subscribeEcho(conversationId: number) {
    try {
        const Echo = (window as unknown as { Echo?: { private: (ch: string) => { listen: (e: string, cb: (d: unknown) => void) => void; stopListening: (e: string) => void } } }).Echo;
        if (Echo) {
            echoChannel?.stopListening?.('message.sent');
            echoChannel = Echo.private(`conversation.${conversationId}`);
            echoChannel.listen('message.sent', (payload: { message?: ChatMessage }) => {
                if (payload.message && conversation.value) {
                    if (!conversation.value.messages.find((m) => m.id === payload.message!.id)) {
                        conversation.value.messages.push(payload.message);
                    }
                }
            });
        }
    } catch {
        // Echo not configured
    }
}

async function sendText(body: string) {
    if (!conversation.value) return;
    try {
        const { data } = await axios.post<{ success: boolean; message?: ChatMessage }>(
            route('chat.send'),
            { conversation_id: conversation.value.id, body }
        );
        if (data.success && data.message && conversation.value) {
            if (!conversation.value.messages.find((m) => m.id === data.message!.id)) {
                conversation.value.messages.push(data.message);
            }
        }
    } catch {
        // handled by toast in parent if needed
    }
}

const uploadingMedia = ref(false);
const uploadingMediaPreviews = ref<string[]>([]);

async function sendMedia(files: File[], sneak: boolean) {
    if (!conversation.value || !files.length) return;
    const checked = await Promise.all(files.map(async (file) => ({ file, isValid: await isValidMediaFile(file) })));
    const valid = checked.filter((item) => item.isValid).map((item) => item.file);
    if (valid.length < files.length) {
        const maxSizeMb = Number(generalMediaLimits.value.max_size_mb || 10);
        toast(`Images must be JPG, PNG, WebP, or GIF, max ${maxSizeMb}MB. Some files were skipped.`, 'warning');
    }
    if (!valid.length) return;
    const previewUrls = valid.map((f) => URL.createObjectURL(f));
    uploadingMedia.value = true;
    uploadingMediaPreviews.value = previewUrls;
    const form = new FormData();
    form.append('conversation_id', String(conversation.value.id));
    form.append('sneak', sneak ? '1' : '0');
    valid.forEach((f) => form.append('images[]', f));
    try {
        const csrfToken = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content;
        const { data } = await axios.post<{ success: boolean; message?: ChatMessage }>(
            route('chat.send-media'),
            form,
            {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(csrfToken && { 'X-CSRF-TOKEN': csrfToken }),
                },
            }
        );
        if (data.success && data.message && conversation.value) {
            if (!conversation.value.messages.find((m) => m.id === data.message!.id)) {
                conversation.value.messages.push(data.message);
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
        if (conversation.value) {
            for (const msg of conversation.value.messages) {
                const m = msg.media.find((x) => x.id === mediaId);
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

watch(
    () => [props.open, props.sellerId],
    () => {
        if (props.open && props.sellerId) {
            loadConversation();
        } else {
            conversation.value = null;
            if (echoChannel) {
                try {
                    echoChannel.stopListening('message.sent');
                } catch {
                    //
                }
                echoChannel = null;
            }
        }
    },
    { immediate: true }
);

watch(isOpen, (v) => {
    if (!v) conversation.value = null;
});
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="w-full max-w-md gap-0 overflow-hidden rounded-2xl bg-white p-0 shadow-xl max-h-[85vh] flex flex-col">
            <div class="flex-shrink-0 border-b border-gray-200 px-4 py-3 flex items-center justify-between">
                <h2 class="text-normal font-semibold text-gray-800">Chat with {{ sellerName }}</h2>
                <button type="button" class="rounded p-1 hover:bg-gray-100" @click="isOpen = false">✕</button>
            </div>
            <div v-if="loading" class="flex flex-1 min-h-0 w-full items-center justify-center ">
                <PageLoader />
            </div>
            <div v-else-if="error" class="flex-1 flex items-center justify-center p-8">
                <p class="text-xsmall text-red-600">{{ error }}</p>
            </div>
            <ChatThread
                v-else-if="conversation"
                :conversation-id="conversation.id"
                :messages="conversation.messages"
                :other-user="conversation.other_user"
                :current-user-id="currentUserId"
                :ad="conversation.ad"
                :uploading-media="uploadingMedia"
                :uploading-media-previews="uploadingMediaPreviews"
                class="flex-1 min-h-0"
                @send-text="sendText"
                @send-media="sendMedia"
                @mark-sneak-viewed="markSneakViewed"
            />
        </DialogContent>
    </Dialog>
</template>
