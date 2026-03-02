<script setup lang="ts">
import { ref, computed, watch, nextTick, onUnmounted } from 'vue';
import type { ChatMessage, ChatUser, ChatAdRef } from '@/types/chat';
import { asset } from '@/lib/utils';

const props = defineProps<{
    conversationId: number;
    messages: ChatMessage[];
    otherUser: ChatUser;
    currentUserId: number;
    ad?: ChatAdRef | null;
}>();

const emit = defineEmits<{
    'send-text': [body: string];
    'send-media': [files: File[], sneak: boolean];
    'mark-sneak-viewed': [mediaId: number];
}>();

const messagesEndRef = ref<HTMLElement | null>(null);
const inputText = ref('');
const showEmoji = ref(false);
const fileInputRef = ref<HTMLInputElement | null>(null);
const sneakMode = ref(false);
const sneakPreview = ref<{ id: number; url: string } | null>(null);

const placeholderAvatar = asset('web/images/no_avatar_mobile.png');
const otherUserAvatar = computed(() => {
    const u = props.otherUser;
    if (!u?.profile_image_url) return placeholderAvatar;
    const url = u.profile_image_url;
    return url.startsWith('http') ? url : `${typeof window !== 'undefined' ? window.location.origin : ''}${url.startsWith('/') ? '' : '/'}${url}`;
});

const EMOJIS = ['😀', '😃', '😄', '😁', '😅', '😂', '🤣', '😊', '😇', '🙂', '😉', '😍', '🥰', '😘', '👍', '👋', '❤️', '🔥', '✨', '🎉'];

function scrollToBottom() {
    nextTick(() => {
        messagesEndRef.value?.scrollIntoView({ behavior: 'smooth' });
    });
}

watch(() => props.messages.length, () => scrollToBottom(), { flush: 'post' });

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
}

function sendText() {
    const text = inputText.value.trim();
    if (!text) return;
    emit('send-text', text);
    inputText.value = '';
    showEmoji.value = false;
}

function triggerFileInput(sneak: boolean) {
    sneakMode.value = sneak;
    fileInputRef.value?.click();
}

function onFileChange(e: Event) {
    const input = e.target as HTMLInputElement;
    const files = input.files ? Array.from(input.files) : [];
    input.value = '';
    if (files.length) emit('send-media', files, sneakMode.value);
}

