<script setup lang="ts">
interface Props {
    qrCodeSvg?: string | null;
}

const props = withDefaults(defineProps<Props>(), {
    qrCodeSvg: null,
});
</script>

<template>
    <div v-if="qrCodeSvg" class="space-y-3">
        <p class="text-small text-gray-light">
            Scan this QR code with your authenticator app (Google Authenticator, Authy, etc.)
        </p>
        <div class="flex justify-center bg-white p-4 rounded border border-gray-normal" v-html="qrCodeSvg"></div>
    </div>
</template>

