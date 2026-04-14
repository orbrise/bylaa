<script setup lang="ts">
import { computed, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import MakeOfferModal from './MakeOfferModal.vue';

interface Props {
    sellerName?: string;
}

defineProps<Props>();
const page = usePage();
const defaultCurrency = computed(() => (page.props as any).defaultCurrency || 'AED');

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
        {{ defaultCurrency }} Offer
    </button>
    <MakeOfferModal v-model:open="showOfferModal" :seller-name="sellerName"
        @send="handleSend" />
</template>
