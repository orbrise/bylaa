<script setup lang="ts">
interface Props {
    tags: string[];
}

defineProps<Props>();
</script>

<template>
    <div class="rounded-xl border border-gray-200 bg-white p-5">
        <h3 class="mb-4 text-3xl font-semibold text-gray-700">Popular Tags</h3>
        <div class="flex flex-wrap gap-2">
            <span
                v-for="tag in tags"
                :key="tag"
                class="rounded-full border border-gray-300 px-4 py-1.5 text-lg text-gray-500"
            >
                {{ tag }}
            </span>
        </div>
    </div>
</template>
