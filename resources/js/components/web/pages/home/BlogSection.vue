<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
</script>

<template>
    <div class="relative overflow-hidden rounded-xl bgc-lighter-gray p-6 ">
        <div class="absolute right-3 top-4">
           <p class=" bg-linear-to-r from-[#E82424] to-[#FF8383] px-3.5 py-0.5 rounded-full text-xxsmall xxl:text-small text-white font-medium">New</p>
        </div>

        <h2 class="mb-2 text-normal xxl:text-large text-orange font-semibold">
            Stay Updated With Bylaa Blog
        </h2>

        <p class="mb-4 text-small xxl:text-normal text-black-light">
            Want to get the most out of Bylaa? Discover our blog for more ways to buy, sell and
            connect!
        </p>

        <Link
            :href="route('blog.index')"
            class=" flex mx-auto justify-center rounded-lg bgc-blue px-6 py-2 text-small xxl:text-normal font-medium text-white transition hover:opacity-90"
        >
            Visit Blog
        </Link>
    </div>
</template>
