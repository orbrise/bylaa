<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';
</script>

<template>
    <div class="relative overflow-hidden rounded-lg bg-white p-6 ">
        <div class="absolute -right-1 top-1">
            <img
                :src="asset('web/images/new_label.svg')"
                alt="New Ribbon"
                class="h-12 w-12 object-contain"
            />
        </div>

        <h2 class="mb-2 text-normal  text-red-600">
            Stay Updated With Bylaa Blog
        </h2>

        <p class="mb-4 text-small text-black-light">
            Want to get the most out of Bylaa? Discover our blog for more ways to buy, sell and
            connect!
        </p>

        <Link
            href="/blog"
            class="w-50 flex mx-auto justify-center rounded-md bgc-blue px-6 py-2 text-small font-medium text-white transition hover:bg-blue-800"
        >
            Visit Blog
        </Link>
    </div>
</template>
