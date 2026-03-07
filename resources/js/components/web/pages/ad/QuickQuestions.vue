<script setup lang="ts">
interface Props {
    questions?: string[];
}

const props = withDefaults(defineProps<Props>(), {
    questions: () => ['Is this still available?', 'What condition is it in?'],
});

const emits = defineEmits<{
    send: [question: string];
}>();

const handleSend = (question: string) => {
    emits('send', question);
};
</script>

<template>
    <div class="space-y-3">
        <div v-for="(question, index) in questions" :key="index"
            class="flex w-full items-center justify-between rounded-sm border border-blue bg-white px-4 py-2">
            <span class="text-small xxl:text-normal text-blue">{{ question }}</span>
            <button @click="handleSend(question)" class="text-gray-light hover:text-gray-700">
                <svg width="20" height="20" viewBox="0 0 21 21" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M9.46673 11.5321C9.28519 11.3509 9.06884 11.2083 8.83071 11.113L1.29808 8.09236C1.20814 8.05627 1.1314 7.99353 1.07814 7.91257C1.02489 7.8316 0.997674 7.73629 1.00016 7.63941C1.00264 7.54253 1.03469 7.44873 1.09202 7.3706C1.14935 7.29247 1.22921 7.23375 1.32088 7.20231L19.3688 1.02802C19.453 0.997619 19.5441 0.991818 19.6314 1.01129C19.7187 1.03077 19.7987 1.07472 19.862 1.138C19.9253 1.20127 19.9692 1.28126 19.9887 1.36861C20.0082 1.45595 20.0024 1.54703 19.972 1.6312L13.7977 19.6791C13.7663 19.7708 13.7075 19.8506 13.6294 19.908C13.5513 19.9653 13.4575 19.9974 13.3606 19.9998C13.2637 20.0023 13.1684 19.9751 13.0874 19.9219C13.0065 19.8686 12.9437 19.7919 12.9076 19.7019L9.88699 12.1674C9.79123 11.9294 9.64826 11.7133 9.46673 11.5321ZM9.46673 11.5321L19.8589 1.14201"
                        stroke="#237CCA" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
</template>