function openSneakPreview(m: { id: number; url?: string | null }) {
    if (!m.url) return;
    sneakPreview.value = { id: m.id, url: mediaUrl({ url: m.url }) };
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

onUnmounted(() => {
    window.removeEventListener('keydown', onSneakPreviewKeydown);
});

function mediaUrl(m: { url: string }) {
    const u = m.url;
    return u.startsWith('http') ? u : `${typeof window !== 'undefined' ? window.location.origin : ''}${u.startsWith('/') ? '' : '/'}${u}`;
}
</script>

<template>
    <div class="flex flex-col h-full min-h-0">
        <!-- Ad reference bar -->
        <div v-if="ad" class="flex-shrink-0  px-3 py-2 bg-gray-50">
            <a :href="`/ad/${ad.slug}`" target="_blank" class="text-xsmall text-blue hover:underline">
                📌 {{ ad.title }}
            </a>
        </div>

        <!-- Messages -->
        <div class="flex-1 overflow-y-auto p-3 space-y-6 min-h-0">
            <template v-for="msg in messages" :key="msg.id">
                <div :class="['flex gap-3', isOwn(msg) ? 'justify-end' : 'justify-start']">
                    <template v-if="!isOwn(msg)">
                        <img :src="otherUserAvatar" alt="" class="h-8 w-8 rounded-full object-cover flex-shrink-0" />
                    </template>
                    <div :class="['max-w-[80%] rounded-xl drop-shadow-md px-3 py-2 mb-3', isOwn(msg) ? ' bg-[#17B782] md:bg-[#237CCA] text-white shadow-lg drop-shadow-lg' : 'bg-gray-50 text-gray-800']">
                        <p v-if="msg.body" class="text-small whitespace-pre-wrap break-words">{{ msg.body }}</p>
                        <div v-if="msg.media?.length" class="mt-1 space-y-1">
                            <template v-for="m in msg.media" :key="m.id">
                                <!-- Recipient: sneak already viewed → one-time view: never show image again, only placeholder -->
                                <div v-if="m.is_sneak && m.viewed_at && !isOwn(msg)" class="flex flex-col items-center justify-center gap-3 w-full max-w-[220px] min-h-[140px] rounded-xl bg-gradient-to-b from-gray-50 to-gray-100/80 border border-gray-200/80 shadow-sm px-4 py-5">
                                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-[#237CCA]/10 text-[#237CCA]">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                    <p class="text-xxsmall font-medium text-gray-500 tracking-wide">Image viewed</p>
                                </div>
                                <!-- Recipient: sneak not viewed → placeholder, tap to view once -->
                                <div v-else-if="m.is_sneak && !isOwn(msg)" class="relative">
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
                                <div v-else-if="m.is_sneak && isOwn(msg)" class="space-y-1">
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
                        <div class="w-8 h-8 rounded-full flex-shrink-0" />
                    </template>
                </div>
            </template>
            <div ref="messagesEndRef" />
        </div>

        <!-- Emoji picker -->
        <div v-if="showEmoji" class="flex-shrink-0 border-t border-gray-100 p-2 flex flex-wrap gap-1 max-h-24 overflow-y-auto">
            <button v-for="emoji in EMOJIS" :key="emoji" type="button" class="text-lg hover:bg-gray-100 rounded p-1" @click="addEmoji(emoji)">
                {{ emoji }}
            </button>
        </div>

        <!-- Input: single white bar like reference (clock, plus, input, emoji) + More options -->
        <div class="flex-shrink-0  py-1 md:py-1 px-2 md:px-3 flex items-center gap-2">
            <div class="flex items-center gap-2 border border-gray-100 w-full rounded-lg py-1 px-2md:px-3 min-w-0 bg-white shadow-sm">
                <!-- Send once (sneak) image – blue circle with stopwatch -->
                <button type="button" class="p-1 rounded-full shrink-0 text-[#237CCA] transition-colors hover:opacity-90" title="Send one-time image" @click="triggerFileInput(true)">
                    <svg width="30" height="30" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="35" height="35" rx="17.5" fill="#237CCA" />
                        <path d="M20.6671 8H16.2225M10.8889 18.35C10.8891 16.8371 11.3323 15.3582 12.1626 14.1003C12.9928 12.8424 14.1728 11.862 15.5534 11.283C16.934 10.7041 18.4531 10.5526 19.9187 10.8477C21.3843 11.1428 22.7306 11.8713 23.7873 12.941M23.7873 12.941C24.8439 14.0109 25.5634 15.3739 25.8549 16.8578C26.1463 18.3416 25.9967 19.8797 25.4249 21.2774C24.8531 22.6752 23.8847 23.8699 22.6423 24.7105C21.3998 25.5511 19.9391 25.9999 18.4448 26H10M23.7873 12.941L25.1118 11.6M14.4446 23.3H10M12.6668 20.6H10M18.4448 18.35L21.5561 15.2" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <!-- Plus icon (black, attach) -->
                <button type="button" class="p-1 rounded-xl bg-black text-white hover:opacity-90 shrink-0 transition-opacity" title="Attach image" @click="triggerFileInput(false)">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </button>
                <!-- Message input -->
                <input v-model="inputText" type="text" placeholder="Type a message..." class="flex-1 min-w-0 px-2 py-1 bg-transparent border-none text-medium text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-0" @keydown.enter.prevent="sendText" />
                <!-- Emoji -->
                <button type="button" class="p-1 shrink-0 text-gray-400 hover:text-gray-600 transition-colors" title="Emoji" @click="showEmoji = !showEmoji">
                    <img :src="asset('web/images/smile.png')" alt="Emoji" class="h-6 w-6" />
                </button>
            </div>
            <!-- Send (outside input box, same row) -->
            <button type="button" class="p-2 shrink-0 rounded-lg text-gray-500 hover:text-[#237CCA] hover:bg-gray-100 transition-colors disabled:opacity-40 disabled:pointer-events-none" title="Send" :disabled="!inputText.trim()" @click="sendText">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M22 2L11 13" />
                    <path d="M22 2L15 22L11 13L2 9L22 2Z" />
                </svg>
            </button>
        </div>
        <input ref="fileInputRef" type="file" accept="image/*" multiple class="hidden" @change="onFileChange" />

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
