<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';

interface Props {
    title: string;
}

const props = defineProps<Props>();
const currentUrl = ref('');

onMounted(() => {
    currentUrl.value = window.location.href;
});

const encodedUrl = computed(() => encodeURIComponent(currentUrl.value));
const encodedTitle = computed(() => encodeURIComponent(props.title));

const facebookUrl = computed(() => `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl.value}`);
const xUrl = computed(() => `https://twitter.com/intent/tweet?url=${encodedUrl.value}&text=${encodedTitle.value}`);
const linkedInUrl = computed(() => `https://www.linkedin.com/sharing/share-offsite/?url=${encodedUrl.value}`);

const copyLink = async (): Promise<void> => {
    if (!currentUrl.value) {
        return;
    }

    await navigator.clipboard.writeText(currentUrl.value);
};
</script>

<template>
    <div class="rounded-xl border border-gray-200 bg-white p-5">
        <h3 class="mb-3 text-3xl font-semibold text-gray-700">Share Article</h3>
        <div class="flex items-center gap-3">
            <a
                :href="facebookUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="flex h-11 w-11 items-center justify-center rounded-full bg-[#1877F2] text-white"
                aria-label="Share on Facebook"
            >
                <span class="text-xl font-semibold">f</span>
            </a>
            <a
                :href="xUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="flex h-11 w-11 items-center justify-center rounded-full bg-[#334155] text-white"
                aria-label="Share on X"
            >
                <span class="text-lg font-semibold">x</span>
            </a>
            <a
                :href="linkedInUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="flex h-11 w-11 items-center justify-center rounded-full bg-[#0A66C2] text-white"
                aria-label="Share on LinkedIn"
            >
                <span class="text-base font-semibold">in</span>
            </a>
            <button
                type="button"
                class="flex h-11 w-11 items-center justify-center rounded-full border border-gray-300 bg-gray-100 text-gray-600"
                aria-label="Copy article link"
                @click="copyLink"
            >
                <span class="text-lg">🔗</span>
            </button>
        </div>
    </div>
</template>
