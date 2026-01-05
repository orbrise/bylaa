import { computed, ref } from 'vue';

export const freeAccountFeatures = [
    '1 New chats per day',
    '1 SneakPic(s)',
    '5 Image per ad',
    '1 Post ad',
];

export const premiumFeatures = [
    'Unlimited new chats per day',
    'Unlimited SneakPic(s)',
    '15 Image per ad',
    'Verify account',
    'Unlimited chats',
    'Instant notification',
];

export const comparisonFeatures = [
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

export const durationPrices = {
    '1': { price: 6.95, label: '1 month' },
    '3': { price: 6.95, label: '3 month' },
    '6': { price: 6.95, label: '6 month' },
};

export function usePremiumAccount() {
    const selectedDuration = ref<'1' | '3' | '6'>('3');

    const currentPrice = computed(() => durationPrices[selectedDuration.value].price);

    return {
        selectedDuration,
        currentPrice,
        freeAccountFeatures,
        premiumFeatures,
        comparisonFeatures,
        durationPrices,
    };
}

