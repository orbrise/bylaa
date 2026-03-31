<script setup lang="ts">
interface Props {
    totalComments: number;
}

defineProps<Props>();
</script>

<template>
    <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5">
        <h3 class="mb-3 text-2xl font-semibold text-gray-700">Comments ({{ totalComments }})</h3>
        <textarea
            rows="5"
            placeholder="Share your thoughts..."
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-base text-gray-700 placeholder:text-gray-300 focus:border-violet-400 focus:outline-none"
        />
        <div class="mt-3 flex justify-end">
            <button
                type="button"
                class="rounded-lg bg-violet-600 px-6 py-2.5 text-base font-semibold text-white"
            >
                Post Comment
            </button>
        </div>
    </div>
</template>
