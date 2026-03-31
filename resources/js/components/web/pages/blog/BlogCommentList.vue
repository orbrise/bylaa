<script setup lang="ts">
interface BlogComment {
    id: number;
    author: string;
    avatar: string;
    text: string;
    ago: string;
}

interface Props {
    comments: BlogComment[];
}

defineProps<Props>();
</script>

<template>
    <div class="mt-4 space-y-3">
        <div
            v-for="comment in comments"
            :key="comment.id"
            class="rounded-xl border border-gray-200 bg-white p-4"
        >
            <div class="flex items-start gap-3">
                <img
                    :src="comment.avatar"
                    :alt="comment.author"
                    class="h-12 w-12 rounded-full object-cover"
                />
                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-3">
                        <h4 class="text-xl font-medium text-gray-700">{{ comment.author }}</h4>
                        <span class="text-sm text-gray-400">{{ comment.ago }}</span>
                    </div>
                    <p class="mt-1 text-base leading-relaxed text-gray-500">{{ comment.text }}</p>
                </div>
            </div>
        </div>
    </div>
</template>
