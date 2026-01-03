<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import type { AdSeller } from '@/types';
import { asset } from '@/lib/utils';

interface Props {
    seller: AdSeller;
    adId: number;
    phoneNumber?: string | null;
}

const props = defineProps<Props>();

const showPhone = ref(false);

// Get phone number from ad or seller
const fullPhoneNumber = computed(() => {
    return props.phoneNumber || props.seller?.phone || null;
});

// Format phone number for display (masked)
const maskedPhone = computed(() => {
    if (!fullPhoneNumber.value) return null;
    const phone = fullPhoneNumber.value.toString();
    if (phone.length > 4) {
        return phone.substring(0, 4) + '***';
    }
    return phone;
});

const safetyTips = [
    'Avoid communicating via email; use the Locanto messaging centre.',
    'Meet the seller in a public place.',
    'Never pay in advance.',
    'Inspect the item carefully before buying.',
    'Avoid sharing personal information.',
    'Use secure payment methods.',
    'Trust your instincts.',
    'Avoid deals that seem too good to be true.',
    'Report suspicious users.',
];

const currentIndex = ref(0);

const nextTip = () => {
    currentIndex.value = (currentIndex.value + 1) % safetyTips.length;
};

const prevTip = () => {
    currentIndex.value =
        (currentIndex.value - 1 + safetyTips.length) % safetyTips.length;
};

const revealPhone = () => {
    showPhone.value = true;
};

const showMoreQuestions = ref(false);

const emits = defineEmits<{
    'show-premium': [];
}>();

const quickQuestions = [
    'Is this still available?',
    'What condition is it in?',
];

const sendQuestion = (question: string) => {
    // Handle sending question
    console.log('Sending question:', question);
};
</script>

