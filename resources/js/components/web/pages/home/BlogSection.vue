<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <div class="relative overflow-hidden rounded-lg bg-white p-6 shadow-md">
        <!-- NEW Ribbon -->
        <div class="absolute -right-1 top-1">
           <img
    src="assets/web/images/new_label.svg"
    alt="New Ribbon"
    class="h-12 w-12 object-contain"
/>

        </div>

        <!-- Content -->
        <h2 class="mb-2 text-lg font-bold text-red-600">
            Stay Updated With Locanto Blog
        </h2>

        <p class="mb-4 text-sm text-gray-600">
            Want to get the most out of Locanto? Discover our blog for more ways to buy, sell and
            connect!
        </p>

        <Link
            href="/blog"
            class=" w-50  flex mx-auto justify-center rounded-md bg-blue-900 px-6 py-2 text-sm font-semibold text-white transition hover:bg-blue-800"
        >
            Visit Blog
        </Link>
    </div>
</template>
