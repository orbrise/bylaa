<script setup lang="ts">
import { ref, computed } from 'vue';
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';
import DialogHeader from '@/components/ui/dialog/DialogHeader.vue';
import DialogTitle from '@/components/ui/dialog/DialogTitle.vue';
import DialogDescription from '@/components/ui/dialog/DialogDescription.vue';

interface Props {
    open?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    open: false,
});

const emits = defineEmits<{
    'update:open': [value: boolean];
}>();

const selectedDuration = ref<'1' | '3' | '6'>('3');

const isOpen = computed({
    get: () => props.open,
    set: (value) => emits('update:open', value),
});

const freeAccountFeatures = [
    '1 New chats per day',
    '1 SneakPic(s)',
    '5 Image per ad',
    '1 Post ad',
];

const premiumFeatures = [
    'Unlimited new chats per day',
    'Unlimited SneakPic(s)',
    '15 Image per ad',
    'Verify account',
    'Unlimited chats',
    'Instant notification',
];

const comparisonFeatures = [
    { name: 'Instant notification', free: false, premium: true },
    { name: 'Respond to reviews', free: false, premium: true },
    { name: 'Know who follow you', free: false, premium: true },
    { name: "See who's online now", free: false, premium: true },
    { name: 'Verify your account', free: false, premium: true },
    { name: 'Premium account label', free: false, premium: true },
    { name: 'Send disappearing photos', free: '1 SneakPic(s)', premium: 'Unlimited SneakPic(s)' },
    { name: 'Unlimited chat history', free: false, premium: true },
    { name: 'New chats per day', free: '5 New chats per day', premium: 'Unlimited new chats per day' },
    { name: 'Image upload per ad', free: '5 Image per ad', premium: '15 Image per ad' },
];

const durationPrices = {
    '1': { price: 6.95, label: '1 month' },
    '3': { price: 6.95, label: '3 month' },
    '6': { price: 6.95, label: '6 month' },
};

const currentPrice = computed(() => durationPrices[selectedDuration.value].price);
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="max-w-4xl max-h-[90vh] overflow-y-auto bg-white">
            <DialogHeader>
                <DialogTitle class="text-2xl font-bold text-gray-900">
                    Instant Notifications
                </DialogTitle>
                <DialogDescription class="text-base text-gray-600">
                    Upgrade to a premium Account to see new ads before others!
                </DialogDescription>
            </DialogHeader>

            <!-- Duration Selection -->
            <div class="flex gap-3 mb-6">
                <button
                    v-for="(duration, key) in durationPrices"
                    :key="key"
                    @click="selectedDuration = key as '1' | '3' | '6'"
                    :class="[
                        'px-6 py-2 rounded-full font-medium transition-colors',
                        selectedDuration === key
                            ? 'bg-green-600 text-white'
                            : 'bg-gray-200 text-gray-700 hover:bg-gray-300',
                    ]"
                >
                    {{ duration.label }}
                </button>
            </div>

            <!-- Account Comparison -->
            <div class="grid md:grid-cols-2 gap-6 mb-8">
                <!-- Free Account -->
                <div class="border border-gray-200 rounded-lg p-6 bg-white">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Free Account</h3>
                    <p class="text-sm text-gray-600 mb-4">Explore basic features</p>
                    <div class="text-2xl font-bold text-gray-900 mb-4">
                        AED 0.00 <span class="text-sm font-normal text-gray-600">Forever</span>
                    </div>
                    <button
                        class="w-full py-2.5 px-4 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-colors mb-4"
                    >
                        Get Started
                    </button>
                    <div class="space-y-2 mb-4">
                        <p class="text-sm font-semibold text-gray-900 mb-2">What you get:</p>
                        <div
                            v-for="(feature, index) in freeAccountFeatures"
                            :key="index"
                            class="flex items-center gap-2 text-sm text-gray-700"
                        >
                            <svg
                                class="w-5 h-5 text-green-600 shrink-0"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                            <span>{{ feature }}</span>
                        </div>
                    </div>
                    <a href="#" class="text-sm text-blue-600 hover:underline">View all benefit</a>
                </div>

                <!-- Premium Account -->
                <div class="border-2 border-blue-600 rounded-lg p-6 bg-blue-50">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Premium</h3>
                    <p class="text-sm text-gray-600 mb-4">Best for getting noticed</p>
                    <div class="text-2xl font-bold text-gray-900 mb-4">
                        AED {{ currentPrice.toFixed(2) }} <span class="text-sm font-normal text-gray-600">/month</span>
                    </div>
                    <button
                        class="w-full py-2.5 px-4 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors mb-4"
                    >
                        Get Started
                    </button>
                    <div class="space-y-2 mb-4">
                        <p class="text-sm font-semibold text-gray-900 mb-2">All free benefits, plus:</p>
                        <div
                            v-for="(feature, index) in premiumFeatures"
                            :key="index"
                            class="flex items-center gap-2 text-sm text-gray-700"
                        >
                            <svg
                                class="w-5 h-5 text-green-600 shrink-0"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                            <span>{{ feature }}</span>
                        </div>
                    </div>
                    <a href="#" class="text-sm text-blue-600 hover:underline">View all benefit</a>
                </div>
            </div>

            <!-- Detailed Comparison Table -->
            <div class="border-t border-gray-200 pt-8 mt-8">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Compare Premium Benefits</h3>
                    <p class="text-base text-gray-600">Pick the account that's right for you!</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-300">
                                <th class="text-left py-4 px-6 font-bold text-lg text-gray-900 bg-gray-50">Feature</th>
                                <th class="text-center py-4 px-6 font-bold text-lg text-gray-900 bg-gray-50">Free Account</th>
                                <th class="text-center py-4 px-6 font-bold text-lg text-gray-900 bg-blue-50">Premium</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(feature, index) in comparisonFeatures"
                                :key="index"
                                class="border-b border-gray-200 hover:bg-gray-50 transition-colors"
                            >
                                <td class="py-4 px-6 text-base font-medium text-gray-900">{{ feature.name }}</td>
                                <td class="py-4 px-6 text-center">
                                    <span v-if="feature.free === false" class="text-gray-400 text-xl">—</span>
                                    <span v-else-if="feature.free === true" class="text-green-600 inline-flex items-center justify-center">
                                        <svg
                                            class="w-6 h-6"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2.5"
                                                d="M5 13l4 4L19 7"
                                            />
                                        </svg>
                                    </span>
                                    <span v-else class="text-base text-gray-700 font-medium">{{ feature.free }}</span>
                                </td>
                                <td class="py-4 px-6 text-center bg-blue-50/30">
                                    <span v-if="feature.premium === false" class="text-gray-400 text-xl">—</span>
                                    <span v-else-if="feature.premium === true" class="text-green-600 inline-flex items-center justify-center">
                                        <svg
                                            class="w-6 h-6"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2.5"
                                                d="M5 13l4 4L19 7"
                                            />
                                        </svg>
                                    </span>
                                    <span v-else class="text-base text-gray-700 font-medium">{{ feature.premium }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>