<template>
    <div class="space-y-4 ">
        <!-- Action Buttons -->
        <div class="space-y-3 rounded-lg border border-gray-300 bg-white px-4 py-5">
            <!-- AED Offer Button -->
            <button
                class="flex w-full items-center justify-center rounded-lg bgc-aed-btn px-4 py-3 text-base font-medium text-white transition-colors hover:bgc-aed-btn"
            >
                AED Offer
            </button>

            <!-- Contact Button -->
            <button
                class="flex w-full items-center justify-center gap-2 rounded-lg bgc-aed-btn px-4 py-3 font-semibold text-white transition-colors hover:bgc-aed-btn"
            >
            <img :src="asset('web/images/message.png')"/>
                Contact
            </button>

            <!-- Quick Questions -->
            <div class="space-y-3 pt-2">
                <div
                    v-for="(question, index) in quickQuestions"
                    :key="index"
                    class="flex w-full items-center justify-between rounded-lg border border-blue-400 bg-white px-4 py-3"
                >
                    <span class="text-base font-medium text-blue-500">{{ question }}</span>
                    <button
                        @click="sendQuestion(question)"
                        class="text-gray-500 hover:text-gray-700"
                    >
                       <img :src="asset('web/images/Send.png')"/>
                    </button>
                </div>
            </div>

            <!-- Show More Button -->
            <button
                @click="showMoreQuestions = !showMoreQuestions"
                class="flex mx-auto items-center justify-center gap-2 rounded-4xl border border-gray-300 bg-gray-50 px-4 py-2.5 mt-3 text-base font-medium text-gray-700 transition-colors hover:bg-gray-100"
            >
                <span>Show more</span>
                <svg
                    class="h-4 w-4 transition-transform"
                    :class="{ 'rotate-180': showMoreQuestions }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"
                    />
                </svg>
            </button>
        </div>

        <!-- Seller Profile Card -->
        <div
            class=" rounded-xl border border-gray-200 bg-white shadow-sm"
        >
            <!-- Top gradient -->
            <div
                class="h-25 bg-linear-to-br from-gray-100 via-gray-50 to-gray-200"
            ></div>

            <div class="-mt-12 px-6 pb-6 text-center">
                <!-- Avatar -->
                <div>
                    <img
                        :src="asset('web/images/no_avatar_mobile.png')"
                        class="h-20 w-20 rounded-full border-4 border-white object-contain shadow-md"
                    />
                </div>

                    <!-- Username + Follow -->
                    <div class="flex items-center justify-between px-1 py-4">
                        <Link
                            :href="seller?.id ? `/seller/${seller.id}` : '#'"
                            class="font-semibold text-normal text-blue-700 hover:underline"
                        >
                            {{ seller?.name || 'Unknown User' }}
                        </Link>

                        <button
                            class="rounded-md border border-blue-700 px-4 py-1.5 text-normal font-medium text-blue-600 hover:bg-blue-50"
                        >
                            Follow
                        </button>
                    </div>

                <!-- Stats -->
                <div class="mb-4 flex justify-between">
                    <div class="text-center">
                        <div class="py-1 font-medium text-normal text-slate-600">
                            {{ seller?.registeredDate || 'N/A' }}
                        </div>
                        <div class="text-normal font-medium text-slate-400">Registered</div>
                    </div>

                    <div class="text-center">
                        <div class="py-1 font-medium text-slate-600 text-normal ">
                            {{ seller?.rating?.toFixed(1) || '0.0' }}
                        </div>
                        <div class="text-normal font-medium text-slate-400">Rating</div>
                    </div>

                    <div class="text-center">
                        <div class="py-1 font-medium text-slate-600">{{ seller?.followers || 0 }}</div>
                        <div class="text-normal text-slate-400">Followers</div>
                    </div>
                </div>

                <!-- Phone reveal -->
                <button
                    v-if="fullPhoneNumber && !showPhone"
                    @click="showPhone = true"
                    class="text-md mb-3 font-medium text-normal text-slate-600 flex w-full items-center justify-center gap-2 rounded-lg border border-blue-700 py-2.5 "
                >
                <img :src="asset('web/images/phone.png')" />
                    {{ maskedPhone }} Click to reveal
                </button>

                <div
                    v-if="fullPhoneNumber && showPhone"
                    class="mb-3 flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 py-2.5 text-sm font-medium"
                >
                    <a :href="`tel:${fullPhoneNumber}`" class="text-blue-600 hover:underline">
                        {{ fullPhoneNumber }}
                    </a>
                </div>

                <!-- Online status -->
                <div
                    class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 py-2"
                >
                    <img :src="asset('web/images/online.png')" />
                    <span class="text-normal font-medium text-slate-600">
                        show online status
                    </span>
                </div>

                <!-- Imprint -->
                <button
                    @click="emits('show-premium')"
                    class="text-normal  mt-4 flex w-full items-center justify-center gap-2 rounded-lg border border-blue-600 py-2.5 font-medium text-slate-600 hover:bg-blue-50 transition-colors"
                >
                    <svg
                        class="h-4 w-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"
                        />
                    </svg>
                    Imprint
                </button>
            </div>
        </div>

        <!-- Safety Tips -->
        <div
            class=" rounded-lg border border-gray-200 bg-white "
        >
            <!-- Header -->
            <div class="flex items-center gap-2 bgc-safety-btn hover:bgc-safety-btn rounded-t-lg px-5 py-3">
                                   <img :src="asset('web/images/saftey.png')" />
                <span class="font-semibold text-normal text-white">Safety Tips</span>
            </div>

            <!-- Content -->
            <div class="pb-3 ">
                <p class="mb-4 px-3 py-6 text-normal  font-medium text-slate-600">
                    {{ safetyTips[currentIndex] }}
                </p>

                <!-- Controls -->
                <div
                    class="flex items-center justify-center gap-1 border-t border-gray-200 pt-5 pb-2 pr-5"
                >
                    <button
                        @click="prevTip"
                        class="flex h-8 w-8 items-center justify-center rounded bg-gray-100 hover:bg-gray-200"
                    >
                        <svg
                            class="h-4 w-4 text-gray-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 19l-7-7 7-7"
                            />
                        </svg>
                    </button>

                    <span class="text-normal font-medium text-slate-600">
                        {{ currentIndex + 1 }} / {{ safetyTips.length }}
                    </span>

                    <button
                        @click="nextTip"
                        class="flex h-8 w-8 items-center justify-center rounded bg-gray-100 hover:bg-gray-200"
                    >
                        <svg
                            class="h-4 w-4 text-gray-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5l7 7-7 7"
                            />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Bottom Action Buttons (Duplicate) -->
         <div
            class=" rounded-xl border border-gray-200 bg-white shadow-sm"
        >
            <!-- Top gradient -->
            <div
                class="h-25 bg-linear-to-br from-gray-100 via-gray-50 to-gray-200"
            ></div>

            <div class="-mt-12 px-6 pb-6 text-center">
                <!-- Avatar -->
                <div>
                    <img
                        :src="asset('web/images/no_avatar_mobile.png')"
                        class="h-20 w-20 rounded-full border-4 border-white object-contain shadow-md"
                    />
                </div>

                <!-- Username + Follow -->
                <div class="flex items-center justify-between px-1 py-4">
                    <Link
                        v-if="seller?.id"
                        :href="`/seller/${seller.id}`"
                        class="font-semibold text-normal text-blue-700 hover:underline"
                    >
                        {{ seller?.name || 'Unknown User' }}
                    </Link>
                    <span
                        v-else
                        class="font-semibold text-normal text-blue-700"
                    >
                        {{ seller?.name || 'Unknown User' }}
                    </span>

                    <button
                        class="rounded-md border border-blue-700 px-4 py-1.5 text-normal font-medium text-blue-600 hover:bg-blue-50"
                    >
                        Follow
                    </button>
                </div>

              <div class="space-y-3 rounded-lg bg-white px-4 py-5">
            <!-- AED Offer Button -->
            <button
                class="flex w-full items-center justify-center rounded-lg bgc-aed-btn px-4 py-3 text-base font-medium text-white transition-colors hover:bgc-aed-btn"
            >
                AED Offer
            </button>

            <!-- Contact Button -->
            <button
                class="flex w-full items-center justify-center gap-2 rounded-lg bgc-aed-btn px-4 py-3 font-semibold text-white transition-colors hover:bgc-aed-btn"
            >
            <img :src="asset('web/images/message.png')"/>
                Contact
            </button>

            <!-- Quick Questions -->
            <div class="space-y-3 pt-2">
                <div
                    v-for="(question, index) in quickQuestions"
                    :key="index"
                    class="flex w-full items-center justify-between rounded-lg border border-blue-400 bg-white px-4 py-3"
                >
                    <span class="text-base font-medium text-blue-500">{{ question }}</span>
                    <button
                        @click="sendQuestion(question)"
                        class="text-gray-500 hover:text-gray-700"
                    >
                       <img :src="asset('web/images/Send.png')"/>
                    </button>
                </div>
            </div>

            <!-- Show More Button -->
            <button
                @click="showMoreQuestions = !showMoreQuestions"
                class="flex mx-auto items-center justify-center gap-2 rounded-4xl border border-gray-300 bg-gray-50 px-4 py-2.5 mt-3 text-base font-medium text-gray-700 transition-colors hover:bg-gray-100"
            >
                <span>Show more</span>
                <svg
                    class="h-4 w-4 transition-transform"
                    :class="{ 'rotate-180': showMoreQuestions }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"
                    />
                </svg>
            </button>
        </div>
            </div>
        </div>
    </div>
</template>
