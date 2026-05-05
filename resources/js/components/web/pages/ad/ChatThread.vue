<script setup lang="ts">
import { ref, computed, watch, nextTick, onUnmounted, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import type { ChatMessage, ChatUser, ChatAdRef } from '@/types/chat';
import { asset } from '@/lib/utils';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';

const page = usePage();
const { route } = useRoute();
const { isMobile } = useDeviceDetection();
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

const props = defineProps<{
    conversationId: number;
    messages: ChatMessage[];
    otherUser: ChatUser;
    currentUserId: number;
    ad?: ChatAdRef | null;
    isReadOnly?: boolean;
    uploadingMedia?: boolean;
    uploadingMediaPreviews?: string[];
}>();

const emit = defineEmits<{
    'send-text': [body: string];
    'send-media': [files: File[], sneak: boolean];
    'mark-sneak-viewed': [mediaId: number];
}>();

const messagesEndRef = ref<HTMLElement | null>(null);
const messagesScrollRef = ref<HTMLElement | null>(null);
const inputText = ref('');
const showEmoji = ref(false);
const showMobileDropdown = ref(false);
const mobileDropdownRef = ref<HTMLElement | null>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);
const textareaRef = ref<HTMLTextAreaElement | null>(null);

const MAX_TEXTAREA_LINES = 3;
const LINE_HEIGHT_PX = 24;

function resizeTextarea() {
    const el = textareaRef.value;
    if (!el) return;
    el.style.height = 'auto';
    const maxHeight = LINE_HEIGHT_PX * MAX_TEXTAREA_LINES;
    el.style.height = `${Math.min(el.scrollHeight, maxHeight)}px`;
}
const sneakMode = ref(false);
const sneakPreview = ref<{ id: number; url: string } | null>(null);

const placeholderAvatar = asset('web/images/no_avatar_mobile.png');
const otherUserAvatar = computed(() => {
    const u = props.otherUser;
    if (!u?.profile_image_url) return placeholderAvatar;
    const url = u.profile_image_url;
    return url.startsWith('http') ? url : `${typeof window !== 'undefined' ? window.location.origin : ''}${url.startsWith('/') ? '' : '/'}${url}`;
});

const currentUserAvatar = computed(() => {
    const u = page.props.auth?.user as { profile_image_url?: string | null } | undefined;
    if (!u?.profile_image_url) return placeholderAvatar;
    const url = u.profile_image_url;
    return url.startsWith('http') ? url : `${typeof window !== 'undefined' ? window.location.origin : ''}${url.startsWith('/') ? '' : '/'}${url}`;
});

const EMOJIS = ['😀', '😃', '😄', '😁', '😅', '😂', '🤣', '😊', '😇', '🙂', '😉', '😍', '🥰', '😘', '👍', '👋', '❤️', '🔥', '✨', '🎉'];
const chatLocked = computed(() => props.isReadOnly === true);

/** Scroll message list to latest; double rAF after nextTick so layout/images settle. */
function scrollToBottom() {
    nextTick(() => {
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                const container = messagesScrollRef.value;
                if (!container) return;
                const anchor = messagesEndRef.value;
                anchor?.scrollIntoView({ block: 'end', behavior: 'auto', inline: 'nearest' });
                container.scrollTop = container.scrollHeight;
            });
        });
    });
}

watch(() => props.messages, () => scrollToBottom(), { deep: true, flush: 'post' });
watch(() => props.conversationId, () => scrollToBottom(), { immediate: true, flush: 'post' });
watch(
    () => [props.uploadingMedia, props.uploadingMediaPreviews?.length ?? 0] as const,
    () => scrollToBottom(),
    { flush: 'post' },
);

function formatTime(iso: string) {
    try {
        const d = new Date(iso);
        const now = new Date();
        const isToday = d.toDateString() === now.toDateString();
        if (isToday) return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        return d.toLocaleDateString([], { month: 'short', day: 'numeric' }) + ' ' + d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    } catch {
        return '';
    }
}

