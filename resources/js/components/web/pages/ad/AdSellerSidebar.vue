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
        <div class="space-y-3 rounded-lg border border-gray-300 bg-white px-4 py-4">
            <!-- AED Offer Button -->
            <button
                class="flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white transition-colors hover:bg-blue-700"
            >
                AED Offer
            </button>

            <!-- Contact Button -->
            <button
                class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white transition-colors hover:bg-blue-700"
            >
                <svg
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                    />
                </svg>
                Contact
            </button>

            <!-- Quick Questions -->
            <div class="space-y-2 pt-2">
                <div
                    v-for="(question, index) in quickQuestions"
                    :key="index"
                    class="flex w-full items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-3"
                >
                    <span class="text-sm text-gray-700">{{ question }}</span>
                    <button
                        @click="sendQuestion(question)"
                        class="text-gray-500 hover:text-gray-700"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                            />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Show More Button -->
            <button
                @click="showMoreQuestions = !showMoreQuestions"
                class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100"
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
                <div class="flex items-center justify-between gap-3 py-4">
                    <a
                        href="#"
                        class="font-semibold text-teal-700 underline underline-offset-3"
                    >
                        {{ seller?.name || 'Unknown User' }}
                    </a>

                    <button
                        class="rounded-md border border-teal-700 px-4 py-1.5 text-sm font-medium text-teal-600 hover:bg-blue-50"
                    >
                        Follow
                    </button>
                </div>

                <!-- Stats -->
                <div class="mb-4 flex justify-between">
                    <div class="text-center">
                        <div class="py-1 font-medium text-gray-900">
                            {{ seller?.registeredDate || 'N/A' }}
                        </div>
                        <div class="text-sm text-gray-400">Registered</div>
                    </div>

                    <div class="text-center">
                        <div class="py-1 font-medium text-gray-900 underline">
                            {{ seller?.rating?.toFixed(1) || '0.0' }}
                        </div>
                        <div class="text-sm text-gray-400">Rating</div>
                    </div>

                    <div class="text-center">
                        <div class="py-1 font-medium text-gray-900">{{ seller?.followers || 0 }}</div>
                        <div class="text-sm text-gray-400">Followers</div>
                    </div>
                </div>

                <!-- Phone reveal -->
                <button
                    v-if="fullPhoneNumber && !showPhone"
                    @click="showPhone = true"
                    class="text-md mb-3 flex w-full items-center justify-center gap-2 rounded-lg border border-teal-700 py-2.5 hover:bg-blue-50"
                >
                    <svg
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1"
                        />
                    </svg>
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
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    <span class="text-sm font-medium text-gray-800">
                        show online status
                    </span>
                </div>

                <!-- Imprint -->
                <button
                    class="text-md mt-4 flex w-full items-center justify-center gap-2 rounded-lg border border-teal-600 py-2.5 font-normal text-teal-600 hover:bg-blue-50"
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
            class=" rounded-lg border border-gray-200 bg-white"
        >
            <!-- Header -->
            <div class="flex items-center gap-2 bg-green-700 px-4 py-3">
                <svg
                    class="h-5 w-5 text-white"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                    />
                </svg>
                <span class="font-semibold text-white">Safety Tips</span>
            </div>

            <!-- Content -->
            <div class="pb-3">
                <p class="mb-4 px-2 py-5 text-sm text-gray-800">
                    {{ safetyTips[currentIndex] }}
                </p>

                <!-- Controls -->
                <div
                    class="flex items-center justify-end gap-1 border-t border-gray-200 pt-3 pr-5"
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

                    <span class="text-sm text-gray-600">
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
            class="max-w-full overflow-hidden rounded-xl border border-gray-200 bg-white"
        >
            <!-- Top Gradient -->
            <div
                class="h-20 bg-linear-to-br from-gray-100 via-white to-gray-200"
            ></div>

            <!-- Content -->
            <div class="-mt-10 px-4 pb-4 text-center">
                <!-- Avatar -->
                <div>
                    <img
                        :src="asset('web/images/no_avatar_mobile.png')"
                        class="h-20 w-20 rounded-full border-4 border-white object-contain shadow-md"
                    />
                </div>

                <!-- Username + Follow -->
                <div class="mb-4 flex items-center justify-between px-1">
                    <a
                        href="#"
                        class="font-semibold text-teal-600 underline underline-offset-3"
                    >
                        {{ seller?.name || 'Unknown User' }}
                    </a>

                    <button
                        class="rounded-lg border border-teal-600 px-4 py-1.5 text-sm font-medium text-teal-600 hover:bg-teal-50"
                    >
                        Follow
                    </button>
                </div>

                <!-- Stats -->
                <div class="mb-4 flex justify-between px-1">
                    <div class="text-center">
                        <div class="py-1 font-medium text-gray-900">
                            {{ seller?.registeredDate || 'N/A' }}
                        </div>
                        <div class="text-sm text-gray-400">Registered</div>
                    </div>

                    <div class="text-center">
                        <div class="py-1 font-medium text-gray-900 underline">
                            {{ seller?.rating?.toFixed(1) || '0.0' }}
                        </div>
                        <div class="text-sm text-gray-400">Rating</div>
                    </div>

                    <div class="text-center">
                        <div class="py-1 font-medium text-gray-900">{{ seller?.followers || 0 }}</div>
                        <div class="text-sm text-gray-400">Followers</div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="mb-6 h-px bg-gray-200 -mx-4"></div>

                <!-- Call Button -->
                <a
                    v-if="fullPhoneNumber"
                    :href="`tel:${fullPhoneNumber}`"
                    class="mb-3 flex w-[90%] mx-auto items-center justify-center gap-2 rounded-lg bgc-dark py-3 font-semibold text-white hover:bgc-darkest transition-colors"
                >
                    <svg
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1"
                        />
                    </svg>
                    Call
                </a>

                <!-- Contact Button -->
                <button
                    class="flex w-[90%] mx-auto items-center justify-center gap-2 rounded-lg  bgc-dark py-3 font-semibold text-white hover:bgc-darkest"
                >
                    <svg
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8 10h8M8 14h6m-7 6h10a2 2 0 002-2V6a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z"
                        />
                    </svg>
                    Contact
                </button>
            </div>
        </div>
    </div>
</template>
