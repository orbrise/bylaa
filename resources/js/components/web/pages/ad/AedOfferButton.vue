<script setup lang="ts">
import { ref } from 'vue';
import MakeOfferModal from './MakeOfferModal.vue';

interface Props {
    sellerName?: string;
}

defineProps<Props>();

const emits = defineEmits<{
    send: [amount: string, notify: boolean];
}>();

const showOfferModal = ref(false);

const handleSend = (amount: string, notify: boolean) => {
    emits('send', amount, notify);
};
</script>

<template>
    <button @click="showOfferModal = true"
        class="flex w-full items-center justify-center rounded-sm bgc-blue px-4 py-3 text-small xxl:text-normal text-white transition-colors hover:bgc-aed-btn">
        AED Offer
    </button>
    <MakeOfferModal v-model:open="showOfferModal" :seller-name="sellerName"
        @send="handleSend" />
</template>
