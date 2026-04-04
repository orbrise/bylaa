<script setup lang="ts">
interface Props {
    tags: string[];
}

defineProps<Props>();
</script>

<template>
    <div class="rounded-lg border border-gray-normal bg-white p-4 ">
        <div class="flex items-center gap-2.5 mb-5">
            <svg width="24" height="15" viewBox="0 0 26 15" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M17.6152 1H24.9998V8.38462" stroke="#1ABCFE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M25 1L14.5692 11.4308C14.3967 11.5999 14.1647 11.6946 13.9231 11.6946C13.6815 11.6946 13.4495 11.5999 13.2769 11.4308L9.03077 7.18462C8.85822 7.01548 8.62623 6.92075 8.38462 6.92075C8.143 6.92075 7.91101 7.01548 7.73846 7.18462L1 13.9231" stroke="#1ABCFE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

        <h3 class=" text-large xxl:text-xlarge  text-black-darker">Popular Tags</h3>
        </div>
        <div class="flex flex-wrap gap-x-2 gap-y-4 ">
            <span
                v-for="tag in tags"
                :key="tag"
                class="rounded-full border border-gray-normal px-4 py-1.5 text-small xxl:text-nsmall text-gray-500"
            >
                {{ tag }}
            </span>
        </div>
    </div>
</template>
