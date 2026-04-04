<script setup lang="ts">
interface Props {
    title?: string;
    description?: string;
}

withDefaults(defineProps<Props>(), {
    title: 'Get Updates',
    description: 'Subscribe to receive the latest articles',
});
</script>

<template>
    <div class="rounded-lg border border-gray-200 bg-linear-to-r from-[#EFF5FE] via-[#F9F5FF] to-[#F0F5FE] p-4">
        <h3 class="mb-1 lg:mb-2 text-large xxl:text-xlarge font-medium text-black-darker">{{ title }}</h3>
        <p class="lg:mb-4 mb-2 text-nsmall xxl:text-normal text-pcity">{{ description }}</p>
        <input
            type="email"
            placeholder="Enter your email"
            class="mb-4 h-12 w-full rounded-md border border-gray-normal bg-white px-3 text-base text-gray-700 placeholder:text-gray-300 focus:border-violet-400 focus:outline-none"
        />
        <button
            type="button"
            class="h-12 w-full rounded-md bgc-light-purple text-normal font-medium text-white"
        >
            Subscribe Now
        </button>
    </div>
</template>
