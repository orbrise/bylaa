<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';
import axios from 'axios';

interface Props {
    open?: boolean;
    sellerName?: string;
    initialMessage?: string;
    /** Required to send: seller user id (for chat with ad reference). */
    sellerId?: number;
    /** Optional: ad id so the message is linked to the ad. */
    adId?: number;
}

const props = withDefaults(defineProps<Props>(), {
    open: false,
    sellerName: 'User name',
    initialMessage: '',
    sellerId: 0,
    adId: 0,
});

const emits = defineEmits<{
    'update:open': [value: boolean];
}>();

const { route } = useRoute();
const { toast } = useSweetAlert();

const isOpen = computed({
    get: () => props.open,
    set: (value) => emits('update:open', value),
});

const message = ref('');
const notify = ref(true);
const sending = ref(false);

watch(() => [props.open, props.initialMessage], () => {
    if (props.open) {
        message.value = props.initialMessage ?? '';
    }
}, { immediate: true });

const suggestions = [
    'Is this still available?',
    'What condition is it in?',
    'How much is it?',
];

const selectSuggestion = (suggestion: string) => {
    message.value = suggestion;
};

/** Send message via chat (with ad reference). No chat UI in modal — just form + success toast. */
const handleSend = async () => {
    const text = message.value.trim();
    if (!text) return;
    const sellerId = Number(props.sellerId);
    const adId = props.adId != null && Number(props.adId) > 0 ? Number(props.adId) : null;
    if (!Number.isInteger(sellerId) || sellerId < 1) {
        toast('Cannot send: seller not selected.', 'error');
        return;
    }
    if (sending.value) return;

    sending.value = true;
    try {
        const startRes = await axios.post<{ success: boolean; conversation?: { id: number }; message?: string }>(
            route('chat.start'),
            { user_id: sellerId, ad_id: adId }
        );
        if (!startRes.data?.success || !startRes.data.conversation?.id) {
            toast(startRes.data?.message ?? 'Could not start conversation', 'error');
            return;
        }
        const sendRes = await axios.post<{ success: boolean }>(route('chat.send'), {
            conversation_id: Number(startRes.data.conversation.id),
            body: text,
        });
        if (sendRes.data?.success) {
            toast('Message sent', 'success');
            isOpen.value = false;
        } else {
            toast('Failed to send message', 'error');
        }
    } catch (err: unknown) {
        const ax = err as { response?: { data?: { message?: string } } };
        toast(ax.response?.data?.message ?? 'Failed to send message', 'error');
    } finally {
        sending.value = false;
    }
};
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="w-sm gap-0 overflow-visible rounded-3xl bg-white p-6 pt-12 shadow-xl">
            <!-- Header Icon (Floating) -->
            <div
                class="absolute -top-10 left-1/2 flex h-20 w-20 -translate-x-1/2 items-center justify-center rounded-full bgc-light-purple">
                <svg width="45" height="45" viewBox="0 0 71 43" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M30.1972 0.0668805L24.5283 5.76289C22.8309 6.23105 21.2556 7.08935 19.9244 8.27091L16.9734 10.9127C15.8419 11.9271 14.3664 12.4844 12.8466 12.4844H10.65V26.7523C12.9131 26.8192 15.0653 27.7443 16.6739 29.3606L20.6233 33.3289L21.3998 34.1091L24.3952 37.1188C25.083 37.8099 26.2145 37.8099 26.9023 37.1188C27.0909 36.9293 27.2352 36.7064 27.3128 36.4723C27.6234 35.614 28.3445 34.9675 29.232 34.7668C30.1195 34.5662 31.0514 34.8337 31.6948 35.4914L32.893 36.6729C34.1798 37.9659 36.2655 37.9659 37.5412 36.6729C38.1403 36.071 38.462 35.3019 38.4953 34.5104C38.5397 33.5295 39.1166 32.6601 40.0041 32.2365C40.8916 31.8129 41.9233 31.9021 42.7109 32.4706C43.7537 33.2174 45.207 33.1171 46.1389 32.1808C47.1817 31.133 47.1817 29.4386 46.1389 28.402L37.7298 19.9527L33.7583 23.6312C30.7297 26.4402 26.0814 26.4848 22.9973 23.7315C19.4806 20.5881 19.403 15.1039 22.8198 11.8602L30.5966 4.48101C33.6362 1.60514 37.6522 0 41.8345 0C45.8394 0 49.7111 1.48252 52.6953 4.1466L56.0345 7.13394H69.225C70.2012 7.13394 71 7.93651 71 8.91743V32.1027C71 34.0757 69.4136 35.6697 67.45 35.6697H63.9C62.5909 35.6697 61.4372 34.9563 60.827 33.8862H51.4084C51.0312 34.633 50.532 35.3464 49.9108 35.9707C48.0137 37.8768 45.3845 38.6236 42.9217 38.2112C42.5223 39.0249 41.9787 39.7829 41.302 40.4628C38.2734 43.5059 33.5364 43.8069 30.1639 41.3657C27.3794 43.6842 23.2303 43.5393 20.6233 40.9087L17.6391 37.8991L16.8625 37.1188L12.9131 33.1505C12.303 32.5375 11.5042 32.1808 10.65 32.1139C10.65 34.0757 9.0525 35.6697 7.1 35.6697H3.55C1.58641 35.6697 0 34.0757 0 32.1027V8.91743C0 7.93651 0.79875 7.13394 1.775 7.13394H12.8466C13.0684 7.13394 13.2792 7.05591 13.4345 6.911L16.3744 4.28036C19.4695 1.52711 23.4522 0 27.5902 0H28.7328C29.2209 0 29.7202 0.0222934 30.1972 0.0668805ZM60.35 28.5358V12.4844H55.025C54.3705 12.4844 53.7381 12.2392 53.2611 11.8044L49.1675 8.1483C47.1484 6.34252 44.5414 5.35046 41.8345 5.35046C39.0167 5.35046 36.3098 6.43169 34.2575 8.37123L26.4808 15.7504C25.3381 16.8428 25.3603 18.682 26.5362 19.7298C27.568 20.655 29.1322 20.6327 30.1417 19.6964L38.1181 12.2949C39.1942 11.2917 40.8805 11.3586 41.8789 12.451C42.8773 13.5433 42.8108 15.2265 41.7236 16.2297L41.6348 16.3189L49.8886 24.6121C50.998 25.7268 51.7191 27.0978 52.0408 28.5246H60.3389L60.35 28.5358ZM7.1 30.3192C7.1 29.8462 6.91299 29.3926 6.58011 29.0581C6.24724 28.7237 5.79576 28.5358 5.325 28.5358C4.85424 28.5358 4.40276 28.7237 4.06989 29.0581C3.73701 29.3926 3.55 29.8462 3.55 30.3192C3.55 30.7923 3.73701 31.2459 4.06989 31.5804C4.40276 31.9148 4.85424 32.1027 5.325 32.1027C5.79576 32.1027 6.24724 31.9148 6.58011 31.5804C6.91299 31.2459 7.1 30.7923 7.1 30.3192ZM65.675 32.1027C66.1458 32.1027 66.5972 31.9148 66.9301 31.5804C67.263 31.2459 67.45 30.7923 67.45 30.3192C67.45 29.8462 67.263 29.3926 66.9301 29.0581C66.5972 28.7237 66.1458 28.5358 65.675 28.5358C65.2042 28.5358 64.7528 28.7237 64.4199 29.0581C64.087 29.3926 63.9 29.8462 63.9 30.3192C63.9 30.7923 64.087 31.2459 64.4199 31.5804C64.7528 31.9148 65.2042 32.1027 65.675 32.1027Z"
                        fill="white" />
                </svg>
            </div>
            <!-- Title -->
            <div class=" mt-1 text-center">
                <h2 class="text-xlarge font-semibold text-black-dark">Contact {{ sellerName }}</h2>
            </div>

            <!-- Input Section -->
            <div class="mt-6 relative">
                <textarea v-model="message" placeholder="Enter a message or choose from our suggestions"
                    class="w-full h-30 rounded-lg border border-gray-normal p-3 text-small text-black-dark placeholder-gray-400 focus:outline-none resize-none"></textarea>
                <div class="absolute bottom-3 right-3">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="9" cy="9" r="9" fill="#FFB041" />
                        <circle cx="6" cy="7" r="1" fill="white" />
                        <circle cx="12" cy="7" r="1" fill="white" />
                        <path d="M5 11C5 11 6.5 13 9 13C11.5 13 13 11 13 11" stroke="white" stroke-width="1.5"
                            stroke-linecap="round" />
                    </svg>
                </div>
            </div>

            <!-- Suggestion Chips -->
            <div class="mt-4 flex flex-wrap gap-2">
                <button v-for="suggestion in suggestions" :key="suggestion" @click="selectSuggestion(suggestion)"
                    class="rounded-sm border border-blue px-3 py-1.5 text-small font-medium text-blue  transition-colors">
                    {{ suggestion }}
                </button>
            </div>

            <!-- Notification Toggle -->
            <div class="mt-10 flex items-center justify-between">
                <span class="max-w-[80%] text-xsmall text-black-light">
                    Notify me when there are updates from {{ sellerName }}
                </span>

                <label class="relative inline-flex cursor-pointer items-center">
                    <input type="checkbox" v-model="notify" class="peer sr-only">
                    <div
                        class="peer h-5 w-8 rounded-full bg-gray-200 after:absolute after:left-[2px] after:top-[2px] after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-green-500 peer-checked:after:translate-x-3 peer-checked:after:border-white peer-focus:outline-none ">
                    </div>
                </label>
            </div>

            <!-- Send Button -->
            <button @click="handleSend" :disabled="sending"
                class="mt-6 w-48 mx-auto rounded-md bgc-blue py-1.5 font-semibold text-white transition disabled:opacity-70">
                {{ sending ? 'Sending...' : 'Send' }}
            </button>

        </DialogContent>
    </Dialog>
</template>
