<script setup lang="ts">
interface Props {
    sellerName?: string;
}

defineProps<Props>();

const emits = defineEmits<{
    open: [initialMessage?: string];
}>();

const openModal = (initialMessage = '') => {
    emits('open', initialMessage);
};
</script>

<template>
    <button @click="openModal('')"
        class="flex w-full items-center justify-center gap-2 rounded-sm bgc-blue px-4 py-3 text-small xxl:text-normal text-white transition-colors hover:bgc-blue">
        <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M5.19444 5.16176H12.3056M5.19444 8.69118H10.5278M14.0833 0.75C14.7906 0.75 15.4689 1.02889 15.969 1.52531C16.469 2.02173 16.75 2.69502 16.75 3.39706V10.4559C16.75 11.1579 16.469 11.8312 15.969 12.3276C15.4689 12.8241 14.7906 13.1029 14.0833 13.1029H9.63889L5.19444 15.75V13.1029H3.41667C2.70942 13.1029 2.03115 12.8241 1.53105 12.3276C1.03095 11.8312 0.75 11.1579 0.75 10.4559V3.39706C0.75 2.69502 1.03095 2.02173 1.53105 1.52531C2.03115 1.02889 2.70942 0.75 3.41667 0.75H14.0833Z"
                stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Contact
    </button>
</template>
