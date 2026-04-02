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
            class="rounded-lg bgc-lighter-gray p-4"
        >
            <div class="flex items-start gap-3">
                <img
                    :src="comment.avatar"
                    :alt="comment.author"
                    class="h-14 w-14 rounded-full object-cover"
                />
                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-3">
                        <h4 class="text-xlarge font-medium text-black-darker">{{ comment.author }}</h4>
                        <span class="text-xsmall text-gray-400">{{ comment.ago }}</span>
                    </div>
                    <p class=" text-nsmall leading-relaxed text-black-light">{{ comment.text }}</p>
                </div>
            </div>
        </div>
    </div>
</template>
