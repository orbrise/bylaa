<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="bg-white rounded-lg shadow-md p-6 relative overflow-hidden">
        <!-- NEW Ribbon Tag -->
        <div class="absolute top-0 right-0 w-20 h-20">
            <div
                class="absolute top-0 right-0 bg-red-600 text-white text-[10px] font-bold px-2 py-1 transform rotate-45 translate-x-6 -translate-y-6"
            >
                NEW
            </div>
        </div>

        <h2 class="text-lg font-bold text-red-600 mb-3 pr-8">Stay Updated With Locanto Blog</h2>
        <p class="text-gray-600 text-sm mb-4">
            Want to get the most out of Locanto? Discover our blog for more ways to buy, sell and
            connect!
        </p>
        <Link
            href="/blog"
            class="inline-block bg-teal-700 text-white px-6 py-2 rounded-md hover:bg-teal-800 transition-colors font-medium text-sm"
        >
            Visit Blog
        </Link>
    </div>
</template>

