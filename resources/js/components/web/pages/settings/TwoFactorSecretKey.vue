<script setup lang="ts">
interface Props {
    secretKey?: string | null;
}

const props = withDefaults(defineProps<Props>(), {
    secretKey: null,
});

const copyToClipboard = () => {
    if (props.secretKey) {
        navigator.clipboard.writeText(props.secretKey);
    }
};
</script>

<template>
    <div v-if="secretKey" class="space-y-2">
        <p class="text-small text-gray-light">Or enter this code manually:</p>
        <div class="flex items-center gap-2">
            <div class="flex-1 bg-gray-50 p-3 rounded border border-gray-normal">
                <code class="text-small font-mono text-black-light">{{ secretKey }}</code>
            </div>
            <button 
                @click="copyToClipboard"
                class="px-3 py-2 border border-gray-normal text-gray-light text-small rounded-md hover:bg-gray-50 transition-colors"
                title="Copy to clipboard">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
            </button>
        </div>
    </div>
</template>