function isOwn(msg: ChatMessage) {
    const senderId = Number(msg.sender_id);
    const currentId = Number(props.currentUserId);
    const otherId = Number(props.otherUser?.id);
    // Prefer explicit current user id from auth; if missing (e.g. 0 on server), infer: only two participants
    if (currentId > 0) {
        return senderId === currentId;
    }
    return otherId > 0 && senderId !== otherId;
}

function addEmoji(emoji: string) {
    inputText.value += emoji;
    nextTick(() => resizeTextarea());
}

function sendText() {
    if (chatLocked.value) return;
    const text = inputText.value.trim();
    if (!text) return;
    emit('send-text', text);
    inputText.value = '';
    showEmoji.value = false;
    nextTick(() => {
        resizeTextarea();
        scrollToBottom();
    });
}

function triggerFileInput(sneak: boolean) {
    if (chatLocked.value) return;
    sneakMode.value = sneak;
    fileInputRef.value?.click();
}

async function onFileChange(e: Event) {
    if (chatLocked.value) return;
    const input = e.target as HTMLInputElement;
    const files = input.files ? Array.from(input.files) : [];
    input.value = '';
    if (!files.length) return;
    const checked = await Promise.all(files.map(async (file) => ({ file, isValid: await isValidMediaFile(file) })));
    const valid = checked.filter((item) => item.isValid).map((item) => item.file);
    const rejected = files.length - valid.length;
    if (rejected) {
        const maxSizeMb = Number(generalMediaLimits.value.max_size_mb || 10);
        toast(`Images must be JPG, PNG, WebP, or GIF, max ${maxSizeMb}MB. Some files were skipped.`, 'warning');
    }
    if (valid.length) emit('send-media', valid, sneakMode.value);
}

function openSneakPreview(m: { id: number | string; url?: string | null }) {
    if (!m.url) return;
    sneakPreview.value = { id: Number(m.id), url: mediaUrl({ url: String(m.url) }) };
}

function closeSneakPreview() {
    if (sneakPreview.value) {
        emit('mark-sneak-viewed', sneakPreview.value.id);
        sneakPreview.value = null;
    }
}

function onSneakPreviewKeydown(e: KeyboardEvent) {
    if (e.key === 'Escape') closeSneakPreview();
}

watch(sneakPreview, (val) => {
    if (val) {
        window.addEventListener('keydown', onSneakPreviewKeydown);
    } else {
        window.removeEventListener('keydown', onSneakPreviewKeydown);
    }
}, { immediate: true });

function closeMobileDropdown() {
    showMobileDropdown.value = false;
}

function handleClickOutside(e: MouseEvent) {
    if (showMobileDropdown.value && mobileDropdownRef.value && !mobileDropdownRef.value.contains(e.target as Node)) {
        closeMobileDropdown();
    }
}

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    scrollToBottom();
});

onUnmounted(() => {
    window.removeEventListener('keydown', onSneakPreviewKeydown);
    document.removeEventListener('click', handleClickOutside);
});

function mediaUrl(m: { url: string }) {
    const u = m.url;
    return u.startsWith('http') ? u : `${typeof window !== 'undefined' ? window.location.origin : ''}${u.startsWith('/') ? '' : '/'}${u}`;
}
</script>

<template>
    <div class="flex flex-col h-full min-h-0 overflow-hidden px-2 md:max-h-full">
        <!-- Ad reference bar -->
        <div v-if="ad" class="flex-shrink-0     py-2 bg-gray-50">
            <a :href="route('ad.details', { slug: ad.slug })" target="_blank" class="text-xsmall xxl:text-small text-blue hover:underline">
                📌 {{ ad.title }}
            </a>
        </div>

        <!-- Messages: fixed height, scroll when content overflows, scrollbar hidden -->
        <div ref="messagesScrollRef" class="messages-scroll flex-1 min-h-0 overflow-y-auto pt-6 pb-10 space-y-6">
            <template v-for="msg in messages" :key="msg.id">
                <div :class="['flex gap-3', isOwn(msg) ? 'justify-end' : 'justify-start']">
                    <template v-if="!isOwn(msg)">
                        <img :src="otherUserAvatar" alt="" class="h-8 w-8 rounded-full object-cover flex-shrink-0" @error="($event.target as HTMLImageElement).src = placeholderAvatar" />
                    </template>
                    <div :class="['max-w-[80%] rounded-xl drop-shadow-md px-3 py-2 mb-3', isOwn(msg) ? ' bg-[#17B782] md:bg-[#237CCA] text-white shadow-lg drop-shadow-lg' : 'bg-gray-50 text-black-dark']">
                        <p v-if="msg.body" class="  text-small whitespace-pre-wrap break-words">{{ msg.body }}</p>
                        <div v-if="msg.media?.length" class="mt-1 space-y-1">
                            <template v-for="m in msg.media" :key="m.id">
                                <!-- Recipient: sneak already viewed → one-time view: never show image again, only placeholder -->
                                <div v-if="!!m.is_sneak && !!m.viewed_at && !isOwn(msg)" class="flex flex-col items-center justify-center gap-3 w-full max-w-[220px] min-h-[140px] rounded-xl bg-gradient-to-b from-gray-50 to-gray-100/80 border border-gray-200/80 shadow-sm px-4 py-5">
                                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-[#237CCA]/10 text-[#237CCA]">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                    <p class="text-xxsmall font-medium text-gray-500 tracking-wide">Image viewed</p>
                                </div>
                                <!-- Recipient: sneak not viewed → placeholder, tap to view once -->
                                <div v-else-if="!!m.is_sneak && !isOwn(msg)" class="relative">
                                    <button type="button" class="group w-full max-w-[220px] min-h-[140px] rounded-xl bg-gradient-to-b from-gray-50 to-gray-100 border border-gray-200 shadow-sm hover:shadow-md hover:border-[#237CCA]/30 hover:from-[#237CCA]/05 hover:to-gray-50 flex flex-col items-center justify-center gap-3 px-4 py-5 transition-all duration-200 active:scale-[0.98]" @click="openSneakPreview(m)">
                                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-[#237CCA] text-white shadow-md group-hover:shadow-lg group-hover:scale-105 transition-all duration-200">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </span>
                                        <span class="text-xsmall font-semibold text-gray-700 group-hover:text-[#237CCA] transition-colors">Tap to view once</span>
                                        <span class="text-xxsmall text-gray-400">Disappears after viewing</span>
                                    </button>
                                </div>
                                <!-- Sender's sneak or normal image -->
                                <div v-else-if="!!m.is_sneak && isOwn(msg)" class="space-y-1">
                                    <img :src="mediaUrl(m)" alt="" class="max-h-48 rounded object-cover" />
                                    <p v-if="m.viewed_at" class="text-xxsmall opacity-80">Viewed</p>
                                </div>
                                <img v-else :src="mediaUrl(m)" alt="" class="max-h-48 rounded object-cover" />
                            </template>
                        </div>
                        <div class="flex items-center gap-1.5 mt-1 flex-wrap">
                            <p class="text-xxsmall opacity-80">{{ formatTime(msg.created_at) }}</p>
                            <!-- Sent (tick) / seen (eye) for own messages -->
                            <span v-if="isOwn(msg)" class="inline-flex items-center" :title="msg.read_at ? 'Seen' : 'Sent'">
                                <svg v-if="msg.read_at" class="w-3.5 h-3.5 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg v-else class="w-3.5 h-3.5 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <template v-if="isOwn(msg)">
                        <img :src="currentUserAvatar" alt="" class="h-8 w-8 rounded-full object-cover flex-shrink-0" @error="($event.target as HTMLImageElement).src = placeholderAvatar" />
                    </template>
                </div>
            </template>
            <!-- Uploading media preview -->
            <div v-if="props.uploadingMedia && props.uploadingMediaPreviews?.length" class="flex gap-3 justify-end">
                <div class="max-w-[80%] rounded-xl drop-shadow-md px-3 py-2 mb-3 bg-[#17B782] md:bg-[#237CCA] text-white shadow-lg drop-shadow-lg">
                    <div class="relative flex flex-wrap gap-1">
                        <div v-for="(url, i) in props.uploadingMediaPreviews" :key="i" class="relative">
                            <img :src="url" alt="" class="max-h-32 rounded object-cover opacity-80" />
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center rounded bg-black/40">
                            <span class="flex items-center gap-2 text-white text-xsmall font-medium">
                                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                                </svg>
                                Uploading...
                            </span>
                        </div>
                    </div>
                </div>
                <img :src="currentUserAvatar" alt="" class="h-8 w-8 rounded-full object-cover shrink-0" @error="($event.target as HTMLImageElement).src = placeholderAvatar" />
            </div>
            <div ref="messagesEndRef" />
        </div>

        <div v-if="chatLocked" class="flex-shrink-0 border-t border-gray-100 px-3 py-2 text-xsmall text-gray-500">
            This chat is in trash. Restore it to send messages.
        </div>

        <!-- Mobile: one fixed stack (emoji above input) so the composer does not paint over the emoji row. z above MyChat bottom tabs (z-60). -->
        <div
            v-if="!chatLocked"
            class="flex flex-col flex-shrink-0 max-md:fixed max-md:bottom-0 max-md:left-0 max-md:right-0 max-md:z-[80] max-md:bg-white max-md:pb-[max(0px,env(safe-area-inset-bottom))]"
        >
            <div v-if="showEmoji" class="flex-shrink-0 border-t border-gray-100 p-2 flex flex-wrap gap-1 max-h-[min(40vh,220px)] overflow-y-auto">
                <button v-for="emoji in EMOJIS" :key="emoji" type="button" class="text-lg hover:bg-gray-100 rounded p-1" @click="addEmoji(emoji)">
                    {{ emoji }}
                </button>
            </div>

            <!-- Input: single white bar like reference (clock, plus, input, emoji) + More options -->
            <div class="flex-shrink-0 py-2 md:py-1 -mx-2 px-3 flex items-center gap-2 border-t md:border-t-0 border-gray-light bg-white">
            <!-- Mobile: dropdown button with Send one-time image + Attach image -->
            <div v-if="isMobile" ref="mobileDropdownRef" class="relative border border-gray-normal bgc-lighter-gray rounded-full transition-colors">
                <button type="button" class="p-2 shrink-0 rounded-lg transition-colors flex items-center gap-0.5" :class="showMobileDropdown ? 'text-[#237CCA] bg-gray-50' : 'text-gray-500 '" title="More options" @click.stop="showMobileDropdown = !showMobileDropdown">
                    <svg width="22" height="22" viewBox="0 0 17 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15.236 11.4213C15.2996 11.3565 15.3754 11.305 15.4591 11.2699C15.5429 11.2347 15.6327 11.2166 15.7235 11.2166C15.8143 11.2166 15.9041 11.2347 15.9879 11.2699C16.0716 11.305 16.1474 11.3565 16.211 11.4213C16.3404 11.5529 16.4129 11.7302 16.4129 11.9148C16.4129 12.0994 16.3404 12.2766 16.211 12.4083L10.18 18.5003C8.82 19.5563 7.452 20.0633 6.09 19.9943C4.374 19.9063 3.038 19.2523 1.904 18.1793C0.747999 17.0853 0 15.5243 0 13.6323C0 12.1803 0.421999 10.9023 1.313 9.76828L9.816 1.00828C10.676 0.303284 11.632 -0.0377159 12.656 0.00328445C13.956 0.0572853 14.923 0.477283 15.642 1.18828C16.484 2.01928 17 3.04028 17 4.41328C17 5.50528 16.623 6.51328 15.845 7.45928L8.361 15.1003C7.761 15.7403 7.174 16.1203 6.574 16.2123C6.17354 16.275 5.76382 16.239 5.38043 16.1074C4.99703 15.9759 4.65156 15.7527 4.374 15.4573C3.842 14.8943 3.614 14.1923 3.694 13.3933C3.749 12.8483 3.972 12.3463 4.382 11.8653L11.262 4.81728C11.3252 4.75225 11.4006 4.70044 11.484 4.66488C11.5674 4.62931 11.6571 4.61071 11.7477 4.61015C11.8384 4.60959 11.9283 4.62709 12.0121 4.66162C12.0959 4.69615 12.172 4.74703 12.236 4.81128C12.3662 4.94215 12.4398 5.11894 12.4409 5.30356C12.4421 5.48817 12.3706 5.66584 12.242 5.79828L5.395 12.8103C5.195 13.0453 5.09 13.2823 5.065 13.5343C5.025 13.9343 5.121 14.2293 5.37 14.4923C5.49586 14.6268 5.65297 14.7283 5.8274 14.7876C6.00184 14.8469 6.18821 14.8622 6.37 14.8323C6.613 14.7953 6.953 14.5743 7.372 14.1283L14.825 6.52128C15.362 5.86628 15.622 5.17128 15.622 4.41228C15.622 3.45828 15.277 2.77529 14.68 2.18629C14.205 1.71629 13.56 1.43629 12.6 1.39628C11.92 1.36928 11.29 1.59428 10.742 2.03828L2.345 10.6883C1.7 11.5153 1.378 12.4883 1.378 13.6313C1.378 15.1133 1.955 16.3153 2.846 17.1593C3.756 18.0213 4.796 18.5293 6.159 18.5993C7.167 18.6513 8.224 18.2593 9.276 17.4533L15.236 11.4213Z" fill="currentColor"/>
                    </svg>

                </button>
                <div v-if="showMobileDropdown" class="absolute bottom-full left-0 mb-1 py-1.5 px-1 bg-white rounded-md shadow-md border border-gray-100 z-50">
                    <button type="button" class=" flex items-center gap-2 px-3 py-2 rounded-lg text-left text-gray-700 hover:bg-gray-50 transition-colors" title="Send one-time image" @click="triggerFileInput(true); closeMobileDropdown()">
                        <span class="shrink-0 text-[#237CCA]">
                            <svg width="24" height="24" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="35" height="35" rx="17.5" fill="#237CCA" />
                                <path d="M20.6671 8H16.2225M10.8889 18.35C10.8891 16.8371 11.3323 15.3582 12.1626 14.1003C12.9928 12.8424 14.1728 11.862 15.5534 11.283C16.934 10.7041 18.4531 10.5526 19.9187 10.8477C21.3843 11.1428 22.7306 11.8713 23.7873 12.941M23.7873 12.941C24.8439 14.0109 25.5634 15.3739 25.8549 16.8578C26.1463 18.3416 25.9967 19.8797 25.4249 21.2774C24.8531 22.6752 23.8847 23.8699 22.6423 24.7105C21.3998 25.5511 19.9391 25.9999 18.4448 26H10M23.7873 12.941L25.1118 11.6M14.4446 23.3H10M12.6668 20.6H10M18.4448 18.35L21.5561 15.2" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </button>
                    <button type="button" class="  px-3 py-2 rounded-lg text-left text-gray-700 hover:bg-gray-50 transition-colors" title="Attach image" @click="triggerFileInput(false); closeMobileDropdown()">
                        <span class="shrink-0 w-6 h-6 flex items-center justify-center rounded bg-black text-white">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
            <div class="flex items-center gap-2 border border-gray-normal w-full rounded-full  md:rounded-lg py-2 px-2.5 md:px-3 min-w-0 bg-white">
                <!-- Send once (sneak) image – blue circle with stopwatch (desktop only; on mobile shown in dropdown) -->
                <button v-if="!isMobile" type="button" class="p-1 rounded-full shrink-0 text-[#237CCA] transition-colors hover:opacity-90" title="Send one-time image" @click="triggerFileInput(true)">
                    <svg width="30" height="30" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="35" height="35" rx="17.5" fill="#237CCA" />
                        <path d="M20.6671 8H16.2225M10.8889 18.35C10.8891 16.8371 11.3323 15.3582 12.1626 14.1003C12.9928 12.8424 14.1728 11.862 15.5534 11.283C16.934 10.7041 18.4531 10.5526 19.9187 10.8477C21.3843 11.1428 22.7306 11.8713 23.7873 12.941M23.7873 12.941C24.8439 14.0109 25.5634 15.3739 25.8549 16.8578C26.1463 18.3416 25.9967 19.8797 25.4249 21.2774C24.8531 22.6752 23.8847 23.8699 22.6423 24.7105C21.3998 25.5511 19.9391 25.9999 18.4448 26H10M23.7873 12.941L25.1118 11.6M14.4446 23.3H10M12.6668 20.6H10M18.4448 18.35L21.5561 15.2" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <!-- Plus icon (black, attach) (desktop only; on mobile shown in dropdown) -->
                <button v-if="!isMobile" type="button" class="p-1 rounded-xl bg-black text-white hover:opacity-90 shrink-0 transition-opacity" title="Attach image" @click="triggerFileInput(false)">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </button>
                <!-- Message input: grows up to 3 lines, then scrolls -->
                <textarea ref="textareaRef" v-model="inputText" rows="1" placeholder="Type a message..." class="flex-1 min-w-0 px-2 py-1 bg-transparent border-none text-medium text-black-dark placeholder-gray-400 focus:outline-none focus:ring-0 resize-none overflow-y-auto min-h-[1.5rem] max-h-[4.5rem] leading-6" @input="resizeTextarea" @keydown.enter.exact.prevent="sendText" />
                <!-- Emoji -->
                <button type="button" class="p-1 shrink-0 text-gray-400 hover:text-gray-600 transition-colors" title="Emoji" @click="showEmoji = !showEmoji">
                    <img :src="asset('web/images/smile.png')" alt="Emoji" class="h-6 w-6" />
                </button>
            </div>
            <!-- Send (outside input box, same row) -->
            <div  class="border md:border-none border-gray-normal rounded-full transition-colors" :class="inputText.trim() ? 'bg-[#17B782] md:bg-[#F9FAFC] ' : 'bg-[#F9FAFC]'">
            <button type="button" class="p-2     shrink-0 rounded-lg transition-colors disabled:opacity-40 disabled:pointer-events-none" :class="inputText.trim() ? 'text-white hover:text-white hover:bg-transparent md:text-gray-500 md:hover:text-[#237CCA] md:hover:bg-gray-100' : 'text-gray-500 hover:text-[#237CCA] hover:bg-gray-100'" title="Send" :disabled="!inputText.trim()" @click="sendText">
                <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M22 2L11 13" />
                    <path d="M22 2L15 22L11 13L2 9L22 2Z" />
                </svg>
            </button>
            </div>
        </div>
        </div>
        <input ref="fileInputRef" type="file" accept="image/jpeg,image/jpg,image/png,image/webp,image/gif" multiple class="hidden" @change="onFileChange" />

        <!-- Sneak image view-once: image only, close over image, no header/footer (above header so overlay dims everything) -->
        <Teleport to="body">
            <div v-if="sneakPreview" class="fixed inset-0 z-[1100] flex items-center justify-center p-6 bg-black/65" @click.self="closeSneakPreview">
                <div class="relative max-w-full max-h-[85vh]" @click.stop>
                    <img :src="sneakPreview.url" alt="" class="max-w-full max-h-[85vh] w-auto rounded-lg object-contain" />
                    <button type="button" class="absolute top-2 right-2 p-2 rounded-full bg-black/50 text-white hover:bg-black/70 transition-colors" title="Close" @click="closeSneakPreview">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<style scoped>
.messages-scroll,
textarea {
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE/Edge */
}
.messages-scroll::-webkit-scrollbar,
textarea::-webkit-scrollbar {
    display: none; /* Chrome, Safari, Opera */
}
</style>
